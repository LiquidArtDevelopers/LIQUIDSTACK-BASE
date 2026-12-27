<?php

declare(strict_types=1);

use App\Core\Mail\AccountEmail;
use App\Core\Mail\TransactionalEmail;
use App\Core\WebAdmin\Mail\WebAdminCredentialMailMessageFactory;
use App\Core\WebAdmin\Mail\WebAdminMailConfiguration;
use App\Core\WebAdmin\Security\OpaqueSecret;
use App\Core\WebAdmin\Security\SecureTokenGenerator;
use PHPMailer\PHPMailer\PHPMailer;
use PHPUnit\Framework\TestCase;

final class TransactionalEmailTest extends TestCase
{
    public function testBaseDeliversTheContactRuntimeFromItsInstalledCore(): void
    {
        $root = dirname(__DIR__, 2);
        foreach ([
            '/App/app/formContact.php',
            '/App/app/_phpmailer.php',
            '/App/templates/_formContactUser.html',
            '/App/templates/_formContactAdmin.html',
        ] as $file) {
            self::assertStringEqualsStringIgnoringLineEndings(
                (string) file_get_contents($root . '/vendor/liquidstack/core/stubs' . $file),
                (string) file_get_contents($root . $file)
            );
        }
    }

    public function testWebAdminInvitationUsesTheInstalledCorporateLayoutWithoutSending(): void
    {
        $root = dirname(__DIR__, 2);
        if (!class_exists(TransactionalEmail::class)
            && !str_contains((string) file_get_contents($root . '/App/app/_phpmailer.php'), 'embedLogo(')
        ) {
            self::markTestSkipped('La versión instalada de CORE es anterior al membrete corporativo.');
        }
        self::assertTrue(class_exists(AccountEmail::class));
        $configuration = new WebAdminMailConfiguration(
            'http://localhost:1309', '127.0.0.1', 1025,
            WebAdminMailConfiguration::ENCRYPTION_NONE,
            OpaqueSecret::fromString(''), OpaqueSecret::fromString(''),
            'sender@example.test', 'Proyecto de prueba',
            WebAdminMailConfiguration::TRANSPORT_LOCAL_CAPTURE_SMTP, false
        );
        $factory = new WebAdminCredentialMailMessageFactory($configuration, '/admin');
        $token = (new SecureTokenGenerator())->generate();
        $message = $factory->create('invite', 'recipient@example.test', 'es', $token);
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->isHTML();
        $mail->CharSet = 'utf-8';
        $mail->setFrom($configuration->fromAddress());
        $mail->addAddress($message->recipientEmail());
        $mail->Subject = $message->subject();
        $mail->Body = $message->htmlBody();
        $mail->AltBody = $message->textBody();
        TransactionalEmail::embedLogo($mail);
        self::assertStringContainsString('Proyecto de prueba', $mail->Body);
        self::assertStringContainsString('Liquid Art', $mail->Body);
        self::assertStringContainsString('LiquidStack', $mail->Body);
        self::assertStringContainsString('src="cid:', $mail->Body);
        self::assertSame(1, substr_count($mail->Body, $token));
        self::assertSame(1, substr_count($mail->AltBody, $token));
        self::assertTrue($mail->preSend());
        $mime = $mail->getSentMIMEMessage();
        self::assertStringContainsString('Content-Type: text/plain', $mime);
        self::assertStringContainsString('Content-Type: text/html', $mime);
        self::assertSame(1, substr_count($mime, 'Content-Type: image/png'));
    }
}
