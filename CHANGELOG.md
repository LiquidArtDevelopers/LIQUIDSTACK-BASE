# Changelog

Todos los cambios relevantes de LiquidStack BASE se documentan en este
fichero. BASE tiene un ciclo SemVer independiente de CORE.

## [Unreleased]

## [1.14.1] - 2026-12-28

- Las instalaciones nuevas requieren Core 1.50.1 para detectar claves
  duplicadas de traducción antes de generar los mapas, aceptar índices
  solo dinámicos y respetar la desactivación de publicación en previos.

## [1.14.0] - 2026-12-28

- CORE 1.50.0 e índice automático para instalaciones nuevas. Un único anuncio en
  robots, proveedores por contenido, alias de transición y auditoría de entrega.

## [1.13.0] - 2026-12-28

### Añadido

- Adopta CORE 1.49.0. El head público usa `GTM_ID`, `COOKIE_LAD_KEY` y
  `COOKIE_LAD_COLOR`. Las integraciones quedan desactivadas hasta configurar
  sus identificadores. Blog y Calendar conservan la protección de sus scripts.
- El proyecto nuevo arranca en local. Tras verificar el primer despliegue,
  activa `LIQUIDSTACK_SHARED_PRODUCTION` en desarrollo con `DOMAIN_URL` y
  la conexión de lectura al hosting. WebAdmin y las cuentas se abren allí.

### Actualización

- Consulta las guías de CORE para adoptar los helpers en un head existente
  y configurar el entorno antes de publicar los cambios. La instalación
  conserva las credenciales, contenidos y archivos de cada proyecto.

## [1.12.0] - 2026-12-28

### Añadido

- Adopta CORE 1.48.0 y distribuye la guía `liquidstack-cookielad-gtm` para
  revisar el consentimiento, la carga de Google Tag Manager y la medición
  en páginas públicas, incluido Blog. La integración sigue siendo opcional.
- Comprueba que Composer entrega la guía y los metadatos del agente en BASE
  y que coinciden con la versión instalada de CORE.

## [1.11.0] - 2026-12-27

### Añadido

- Actualiza a CORE 1.46.0. WebAdmin, Commerce y los formularios del
  proyecto inicial usan el membrete de Liquid Art Developers, con imagen
  integrada y versión de texto.
- Incluye una guía para los correos propios y una prueba de invitación
  que comprueba el mensaje completo sin enviarlo.

## [1.10.0] - 2026-12-27

### Añadido

- Actualiza a CORE 1.45.0 y sincroniza los recursos gestionados de Commerce,
  la galería de fotos, el formulario de contacto y el showroom. Retira
  el ejemplo local de partículas que ya distribuye CORE.
- Documenta el uso optativo de la biblioteca de producción en desarrollo.
  Se mantienen WebAdmin, Blog, Commerce y PHPMailer como dependencias directas.

## [1.9.2] - 2026-12-27

### Corregido

- Adopta CORE 1.43.2 para que WebAdmin pueda generar y verificar imágenes
  AVIF cuando ImageMagick identifica el decodificador como HEIC y PHP
  confirma el tipo AVIF y sus dimensiones. No requiere migraciones.

## [1.9.1] - 2026-12-27

### Corregido

- Adopta CORE 1.43.1 para reconocer MariaDB detrás de un router y distribuye
  las instrucciones de edición con base de datos y Media de producción. Los
  proyectos iniciados sin hosting migran sus contenidos al obtener acceso.

## [1.9.0] - 2026-12-27

### Añadido

- CORE mínimo 1.43.0 con las dos nubes de términos, compatibilidad de rutas de Accounts, correcciones de imágenes de Commerce y diagnóstico de plantillas de WebAdmin.
- Tipos MIME para AVIF, WebP, WebM, VTT y WOFF2 en Apache. Mantener las reglas de dominio y rutas del consumidor cuando se adopte el bloque.
- Guías de despliegue y de primera instalación que separan comprobación, preparación del destino e invitaciones. Actualizar el paquete conserva las cuentas existentes.

## [1.8.1] - 2026-12-26

### Corregido

- Vite omite copias temporales de los laboratorios y dependencias de Composer durante el desarrollo. Conserva la recarga de las vistas y la actualización en caliente de los recursos del proyecto.
- CORE mínimo 1.41.2 para seleccionar los archivos de la página 404 a partir del manifiesto activo y mostrar las fichas de Commerce publicadas sin textos descriptivos opcionales.

### Documentación

- Se unifican las instrucciones para trabajar en varios laboratorios, adoptar recursos sin duplicar demos y comprobar la edición en línea. Las guías incluyen la verificación de mapas y del envío de invitaciones antes de cerrar un despliegue.

