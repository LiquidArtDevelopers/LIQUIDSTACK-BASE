<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

final class LanguageCatalogReadTest extends TestCase
{
    private string $root;
    private Filesystem $files;
    private array $savedPost;
    private array $savedServer;
    private int $savedStatus;

    protected function setUp(): void
    {
        $this->files = new Filesystem();
        $this->root = sys_get_temp_dir() . '/ls-language-read-' . bin2hex(random_bytes(8));
        $this->savedPost = $_POST;
        $this->savedServer = $_SERVER;
        $this->savedStatus = http_response_code() ?: 200;
        $this->files->copy(dirname(__DIR__) . '/App/app/languages.php', $this->root . '/App/app/languages.php');
        $this->files->dumpFile($this->root . '/App/config/langs.php', "<?php return ['es', 'eu'];");
        $this->files->dumpFile($this->root . '/App/config/languages/demo/es.json', "{\n  \"title\": {\"text\": \"Public test & raw JSON\"}\n}\n");
        $this->files->dumpFile($this->root . '/outside/es.json', '{"marker":"FICTIONAL-OUTSIDE-CATALOG"}');
    }

    protected function tearDown(): void
    {
        $_POST = $this->savedPost;
        $_SERVER = $this->savedServer;
        http_response_code($this->savedStatus);
        $this->files->remove($this->root);
    }

    private function request(array $post, array $server = []): array
    {
        $_POST = $post;
        $_SERVER = array_replace(['REQUEST_METHOD' => 'POST'], $server);
        ob_start();
        try {
            require $this->root . '/App/app/languages.php';
            $body = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        self::assertIsString($body);
        self::assertDoesNotMatchRegularExpression('/Warning:|Notice:|Fatal error|[A-Za-z]:\\\\|FICTIONAL-OUTSIDE-CATALOG/', $body);
        return [http_response_code(), $body];
    }

    public function testLegitimateCatalogReturnsTheOriginalJsonBytes(): void
    {
        [$status, $body] = $this->request(['route' => 'demo', 'lang' => 'es']);
        self::assertSame(200, $status);
        self::assertSame(file_get_contents($this->root . '/App/config/languages/demo/es.json'), $body);
        self::assertIsObject(json_decode($body, false, 512, JSON_THROW_ON_ERROR));
    }

    #[DataProvider('invalidInputs')]
    public function testInvalidInputFailsWithJsonWithoutFilesystemDetails(array $input, int $expected): void
    {
        [$status, $body] = $this->request($input);
        self::assertSame($expected, $status);
        self::assertArrayHasKey('error', json_decode($body, true, 512, JSON_THROW_ON_ERROR));
    }

    public static function invalidInputs(): array
    {
        return [
            'missing-both' => [[], 400],
            'missing-route' => [['lang' => 'es'], 400],
            'missing-lang' => [['route' => 'demo'], 400],
            'route-array' => [['route' => ['demo'], 'lang' => 'es'], 400],
            'lang-array' => [['route' => 'demo', 'lang' => ['es']], 400],
            'inactive-lang' => [['route' => 'demo', 'lang' => 'en'], 400],
            'traversal-route' => [['route' => '../../../outside', 'lang' => 'es'], 400],
            'encoded-traversal' => [['route' => '%2e%2e%2foutside', 'lang' => 'es'], 400],
            'windows-separator' => [['route' => '..\\outside', 'lang' => 'es'], 400],
            'locale-traversal' => [['route' => 'demo', 'lang' => '../outside'], 400],
            'oversized-route' => [['route' => str_repeat('x', 129), 'lang' => 'es'], 413],
            'oversized-lang' => [['route' => 'demo', 'lang' => str_repeat('x', 36)], 413],
            'missing-catalog' => [['route' => 'missing', 'lang' => 'es'], 404],
            'missing-active-file' => [['route' => 'demo', 'lang' => 'eu'], 404],
            'extra-input' => [['route' => 'demo', 'lang' => 'es', 'extra' => []], 400],
        ];
    }

    public function testOversizedBodyIsRejectedBeforeReadingACatalog(): void
    {
        [$status, $body] = $this->request(['route' => 'demo', 'lang' => 'es'], ['CONTENT_LENGTH' => '4097']);
        self::assertSame(413, $status);
        self::assertSame('request_too_large', json_decode($body, true)['error']);
    }

    public function testMalformedAndNonObjectCatalogsFailClosed(): void
    {
        foreach (['{"broken":', '[]'] as $data) {
            $this->files->dumpFile($this->root . '/App/config/languages/demo/es.json', $data);
            [$status, $body] = $this->request(['route' => 'demo', 'lang' => 'es']);
            self::assertSame(503, $status);
            self::assertSame('catalog_unavailable', json_decode($body, true)['error']);
        }
    }

    public function testAnOversizedCatalogCannotProduceAnUnboundedResponse(): void
    {
        $this->files->dumpFile($this->root . '/App/config/languages/demo/es.json', str_repeat(' ', 2 * 1024 * 1024 + 1));
        [$status] = $this->request(['route' => 'demo', 'lang' => 'es']);
        self::assertSame(413, $status);
    }

    public function testMissingOrNoisyLanguageConfigNeverLeaksPhpOutput(): void
    {
        $this->files->remove($this->root . '/App/config/langs.php');
        [$status, $body] = $this->request(['route' => 'demo', 'lang' => 'es']);
        self::assertSame(503, $status);
        self::assertSame('catalog_unavailable', json_decode($body, true)['error']);
        $this->files->dumpFile($this->root . '/App/config/langs.php', "<?php echo 'FICTIONAL-CONFIG-OUTPUT'; return ['es'];");
        [$status, $body] = $this->request(['route' => 'demo', 'lang' => 'es']);
        self::assertSame(503, $status);
        self::assertStringNotContainsString('FICTIONAL-CONFIG-OUTPUT', $body);
    }

    public function testOnlyPostCanExecuteTheCatalogRead(): void
    {
        [$status, $body] = $this->request(['route' => 'demo', 'lang' => 'es'], ['REQUEST_METHOD' => 'GET']);
        self::assertSame(405, $status);
        self::assertSame('method_not_allowed', json_decode($body, true)['error']);
    }

    public function testASymlinkCannotExposeAnOutsideFictionalCatalog(): void
    {
        $link = $this->root . '/App/config/languages/linked';
        if (!@symlink($this->root . '/outside', $link)) {
            self::markTestSkipped('This Windows environment cannot create a symlink.');
        }
        [$status, $body] = $this->request(['route' => 'linked', 'lang' => 'es']);
        self::assertSame(404, $status);
        self::assertStringNotContainsString('FICTIONAL-OUTSIDE-CATALOG', $body);
    }
}
