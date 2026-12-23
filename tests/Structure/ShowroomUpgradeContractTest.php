<?php

declare(strict_types=1);

use App\Core\Forms\FileFormDefinitionProvider;
use App\Core\Forms\FormActionRegistry;
use App\Core\Forms\FormService;
use App\Core\Routing\LocalizedRouteMap;
use PHPUnit\Framework\TestCase;

final class ShowroomUpgradeContractTest extends TestCase
{
    public function testFormCanBeRenderedWithoutAConnectionOrMailTransport(): void
    {
        $root = dirname(__DIR__, 2);
        $config = $root . '/App/config/';
        $files = new FileFormDefinitionProvider($root);
        $key = 'conditional_example';
        $definition = $files->get($key);
        self::assertNotNull($definition);
        $actions = new FormActionRegistry(require $config . 'forms-actions.php');
        self::assertSame(['showroom_preview'], $actions->keys());
        self::assertSame('showroom_preview', $definition->toArray()['action']);
        $service = new FormService($files, $actions, require $config . 'forms-public.php');
        $session = [];
        foreach (['es', 'eu', 'en'] as $locale) {
            self::assertNotEmpty($definition->copy($locale)['title']);
            self::assertNotEmpty($service->state($session, $key, $locale)['nonce']);
        }
        foreach (require $config . 'langs.php' as $locale) {
            self::assertSame('/' . $locale . '/showroom/forms-interactive#showroom-universal-form',
                $service->returnPath($key, $locale));
        }
        $posts = require $config . 'routes/post.php';
        foreach (['submit' => 'formPublicSubmit.php', 'inline' => 'formPublicInline.php'] as $path => $file) {
            self::assertSame($file, $posts['/_liquidstack/forms/' . $path]);
            self::assertFileExists($root . '/App/app/' . $file);
        }
        self::assertFileExists($root . '/App/app/_moduleFormPublic.php');
        self::assertFileExists($root . '/App/app/showroom/calendarDemo.php');
    }

    public function testLocalizedRoutesKeepExplicitEquivalentsWhenReordered(): void
    {
        $routes = require dirname(__DIR__, 2) . '/App/config/routes/get.php';
        $routes['eu'] = array_reverse($routes['eu'], true);
        foreach (['/' => '/eu', '/es/showroom' => '/eu/showroom', '/es/templates' => '/eu/templates',
                  '/es/contacto' => '/eu/kontaktua', '/es/servicios' => '/eu/serbitzuak'] as $es => $eu) {
            self::assertSame($eu, LocalizedRouteMap::equivalents('es', $es, $routes)['eu']);
            self::assertSame($es, LocalizedRouteMap::equivalents('eu', $eu, $routes)['es']);
        }
    }
}
