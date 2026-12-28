# Guía de agentes

## Antes de construir

1. Lee el inicio de `README.md`. Completa la instalación de BASE y la
   sincronización de CORE por Composer antes de personalizar las vistas.
2. Lee `.codex/skills/dev-stack/SKILL.md` en el proyecto instalado y las
   skills de los módulos que vas a usar. Si el catálogo aún no está presente,
   comprueba la instalación antes de escribir componentes.
3. Comprueba el arranque y el showroom. Conserva los efectos, los recursos
   y la arquitectura de BASE. Prioriza el recurso existente, después un
   modificador SCSS y por último un recurso completo en LAB.
4. Si un módulo o recurso necesita soporte de servidor, sepáralo en un
   fichero propio. Documenta qué lo carga y comprueba el funcionamiento
   sin el módulo opcional. Comparte solo la lógica común a varios recursos.
5. Si otros laboratorios usan el mismo paquete, compara la versión instalada,
   el lock y la última etiqueta antes de empezar. Sigue «Laboratorios en
   paralelo» de la guía de migración. Trabaja sobre una copia aislada cuando
   haya cambios en curso y revisa de nuevo la rama publicada antes de etiquetar.
6. Prueba la instalación limpia y la actualización de un consumidor con
   personalizaciones. Verifica una sola instancia de cada demo, el ciclo JS,
   los idiomas y la edición en línea de cada elemento editable tras guardar
   y recargar. Comprueba también el uso con teclado, móvil y tableta.

## Contenido y despliegue

- Usar el índice automático de CORE. Conservar los orígenes externos y
  registrar catálogos adicionales en `App/config/sitemaps.php`. Aplicar la
  guía `liquidstack-github-actions` a la compilación, recepción y verificación
  de los mapas después del despliegue.

- En cuanto el hosting sea utilizable, usa también desde desarrollo la misma
  DB de producción y la misma biblioteca Media privada y persistente del
  servidor. Conserva el `.env` local privado con perfil de desarrollo.
  Verifica ambos destinos y, ante un fallo de conexión, detén la edición y
  avisa. Nunca cambies automáticamente a una copia local.
- Guarda el artículo, la imagen destacada y las imágenes interiores directamente
  en el hosting, igual que los productos y sus galerías. Si PHP local carece de
  acceso seguro a esa biblioteca, abre el WebAdmin del servidor por HTTPS para
  editar desde tu equipo y bloquea la edición local paralela. Respeta el estado
  editorial y verifica los cambios en ambos entornos antes de hacer push.
- Solo si falta el acceso inicial al hosting, trabaja temporalmente con DB y
  Media locales. Al obtenerlo, respalda origen y destino, migra ambos una vez
  según la [guía de promoción](.codex/skills/liquidstack-module-operations/references/production-db-media-promotion.md)
  y verifica el resultado. Mantén las pruebas, el correo de prueba y los datos
  de demostración aislados de producción.
- Ejecuta `npm run build` y entrega el código de forma incremental por SSH.
  Excluye del paquete y de las limpiezas la DB, Media, copias, secretos y
  configuración privada. Recupera el perfil de desarrollo al volver a local.

## Guías operativas

Las instrucciones operativas viven en `.codex/skills`:

- `dev-stack`: desarrollo y recursos LiquidStack.
- `liquidstack-module-operations`: activación y operación segura de WebAdmin, Calendar, Blog y Commerce.
- `liquidstack-resource-migration`: promoción entre un consumidor y CORE.
- `liquidstack-deployment`: publicación, mapas, correo de WebAdmin y verificación del entorno.
- `liquidstack-github-actions`: automatización y comprobación de la revisión desplegada.
- Usa [`liquidstack-cookielad-gtm`](.codex/skills/liquidstack-cookielad-gtm/SKILL.md) para integrar o auditar CookieLad y Google Tag Manager en páginas públicas. Verifica el consentimiento, los permisos CSP y las solicitudes de medición por separado.
- `seo-content`: arquitectura y redacción SEO comunes.

Las skills sincronizadas por CORE son la fuente de verdad. Cada proyecto
derivado puede añadir skills propias sin modificar las gestionadas por CORE.