## [1.8.0] - 2026-12-26

### Añadido

- Índice de sitemaps para instalaciones nuevas. El build reúne páginas, Blog, Commerce público y Calendar cuando se configura su XML. Los proyectos existentes conservan la propiedad de sus rutas y mapas.
- Guía de migración de direcciones con y sin prefijo del idioma principal y con barra final.
- Al adoptar Core 1.41 se distribuyen también los recursos de la versión 1.40 y sus ejemplos de Showroom. Se conservan las opciones de idioma del proyecto inicial.

### Actualización

- CORE mínimo 1.41.0. Incluye los recursos de navegación, tarjetas y avisos de la versión 1.40 y mantiene las incorporaciones de Commerce de la 1.39.

## [1.7.0] - 2026-12-24

### Añadido

- El catálogo de Commerce incluye la sección de productos destacados con acciones de lista de interés y un ejemplo sin envíos en el showroom.
- El arranque del proyecto incluye las guías de construcción y de migración antes de personalizar las vistas. Las guías identifican el soporte PHP por recurso y las pruebas de compatibilidad que requiere una promoción.
- La guía de instalación explica cómo activar `zend.exception_ignore_args` para PHP web en Dinahosting. La configuración de Apache bloquea la descarga de `.php.ini`.

### Actualización

- El mínimo de CORE pasa a 1.39.0. Se conservan los selectores de módulos, la configuración del consumidor y el flujo de consultas sin pago.

## [1.6.1] - 2026-12-24

### Corregido

- Se actualiza a Core 1.38.1 para mantener accesibles los controles del vídeo de fondo en columnas estrechas y con tamaño de texto ampliado. El vídeo de la página pública conserva sus proporciones.

## [1.6.0] - 2026-12-24

### Añadido

