# SHEKINAH TC: sitio web

Entorno de desarrollo local para la Iglesia Cristiana Shekinah TC - Templo Central. WordPress se ejecuta mediante WordPress Playground, con PHP WebAssembly y base de datos SQLite persistente en `wordpress-playground/wp-content/database/`. Este entorno es para desarrollo y no está publicado.

## Requisitos y ejecución

Se requiere Node.js 20.18 o superior y npm. Desde esta carpeta, ejecutar `npm ci` y luego `npm start`. Abrir http://127.0.0.1:9400/; detener el servidor con Ctrl+C. El arranque incluye acceso automático de administrador; no expongas directamente el puerto 9400. Para compartir, usa la vista de solo lectura indicada abajo.

## Estado y limitaciones

La instalación inicial está disponible con el nombre de la iglesia y la zona horaria de Santo Domingo; el tema Shekinah TC reproduce la maqueta aprobada con cabecera, portada y navegación adaptables. Las imágenes son generadas y conceptuales. Las páginas internas de contenido siguen pendientes y enlazan a un aviso provisional. El tema usa una plantilla inicial y todavía no presenta páginas individuales. Playground usa SQLite en vez de MySQL: la migración a un alojamiento convencional requiere exportación y pruebas. No borrar `wordpress-playground/wp-content/database/` ni las imágenes subidas: contienen los datos del sitio. El primer arranque requiere red. Se ha observado una advertencia de dependencias en npm audit pendiente de revisión. No se encontró una carpeta `style-guides/` en este proyecto.

## Administración del menú

En WordPress, abre Apariencia → Menús y edita «Navegación principal SHEKINAH TC». La cabecera muestra dos niveles: elementos principales y un nivel de submenús. Las opciones padre con submenú sirven para desplegarlo; sus enlaces individuales se gestionan como elementos hijos. Los enlaces a páginas no creadas muestran el aviso en preparación.

## Compartir temporalmente con ngrok

La vista compartida es pública para cualquier persona que conozca la URL. Es una vista de solo lectura de la portada, no el administrador. `scripts/public-preview.cjs` sirve únicamente la portada y los recursos del tema permitidos, rechaza métodos distintos de GET y HEAD y no entrega las rutas de administración. No uses este mecanismo como sustituto de una revisión de seguridad de producción.

1. En una terminal, desde esta carpeta, inicia WordPress y mantenlo abierto:

   ```bash
   npm start
   ```

   La vista local de administración está en `http://127.0.0.1:9400/`. Si ya está iniciado, no lo vuelvas a arrancar.

2. En una segunda terminal, desde esta carpeta, inicia la vista de solo lectura:

   ```bash
   npm run preview:public
   ```

   Comprueba la portada en `http://127.0.0.1:9401/`. El puerto 9401 solo escucha en localhost.

3. En una tercera terminal, inicia el túnel hacia la vista de solo lectura:

   ```bash
   ngrok http 9401
   ```

   Comparte la dirección HTTPS que ngrok muestre en `Forwarding`. La URL puede cambiar al reiniciar. La versión gratuita puede mostrar una pantalla de ngrok antes de entrar; el visitante debe pulsar «Visit Site». El sitio solo estará disponible mientras los tres procesos sigan activos y el equipo tenga conexión.

4. Para detenerlo, pulsa `Ctrl+C` en la terminal de ngrok; después, si ya no los necesitas, detén del mismo modo la vista previa y WordPress. Si los procesos fueron iniciados desde otra aplicación, ciérralos desde esa aplicación o desde Monitor de Actividad.

Las rutas de administración, inicio de sesión, API y otros archivos fuera de la lista permitida responden 404 en la vista pública; las solicitudes de escritura responden 405. Las secciones de páginas interiores y formularios aún no forman parte de esta vista. No apuntes ngrok al puerto 9400: el servidor local habilita el acceso automático de administrador.
