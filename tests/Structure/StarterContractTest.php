<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class StarterContractTest extends TestCase
{
    public function testEveryEnvironmentVariableHasFunctionAndExampleComment(): void
    {
        $root = dirname(__DIR__, 2);

        foreach (['.env.example', '.env.development', '.env.production'] as $file) {
            $lines = preg_split(
                '/\R/',
                (string) file_get_contents($root . '/' . $file)
            );
            self::assertIsArray($lines);

            foreach ($lines as $index => $line) {
                if (preg_match('/^([A-Z][A-Z0-9_]*)=/', $line, $match) !== 1) {
                    continue;
                }

                $comment = $lines[$index - 1] ?? '';
                self::assertStringStartsWith(
                    '# Función:',
                    $comment,
                    $file . ' debe explicar ' . $match[1] . '.'
                );
                self::assertStringContainsString('Ejemplo:', $comment);
            }
        }
    }

    public function testStarterEnvironmentAndHeadContainNoClientCredentials(): void
    {
        $root = dirname(__DIR__, 2);
        $environment = (string) file_get_contents($root . '/.env.example');
        $head = (string) file_get_contents(
            $root . '/App/includes/_globalHead.php'
        );
        $apache = (string) file_get_contents($root . '/public/.htaccess');
        $neutralPublicMetadata = strtolower(
            (string) file_get_contents($root . '/public/humans.txt')
                . (string) file_get_contents(
                    $root . '/App/config/languages/global/es.json'
                )
                . (string) file_get_contents(
                    $root . '/App/config/languages/global/eu.json'
                )
        );

        self::assertStringContainsString('LANG_SKIP_UPDATE=0', $environment);
        self::assertStringContainsString(
            'LIQUIDSTACK_DB_NAME=example_liquidstack_dev',
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_DB_USER=example_user',
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_DB_PASSWORD=example_pass',
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_DB_HOST=127.0.0.1',
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_WEBADMIN_SECURITY_KEY='
                . 'EXAMPLE_ONLY_CHANGE_ME_BEFORE_REAL_USE_0000',
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_WEBADMIN_SYSTEM_SUPERADMIN_EMAIL=aranaz@webda.eus',
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_WEBADMIN_SITE_ADMIN_EMAIL=aranaz@gmail.com',
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_WEBADMIN_MAIL_TRANSPORT=smtp',
            $environment
        );
        self::assertStringContainsString(
            'MAIL_ENCRYPTION=smtps',
            $environment
        );
        self::assertStringContainsString(
            "MAIL_FROM_NAME='NOMBRE EMPRESA'",
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_WEBADMIN_MEDIA_STORAGE_ROOT=',
            $environment
        );
        self::assertStringContainsString(
            'LIQUIDSTACK_BLOG_SITEMAP_CACHE_ROOT=',
            $environment
        );
        self::assertStringContainsString(
            'No versionar `.env` cuando contenga credenciales reales.',
            $environment
        );
        self::assertStringContainsString('cambia la demo', $environment);
        self::assertMatchesRegularExpression(
            '/^COOKIE_LAD_KEY=\s*$/m',
            $environment
        );
        self::assertMatchesRegularExpression('/^GTM_ID=\s*$/m', $environment);
        self::assertMatchesRegularExpression('/^LIQUIDSTACK_SHARED_PRODUCTION=0$/m', $environment);
        self::assertSame(1, substr_count($head, 'PublicHeadTags::gtm($_ENV, $cspNonce ?? null)'));
        self::assertSame(1, substr_count($head, 'PublicHeadTags::cookieLad($_ENV, $cspNonce ?? null)'));
        self::assertStringNotContainsString('googletagmanager.com/gtm.js', $head);
        $composer = json_decode(file_get_contents($root . '/composer.json'), true, flags: JSON_THROW_ON_ERROR);
        self::assertContains('scripts/shared-production.php', $composer['autoload-dev']['files']);
        self::assertFileExists($root . '/scripts/shared-production.php');
        self::assertStringNotContainsString('loader.js?key=1QO', $head);
        self::assertStringNotContainsString('atleticosansebastian', $head);
        self::assertStringNotContainsString('isotipo.svg', $head);
        self::assertStringNotContainsString('atleticosansebastian', $apache);
        self::assertStringNotContainsString('BBDD_PREFIX=', $environment);
        self::assertDoesNotMatchRegularExpression(
            '/^BBDD_(?:SERVER|NAME|USER|PASS)=/m',
            $environment
        );
        self::assertStringNotContainsString("\nGSAP_TOKEN=", $environment);
        self::assertStringNotContainsString('API_USER_REQUEST=', $environment);
        self::assertStringNotContainsString('API_TOKEN_AUTH=', $environment);
        self::assertStringNotContainsString('dinaserver.com', $environment);
        self::assertStringNotContainsString('infoda.eus', $neutralPublicMetadata);
        self::assertStringNotContainsString(
            'liquid art developers',
            $neutralPublicMetadata
        );
    }

    public function testVersionedExampleDatabaseIsCompleteAndSanitized(): void
    {
        $root = dirname(__DIR__, 2);
        $path = $root . '/example_liquidstack_dev.sql';

        self::assertFileExists($path);
        $sql = (string) file_get_contents($path);
        self::assertNotSame('', $sql);

        foreach ([
            'CREATE USER',
            'GRANT ',
            'example_pass',
            'EXAMPLE_ONLY_CHANGE_ME_BEFORE_REAL_USE_0000',
            "'bootstrap.initial_accounts','completed'",
            'INSERT INTO `ls_webadmin_sessions`',
            'INSERT INTO `ls_webadmin_action_tokens`',
            'INSERT INTO `ls_webadmin_outbox`',
            'INSERT INTO `ls_webadmin_rate_limits`',
            'INSERT INTO `ls_webadmin_audit_log`',
            'INSERT INTO `ls_webadmin_credentials`',
            'INSERT INTO `ls_blog_analytics_sessions`',
            'INSERT INTO `ls_blog_analytics_views`',
            'INSERT INTO `ls_blog_copy_operations`',
            'INSERT INTO `ls_commerce_baskets`',
            'INSERT INTO `ls_commerce_basket_items`',
            'INSERT INTO `ls_commerce_inquiries`',
            'INSERT INTO `ls_commerce_inquiry_lines`',
            'INSERT INTO `ls_commerce_inquiry_outbox`',
            'INSERT INTO `ls_commerce_inquiry_rate_limits`',
            'INSERT INTO `ls_commerce_product_inquiry_stats`',
        ] as $forbidden) {
            self::assertStringNotContainsStringIgnoringCase(
                $forbidden,
                $sql,
                "El snapshot demo no debe contener {$forbidden}."
            );
        }

        foreach ([
            'CREATE TABLE `ls_webadmin_users`',
            'CREATE TABLE `ls_blog_posts`',
            'CREATE TABLE `ls_commerce_products`',
            '0025_blog_tag_capabilities',
            '0003_commerce_capabilities',
            'aranaz@webda.eus',
            'aranaz@gmail.com',
            'Matrix: despertar frente a una realidad construida',
            'Matrix: eraikitako errealitate baten aurrean esnatzea',
            'Matrix Reloaded: elegir dentro de un sistema previsto',
            'Matrix Revolutions: una tregua para romper el ciclo',
            'Matrix Resurrections: recordar para volver a elegir',
            'Cine',
            'Zinema',
            'INSERT INTO `ls_blog_content_media` VALUES (',
            'INSERT INTO `ls_blog_revision_media` VALUES (',
            'INSERT INTO `ls_webadmin_media_assets` VALUES (',
            'INSERT INTO `ls_webadmin_media_variants` VALUES (',
            '\\"width\\":\\"40\\"',
            '\\"align\\":\\"center\\"',
            '\\"provider\\":\\"youtube\\"',
            'Novedades',
            'Berriak',
            'LiquidStack',
            "'bootstrap.initial_accounts','pending'",
        ] as $required) {
            self::assertStringContainsString($required, $sql);
        }
    }

    public function testDemoBlogMediaInstallerMatchesVersionedAssets(): void
    {
        $root = dirname(__DIR__, 2);
        $manifestPath = $root . '/tools/demo-blog-media-manifest.php';
        $installerPath = $root . '/tools/install-demo-blog-media.php';

        self::assertFileExists($manifestPath);
        self::assertFileExists($installerPath);
        $manifest = require $manifestPath;
        self::assertSame([
            'ba5e0000-0000-4000-8000-000000000081',
            'ba5e0000-0000-4000-8000-000000000082',
            'ba5e0000-0000-4000-8000-000000000083',
            'ba5e0000-0000-4000-8000-000000000084',
        ], array_keys($manifest));

        foreach ($manifest as $asset) {
            self::assertCount(4, $asset['variants']);
            foreach ($asset['variants'] as $variant) {
                $source = $root . '/public/assets/img/dummy/responsive/'
                    . $variant['file'];
                self::assertFileExists($source);
                self::assertSame($variant['bytes'], filesize($source));
                self::assertSame(
                    $variant['sha256'],
                    hash_file('sha256', $source)
                );
            }
        }

        $composer = json_decode(
            (string) file_get_contents($root . '/composer.json'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        self::assertSame(
            ['@php tools/install-demo-blog-media.php'],
            $composer['scripts']['liquidstack:demo-blog-media:install'] ?? null
        );
        $installer = (string) file_get_contents($installerPath);
        foreach ([
            'PrivateMediaStorage::forProject',
            'createStagingDirectory()',
            'probeVerified(',
            'promote(',
        ] as $contract) {
            self::assertStringContainsString($contract, $installer);
        }
        self::assertStringNotContainsString('->initialize(', $installer);
        self::assertStringNotContainsString('PDO', $installer);
    }

    public function testEnvironmentProfilesSwitchOnlyRuntimeFacingValues(): void
    {
        $root = dirname(__DIR__, 2);
        $development = (string) file_get_contents(
            $root . '/.env.development'
        );
        $production = (string) file_get_contents(
            $root . '/.env.production'
        );
        $swapScript = (string) file_get_contents(
            $root . '/scripts/swap-env.mjs'
        );

        foreach ([$development, $production] as $profile) {
            self::assertStringContainsString(
                'LIQUIDSTACK_DB_HOST=127.0.0.1',
                $profile
            );
            self::assertStringNotContainsString(
                'LIQUIDSTACK_DB_PASSWORD=',
                $profile
            );
            self::assertDoesNotMatchRegularExpression(
                '/^BBDD_(?:SERVER|NAME|USER|PASS)=/m',
                $profile
            );
        }

        self::assertStringContainsString('}\\\\s*=`', $swapScript);
    }

    public function testLegacyMembershipSurfaceIsAbsentFromTheStarter(): void
    {
        $root = dirname(__DIR__, 2);
        $routes = require $root . '/App/config/routes/get.php';
        $postRoutes = require $root . '/App/config/routes/post.php';

        $legacyContent = [
            'login',
            'socio',
            'documentos',
            'comunicados',
            'remember-password',
            'reset-password',
        ];

        foreach (['es', 'eu'] as $language) {
            foreach ($routes[$language] as $path => $route) {
                if (!is_array($route)) {
                    continue;
                }

                self::assertNotContains(
                    $route['content'] ?? null,
                    $legacyContent,
                    "La ruta {$path} no debe recuperar la aplicación de socios."
                );
            }
        }

        foreach ([
            '/form-little',
            '/form-login',
            '/form-reset-password',
            '/form-remember-password',
        ] as $path) {
            self::assertArrayNotHasKey($path, $postRoutes);
        }

        // El descargador pertenece al showroom reutilizable, no al area privada.
        self::assertArrayHasKey('/es/descargar?file={file}', $routes['es']);
        self::assertArrayHasKey('/es/deskargatu?file={file}', $routes['es']);
        self::assertArrayHasKey('/eu/deskargatu?file={file}', $routes['eu']);
        self::assertArrayHasKey('/eu/descargar?file={file}', $routes['eu']);
        foreach ([
            $routes['es']['/es/descargar?file={file}'],
            $routes['es']['/es/deskargatu?file={file}'],
            $routes['eu']['/eu/deskargatu?file={file}'],
            $routes['eu']['/eu/descargar?file={file}'],
        ] as $downloadRoute) {
            self::assertFalse($downloadRoute['session']);
            self::assertFalse($downloadRoute['sitemap']);
        }
        self::assertSame(
            count($routes['es']),
            count($routes['eu']),
            'Las rutas multilingües deben conservar una correspondencia 1:1.'
        );
        self::assertFileExists($root . '/App/app/downloadFile.php');
        $downloadHandler = (string) file_get_contents(
            $root . '/App/app/downloadFile.php'
        );
        self::assertStringNotContainsString('_credencial', $downloadHandler);
        self::assertStringNotContainsString('id_rol', $downloadHandler);

        foreach ([
            'App/app/_conexionBBDD.php',
            'App/app/formLogin.php',
            'App/app/formRememberPassword.php',
            'App/app/formResetPassword.php',
            'App/app/formularioLittle.php',
            'App/app/logout.php',
            'App/app/verifyTokenForResetPassword.php',
            'App/config/languages/comunicados/es.json',
            'App/config/languages/comunicados/eu.json',
            'App/config/languages/documentos/es.json',
            'App/config/languages/documentos/eu.json',
            'App/config/languages/login/es.json',
            'App/config/languages/login/eu.json',
            'App/config/languages/remember-password/es.json',
            'App/config/languages/remember-password/eu.json',
            'App/config/languages/reset-password/es.json',
            'App/config/languages/reset-password/eu.json',
            'App/config/languages/socio/es.json',
            'App/config/languages/socio/eu.json',
            'App/models/_activeRecord.php',
            'App/models/_admins.php',
            'App/models/_credencial.php',
            'App/models/_usuarios.php',
            'App/repositorios/_usersRepository.php',
            'App/views/admin-lad.php',
            'App/views/comunicados.php',
            'App/views/documentos.php',
            'App/views/login.php',
            'App/views/remember-password.php',
            'App/views/reset-password.php',
            'App/views/socio.php',
            'liquid_stack_bbdd.sql',
            'public/assets/img/iconos/socios-icono.svg',
            'src/js/comunicados.js',
            'src/js/documentos.js',
            'src/js/login.js',
            'src/js/remember-password.js',
            'src/js/reset-password.js',
            'src/js/socio.js',
            'src/scss/comunicados.scss',
            'src/scss/documentos.scss',
            'src/scss/login.scss',
            'src/scss/remember-password.scss',
            'src/scss/reset-password.scss',
            'src/scss/socio.scss',
        ] as $legacyFile) {
            self::assertFileDoesNotExist($root . '/' . $legacyFile);
        }

        // Los recursos de formulario distribuidos por CORE son reutilizables
        // y no pertenecen al backend de socios que se ha retirado.
        self::assertFileExists(
            $root . '/App/controllers/moduleFormAuthLogin01.php'
        );
        self::assertFileExists(
            $root . '/src/js/resources/_formLogin.js'
        );
    }

    public function testPublicNavigationExposesOnlyTheStarterLinks(): void
    {
        $root = dirname(__DIR__, 2);
        $routes = require $root . '/App/config/routes/get.php';
        $navigation = (string) file_get_contents(
            $root . '/App/includes/_nav.php'
        );
        $footer = (string) file_get_contents(
            $root . '/App/includes/_footer.php'
        );
        $megamenu = (string) file_get_contents(
            $root . '/App/includes/_navMegamenu01.php'
        );

        $expected = [
            'es' => [
                'home' => '/',
                'services' => '/es/servicios',
                'blog' => '/es/blog',
                'contact' => '/es/contacto',
                'catalog_hrefs' => [
                    'services' => 'servicios',
                    'blog' => 'blog',
                    'contactLink' => 'contacto',
                ],
            ],
            'eu' => [
                'home' => '/eu',
                'services' => '/eu/serbitzuak',
                'blog' => '/eu/blog',
                'contact' => '/eu/kontaktua',
                'catalog_hrefs' => [
                    'services' => 'serbitzuak',
                    'blog' => 'blog',
                    'contactLink' => 'kontaktua',
                ],
            ],
        ];

        $catalogKeys = [];
        foreach ($expected as $locale => $paths) {
            $catalog = json_decode(
                (string) file_get_contents(
                    $root . "/App/config/languages/global/{$locale}.json"
                ),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
            $catalogKeys[$locale] = array_keys($catalog);

            foreach (array_diff_key($paths, ['catalog_hrefs' => true]) as $path) {
                self::assertArrayHasKey($path, $routes[$locale]);
            }

            foreach ($paths['catalog_hrefs'] as $key => $href) {
                self::assertSame(
                    $href,
                    $catalog["navMegamenu01_00_{$key}"]['href']
                );
            }
            foreach (['home', 'commerce', 'contentAnchor'] as $fixedLink) {
                self::assertArrayNotHasKey(
                    'href',
                    $catalog["navMegamenu01_00_{$fixedLink}"]
                );
            }
        }
        self::assertSame($catalogKeys['es'], $catalogKeys['eu']);

        $navigationFactoryPath = $root . '/App/config/public-navigation.php';
        self::assertFileExists($navigationFactoryPath);
        $navigationFactory = require $navigationFactoryPath;
        self::assertIsCallable($navigationFactory);

        $blogLink = [[
            'link' => 'navMegamenu01_00_blog',
            'text' => 'navMegamenu01_00_blogText',
        ]];
        self::assertSame($blogLink, $navigationFactory('es', [
            'public' => ['enabled' => false],
            'public_paths' => ['es' => '/es/comercio'],
        ]));
        self::assertSame(
            [...$blogLink, [
                'link' => 'navMegamenu01_00_commerce',
                'text' => 'navMegamenu01_00_commerceText',
                'href' => '/es/comercio-a-medida',
            ]],
            $navigationFactory('es', [
                'public' => ['enabled' => true],
                'public_paths' => ['es' => '/es/comercio-a-medida'],
            ]),
            'El menu debe respetar el path exacto configurado por el proyecto.'
        );
        self::assertSame($blogLink, $navigationFactory('es', [
            'public' => ['enabled' => true],
            'public_paths' => ['es' => 'https://example.com/commerce'],
        ]));

        foreach ([$navigation, $footer] as $publicInclude) {
            self::assertStringContainsString(
                "require __DIR__ . '/_navMegamenu01.php'",
                $publicInclude
            );
            self::assertStringNotContainsString(
                'public_link_keys',
                $publicInclude
            );
        }

        self::assertStringContainsString(
            "../config/public-navigation.php",
            $megamenu
        );
        self::assertStringContainsString(
            '$liquidstackPublicNavigation(',
            $megamenu
        );
        self::assertStringContainsString(
            '...$liquidstackPublicItems',
            $megamenu
        );
        self::assertStringContainsString(
            "'catalog_dynamic_complete' => true",
            $megamenu
        );
        self::assertSame(1, substr_count(
            $megamenu,
            "'link_key' => 'blog'"
        ));
        self::assertSame(1, substr_count(
            $megamenu,
            "'link_key' => 'commerce'"
        ));
        foreach (['01', '02', '03'] as $legalSuffix) {
            self::assertSame(2, substr_count(
                $megamenu,
                "'link_key' => 'col02link_{$legalSuffix}'"
            ));
        }
        self::assertSame(
            1,
            substr_count($megamenu, "'href' => '#smooth-content'")
        );
        self::assertStringContainsString(
            "'link_key' => 'contentAnchor'",
            $megamenu
        );
        self::assertStringContainsString(
            "'text_key' => 'contentAnchorText'",
            $megamenu
        );
    }

    public function testHomeCatalogsHaveMatchingNeutralLocalizedContracts(): void
    {
        $root = dirname(__DIR__, 2);
        $spanish = json_decode(
            (string) file_get_contents(
                $root . '/App/config/languages/home/es.json'
            ),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        $basque = json_decode(
            (string) file_get_contents(
                $root . '/App/config/languages/home/eu.json'
            ),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $spanishKeys = array_keys($spanish);
        $basqueKeys = array_keys($basque);
        sort($spanishKeys);
        sort($basqueKeys);
        self::assertSame($spanishKeys, $basqueKeys);
        self::assertSame(
            'index, follow, max-snippet:-1, max-video-preview:-1, '
                . 'max-image-preview:large',
            $basque['robots']['content']
        );
        self::assertNotSame('', trim($basque['description']['content']));

        $serialized = json_encode(
            $basque,
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
        );
        foreach ([
            'LAD Framework Templates',
            'Nuestro primer comunicado',
            'socios y socias',
            'vida del club',
        ] as $legacyCopy) {
            self::assertStringNotContainsString($legacyCopy, $serialized);
        }
    }

    public function testShowroomCatalogsContainOnlyNeutralStarterIdentity(): void
    {
        $root = dirname(__DIR__, 2);
        $copy = strtolower(
            (string) file_get_contents(
                $root . '/App/config/languages/templates/es.json'
            )
                . (string) file_get_contents(
                    $root . '/App/config/languages/templates/eu.json'
                )
                . (string) file_get_contents(
                    $root . '/App/config/languages/templates/en.json'
                )
                . (string) file_get_contents(
                    $root . '/App/controllers/hero03.php'
                )
        );

        foreach ([
            'liquid art developers',
            'lad framework templates',
            'bizkaia',
            'vida del club',
            'socios y socias',
            'socio',
            'bilbao',
            'barcelona',
            'dni vigente',
            'psicotécnico',
            'prácticas obligatorias',
            'maps.app.goo.gl',
            'ejemplo.com',
        ] as $legacyCopy) {
            self::assertStringNotContainsString($legacyCopy, $copy);
        }
    }

    public function testPublicViewsRenderOnlyOnePrimaryHeading(): void
    {
        $root = dirname(__DIR__, 2);
        foreach (['servicio.php', 'contacto.php'] as $view) {
            $contents = (string) file_get_contents(
                $root . '/App/views/' . $view
            );
            self::assertStringContainsString(
                "'header_level' => 2",
                $contents,
                "{$view} debe degradar el segundo módulo visual a H2."
            );
        }
    }

    public function testModulesUseTheSameDatabaseProfile(): void
    {
        $root = dirname(__DIR__, 2);
        $webAdmin = require $root . '/App/config/modules/webadmin.php';
        $blog = require $root . '/App/config/modules/blog.php';
        $commerce = require $root . '/App/config/modules/commerce.php';

        self::assertSame(
            $webAdmin['database']['connection'],
            $blog['database']['connection']
        );
        self::assertSame('liquidstack', $blog['database']['connection']);
        self::assertSame(
            $webAdmin['database']['connection'],
            $commerce['database']['connection']
        );
        self::assertNotSame(
            $webAdmin['database']['table_prefix'],
            $blog['database']['table_prefix']
        );
        self::assertNotSame(
            $webAdmin['database']['table_prefix'],
            $commerce['database']['table_prefix']
        );
        self::assertNotSame(
            $blog['database']['table_prefix'],
            $commerce['database']['table_prefix']
        );
    }

    public function testShowroomCategoriesAndLocalExtensionContractExist(): void
    {
        $root = dirname(__DIR__, 2);
        $routes = require $root . '/App/config/routes/get.php';
        $categories = [
            'heroes',
            'particles',
            'gsap-specials',
            'common',
            'cards-grids',
            'media',
            'forms-interactive',
            'modules-sections',
            'blog',
            'commerce',
        ];

        foreach (['es', 'eu'] as $language) {
            foreach (['templates', 'showroom'] as $parent) {
                $parentPath = "/{$language}/{$parent}";
                self::assertArrayHasKey($parentPath, $routes[$language]);
                foreach ($categories as $category) {
                    $child = "{$parentPath}/{$category}";
                    self::assertArrayNotHasKey(
                        $child,
                        $routes[$language],
                        'Las subrutas del showroom pertenecen al resolver de CORE.'
                    );
                    $resolved = \App\Core\Routing\ShowroomCategoryRoute::resolve(
                        $child,
                        $routes[$language],
                        $root
                    );
                    self::assertIsArray($resolved);
                    self::assertSame(
                        $category,
                        $resolved['showroom_category']
                    );
                    self::assertSame(
                        $parentPath,
                        $resolved['showroom_base_path']
                    );
                }
            }
        }

        $showroomShell = (string) file_get_contents(
            $root . '/App/views/_showroom.php'
        );
        $showroomEntry = (string) file_get_contents(
            $root . '/src/js/templates.js'
        );
        self::assertStringContainsString(
            "is_file(__DIR__ . '/showroom/_local.php')",
            $showroomShell
        );
        self::assertStringContainsString(
            "import.meta.glob('./showroom/local/*.js')",
            $showroomEntry
        );
        self::assertStringContainsString(
            "case 'commerce':",
            $showroomShell
        );
        self::assertStringContainsString(
            "'/showroom/_commerce.php'",
            $showroomShell
        );
        self::assertFileExists(
            $root . '/.liquidstack/core/managed-files.json'
        );
        self::assertFileExists(
            $root . '/.codex/skills/dev-stack/SKILL.md'
        );
    }

    public function testNewProjectsDoNotRenderTheLegacyOffice(): void
    {
        $root = dirname(__DIR__, 2);
        $navigation = (string) file_get_contents(
            $root . '/App/includes/_nav.php'
        );
        $footer = (string) file_get_contents(
            $root . '/App/includes/_footer.php'
        );
        $megamenu = (string) file_get_contents(
            $root . '/App/includes/_navMegamenu01.php'
        );

        self::assertStringContainsString(
            "require __DIR__ . '/_navMegamenu01.php'",
            $navigation
        );
        self::assertStringContainsString(
            "require __DIR__ . '/_navMegamenu01.php'",
            $footer
        );
        self::assertStringContainsString("'offices' => []", $megamenu);
        self::assertStringNotContainsString('maps.app.goo.gl', $megamenu);
        self::assertStringNotContainsString("'label' =>", $megamenu);
    }

    public function testBlogIndexIsACompleteProjectOwnedStarterShell(): void
    {
        $root = dirname(__DIR__, 2);
        $routes = require $root . '/App/config/routes/get.php';
        $config = require $root . '/App/config/modules/blog.php';

        foreach ([
            'es' => ['/es/blog', '/es/blog/page/{page}'],
            'eu' => ['/eu/blog', '/eu/blog/page/{page}'],
        ] as $locale => [$basePath, $pagePath]) {
            self::assertArrayHasKey($basePath, $routes[$locale]);
            self::assertArrayHasKey($pagePath, $routes[$locale]);
            self::assertSame('blog', $routes[$locale][$basePath]['resources']);
            self::assertSame('blog', $routes[$locale][$basePath]['content']);
            self::assertFalse($routes[$locale][$basePath]['session']);
            self::assertFalse($routes[$locale][$pagePath]['sitemap']);
            self::assertSame($basePath, $config['public_paths'][$locale]);
            self::assertSame(
                $pagePath,
                $config['public_index']['pagination_paths'][$locale]
            );
            self::assertFileExists(
                $root . "/App/config/languages/blog/{$locale}.json"
            );
        }

        $view = (string) file_get_contents($root . '/App/views/blog.php');
        self::assertLessThan(
            strpos($view, '<!DOCTYPE html>'),
            strpos($view, "_moduleBlogPublicIndex.php")
        );
        self::assertStringContainsString(
            "includes/_globalHead.php",
            str_replace('..', '', $view)
        );
        self::assertStringContainsString("includes/_nav.php", $view);
        self::assertStringContainsString("includes/_footer.php", $view);
        self::assertFileExists($root . '/src/js/blog.js');
        self::assertFileExists($root . '/src/scss/blog.scss');
    }
}