- Core 1.38 y su editor de Calendar con fechas de día completo, excepciones y validaciones actualizadas.
- El catálogo de cambio de idioma aplica los importes publicados en WebAdmin cuando el proyecto configura Tarifas. Para activarlas, seguir la [guía del módulo](https://github.com/LiquidArtDevelopers/LIQUIDSTACK-CORE/blob/v1.38.0/src/Core/WebAdmin/Rates/README.md). Preservar el directorio privado `storage/webadmin/rates/` entre versiones e incluirlo en los respaldos.

### Corregido

- La lectura de catálogos comprueba el idioma habilitado, la ruta, el tamaño y el formato antes de entregar el JSON. Las respuestas de edición y cambio de idioma se sirven sin caché.

## [1.5.0] - 2026-12-23

### Añadido

- Adopción de Core 1.37, sus dieciocho recursos y el showroom actualizado. WebAdmin incorpora Calendar y Forms. Accounts sigue disponible por selección explícita.
- Formulario de ejemplo condicional sin envío, registro de acciones, rutas POST y catálogos ES, EU y EN.
- Equivalencias de idioma en las rutas de ejemplo, metadatos de navegación reactiva y opciones de prefijo y barra pública final.

### Actualización

- PHPMailer 7.5 y dependencias de compilación actualizadas. El snapshot de ejemplo se migra con las instrucciones del manual y la confirmación de copia para la migración 0008.

## [1.4.11] - 2026-09-30

### Corregido

- BASE actualiza su lock y sus recursos gestionados a CORE `v1.36.0`, con el
  posicionamiento adaptable de los submenús del megamenú y la corrección Sass
  de `art18`.
- Los catálogos globales de español y euskera declaran una imagen social de
  ejemplo localizada para Open Graph y Twitter, sin interferir con las
  portadas publicadas de Blog.

### Documentación

- La guía operativa distribuida explica la precedencia y configuración de
  `social_image` para páginas estáticas y su conservación al actualizar
  idiomas.

## [1.4.10] - 2026-09-29

### Corregido

- BASE fija CORE `v1.35.13`, recibe la persistencia inline de enlaces escalares
  y sincroniza el catálogo del megamenú con altas y bajas explícitas.
- El sniper declara el contrato completo de sus enlaces dinámicos de Blog,
  Commerce y páginas legales para que la poda retire solo claves realmente
  obsoletas sin duplicar elementos renderizados.

## [1.4.9] - 2026-09-28

### Corregido

- BASE fija CORE `v1.35.10` en su lock y recibe el SCSS normalizado del
  megamenú, sin alterar el sniper propio publicado en `v1.4.8`.

## [1.4.8] - 2026-09-28

### Cambiado

- La configuración propia de `navMegamenu01` vive en un sniper compartido por
  navegador y footer, de modo que cada proyecto puede personalizar enlaces,
  bloques sociales y contacto sin bloquear las mejoras del recurso en CORE.
- El ejemplo inicial conserva Blog y Commerce según la navegación pública
  habilitada, incorpora un único enlace ancla al contenido principal y mantiene
  desactivadas las sedes hasta que cada proyecto aporte sus datos.
- Los catálogos y sus semillas incluyen en español y euskera el nuevo enlace
  de salto al contenido.

## [1.4.7] - 2026-09-24

### Corregido

- Update core

## [1.4.6] - 2026-09-24

### Corregido

- BASE alinea el controlador y los iconos sociales de `navMegamenu01` con
  CORE para que los proyectos nuevos no nazcan con huellas legacy ni avisos
  falsos de personalización.
- GSAP deja de depender del alias privado `@gsap/shockingly`: el starter usa el
  paquete público `gsap` y el release aislado ya no copia autenticación npm.

### Eliminado

- La plantilla `.npmrc.example` y el requisito `GSAP_TOKEN`, innecesarios con
  la distribución pública actual de GSAP.

### Documentación

- La instalación distingue una DB demo antigua de los AVIF del storage:
  reinstalar el código no renueva el snapshot, y una ruta Media explícita debe
  ser absoluta.
- El inicio de proyecto se reduce a `npm ci` y resume las cuatro casuísticas de
  DB y Media: local, DB remota desde desarrollo, producción y DB heredada.

## [1.4.5] - 2026-09-24

### Cambiado

- El README diferencia sus instrucciones propias de plantilla del manual
  operativo `README.LIQUIDSTACK.md` que CORE distribuye a cada consumidor.

## [1.4.4] - 2026-09-23

### Añadido

- El snapshot de ejemplo incluye cuatro artículos sobre las películas de
  Matrix, localizados en español y euskera, con contenido estructurado,
  imágenes y vídeo.
- El comando `composer liquidstack:demo-blog-media:install` instala de forma
  explícita e idempotente los assets Media referenciados por esos artículos.

### Cambiado

- Los artículos demo presentan el contenido centrado al 40 % y amplían la
  cobertura estructural del proyecto inicial.
- La guía de instalación documenta la restauración del storage Media cuando
  se importa `example_liquidstack_dev.sql`.

## [1.4.3] - 2026-09-23

### Changed

- BASE adopta el mismo uso que CORE para publicar: árbol limpio y un único
  `composer release`, sin un paso público `release:prepare`.

### Fixed

- El release usa la consola interactiva de Composer, por lo que puede solicitar
  versión, confirmación y descripción sin depender directamente de `STDIN`.
- La instalación nueva omite la restricción `^1.0` del comando
  `create-project`: en Windows podía degradarse a `1.0` al atravesar
  `composer.bat` e instalar BASE `v1.0.0` sin Commerce.

## [1.4.2] - 2026-09-23

### Fixed

- Los proyectos nuevos heredan `liquidstack/core` con el rango `^1.35` y el
  contrato estructural impide volver a fijarlo a una versión exacta.
- Los contratos de BASE validan la navegación realmente expuesta y comparan
  los catálogos localizados por claves, sin depender del orden del JSON.
- El bloque de release evita el prompt PHP que Composer no expone en algunas
  consolas y pasa la descripción recogida por PowerShell en modo confirmado.

### Changed

- BASE adopta el mismo flujo de publicación que CORE: `release:prepare`, commit
  local y publicación atómica de `main` más la etiqueta mediante `release`.

## [1.4.1] - 2026-09-22

### Fixed

- Commerce y su enlace Tienda quedan activos por defecto en proyectos nuevos;
  cada consumidor puede desactivarlos expresamente si no los necesita.

## [1.4.0] - 2026-09-21

### Added

- El showroom incorpora una categoría Commerce con sus tres recursos y veinte
  prendas Matrix localizadas para probar catálogo, taxonomías, ficha y lista de
  interés sin crear registros en la DB ni contenido en WebAdmin.
- La mochila canónica de Commerce suma los hooks PHP, JavaScript y SCSS del
  showroom y pasa de 26 a 29 ficheros gestionados.

### Changed

- La navegación project-owned de BASE añade Tienda solo cuando la superficie
  pública de Commerce está habilitada y conserva el path exacto configurado por
  locale; los consumidores existentes deben adoptar esta composición de forma
  explícita para no sobrescribir sus menús personalizados.

## [1.3.0] - 2026-09-21

### Added

- Commerce queda seleccionado por defecto junto con WebAdmin y Blog, con sus
  26 ficheros canónicos, catálogo multidioma, consultas mediante lista de
  interés y entrega diferida de sus dos correos a través de outbox.
- BASE documenta y distribuye las tres migraciones iniciales de Commerce sin
  ejecutarlas automáticamente.

### Changed

- Los proyectos nuevos parten de CORE `^1.33`, la primera línea compatible con
  Commerce.
- La superficie pública de Commerce nace cerrada; cada proyecto debe preparar
  y validar su catálogo antes de activar `public.enabled` y, si lo desea, el
  contador público de consultas mediante `social_proof.enabled`.

## [1.2.1] - 2026-09-21

### Fixed

- El README separa inequívocamente las releases de BASE y CORE y reduce la
  publicación al bloque invariable `composer release`. El gate detecta la única
  versión pendiente del changelog, avisa si falta o es ambigua y pregunta la
  descripción del tag antes de validar y hacer el push atómico.

## [1.2.0] - 2026-09-21

### Changed

- El repositorio de BASE conserva un lock reproducible para su mantenimiento,
  pero lo excluye del paquete distribuido: cada `create-project` resuelve el
  CORE `^1.31` más reciente y genera el lock propio del nuevo consumidor.
- WebAdmin y Blog quedan seleccionados explícitamente mediante sus alias
  lógicos; ambos siguen viajando dentro del único paquete físico CORE.
- `create-project` desvincula automáticamente la identidad de BASE, sincroniza
  los nombres Composer/npm y retira las herramientas exclusivas de publicación
  sin crear `.env`, ejecutar npm ni acceder a la base de datos.
- WebAdmin y Blog usan en proyectos nuevos un único bloque
  `LIQUIDSTACK_DB_*`; los perfiles de entorno pueden cambiar su host o puerto
  sin duplicar nombre, usuario o contraseña.
- El README convierte la puesta en marcha en un recorrido verificable: preflight
  de runtimes, gate de migraciones, puerto LAD real para onboarding, cierre de
  Media, DB remota segura, primer Git y promoción coordinada de DB + storage.

### Fixed

- El contrato de entorno conserva una estructura canónica y explica cada
  variable mediante un comentario inmediato de función y ejemplo; correo,
  bootstrap, CookieLad y storage quedan claros, y `GSAP_TOKEN` permanece
  únicamente como secreto del proceso npm.
- La clave pública `EXAMPLE_ONLY...` queda documentada como sentinel de formato
  válido pero inseguro; todo proyecto debe reemplazarla por una clave aleatoria
  privada antes de cualquier uso real.
- `swap-env` reconoce correctamente espacios alrededor de las asignaciones y
  avisa cuando un perfil cambia el endpoint de la DB modular.

## [1.1.1] - 2026-09-18

### Changed

- Se añade en el env.example la clave para el token de GSAP

## [1.1.0] - 2026-09-18

### Changed

- Se ha realizado una actualización para que cuando se crea un nuevo proyecto usando base, se instalen las últimas y más recientes dependencias de core, webadmin y blog.

## [1.0.1] - 2026-09-10

### Fixed

- Los gates largos de release y `create-project` ya no quedan interrumpidos
  por el timeout de 300 segundos del proceso padre de Composer cuando GitHub
  necesita descargar el repositorio VCS con la caché fría.

## [1.0.0] - 2026-09-10

### Added

- Contrato reproducible para crear proyectos con `composer create-project`.
- Lockfiles de Composer y npm versionados como parte del starter.
- Plantilla `.npmrc.example` sin credenciales para la dependencia privada de
  GSAP.
- Pruebas estructurales y E2E del paquete distribuido.
- Modos E2E posteriores a la etiqueta contra GitHub VCS y Packagist.
- Documentación explícita de ownership, bootstrap manual y actualización.
- Gate `composer release` específico de BASE con validación integral y push
  atómico de `main` + etiqueta, sin mutaciones de DB o bootstrap. Composer y
  npm se validan en un archive temporal del commit para no tocar el `.env` ni
  los outputs del checkout.

### Changed

- Toolchain frontend actualizado dentro del contrato Node 20.19+ y lock npm
  saneado. La auditoría inicial detectaba ocho avisos (siete altos y uno
  crítico) en dependencias de desarrollo antiguas; el lock de esta release
  queda sin advisories conocidos.
- `public/.vite/manifest.json` deja de versionarse y de viajar en el starter;
  cada proyecto lo genera junto con sus bundles mediante `npm run build`.
- CORE queda bloqueado reproduciblemente en `v1.29.0`; `.env`, `.npmrc` y
  `auth.json` quedan fuera de cualquier distribución.

BASE se etiqueta para iniciar proyectos nuevos; un proyecto ya creado no
depende después de BASE ni recibe sus versiones. Las actualizaciones comunes
de esos proyectos llegan mediante `liquidstack/core` y su sincronizador
conservador.
