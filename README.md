# LiquidStack BASE

## Primera lectura antes de desarrollar

Al crear un proyecto, sigue la instalación de esta guía. Composer distribuye
las skills de CORE en `.codex/skills`. Antes de modificar una vista, lee
[`AGENTS.md`](AGENTS.md), [`dev-stack`](.codex/skills/dev-stack/SKILL.md) y
las guías de los módulos instalados. Comprueba este paso también al actualizar.

Si ya dispones de acceso al hosting, configura desde el principio la misma
[DB y biblioteca Media de producción](#conexión-de-base-de-datos) para el
trabajo editorial desde tu equipo y desde el servidor. Reserva la instalación
demo para pruebas aisladas.

Arranca la aplicación con `npm run lad` y comprueba la página de referencia
y el showroom. Conserva los comportamientos de BASE, incluidos el scroll
suave, el cursor y las ondas de clic. Construye con los snippets, controladores,
templates, catálogos y entradas SCSS y JS del stack. Las mejoras reutilizables
se prueban primero en LAB. La guía de
[promoción](.codex/skills/liquidstack-resource-migration/SKILL.md) explica
cómo comprobar la compatibilidad con los demás consumidores.

Para decidir dónde hacer un cambio, identifica quién mantiene cada pieza.
CORE distribuye componentes, soporte de servidor reutilizable, ejemplos
neutros y guías. BASE configura el proyecto de partida. En cada web se
mantienen sus rutas, adaptadores, permisos, datos y modificadores. Si una
variante se comparte entre vistas, importa un parcial SCSS acotado al
recurso. Reserva la entrada global para variantes usadas en todo el sitio.

BASE es el starter neutro para crear proyectos LiquidStack. Contiene la
estructura que pertenece al proyecto consumidor y selecciona, por defecto, el
paquete físico `liquidstack/core` junto con WebAdmin, Blog y Commerce.

CORE aporta y actualiza la parte común; BASE aporta una aplicación dummy lista
para personalizar. AIWA, ARRO y los proyectos futuros deben poder nacer de este
repositorio sin copiar código privado de otro cliente.

## Qué contiene BASE

- La aplicación PHP/Vite, rutas y vistas públicas iniciales.
- Los shells personalizables del índice y del artículo de Blog.
- Los shells públicos de Commerce y sus recursos visuales gestionados.
- La configuración no secreta de WebAdmin, Blog y Commerce.
- Recursos, idiomas y showroom neutros para empezar un proyecto.
- `.env.example` con valores de desarrollo deliberadamente públicos.
- `example_liquidstack_dev.sql`, un snapshot demostrativo de la base modular.
- Pruebas de contrato propias del starter.

## Adopción de CORE 1.50

BASE 1.14.0 requiere CORE 1.50.0 o posterior de la serie 1. Composer instala
la guía de [CookieLad y Google Tag Manager](#cookielad-y-google-tag-manager).
Cada proyecto decide si activa estos servicios.

BASE incluye el correo corporativo de Liquid Art Developers, la selección
y la cesta de Commerce, la galería de fotos de `artSlider01`,
`moduleContactMessage01` y la demostración de `sectionParticles02`. Revisa
si antes tenías copias experimentales en el proyecto. Compara los cambios
antes de retirar sus inicializadores. Los sitios que ya usan un formulario
de contacto conservan el control de su ruta y del envío de correo.

Para consultar desde desarrollo las imágenes de una biblioteca de producción
y abrir su WebAdmin, consulta la [guía de acceso compartido de CORE](https://github.com/LiquidArtDevelopers/LIQUIDSTACK-CORE/blob/v1.50.0/docs/shared-production-http.md).
El acceso compartido viene preparado y desactivado. Mientras no haya hosting,
trabaja con base, archivos y panel locales. Para la primera publicación,
sigue la [guía de traslado inicial](.codex/skills/liquidstack-module-operations/references/production-db-media-promotion.md)
y configura [GitHub Actions](.codex/skills/liquidstack-github-actions/SKILL.md).
Una vez comprobado el destino, aplica la [guía de acceso compartido](.codex/skills/liquidstack-module-operations/references/shared-production.md).
En el `.env` privado de desarrollo configura el origen HTTPS oficial en
`DOMAIN_URL`, conserva `RAIZ` de localhost, usa `LIQUIDSTACK_DB_*` para la
conexión de lectura al servidor y activa `LIQUIDSTACK_SHARED_PRODUCTION=1`.
El arranque de Composer para desarrollo carga `scripts/shared-production.php`.
El panel y las páginas de cuentas se abren en el dominio oficial. El servidor
de desarrollo necesita cURL para las imágenes públicas de Blog y Commerce.

Se mantienen las dos nubes de términos editables, rutas de Accounts con barra final
configurable, entrega de imágenes de Commerce y diagnóstico de plantillas
de WebAdmin. El procesador de imágenes admite AVIF también cuando
ImageMagick indica HEIC y PHP confirma el formato y las dimensiones.
La instalación no crea usuarios ni envía invitaciones.
Para una instalación nueva, seguir el apartado de primera instalación de la
[guía de operaciones](.codex/skills/liquidstack-module-operations/SKILL.md).

En Apache se declaran los tipos AVIF, WebP, WebM, VTT y WOFF2. En un
proyecto existente comparar el bloque de tipos con el del alojamiento
antes de incorporarlo. Conservar las reglas propias de rutas, idiomas,
dominio y caché. Mantener las plantillas de ejecución en el paquete de
Composer y probar por GET el acceso y la recuperación de WebAdmin
en el artefacto que se va a publicar.

## Adopción de Core 1.41

Desde BASE 1.8.1 el mínimo es CORE 1.41.2. La página 404 resuelve sus estilos
y scripts desde el manifiesto activo de Vite cuando conviven varias
compilaciones. Al actualizar, pide una URL inexistente y comprueba el estado
404 y las peticiones de los recursos de esa versión.

Commerce permite publicar fichas con los textos descriptivos vacíos. En
ese caso la metadescripción toma el título del producto en el idioma de la
ficha. Comprueba los enlaces desde el catálogo y las variantes de idioma.
Al editar, añade una descripción específica para cada producto cuando
dispongas de ella.

### Cuando coinciden varios laboratorios

1. Revisa las versiones instaladas y los cambios de cada consumidor.
   Integra las aportaciones sobre la rama publicada y comprueba que no
   haya avanzado justo antes de publicar. Sigue «Laboratorios en paralelo»
   de la guía de promoción. Las guías gestionadas llegan desde CORE mediante
   Composer y las instrucciones propias del proyecto se mantienen aparte.
2. Ensaya la sincronización en una copia. Si aparece `preserve_group`,
   compara cada diferencia con la versión anterior y la de destino.
   Conserva las muestras locales que tengan contenido propio. Por ejemplo,
   comprueba si el proyecto ya registra `navInline01`, `moduleGlassCards01`
   o `moduleReleaseNotice01` antes de adoptar sus demos compartidas.
3. Prueba los dos accesos al showroom y el cambio de idioma. Comprueba
   montaje, desmontaje y una sola instancia por ejemplo. Edita textos,
   enlaces, atributos y medios disponibles, guarda y recarga para comprobar
   la persistencia. Repite con móvil, tableta y teclado. La segunda
   sincronización debe conservar el resultado.
4. Publica CORE y verifica que Composer resuelve el commit etiquetado antes
   de actualizar BASE. Comprueba un proyecto nuevo y cada actualización.
   Registra por proyecto el lock, recursos protegidos y pruebas. Antes de
   desplegar, revisa los mapas tras el último paso de compilación y, si
   hay invitaciones, comprueba el proceso de envío de WebAdmin siguiendo
   la [guía de despliegue](.codex/skills/liquidstack-deployment/SKILL.md).

### Índices de sitemaps, Calendar e idiomas

En instalaciones nuevas, `App/config/sitemaps.php` utiliza `mode => auto`.
El build publica las páginas en `/sitemap.xml` y anuncia únicamente
`/sitemap_index.xml` en robots. Con módulos públicos el índice se resuelve
en PHP y omite las fuentes sin publicaciones. En una web de solo páginas se
genera en disco. Registrar catálogos en `providers` y antiguos XML en
`aliases`. Retirar controladores duplicados y verificar el receptor remoto.
En previos usar `publish => false` y mantener las páginas con noindex.
Consultar la [guía de CORE](https://github.com/LiquidArtDevelopers/LIQUIDSTACK-CORE/blob/v1.50.0/docs/sitemaps-1.50.md).

Para publicar el mapa de una agenda ya activa, añadir
`'sitemap_path' => '/calendar-sitemap.xml'` junto a `'public_enabled' => true`
en `App/config/modules/calendar.php`. Calendar pertenece a WebAdmin y admite
este uso sin Blog ni Commerce. El mapa excluye borradores y combinaciones
sin traducción. No publicar un archivo físico con el mismo nombre.

Si todavía no existe ese fichero, este ejemplo activa la agenda pública con
las vistas distribuidas por WebAdmin. Ajustar los idiomas a los del proyecto
y comprobar antes que las rutas estén libres. Mantener el fichero ausente
para una agenda de uso exclusivamente administrativo.

```php
<?php
declare(strict_types=1);

return [
    'public_enabled' => true,
    'sitemap_path' => '/calendar-sitemap.xml',
    'timezone' => 'Europe/Madrid',
    'public_paths' => [
        'es' => [
            'index' => '/es/agenda/',
            'event' => '/es/evento/{slug}/',
            'category' => '/es/agenda/categoria/{slug}/',
        ],
        'eu' => [
            'index' => '/eu/agenda/',
            'event' => '/eu/ekitaldia/{slug}/',
            'category' => '/eu/agenda/kategoria/{slug}/',
        ],
    ],
];
```

Con eventos públicos, comprobar que el índice incluye
`/calendar-sitemap.xml` una sola vez. Las fichas publicadas y las categorías
con actividad se actualizan desde Admin. Para cambiar el prefijo del idioma
principal y la barra de las páginas, seguir los pasos que figuran a continuación.

Antes de importar una web, cotejar la tabla de WordPress con las claves de
`App/config/routes/get.php` y los enlaces de navegación. La configuración
predeterminada conserva la portada principal en `/` e interiores en `/es/equipo`.
Para mantener las rutas de una web con castellano en raíz y euskera en `/eu/`,
declarar las claves `/`, `/equipo/` y `/eu/taldea/` y ajustar el perfil.

```dotenv
LANG_DEFAULT=es
MULTILANG=1
ES_SIMPLIFICADO=1
LANG_DEFAULT_PREFIX=0
URL_TRAILING_SLASH=1
```

`ES_SIMPLIFICADO` se refiere a la portada. `LANG_DEFAULT_PREFIX` controla también
los interiores. No deducir traducciones del orden de las rutas, usar la misma
`translation_key` en las variantes reales. Compilar con la raíz HTTPS definitiva y
comprobar los XML, robots, canónicas y cambios de idioma antes de activar DNS.

## Adopción de Core 1.39

Commerce incorpora `sectionCommerceStock01` para mostrar hasta tres productos
en una página sin montar un catálogo con filtros. El ejemplo de
`/es/showroom/commerce` usa datos de demostración y no modifica la cesta.
En las vistas públicas, pasar los modelos de Commerce y los identificadores
de la selección del visitante. El soporte de cada proyecto obtiene esos
datos fuera del controlador visual. No se requieren cambios en las vistas
existentes, la configuración de correo ni la base de datos.

Al actualizar un consumidor con extensiones de LAB, comparar las piezas
locales con el plan de Composer antes de retirarlas. Si CORE cubre la misma
función, conservar los adaptadores propios y comprobar que el showroom y
los inicializadores solo se registran una vez.

## Cambios anteriores de Core 1.38

WebAdmin permite gestionar importes desde **Herramientas → Tarifas**. El apartado
aparece al configurar los grupos de cada proyecto en `App/config/webadmin-rates.php`.
La [guía de tarifas](vendor/liquidstack/core/src/Core/WebAdmin/Rates/README.md)
explica cómo vincular catálogos y formularios, revisar las sumas y restaurar el
importe de origen. Conserva `storage/webadmin/rates/` fuera de la raíz pública
y de las limpiezas de cada despliegue. Inclúyelo en las copias de seguridad.

Al actualizar un proyecto anterior, compara su lector `App/app/languages.php`
con el de BASE 1.6.0. Es un archivo del proyecto. La lectura por POST requiere
un catálogo válido y un idioma habilitado y aplica las mismas tarifas que la
primera carga del servidor. Prueba los cambios de idioma en ambos sentidos y
una recarga en la segunda URL después de publicar un precio.

WebAdmin incluye Calendar y Forms. El showroom presenta los recursos visuales, los cinco componentes de Calendar y un ejemplo condicional en `/es/showroom/forms-interactive` y `/eu/showroom/forms-interactive`. La demostración registra `conditional_example` y valida las reglas sin enviar mensajes. Usa datos ficticios. El formulario requiere que las migraciones de WebAdmin estén al día si el módulo está activo. Mantén las rutas POST de envío y edición en `App/config/routes/post.php`.

El snapshot incluido permite probar también una actualización. Tras importarlo revisa el plan y aplica las migraciones 0006, 0007 y 0008. La última modifica restricciones y exige confirmar antes una copia restaurable. Consulta el procedimiento de migraciones de este manual.

Accounts queda disponible mediante `composer require liquidstack/accounts`. Genera una clave independiente para `LIQUIDSTACK_ACCOUNTS_SECURITY_KEY` y configura páginas, roles y proveedor en el proyecto. El acceso privado tiene sesión independiente de WebAdmin.

Las rutas ES y EU comparten `translation_key`. La cabecera comunica sus equivalencias al navegador y cada vista puede activar el cambio reactivo con `$languageReactive`. El valor de `$languageDocumentCache` se deja desactivado por defecto. La barra final y el prefijo del idioma principal son configurables en el entorno. Comprueba los enlaces y los canónicos tras cualquier cambio de política.

La base de datos, usuarios, correo, dominios, branding, navegación, copy y
credenciales reales siempre pertenecen al proyecto consumidor. CORE no los
inventa ni los toma de AIWA o ARRO.

## Requisitos

- PHP 8.1 o posterior.
- Composer 2.
- Node `^20.19.0` o `>=22.12.0`.
- MySQL/MariaDB para el snapshot de ejemplo y para los módulos en este starter.

Los requisitos se separan por superficie:

- el runtime base debe satisfacer `composer check-platform-reqs --no-dev`;
- BASE exige `ext-dom` porque activa Blog y `ext-pdo_mysql` porque configura
  WebAdmin/Blog/Commerce sobre MySQL/MariaDB; Composer los comprueba al instalar;
- WebAdmin necesita además el preflight PHP descrito abajo;
- Media añade sus propios codecs, `fileinfo`, Imagick/AVIF y límites de subida;
- las pruebas de desarrollo requieren las extensiones de PHPUnit indicadas por
  `composer check-platform-reqs`, entre ellas DOM, JSON, libxml, tokenizer y
  XMLWriter;
- `composer test:create-project` y el gate de release necesitan `ext-zip` para
  inspeccionar el paquete real. Estos requisitos de tooling no deben
  confundirse con los del panel base en producción.

### Preflight de PHP en Windows

XAMPP puede estar ejecutando MariaDB aunque Composer o `npm run lad` estén
resolviendo otro PHP desde `PATH`. Antes de instalar o diagnosticar, comprueba
el binario y su configuración efectivos:

```powershell
where.exe php
where.exe composer
php --ini
php -r 'echo PHP_BINARY, PHP_EOL;'
php -r 'echo implode('','', PDO::getAvailableDrivers()), PHP_EOL;'
php -r 'echo ini_get(''zend.exception_ignore_args'') ? ''On'' : ''Off'', PHP_EOL;'
php -r 'echo in_array(''argon2id'', password_algos(), true) ? ''Argon2id disponible'' : ''Argon2id ausente'', PHP_EOL;'
composer --version
node --version
npm --version
```

WebAdmin sobre MySQL/MariaDB necesita, como mínimo:

- `pdo_mysql`;
- soporte de Argon2id;
- `zend.exception_ignore_args=On`.

En [Dinahosting](https://dinahosting.com/ayuda/como-modificar-parametros-php/)
incluye el archivo oculto `public/.php.ini` junto a `index.php` en la raíz
web efectiva, habitualmente `www`. WebAdmin lo crea si falta y respeta el
contenido de las instalaciones existentes. Comprueba en el PHP que sirve
la web que `zend.exception_ignore_args` está activo. La comprobación de la
consola solo cubre la CLI. Si el proveedor ignora el archivo, solicita el
ajuste a soporte. No guardes secretos en él. Incluye también `.htaccess`
para impedir que Apache entregue el archivo por HTTP.

Los requisitos de Media son adicionales: `fileinfo`, Imagick con AVIF y límites
de subida adecuados. Que falte uno de ellos no significa que haya que ejecutar
migraciones. Si `php` no es el binario correcto, se puede indicar al supervisor
sin imponer una ruta universal:

```powershell
$env:LIQUIDSTACK_DEV_PHP_BINARY = 'C:\ruta\al\php.exe'
npm run lad
```

`C:\xampp\php\php.exe` es solo un ejemplo frecuente. Tras cambiar de binario o
`php.ini`, reinicia `npm run lad` y repite `composer liquidstack:doctor`.

## Crear un proyecto

La vía estable, con una etiqueta publicada y el paquete disponible en
Packagist, es:

```powershell
composer create-project liquidstack/base mi-proyecto --prefer-dist --remove-vcs
```

Si Packagist no está disponible o se necesita validar una etiqueta directamente
desde GitHub, se puede declarar el repositorio VCS de forma explícita sin
añadirlo al proyecto resultante:

```powershell
composer create-project liquidstack/base mi-proyecto `
    --repository='{"type":"vcs","url":"https://github.com/LiquidArtDevelopers/LIQUIDSTACK-BASE.git"}' `
    --prefer-dist --remove-vcs
```

Al no indicar una versión, ambas órdenes eligen la etiqueta estable más
reciente. No añadas `^1.0` al comando en Windows: al atravesar `composer.bat`
puede llegar como `1.0` y fijar por error la release antigua `v1.0.0`.
`dev-main` queda reservado para probar cambios de BASE antes de una release y
no es una versión estable para proyectos de cliente.

El paquete distribuido no incluye el `composer.lock` interno de BASE.
`create-project` resuelve la versión más reciente de CORE compatible con la
restricción declarada, activa los selectores lógicos de WebAdmin, Blog y Commerce y genera
un `composer.lock` propio para el nuevo proyecto. El inicializador de BASE
desvincula además la identidad de la plantilla a partir del nombre de la carpeta.
No crea `.env`, no instala paquetes npm, no conecta con la DB, no migra, no crea
cuentas y no ejecuta onboarding. Después sigue este orden:

1. Entra en el directorio y revisa la identidad generada en `composer.json` y
   `package.json`. Inicializa el Git del cliente, añade su remoto y completa
   dominio, `homepage` y `support` cuando existan; el inicializador no los
   inventa.
2. Conserva versionados el `composer.lock` recién generado y
   `package-lock.json`; forman parte del punto de partida reproducible. Antes
   de configurar servicios, valida la instalación con
   `composer validate --strict --no-check-publish --no-check-all` y
   `composer check-platform-reqs --no-dev`.
3. Crea el entorno privado de forma explícita:

   ```powershell
   Copy-Item -LiteralPath '.env.example' -Destination '.env'
   ```

4. Sustituye todos los valores demo, incluida la clave de seguridad. Elige una
   única conexión `LIQUIDSTACK_DB_*` para WebAdmin/Blog/Commerce y configura
   SMTP antes del onboarding. Si vas a importar el snapshot, conserva sus dos emails
   bootstrap hasta reconciliar las cuentas por primera vez.
5. Instala las dependencias frontend, incluido el paquete público de GSAP:

   ```powershell
   npm ci
   ```

   GSAP no necesita token ni registro privado. `.npmrc` permanece ignorado como
   protección genérica por si un proyecto usa otro registro del operador.
   `auth.json` también está ignorado y excluido del paquete: si Composer exige
   autenticación para otra dependencia, usa `COMPOSER_AUTH` o el almacén global
   del operador. Nunca copies `.npmrc` o `auth.json` al repositorio ni al
   archive del cliente.
6. Para una instalación nueva con contenido real, usa la opción B en el
   hosting. Solo si todavía no tienes acceso, usa temporalmente una DB y
   Media locales. La opción A instala una demostración aislada.
7. Ejecuta en orden `doctor`, plan y dry-run. Si hay migraciones pendientes,
   detente, crea un backup y aplica solo el plan revisado; repite el dry-run
   hasta obtener cero pendientes.
8. Sigue el cierre común documentado abajo. Inicializa Media y ejecuta el
   onboarding en el servidor con su origen HTTPS. Usa el origen de LAD solo
   para instalaciones locales temporales o pruebas. Abre las dos invitaciones
   y comprueba `/admin`, Blog, Commerce y web pública.
9. Ejecuta `composer test` con datos aislados y `npm run build`. Recupera el
   perfil de desarrollo, revisa `git status` y `git diff` y crea el primer
   commit del proyecto personalizado.

El primer repositorio del cliente se prepara, sustituyendo la URL de ejemplo,
con:

```powershell
git init
git branch -M main
git remote add origin https://github.com/organizacion/mi-proyecto.git
```

Antes del primer `git add`, confirma que los secretos y outputs siguen
ignorados. `git check-ignore` debe devolver las tres rutas:

```powershell
git check-ignore .env .npmrc public/.vite/manifest.json
git status --short --ignored
```

Tras completar el smoke y revisar el lote:

```powershell
git add -A
git diff --cached --check
git status --short
git commit -m "chore: initialize client project"
git push -u origin main
```

### Desvincular la identidad de la plantilla

El hook one-shot de `create-project` usa el nombre de la carpeta para:

- sustituir `liquidstack/base` por
  `liquid-art-developers/<slug-del-proyecto>`;
- crear una descripción neutra de proyecto de cliente y conservar la licencia
  `proprietary`;
- retirar `homepage` y `support` de BASE, porque todavía no conoce el dominio ni
  el repositorio del cliente;
- cambiar `name` en `package.json` y en las dos entradas raíz de
  `package-lock.json`, sin volver a resolver dependencias;
- retirar los scripts, herramientas y pruebas que sirven exclusivamente para
  publicar nuevas releases de BASE.

El inicializador falla cerrado si el directorio no produce un slug de paquete
válido y nunca crea `.env`, remoto Git, dominio, DB ni cuentas. Revisa después
el nombre humano y la descripción, añade `homepage` y `support` cuando conozcas
las URLs reales y configura el nuevo remoto Git. Después del primer smoke,
adapta README/CHANGELOG a la documentación del cliente, conservando en ella el
runbook operativo que siga necesitando el proyecto. No dejes enlaces de soporte
hacia BASE.

El nombre `liquidstack/base` identifica únicamente el artefacto de origen; no
es una dependencia de runtime ni debe conservarse como identidad del proyecto.

La vía normal no necesita flags adicionales. Si una creación excepcional se
hizo con `--no-install --no-scripts`, la identidad sigue siendo la de BASE
porque el hook no pudo ejecutarse. La recuperación segura y explícita es:

```powershell
composer install --no-scripts
composer project:init
composer validate --strict --no-check-publish --no-check-all
```

`project:init` se elimina a sí mismo al terminar. No ejecutes `create-project`
solo con `--no-install`: el callback PHP necesita primero el autoload generado
por Composer.

Si se obtiene BASE mediante un clon manual para mantener la propia plantilla,
se usa `composer install` con su lock versionado. Para iniciar un cliente con
las versiones más recientes debe usarse `create-project`; así el lock interno
de BASE no se hereda accidentalmente.

## Ownership y ciclo de vida

BASE es una plantilla de nacimiento, no una dependencia de ejecución. Tras
crear el proyecto:

- el nuevo repositorio no depende de BASE ni recibe posteriores etiquetas de
  BASE;
- vistas, rutas, `.env`, configuración de módulos, identidad, navegación,
  footer, copy, idiomas, datos y branding pasan a ser propiedad del proyecto;
- CORE sigue siendo la dependencia actualizable y distribuye únicamente su
  contrato gestionado mediante `composer update liquidstack/core`;
- los lockfiles se actualizan conscientemente en el proyecto consumidor y se
  revisan como cualquier otro cambio versionado;
- no se debe mezclar, copiar o fusionar una BASE nueva sobre un proyecto ya
  personalizado para intentar actualizarlo.

Así, una nueva etiqueta de BASE mejora los proyectos que nazcan después, pero
no sustituye archivos project-owned de AIWA, ARRO ni de otros consumidores.

## Valores demo: cambiar antes de desplegar

`.env.example` incluye estos defaults públicos para que BASE sea reproducible
en local:

El orden de sus grupos y el comentario breve `Función` + `Ejemplo` situado
justo encima de cada variable forman la plantilla canónica. `create-project`
los entrega sin pasos adicionales a todo proyecto nuevo. Un consumidor antiguo
puede conservar al final bloques project-owned o legacy, pero no debe alterar
el orden ni la explicación de las variables comunes.

| Variable | Valor demo |
| --- | --- |
| `LIQUIDSTACK_DB_NAME` | `example_liquidstack_dev` |
| `LIQUIDSTACK_DB_USER` | `example_user` |
| `LIQUIDSTACK_DB_PASSWORD` | `example_pass` |
| `LIQUIDSTACK_WEBADMIN_SECURITY_KEY` | clave pública marcada `EXAMPLE_ONLY...` |
| superadmin de sistema | `aranaz@webda.eus` |
| admin del sitio | `aranaz@gmail.com` |

La contraseña de DB y la clave WebAdmin no son secretos válidos de producción.
Cada proyecto debe rotarlas en su `.env`, que está ignorado por Git. Para crear
una clave base64url aleatoria de 43 caracteres con el PHP efectivo:

```powershell
php -r '$b=random_bytes(32); echo rtrim(strtr(base64_encode($b), ''+/'', ''-_''), ''=''), PHP_EOL;'
```

También deben cambiarse `RAIZ`, `DOMAIN`, `DOMAIN_URL`, todos los `MAIL_*`, los
datos legales `VITE_BUSINESS_*`, CookieLad y cualquier ruta privada antes de un
despliegue real. `https://example.com` es un origen reservado, no un dominio de
producción.

### Referencia rápida del entorno

El bloque SMTP canónico lo comparten los formularios y WebAdmin:

| Variable | Función | ¿Puede quedar vacía? |
| --- | --- | --- |
| `MAIL_HOST` | Servidor SMTP | No, si se enviará correo |
| `MAIL_PORT` | Puerto SMTP, normalmente 465 o 587 | No |
| `MAIL_ENCRYPTION` | `smtps` o `starttls` | No |
| `MAIL_USERNAME` | Cuenta autenticada y dirección From | No |
| `MAIL_PASSWORD` | Credencial SMTP | No |
| `MAIL_FROM_NAME` | Nombre visible del remitente | No |
| `MAIL_ADMIN` | Destinatario principal de formularios públicos | No, si hay formularios |
| `MAIL_LAD` | Copia oculta técnica opcional de formularios | Sí |
| `MAIL_LAD_BIS` | Segunda copia oculta técnica opcional | Sí |
| `MAIL_WEB` | Compatibilidad con código project-owned antiguo | Sí; BASE no la usa |

WebAdmin nunca usa `MAIL_ADMIN`, `MAIL_LAD`, `MAIL_LAD_BIS` o `MAIL_WEB` como
destinatarios de invitaciones o recuperaciones. Envía únicamente a la identidad
validada por cada flujo. BASE declara
`LIQUIDSTACK_WEBADMIN_MAIL_TRANSPORT=smtp`; el runtime mantiene el valor vacío
como compatibilidad y ambos usan el bloque anterior. `local_capture_smtp` se reserva a un
capturador loopback de desarrollo; solo en ese modo se completan
`LIQUIDSTACK_WEBADMIN_SMTP_HOST`, `..._PORT` y los dos `..._MAIL_FROM_*`.

### Identidad de los correos automáticos

CORE distribuye el diseño corporativo en `App\Core\Mail\TransactionalEmail`.
Las invitaciones y la recuperación de acceso al panel, los avisos de Commerce
y los formularios canónicos usan el membrete de Liquid Art Developers.
El nombre del proyecto se toma de
`MAIL_FROM_NAME`. El isotipo viaja en el mensaje y el texto alternativo
permite utilizar el enlace sin cargar imágenes.

Para correos propios, usa `TransactionalEmail::fromText()` o
`TransactionalEmail::render()` y el transporte del stack. En Accounts,
delega el alta y la recuperación en `App\Core\Mail\AccountEmail::create()`
con la URL generada por el proyecto. El diseño no necesita nuevas variables
de entorno. Consulta `vendor/liquidstack/core/docs/transactional-email.md`.

Al actualizar un proyecto, revisa el resultado de la sincronización de
`runtime:mail`. Si alguno de los dos PHP o de los dos HTML de contacto
está personalizado, se conserva todo el conjunto. Antes de probar el envío,
ejecuta `php vendor/bin/phpunit tests/Structure/TransactionalEmailTest.php`
para comprobar el membrete, el enlace único y el MIME sin conexión SMTP.

### Captura local de correo

Ejemplo local, suponiendo que ya existe un capturador externo escuchando solo
en loopback y sin relay:

```dotenv
DEV_MODE=1
RAIZ=http://localhost:1309
LIQUIDSTACK_WEBADMIN_MAIL_TRANSPORT=local_capture_smtp
LIQUIDSTACK_WEBADMIN_SMTP_HOST=127.0.0.1
LIQUIDSTACK_WEBADMIN_SMTP_PORT=1025
LIQUIDSTACK_WEBADMIN_MAIL_FROM_ADDRESS=no-reply@localhost.test
LIQUIDSTACK_WEBADMIN_MAIL_FROM_NAME="WebAdmin local"
```

CORE no instala ni arranca ese capturador. Si no hay un proceso escuchando en
el puerto indicado, las invitaciones y recuperaciones no se entregarán.

`LIQUIDSTACK_WEBADMIN_SECURITY_KEY` es un secreto permanente del proyecto, no
una contraseña de usuario. Debe ser única, aleatoria y estable. El sentinel
`EXAMPLE_ONLY...` tiene un formato aceptable, pero es deliberadamente público e
inseguro; hay que sustituirlo antes de cualquier uso real. Las
variables `LIQUIDSTACK_WEBADMIN_SYSTEM_SUPERADMIN_EMAIL` y
`LIQUIDSTACK_WEBADMIN_SITE_ADMIN_EMAIL` son dos identidades distintas usadas
una sola vez por el onboarding inicial. Reciben invitaciones para crear sus
contraseñas; escribirlas en `.env` no activa las cuentas ni convierte esos
correos en destinatarios automáticos de recuperación.

`COOKIE_LAD_KEY` identifica la configuración remota de consentimiento del
proyecto; si está vacía, el loader no se monta. `COOKIE_LAD_COLOR` personaliza
su color hexadecimal. El widget sigue siendo la fuente de verdad de las
preferencias y el proyecto no debe cargar analítica, marketing o embeds antes
del consentimiento correspondiente.

En el servidor configura `LIQUIDSTACK_WEBADMIN_MEDIA_STORAGE_ROOT` con un
directorio absoluto, privado y persistente fuera de la raíz pública y del
árbol reemplazado por el despliegue. En loopback, dejarla vacía activa un
almacenamiento local, válido solo para instalaciones temporales sin hosting
o para pruebas aisladas. `LIQUIDSTACK_BLOG_SITEMAP_CACHE_ROOT` solo es
obligatoria si se activa expresamente `sitemap_cache.enabled=true`; con la
caché desactivada puede quedar vacía. Git ignore evita versionar esos datos,
pero no impide que un despliegue borre una ruta mal situada: DB y storage deben
respaldarse, trasladarse y restaurarse como una unidad.

Commerce reutiliza esa misma biblioteca Media. No tiene un segundo storage.
`LIQUIDSTACK_COMMERCE_INQUIRY_RECIPIENT` es el buzón que recibe cada solicitud
de información; debe configurarse antes de activar la superficie pública.
`LIQUIDSTACK_COMMERCE_PRIVACY_VERSION` identifica el texto legal aceptado y se
guarda junto a la solicitud. Cambiar el aviso legal exige avanzar ese valor.
`LIQUIDSTACK_COMMERCE_DEVELOPMENT_FIXTURES=1` habilita datos ficticios solo con
`DEV_MODE=1`; debe permanecer en `0` para cualquier uso real.

## Elegir módulos

CORE es el único paquete físico publicado. WebAdmin, Blog y Commerce son
selectores lógicos de esa misma versión:

| Selección directa | Resultado |
| --- | --- |
| `liquidstack/core` | CORE sin módulos internos |
| `liquidstack/webadmin` | CORE + WebAdmin |
| `liquidstack/blog` | CORE + WebAdmin + Blog |
| `liquidstack/commerce` | CORE + WebAdmin + Commerce |

Comandos de selección:

```powershell
composer require liquidstack/core
composer require liquidstack/webadmin
composer require liquidstack/blog
composer require liquidstack/commerce
```

El `composer.json` de BASE ya selecciona Blog y Commerce; ambos reutilizan el
mismo WebAdmin. Composer distribuye código, configuración inicial y recursos,
pero nunca aplica migraciones, inicializa Media, crea usuarios ni habilita la
tienda pública automáticamente.

`README.LIQUIDSTACK.md`, gestionado y actualizado por CORE, es el manual
operativo canónico del proyecto resultante. Separa los recorridos DB local a
producción, desarrollo contra una DB productiva vacía y activación posterior
de Blog o Commerce. Las secciones siguientes documentan además las
particularidades de BASE, su snapshot y su primer arranque.

## Conexión de base de datos

En cuanto el hosting esté disponible, utiliza la misma DB de producción y
una única biblioteca Media de producción para todo el trabajo editorial.
Abre `/admin` desde el proyecto local y comprueba el dominio de destino.
Crea los artículos, eventos y productos en el panel HTTPS del servidor.
Sube allí también las imágenes y archivos. Los borradores siguen siendo privados y la publicación
desde WebAdmin no espera al siguiente push.

| Escenario | DB | Media |
| --- | --- | --- |
| Desarrollo con hosting | Usa una conexión segura a la DB de producción. | Consulta las variantes públicas y sube los archivos en el panel del servidor. |
| Producción | Usa el endpoint de esa misma DB visible desde el hosting. | Conserva la biblioteca privada y persistente fuera de cada release. |
| Sin acceso inicial al hosting | Crea una DB temporal y migra los datos una sola vez cuando tengas acceso. | Migra la biblioteca local junto con la DB tras verificar las copias. |
| Pruebas y demos | Usa una DB de pruebas aislada. | Usa un almacenamiento de pruebas independiente. |

Conectar a la DB remota solo da acceso a las referencias de los archivos.
Verifica que los enlaces de gestión abren el panel remoto. Las subidas se
procesan en el servidor y las variantes públicas se consultan desde el hosting. Si se pierde
el acceso, detén la operación y muestra el error. Nunca actives una copia
local de forma automática.

BASE configura WebAdmin, Blog y Commerce con el perfil `liquidstack` en sus
ficheros `App/config/modules/*.php`. Los tres módulos comparten una sola
conexión y leen exclusivamente:

```dotenv
LIQUIDSTACK_DB_HOST=127.0.0.1
LIQUIDSTACK_DB_PORT=3306
LIQUIDSTACK_DB_NAME=example_liquidstack_dev
LIQUIDSTACK_DB_USER=example_user
LIQUIDSTACK_DB_PASSWORD=example_pass
LIQUIDSTACK_DB_CHARSET=utf8mb4
```

`liquidstack` significa «DB de los módulos», no «DB de producción». El valor de
`LIQUIDSTACK_DB_HOST` determina el destino visible desde el proceso actual:

- `127.0.0.1` o `localhost` cuando la DB está en la misma máquina;
- el extremo local de un túnel SSH/VPN cuando la DB está en otra red;
- un hostname interno del proveedor cuando el stack ya se ejecuta en
  producción.

Cada entorno mantiene su `.env` privado con las credenciales y permisos que
necesita. En tu equipo conserva `DEV_MODE=1`, el origen local y HMR. Los
perfiles `.env.development` y `.env.production` pueden sustituir el host y
el puerto al ejecutar `npm run lad` o `npm run build`. Mantén los secretos
fuera de esos perfiles versionados. Revisa el mensaje de `swap-env` y confirma
la identidad del servidor y la DB antes de escribir.

Por ejemplo, si el desarrollo accede mediante una red privada y el hosting ve
su propia DB en loopback, los perfiles pueden usar estos endpoints.

```dotenv
# .env.development: endpoint accesible por VPN o red privada desde el equipo.
LIQUIDSTACK_DB_HOST=db-proyecto.red-privada.test
LIQUIDSTACK_DB_PORT=3307

# .env.production: PHP y MariaDB viven en el mismo hosting.
LIQUIDSTACK_DB_HOST=127.0.0.1
LIQUIDSTACK_DB_PORT=3306
```

Una DB de producción vacía sigue la opción B. Si ya contiene el esquema y los
datos promovidos desde local, no se importa el snapshot ni se adopta por
intuición: se valida con `doctor` y `migrate --dry-run` antes de escribir.

CORE no configura todavía opciones PDO de TLS/CA. No conectes el portátil
directamente a un MySQL/MariaDB público sin una red confiable y cifrada. Para
trabajar contra producción desde local usa preferentemente VPN o túnel SSH y
limita el usuario SQL; rota cualquier credencial temporal después del corte.

El perfil alternativo `shared` y las variables `BBDD_*` existen solo por
compatibilidad con aplicaciones antiguas que tienen una zona privada de negocio
propia. No representan desarrollo/producción. Un proyecto que conserve esa zona
puede tener ambos bloques porque son dos dominios de datos distintos; BASE no
incluye esa aplicación legacy. Nunca pongas la misma DB modular en ambos
namespaces.

La creación de la DB y del usuario SQL se hace fuera del repositorio. BASE no
incluye `CREATE USER`, contraseñas del servidor ni `GRANT`. Al crear una DB que
recibirá el snapshot, usa `utf8mb4` con cotejamiento
`utf8mb4_unicode_ci`; el propio SQL declara ese contrato en sus tablas.

## Opción A: importar el snapshot demo

El fichero raíz `example_liquidstack_dev.sql` contiene:

- el esquema resultante del catálogo incluido en esta release de BASE;
- roles, capacidades y semillas técnicas;
- las dos cuentas iniciales en estado de invitación, sin contraseña;
- categorías, etiquetas y cuatro artículos Matrix de ejemplo, cada uno en
  español y euskera, con composición V2, imágenes y vídeo.

No contiene **datos** de sesiones, tokens de invitación, outbox, rate limits,
analítica, auditoría o credenciales. También excluye cestas, solicitudes,
contactos y agregados sociales de Commerce. Tampoco contiene hashes de
contraseña, usuarios SQL ni permisos del servidor. Sus tablas vacías sí
forman parte del esquema. El SQL es una fotografía reproducible para BASE; las
migraciones de CORE siguen siendo la fuente canónica. Impórtalo únicamente en
una DB de pruebas vacía y aislada. El dump reconstruye sus tablas y nunca
debe ejecutarse sobre la DB de producción compartida con desarrollo.

Volver a ejecutar `create-project`, actualizar CORE, aplicar migraciones o
instalar los AVIF demo no refresca una DB importada anteriormente. Si reutilizas
una DB de una versión previa de BASE, conservará su snapshot antiguo. Para
obtener los posts y referencias Media actuales, sustituye solo una DB vacía o
desechable —después de respaldarla— importando el `example_liquidstack_dev.sql`
de esta misma versión. El comando `liquidstack:demo-blog-media:install` copia
ficheros, pero no crea assets ni referencias en la DB.

Ejemplo de importación desde PowerShell, suponiendo que `mysql.exe` está en
`PATH`:

```powershell
$env:MYSQL_PWD = 'example_pass'
mysql.exe --host=127.0.0.1 --user=example_user `
    --database=example_liquidstack_dev `
    --execute='SOURCE example_liquidstack_dev.sql'
Remove-Item Env:MYSQL_PWD
```

Si se usa XAMPP, `C:\xampp\mysql\bin\mysql.exe` puede ser la ruta local, pero
no es un requisito universal.

Después de importar, valida primero que el snapshot coincide con el catálogo
instalado:

```powershell
composer liquidstack:doctor --format=json
composer liquidstack:migrate --plan --format=json
composer liquidstack:migrate --dry-run --format=json
```

No continúes con Media ni onboarding mientras el dry-run muestre pendientes o
bloqueadores. Si CORE es posterior al snapshot, revisa el plan, crea un backup,
aplica únicamente las migraciones nuevas con el comando confirmado de la
opción B y repite el dry-run hasta obtener cero pendientes. Entonces sigue el
cierre común.

Las cuentas del snapshot no tienen acceso utilizable y el bootstrap permanece
deliberadamente en estado `pending`. Durante esta primera reconciliación, las
variables bootstrap deben conservar exactamente `aranaz@webda.eus` y
`aranaz@gmail.com`. Antes de ejecutar `onboard`, configura
`local_capture_smtp` y verifica que el capturador escucha en loopback sin
reenvío externo. El comando completa las filas técnicas y genera las
invitaciones. Abre ambos enlaces en el capturador y establece las
contraseñas. Hasta entonces «He olvidado mi contraseña»
no envía correo porque una identidad `invited` todavía no tiene credencial que
recuperar.

No sustituyas este paso por `bootstrap` + dispatcher salvo en una recuperación
operativa deliberada. Después de activar las dos cuentas, la DB es la fuente de
verdad y las identidades se administran desde WebAdmin, no editando el snapshot
ni cambiando las variables bootstrap.

## Opción B: comenzar con una DB vacía

Empieza en producción si el hosting ya es utilizable. Si aún no tienes
acceso, prepara una instalación local temporal. Con una DB vacía y el
`.env` ya configurado, usa este orden.

```powershell
composer liquidstack:doctor --format=json
composer liquidstack:migrate --plan --format=json
composer liquidstack:migrate --dry-run --format=json
```

Después de revisar el plan y crear un backup verificable de la DB, aplica las
migraciones seguras:

```powershell
composer liquidstack:migrate --apply --yes --format=json
composer liquidstack:migrate --dry-run --format=json
```

Solo si el plan identifica realmente migraciones destructivas, repite el
`--apply` autorizado añadiendo `--allow-destructive --backup-confirmed`. No
uses esos flags de forma preventiva.

No continúes hasta que el segundo dry-run confirme cero pendientes y ningún
bloqueador. `migrate --apply` es una mutación y exige autorización consciente;
Cuando sea necesario, `--backup-confirmed` declara que el backup ya existe, no
lo crea. La ausencia
de un driver PHP o de una directiva de runtime no se corrige migrando. En
diagnóstico no se modifican automáticamente `php.ini`, `.env`, `PATH` ni la DB.

Las migraciones crean esquema e infraestructura, no artículos de ejemplo. Esos
datos solo proceden del snapshot demo o de entradas creadas desde WebAdmin.
Cuando el esquema esté al día, sigue el cierre común.

## Cierre común: Media, onboarding y smoke

Con el dry-run a cero, inicializa Media una sola vez en el servidor. Usa
la raíz local únicamente en la instalación temporal o de pruebas.

```powershell
composer liquidstack:media:init --yes --format=json
```

Solo si importaste `example_liquidstack_dev.sql`, instala a continuación los
cuatro assets que referencia su Blog demo:

```powershell
composer liquidstack:demo-blog-media:install
```

El instalador es explícito e idempotente: valida los AVIF versionados, exige
un storage Media ya inicializado y no conecta a la DB ni sobrescribe assets.
Limita su uso a la instalación de pruebas con el snapshot demo. Nunca lo
ejecutes contra la biblioteca de producción, tampoco desde localhost.

### Onboarding en el hosting

Ejecuta estos dos comandos en el servidor con el origen HTTPS real del
proyecto y el transporte de producción. Comprueba los enlaces y activa las
dos cuentas. Repite el diagnóstico tras retirar las variables bootstrap del
`.env` privado. Ante una actualización ordinaria de un sitio ya activo, evita
repetir el onboarding.

```powershell
composer liquidstack:webadmin:onboard --yes --format=json
composer liquidstack:doctor --format=json
```

Inicia el desarrollo con `npm run lad` y verifica en ambos entornos una
publicación autorizada y todas sus imágenes antes de desplegar código.
Comprueba también el acceso a WebAdmin, Blog y Commerce.

### Onboarding solo para instalación local temporal o de pruebas

Arranca el proyecto en una primera consola y conserva el proceso abierto.

```powershell
npm run lad
```

LAD busca puertos libres; por eso no hay que asumir `1309`. Copia el origen PHP
exacto que anuncie, abre una segunda consola y úsalo temporalmente al crear los
enlaces de activación. Sustituye `1310` por el puerto real:

```powershell
$env:RAIZ = 'http://localhost:1310'
composer liquidstack:webadmin:onboard --yes --format=json
composer liquidstack:doctor --format=json
```

Mantén esa segunda consola abierta. El override solo la afecta a ella y evita
generar invitaciones hacia un puerto distinto. Los enlaces `localhost` solo se
abren en esa misma máquina.

Abre las dos invitaciones, define las contraseñas y comprueba `/admin`, Blog y
la web pública. En la segunda consola, repite `onboard`; al verificar el par
2/2 no debe duplicar usuarios ni invitaciones. Deja entonces vacías las dos
variables bootstrap en el `.env` privado, ejecuta el `doctor` final y retira el
override:

```powershell
composer liquidstack:webadmin:onboard --yes --format=json
composer liquidstack:doctor --format=json
Remove-Item Env:RAIZ
```

La DB pasa a ser la fuente de verdad. Un `bootstrap_ready=false` posterior
puede ser una advertencia no bloqueante sobre la capacidad de iniciar otra DB;
no invalida el 2/2 ya verificado.

`media:init` y onboarding son mutaciones deliberadas. No se ejecutan desde
`composer install`, `composer update` ni desde una tarea de diagnóstico.

## Producción: DB vacía o promoción con datos

- Para una DB productiva nueva y vacía, configura el perfil de producción y
  sigue la opción B en el entorno que realmente vaya a servir la aplicación.
- Si empezaste sin hosting, al obtener acceso congela la edición, respalda
  origen y destino, comprueba la restauración y migra la DB, incluido
  `ls_module_migrations`, y Media en un solo corte. Sigue la
  [guía de promoción](.codex/skills/liquidstack-module-operations/references/production-db-media-promotion.md).
  Si el destino ya tiene datos, concilia los contenidos sin sobrescribirlos.
  Cambiar `LIQUIDSTACK_DB_*` o la ruta de almacenamiento no mueve los datos.
- Antes de escribir en el destino, verifica credenciales, origen HTTPS,
  storage persistente, `doctor`, plan y dry-run. Conserva una copia recuperable
  hasta terminar el smoke.
- Verifica recuentos, referencias, tamaños y hashes. Conecta el perfil de
  desarrollo a producción, revisa las imágenes desde ambos entornos y retira
  la copia local del flujo editorial. No sincronices periódicamente esa copia.

### Despliegue de código

Compila con `npm run build` y entrega el resultado por SSH con clave
restringida y verificación del servidor. Tras la primera entrega completa,
compara los archivos gestionados y sus hashes con la versión instalada para
transferir los cambios de forma incremental. Si falta un inventario fiable,
prepara una versión completa aislada. Conserva los archivos ajenos al código.

Mantén la DB, Media, cachés persistentes, copias, secretos y `.env` privados
fuera del paquete y del alcance de las limpiezas. Comprueba que las imágenes
publicadas siguen disponibles tras el despliegue. La
[guía de GitHub Actions](.codex/skills/liquidstack-github-actions/SKILL.md)
detalla las verificaciones para cada topología.

## Desarrollo local

Vite ignora los temporales de `.codex/tmp`, `.liquidstack/lab` y `vendor`.
Las vistas PHP, los catálogos y los recursos de `src` siguen activos.
Tras actualizar CORE, sincroniza el proyecto y reinicia el servidor de
desarrollo si cambian sus dependencias o configuración.

```powershell
npm run lad
```

El supervisor busca el primer puerto PHP libre desde `1309` y el primer puerto
Vite libre desde `5173`. Si otro stack ocupa esos puertos, avanza a `1310`,
`5174`, etc. No persiste el número elegido y separa las cookies privadas por una
identidad opaca del proyecto; varios stacks pueden permanecer autenticados a la
vez aunque los puertos cambien.

Overrides opcionales:

- `LIQUIDSTACK_DEV_APP_PORT`: fuerza un puerto PHP exacto y falla si está
  ocupado.
- `LIQUIDSTACK_DEV_VITE_PORT`: fuerza un puerto Vite exacto y falla si está
  ocupado.
- `LIQUIDSTACK_DEV_PHP_BINARY`: elige el PHP del supervisor.

En producción la separación se deriva del dominio/proyecto, no de un puerto.

Los perfiles `.env.development` y `.env.production` solo deben incluir claves
que cambian entre entornos. `scripts/swap-env.mjs` fusiona esas claves en
`.env`; no borra las credenciales privadas que ya existen. BASE incluye
`LIQUIDSTACK_DB_HOST=127.0.0.1` en ambos como ejemplo. Si usas un túnel o
VPN, configura en desarrollo el host y puerto correspondientes y conserva
en producción el endpoint del hosting. Verifica que ambos llegan a la misma
DB editorial. El script informa de las claves aplicadas y no selecciona una
DB por `DEV_MODE`.

El cambio de perfil es físico: `npm run build` aplica `.env.production` sobre
`.env` y deja esos valores activos al terminar. Antes de volver a ejecutar
`doctor`, migraciones o comandos editoriales desde local, recupera el perfil
esperado con `npm run lad` o `node scripts/swap-env.mjs development` y verifica
en el mensaje del script y en `doctor` que el host es el previsto.

## Blog público y WebAdmin

BASE deja preparados:

- `/admin` para WebAdmin;
- `/es/blog` y `/eu/blog` para el índice público;
- `App/views/blog.php` como shell project-owned del índice;
- `App/views/blog-article.php` como shell project-owned de cada artículo;
- `App/config/modules/blog.php` para paths, paginación, sitemap y vista pública;
- `src/scss/blog.scss` y `src/js/blog.js` para la presentación del proyecto.

Las rutas privadas de los módulos pertenecen a los providers de CORE y no se
duplican en `App/config/routes/get.php`. Las rutas privadas propias del proyecto
deben declarar `'sitemap' => false`.

## CookieLad y Google Tag Manager

Para configurar o revisar el consentimiento y la medición, sigue
[`liquidstack-cookielad-gtm`](.codex/skills/liquidstack-cookielad-gtm/SKILL.md).
Composer distribuye la guía y los metadatos del agente. La instalación deja
vacíos `GTM_ID` y `COOKIE_LAD_KEY`. El head ya llama a `PublicHeadTags` de
CORE. Rellena en el entorno privado de cada destino únicamente los valores
que quieras activar. Usa el ID `GTM-…` del contenedor, la clave de CookieLAD
del dominio y el color hexadecimal de seis dígitos en `COOKIE_LAD_COLOR`.
El Blog y el Calendario reciben el nonce de la respuesta en cada script.
Comprueba por separado la carga del contenedor y el envío de eventos.

1. Revisa el encabezado público `App/includes/_globalHead.php` y cualquier
   cabecera propia. Identifica los scripts existentes antes de añadir la
   configuración del proyecto. Evita duplicar el contenedor o medir dos veces
   la misma visita. Mantén fuera de esta integración las pantallas privadas.
2. En Blog, comprueba el índice y un artículo publicado. Si la respuesta lleva
   CSP, verifica el nonce de los scripts y los permisos de conexión, imagen y
   marco en `App/config/modules/blog-public.php`. Autoriza solo los orígenes
   necesarios para los servicios elegidos.
3. Prueba en el navegador la portada y las páginas interiores en los idiomas
   activos. Contrasta las preferencias y las solicitudes de red antes de elegir,
   al rechazar, al aceptar y al revocar el consentimiento. Si faltan artículos
   publicados o acceso al contenedor, indica qué parte queda sin comprobar.

## Commerce: activo por defecto

BASE instala el selector `liquidstack/commerce` y sus 29 ficheros canónicos,
con `App/config/modules/commerce.php` en `public.enabled=true`. Por ello Tienda
aparece en la navegación de un proyecto nuevo; cada consumidor puede cambiarlo
a `false` si decide no usar el módulo público. Los paths de catálogo y lista de
interés se derivan de `App/config/langs.php`: hay
segmentos propios para español, euskera e inglés y un fallback neutral para
otros locales. No dupliques esas rutas en `App/config/routes/get.php` ni en
`App/config/rutas.js`; el provider de CORE las resuelve después de las rutas
estáticas del proyecto.

El showroom incorpora la categoría `/es/showroom/commerce` (y su equivalente
por idioma) con los tres recursos públicos y veinte prendas ficticias inspiradas
en Matrix. Son fixtures de presentación declaradas exclusivamente en
`App/views/showroom/_commerce.php`: sirven para probar tarjetas, búsqueda,
taxonomías, ficha y lista de interés, pero nunca se insertan en la DB, aparecen
en WebAdmin ni alimentan el catálogo público. Al crear productos reales no hay
que ocultarlas ni borrarlas porque ambas fuentes están totalmente separadas.

La navegación sigue siendo propiedad del proyecto. BASE compone sus enlaces en
`App/config/public-navigation.php`: Blog se muestra siempre y Tienda se añade
solo cuando `commerce.php` tiene `public.enabled=true`, usando sin reconstruir
el path exacto de `public_paths` para el locale activo. Un proyecto consumidor
ya existente debe adoptar expresamente ese helper y sus claves localizadas en
sus propios `_nav.php`, `_footer.php` y catálogos; actualizar CORE no sobrescribe
automáticamente menús ya personalizados.

Commerce comparte con WebAdmin la conexión `LIQUIDSTACK_DB_*`, el transporte
SMTP y la biblioteca Media. Las tres migraciones iniciales son
`0001_commerce_catalog`, `0002_commerce_inquiries` y
`0003_commerce_capabilities`. Revísalas y aplícalas con el flujo común de
migraciones anterior; no necesitan un procedimiento distinto para Commerce:

```powershell
composer liquidstack:doctor --format=json
composer liquidstack:migrate --plan --format=json
composer liquidstack:migrate --dry-run --format=json
# Crea y verifica el backup de DB + Media antes de autorizar la escritura.
composer liquidstack:migrate --apply --yes --format=json
composer liquidstack:migrate --dry-run --format=json
```

Añade `--allow-destructive --backup-confirmed` únicamente si el plan real
informa migraciones destructivas. Esos flags no crean el backup ni deben
usarse por defecto.

Después configura el destinatario de consultas, la versión de privacidad y
SMTP; inicializa Media por el procedimiento común y crea productos, categorías,
etiquetas, atributos y sus variantes de idioma desde WebAdmin. El modo inicial
es exclusivamente `inquiry`: la venta/pago permanece visible como capacidad
futura, pero no es seleccionable. La lista de interés usa una cookie necesaria
HttpOnly, no `localStorage`, y envía dos correos desde un outbox propio: acuse al
visitante y aviso al destinatario administrativo.

En producción programa el dispatcher one-shot desde el scheduler del hosting,
con una frecuencia acorde al proyecto:

```powershell
composer liquidstack:commerce-mail-dispatch --limit=20
```

El comando procesa un lote y termina; Composer no instala cron ni envía correo
durante `install` o `update`. Antes de publicar valida traducciones, URLs,
política de privacidad, catálogo, ficha, lista de interés, correos y sitemap.
Cambiar `public.enabled` a `false` mantiene cerrada toda la superficie pública
aunque el módulo siga disponible en WebAdmin. El contador
«X solicitudes de información» también nace desactivado: habilita
`social_proof.enabled=true` solo como opt-in tras decidir que ese dato debe ser
público y revisar su umbral `minimum_count`.

## Qué personalizar en cada proyecto

Como mínimo:

- `.env`, perfiles y dominios;
- idiomas y slugs públicos;
- `App/config/routes/get.php`, `post.php` y `rutas.js`;
- `App/config/modules/blog.php`, `webadmin.php` y `commerce.php`;
- navegación, footer, logos, favicon y datos legales;
- copy y metadatos de cada idioma;
- `src/scss/_config.scss`, `_global.scss` y estilos de página;
- correo, CookieLad, usuarios, medios y contenido;
- estrategia de backup, cron/dispatcher y despliegue.

`src/scss/_config.scss` conserva el contrato completo de colores. Los recursos
estándar de CORE usan `color00` a `color03`; `color04` y posteriores quedan
disponibles para el tema del consumidor.

## Actualizar CORE en un consumidor

Para actualizar todo el código físico LiquidStack ya seleccionado:

```powershell
composer require "liquidstack/core:^1.51.0" --with-all-dependencies
```

No hace falta actualizar Blog, WebAdmin o Commerce por separado: comparten la
versión de CORE. El caret se conserva para recibir las siguientes releases
estables `1.x`. `composer update` sin paquete también puede actualizar PHPMailer,
Dotenv, PHPUnit y cualquier otra dependencia; úsalo solo cuando quieras revisar
todo el lock.

Para separar la resolución de dependencias de la escritura de ficheros
gestionados y revisar el lote antes de aplicarlo:

```powershell
composer require "liquidstack/core:^1.51.0" --with-all-dependencies `
    --no-plugins --no-scripts
composer liquidstack:sync --plan
composer liquidstack:sync --dry-run --format=json
composer liquidstack:sync --apply --plan-hash=sha256:... --yes
composer install
```

El hash solo sirve para el estado exacto que produjo el dry-run. Si CORE, un
destino o el estado cambian, `sync.plan_changed` obliga a revisar un plan nuevo.
El `composer install` final ejecuta las fases deliberadamente separadas del
sync de ficheros: contrato SCSS, Vite, dependencias frontend y skills.

La sincronización de CORE es aditiva y se apoya en
`.liquidstack/core/managed-files.json`:

- añade ficheros nuevos;
- actualiza copias canónicas reconocidas;
- conserva personalizaciones locales desconocidas;
- no elimina de forma global ficheros del consumidor;
- fusiona catálogos de idioma sin sustituir valores locales existentes.

El manifiesto gestionado debe versionarse en cada consumidor. Tras actualizar:

```powershell
npm install
composer liquidstack:doctor
composer liquidstack:migrate --plan
composer liquidstack:migrate --dry-run
composer test
npm run build
git diff --check
git status --short
```

Revisa siempre el diff sincronizado antes de aplicar migraciones o publicar.

## Build y comprobación final

Antes del primer build sustituye el dominio reservado de `.env.production`.
Después:

```powershell
npm run build
composer test
```

El build genera el sitemap multilingüe y los assets en `public/assets`; no crea
una carpeta `dist` adicional. El starter se distribuye sin
`public/.vite/manifest.json` ni bundles compilados para no fijar hashes
obsoletos: después de instalar las dependencias con `npm ci`, ejecuta
`npm run build`. Hasta entonces `doctor` puede avisar de que falta el manifest;
no es una razón para migrar la DB.

El cierre funcional de un proyecto con Blog/WebAdmin/Commerce debe comprobar como
usuario real, al menos:

- home, navegación, footer, cookies y cambio de idioma;
- login, logout y concurrencia con otros stacks;
- listado, creación, edición, publicación y previsualización de posts;
- categorías, etiquetas, SEO, index/follow y acciones del listado;
- biblioteca de medios y límites del servidor;
- índice y artículo públicos, metadatos, sitemap y 404;
- gestión Commerce, catálogo, ficha, filtros, lista de interés, emails y
  contador de solicitudes, cuando `public.enabled=true`;
- responsive y consola/red del navegador sin errores inesperados.

## Releases de BASE

Esta sección se aplica únicamente al checkout mantenedor de BASE. El
inicializador la conserva como referencia documental, pero elimina del proyecto
cliente los scripts, herramientas y tests citados aquí; no intentes publicar un
cliente con el release gate de la plantilla.

BASE tiene un ciclo SemVer independiente de CORE. Sus etiquetas describen el
punto de partida de proyectos nuevos; no se instalan ni se mezclan sobre
proyectos ya nacidos.

### Publicar BASE: bloque corto para PowerShell

Después de confirmar los cambios y dejar el árbol limpio, ejecuta únicamente:

```powershell
composer release
```

Antes de pegarlo, mueve las notas de `Unreleased` a una única sección fechada
`## [X.Y.Z] - AAAA-MM-DD`, confirma los cambios con Git y comprueba que
`git status --short` no muestre nada. Igual que en CORE, `composer release`
detecta la versión desde el changelog y solicita confirmación y descripción.
Si falta una versión pendiente o hay varias, se detiene antes del gate.

El gate exige el árbol limpio, comprueba rama, remoto, changelog, locks y
etiqueta; después valida Composer, ejecuta las pruebas y crea un consumidor
temporal, instala npm, audita y construye el archive. Solo al terminar publica
`main` y la etiqueta con un push atómico. La descripción solicitada pertenece
al tag y no reescribe el commit. No hace falta ejecutar `git push` por separado;
si ya lo hiciste, el gate también lo admite. Nunca copies aquí la versión de CORE:
por ejemplo, BASE `v1.2.0` y CORE `v1.32.0` son releases independientes.

`composer test:create-project` usa el archive local antes de publicar. Tras
crear la etiqueta se puede repetir contra GitHub y, cuando el paquete esté
registrado, contra Packagist:

```powershell
composer test:create-project -- --source=vcs
composer test:create-project -- --source=packagist
```

Ambos modos externos ejecutan un `create-project` real con `--prefer-dist` y
`--remove-vcs`; el fallback VCS usa el remoto canónico de BASE. Si no se indica
`--version`, omiten ese argumento y Composer prueba la última release estable.
`--version=v1.4.2` permite comprobar una etiqueta exacta. No ejecutan
migraciones, Media ni onboarding.

Para diagnosticar sin publicar se puede usar
`composer release -- --dry-run`. No es un paso obligatorio:
repite el gate completo y puede tardar varios minutos.

El alta inicial de `liquidstack/base` en Packagist es un paso externo y
separado del gate Git. Tras registrarlo, Packagist descubre las etiquetas del
repositorio; el fallback VCS documentado en «Crear un proyecto» permite validar
GitHub de forma independiente.

Marcar además el repositorio como GitHub Template es compatible y opcional: no
cambia el paquete ni el flujo `create-project`.

## Fuente de verdad operativa

Las instrucciones especializadas se distribuyen en `.codex/skills`. Para
desarrollo, módulos y promociones hacia CORE deben usarse las skills
`dev-stack`, `liquidstack-module-operations` y
`liquidstack-resource-migration`; este README explica el arranque del starter y
no sustituye sus contratos de trabajo.
