<?php

/**
 * Configuración compartida del megamenú para navegador y footer.
 *
 * Los enlaces de proyecto viven aquí para que el controlador, el template y
 * sus assets puedan seguir actualizándose desde CORE sin bloquearse por una
 * personalización local.
 */
$liquidstackPublicNavigation = require __DIR__
    . '/../config/public-navigation.php';
$liquidstackPublicLinks = is_callable($liquidstackPublicNavigation)
    ? $liquidstackPublicNavigation((string) ($GLOBALS['lang'] ?? ''))
    : [];
$liquidstackPublicItems = [];

foreach ($liquidstackPublicLinks as $liquidstackPublicLink) {
    if (
        !is_array($liquidstackPublicLink)
        || !is_string($liquidstackPublicLink['link'] ?? null)
        || !is_string($liquidstackPublicLink['text'] ?? null)
    ) {
        continue;
    }

    $liquidstackPublicItem = [
        'link_key' => $liquidstackPublicLink['link'],
        'text_key' => $liquidstackPublicLink['text'],
    ];
    if (
        is_string($liquidstackPublicLink['href'] ?? null)
        && trim($liquidstackPublicLink['href']) !== ''
    ) {
        $liquidstackPublicItem['href'] = $liquidstackPublicLink['href'];
        $liquidstackPublicItem['resolve'] = false;
    }

    $liquidstackPublicItems[] = $liquidstackPublicItem;
}

$liquidstackResolveLegalRoute = static function (array $contents): string {
    $routes = $GLOBALS['arrayRutasGet'] ?? null;
    if (!is_array($routes)) {
        $routesPath = __DIR__ . '/../config/routes/get.php';
        $routes = is_file($routesPath) ? require $routesPath : [];
    }

    $locale = (string) ($GLOBALS['lang'] ?? ($_ENV['LANG_DEFAULT'] ?? ''));
    $localizedRoutes = is_array($routes[$locale] ?? null)
        ? $routes[$locale]
        : [];
    foreach ($localizedRoutes as $route => $definition) {
        if (
            is_string($route)
            && is_array($definition)
            && in_array($definition['content'] ?? null, $contents, true)
        ) {
            return $route;
        }
    }

    return '';
};

$liquidstackLegalItems = [
    [
        'link_key' => 'col02link_01',
        'text_key' => 'col02span2_01',
        'href' => $liquidstackResolveLegalRoute([
            'politica-de-cookies',
            'gestion-cookies',
        ]),
        'resolve' => false,
    ],
    [
        'link_key' => 'col02link_02',
        'text_key' => 'col02span2_02',
        'href' => $liquidstackResolveLegalRoute([
            'politica-de-privacidad',
        ]),
        'resolve' => false,
    ],
    [
        'link_key' => 'col02link_03',
        'text_key' => 'col02span2_03',
        'href' => $liquidstackResolveLegalRoute([
            'aviso-legal',
        ]),
        'resolve' => false,
    ],
];

echo controller('navMegamenu01', 0, [
    'catalog_dynamic_complete' => true,
    'catalog_contract' => [
        'items' => [
            [
                'link_key' => 'blog',
                'text_key' => 'blogText',
            ],
            [
                'link_key' => 'commerce',
                'text_key' => 'commerceText',
                'href' => '__runtime__',
            ],
            [
                'link_key' => 'col02link_01',
                'text_key' => 'col02span2_01',
                'href' => '__runtime__',
            ],
            [
                'link_key' => 'col02link_02',
                'text_key' => 'col02span2_02',
                'href' => '__runtime__',
            ],
            [
                'link_key' => 'col02link_03',
                'text_key' => 'col02span2_03',
                'href' => '__runtime__',
            ],
        ],
    ],
    'col1' => [
        'intro_key' => 'content_of_this_website',
        'items' => [
            [
                'link_key' => 'home',
                'text_key' => 'homeText',
                'href' => homeUrl((string) ($GLOBALS['lang'] ?? '')),
                'resolve' => false,
            ],
            [
                'link_key' => 'services',
                'text_key' => 'servicesText',
                'children' => [
                    [
                        'link_key' => 'servicesItem0',
                        'text_key' => 'servicesItem0Text',
                    ],
                ],
            ],
            ...$liquidstackPublicItems,
            [
                'link_key' => 'contactLink',
                'text_key' => 'contactText',
            ],
            [
                'link_key' => 'contentAnchor',
                'text_key' => 'contentAnchorText',
                'href' => '#smooth-content',
                'resolve' => false,
            ],
        ],
    ],
    'col2' => [
        'intro_key' => 'link_of_interest',
        'items' => $liquidstackLegalItems,
        'cta_html' => '',
        'follow_key' => 'follow_us_social_media',
        'socials' => [
            [
                'link_key' => 'rrss_fb',
                'href_key' => 'rrss_fb_href',
                'image_key' => 'rrss_fb_img',
                'default_src' => 'assets/img/system/fb.svg',
            ],
            [
                'link_key' => 'rrss_in',
                'href_key' => 'rrss_in_href',
                'image_key' => 'rrss_in_img',
                'default_src' => 'assets/img/system/in.svg',
            ],
            [
                'link_key' => 'rrss_yt',
                'href_key' => 'rrss_yt_href',
                'image_key' => 'rrss_yt_img',
                'default_src' => 'assets/img/system/yt.svg',
            ],
            [
                'link_key' => 'rrss_ig',
                'href_key' => 'rrss_ig_href',
                'image_key' => 'rrss_ig_img',
                'default_src' => 'assets/img/system/ig.svg',
            ],
        ],
        'logo' => [
            'image_key' => 'logo_business',
        ],
    ],
    'col3' => [
        'intro_key' => 'contact',
        'email' => [
            'link_key' => 'correo_link',
            'address_key' => 'correo_link_href',
            'text_key' => 'correo_text',
            'image_key' => 'correo_img',
        ],
        'offices' => [],
    ],
]);

unset(
    $liquidstackLegalItems,
    $liquidstackPublicItem,
    $liquidstackPublicItems,
    $liquidstackPublicLink,
    $liquidstackPublicLinks,
    $liquidstackPublicNavigation,
    $liquidstackResolveLegalRoute
);
