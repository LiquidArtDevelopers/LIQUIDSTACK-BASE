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

Las instrucciones operativas viven en `.codex/skills`:

- `dev-stack`: desarrollo y recursos LiquidStack.
- `liquidstack-module-operations`: activación y operación de WebAdmin, Blog y Commerce.
- `liquidstack-resource-migration`: promoción entre un consumidor y CORE.
- `seo-content`: arquitectura y redacción SEO comunes.

Las skills sincronizadas por CORE son la fuente de verdad. Cada proyecto
derivado puede añadir skills propias sin modificar las gestionadas por CORE.
