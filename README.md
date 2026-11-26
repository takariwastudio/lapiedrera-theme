# La Piedrera — WordPress Theme

Tema autogestionable desarrollado a medida para **La Piedrera** sobre **Gutenberg + ACF Pro**, con despliegue y alertas de actualización automáticas conectadas directamente a GitHub (`takariwastudio/lapiedrera-theme`).

## Características Base

1. **Actualización automática desde GitHub en cada push (`main`)**:
   - El workflow [`.github/workflows/release.yml`](.github/workflows/release.yml) incrementa automáticamente la versión patch en `style.css` (ej. `1.0.0` -> `1.0.1`), genera un paquete limpio `lapiedrera-theme.zip` y publica un **GitHub Release** en cada push a `main`.
   - Si cambias manualmente `Version:` en `style.css` antes de hacer push (ej. a `1.1.0` o `2.0.0`), el workflow respeta tu versión sin sobre-incrementarla.
   - En WordPress, [`inc/class-github-updater.php`](inc/class-github-updater.php) sincroniza contra GitHub Releases (y contra `style.css` en `main` como respaldo sin límite de API), disparando la alerta de actualización en el Dashboard y normalizando siempre el nombre de carpeta (`lapiedrera-theme`).
   - Incluye el botón **"Sincronizar GitHub"** en la barra superior de administración de WordPress para comprobar actualizaciones al instante tras hacer un push.

2. **Plugins Base Soportados e Integrados**:
   - **Advanced Custom Fields PRO (ACF Pro)**: Bloques reutilizables para Gutenberg, páginas de opciones globales (*Cabecera, Pie de Página, Contacto y Redes*) y sincronización automática en [`acf-json/`](acf-json/).
   - **Contact Form 7**: Limpieza automática de `<p>`/`<br>`, estilos base y carga dinámica de formularios en cualquier campo select de ACF llamado `cf7_form_id`.
   - **Flamingo**: Almacenamiento de envíos en base de datos accesible para Administradores y Editores.
   - **WP Mail SMTP**: Detección y verificación en el panel de plugins requeridos.

3. **Arquitectura de Bloques Reutilizables (`/blocks/`)**:
   - Cualquier carpeta creada dentro de `/blocks/{nombre-del-bloque}/` que contenga un `block.json` (sin `_` inicial) es registrada automáticamente en la categoría **"La Piedrera — Bloques"** de Gutenberg junto con su `style.css` y `script.js`.
   - Puedes duplicar [`blocks/_base-template/`](blocks/_base-template/) para iniciar cada nuevo bloque reutilizable.

## Instalación Inicial en WordPress

1. Descarga el archivo `lapiedrera-theme.zip` desde la sección **Releases** de este repositorio en GitHub (o comprime esta carpeta como `lapiedrera-theme.zip`).
2. En WordPress ve a **Apariencia > Temas > Añadir nuevo > Subir tema**, sube el ZIP y actívalo.
3. Instala y activa los 4 plugins base desde el aviso guiado del Escritorio (**ACF Pro**, **Contact Form 7**, **Flamingo** y **WP Mail SMTP**).
4. A partir de ese momento, cada `git push origin main` disparará automáticamente la alerta de actualización dentro del Dashboard de WordPress.
