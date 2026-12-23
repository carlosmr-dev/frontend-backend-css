# Frontend & Backend CSS

Manage public and dashboard CSS separately with preview and rollback.

[Carlos Martínez Romero](https://carlosmr.com) · GPL-2.0-or-later · WordPress 6.0+ · PHP 7.4+

## Uso

Ajustes → CSS personalizado. Guarda y activa cada editor por separado. Para recuperar el panel, abre `/wp-admin/?cmr_safe=1`. La vista previa necesita que la web admita marcos del mismo origen.

Instala el ZIP individual desde Plugins → Añadir plugin → Subir plugin. Para usar el código fuente, copia la carpeta del plugin en `wp-content/plugins/frontend-backend-css/`. No requiere compilación. Prueba primero en una web aislada.

## Usage and limitations

Settings > Custom CSS. Preview uses the home page or dashboard in an iframe. Restore swaps the previous saved CSS for the selected area. Open /wp-admin/?cmr_safe=1 to bypass admin CSS. The editor always bypasses it. Trusted administrators only. Remote URLs in your CSS may request third-party resources.

## Distribución

La versión 1.0.0 contiene el plugin y catálogos de español. El dominio de traducción es **frontend-backend-css**. El ZIP instalable debe tener una única carpeta raíz con ese nombre y excluir los archivos de desarrollo de .distignore. Conserva los archivos de licencia y las traducciones. Consulta [readme.txt](readme.txt) para los requisitos y el historial.

## Verificación

Comprueba activación y desactivación por separado, acceso con perfiles diferentes, traducciones y comportamiento con el tema activo. Repite Plugin Check con cada versión. No utilices datos reales para los ejemplos.
