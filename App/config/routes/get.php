<?php

return [
    /* ====================
       Rutas en CASTELLANO
       ==================== */
    'es' => [
        /* --- Páginas sistema --- */
        '/es/templates' => [
            'translation_key' => 'templates',
            'resources' => 'templates',
            'content'   => 'templates',
            'view'      => '../App/views/_templates.php'
        ],
        '/es/showroom' => [
            'translation_key' => 'showroom',
            'resources' => 'templates',
            'content'   => 'templates',
            'view'      => '../App/views/_showroom.php'
        ],
        '/es/descargar?file={file}' => [
            'translation_key' => 'download',
            'view' => '../App/app/downloadFile.php',
            'session' => false,
            'sitemap' => false
        ],
        // Páginas comerciales
        '/' => [
            'translation_key' => 'home',
            'resources' => 'home',
            'content' => 'home',
            'view' => '../App/views/home.php'
        ],
        '/es/blog' => [
            'translation_key' => 'blog',
            'resources' => 'blog',
            'content' => 'blog',
            'view' => '../App/views/blog.php',
            'session' => false
        ],
        '/es/blog/page/{page}' => [
            'translation_key' => 'blog_page',
            'resources' => 'blog',
            'content' => 'blog',
            'view' => '../App/views/blog.php',
            'session' => false,
            'sitemap' => false
        ],
        '/es/servicios' => [
            'translation_key' => 'services',
            'resources' => 'servicios',
            'content' => 'servicios',
            'view' => '../App/views/servicios.php'
        ],
        '/es/servicios/servicio' => [
            'translation_key' => 'service',
            'resources' => 'servicio',
            'content' => 'servicio',
            'view' => '../App/views/servicio.php'
        ],
        '/es/contacto' => [
            'translation_key' => 'contact',
            'resources' => 'contacto',
            'content' => 'contacto',
            'view' => '../App/views/contacto.php'
        ],
        // Par simétrico del alias EU para preservar el mapeo entre idiomas.
        '/es/deskargatu?file={file}' => [
            'translation_key' => 'download_alias',
            'view' => '../App/app/downloadFile.php',
            'session' => false,
            'sitemap' => false
        ]
    ],

    /* ====================
    Rutas en EUSKERA
    ==================== */
    'eu' => [
        /* --- Páginas sistema --- */
        '/eu/templates' => [
            'translation_key' => 'templates',
            'resources' => 'templates',
            'content'   => 'templates',
            'view'      => '../App/views/_templates.php'
        ],
        '/eu/showroom' => [
            'translation_key' => 'showroom',
            'resources' => 'templates',
            'content'   => 'templates',
            'view'      => '../App/views/_showroom.php'
        ],
        '/eu/deskargatu?file={file}' => [
            'translation_key' => 'download',
            'view' => '../App/app/downloadFile.php',
            'session' => false,
            'sitemap' => false
        ],
        // Páginas comerciales
        '/eu' => [
            'translation_key' => 'home',
            'resources' => 'home',
            'content' => 'home',
            'view' => '../App/views/home.php'
        ],
        '/eu/blog' => [
            'translation_key' => 'blog',
            'resources' => 'blog',
            'content' => 'blog',
            'view' => '../App/views/blog.php',
            'session' => false
        ],
        '/eu/blog/page/{page}' => [
            'translation_key' => 'blog_page',
            'resources' => 'blog',
            'content' => 'blog',
            'view' => '../App/views/blog.php',
            'session' => false,
            'sitemap' => false
        ],
        '/eu/serbitzuak' => [
            'translation_key' => 'services',
            'resources' => 'servicios',
            'content' => 'servicios',
            'view' => '../App/views/servicios.php'
        ],
        '/eu/serbitzuak/serbitzua' => [
            'translation_key' => 'service',
            'resources' => 'servicio',
            'content' => 'servicio',
            'view' => '../App/views/servicio.php'
        ],
        '/eu/kontaktua' => [
            'translation_key' => 'contact',
            'resources' => 'contacto',
            'content' => 'contacto',
            'view' => '../App/views/contacto.php'
        ],
        // Alias simétrico del endpoint canónico generado por sectTabs01.
        '/eu/descargar?file={file}' => [
            'translation_key' => 'download_alias',
            'view' => '../App/app/downloadFile.php',
            'session' => false,
            'sitemap' => false
        ]
    ],

];
