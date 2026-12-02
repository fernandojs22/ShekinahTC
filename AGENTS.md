# SHEKINAH TC: instrucciones y planificación

## Nombre del proyecto

Usar «Shekinah TC» como nombre abreviado y «Shekinah Templo Central» cuando se escriba el nombre completo; no combinar «TC» y «Templo Central» en la misma denominación. Usar «ShekinahTC» cuando el formato técnico requiera una sola palabra. Conservar las rutas y cuentas existentes que no deban cambiar para evitar enlaces rotos.

## Objetivo y alcance

Crear por fases un sitio web en español para la Iglesia Cristiana Shekinah Templo Central. Debe dar la bienvenida a visitantes, explicar la iglesia y facilitar la visita, el contacto y el acceso a predicaciones. El público incluye personas nuevas, familias y miembros. La web de Vida & Gozo es la referencia favorita del pastor; úsala como inspiración, sin copiar textos ajenos ni presentar contenido inventado como oficial.

## Forma de trabajo y aprobaciones

- Antes de implementar, considerar objetivo, público, propuesta de valor, estructura, flujos, recursos, información faltante, identidad visual, restricciones y criterios de aprobación.
- Trabajar módulo por módulo. Documentar objetivo, alcance, elementos incluidos y excluidos, resultado, dependencias, pendientes, criterios y pruebas. Registrar fases futuras solo de forma general.
- No iniciar una fase importante posterior sin aprobación del usuario. No considerar completo un módulo hasta cumplir sus criterios y realizar las pruebas aplicables.
- Diferenciar contenido y funciones provisionales, demostraciones y pendientes de lo que realmente funciona. El usuario autoriza textos provisionales originales cuando falte información; identificarlos para revisión pastoral antes de publicarlos como oficiales.
- No inventar datos de contacto, horarios, nombres, historia ni creencias oficiales. Verificar cambios y confirmar con el usuario cuando corresponda.

## Decisiones y recursos

- El WordPress previo en `http://localhost:10013/` y la aplicación Local son solo referencia de menús; no trabajar sobre ese sitio. No usar Docker ni sustituir Playground por otra solución sin instrucciones del usuario.
- Instalación actual: `wordpress-playground/`, ejecutada con `npm start`, URL `http://127.0.0.1:9400/`. Playground usa SQLite y acceso automático de administrador; consultar `README.md` antes de ejecutarlo o compartirlo. No exponer esta configuración a internet. Para ngrok usar exclusivamente la vista previa de solo lectura en el puerto 9401 documentada en README.md, nunca el puerto 9400 con acceso automático de administrador. Verificar las restricciones antes de compartir.
- La carpeta `shekinahtc/` contiene fotografías, logos y una cabecera; no sobrescribirlos. El usuario identifica las fotografías `483922013_18393368155104545_6442044803137984118_n.jpg` como la pastora y `491433536_18398134270104545_3380540141404993573_n.jpg` como el pastor.
- Instagram: https://www.instagram.com/shekinahtc/ ; YouTube: https://youtube.com/@ishekinahtc . Referencias: https://www.vidaygozord.org/ , https://ciudaddegraciard.com/ , https://comunidadaliento.com/ y https://arcadenoerd.org/ .
- Datos observados en Instagram: pastores Rafael y Johvanna Trinidad de Cruz; avenida 27 de Febrero #332, Bella Vista, Santo Domingo; martes 7:30 p. m. y domingos 9:30 y 11:30 a. m. El canal de YouTube publicó el teléfono administrativo (809) 732-0024. Confirmar vigencia antes de publicar; no asumir que el número es WhatsApp.
- El TXT del audio es una transcripción automática sin revisión auditiva. No usarlo como prueba definitiva de contenido institucional.

## Estado actual y dependencias

Playground inicia y se configuraron nombre, lema y zona horaria. La portada reproduce la maqueta aprobada con imágenes generadas conceptuales y textos provisionales. El módulo 1 fue aprobado para comenzar, pero aún no está terminado: se implementaron la cabecera, la navegación y la portada basadas en la maqueta; el usuario aprobó y revisó el diseño. Se incorporó la edición del menú en WordPress y se verificaron contraste y teclado; siguen pendientes la prueba con lector de pantalla y guardar la captura real. Las páginas internas corresponden a módulos posteriores. No afirmar que está finalizado antes de la revisión y las pruebas pendientes. La instalación inicial de npm informó vulnerabilidades que requieren revisión; la persistencia y la migración deben verificarse con cambios reales.

### Módulo 1: fundamentos y navegación — diseño aprobado; cierre pendiente de verificación

- Objetivo y alcance: revisar la referencia existente de WordPress, definir estructura, identidad visual y navegación, y establecer una base coherente para escritorio y móvil. La referencia anterior no se modifica; el proyecto activo usa Playground.
- Incluye: dirección visual, cabecera, nombre y logo apropiados, navegación aprobada, accesibilidad básica, comprobación de enlaces y submenús.
- Excluye: desarrollar el resto de páginas, integrar pagos o publicar el sitio.
- Resultado esperado: propuesta de estructura y dirección visual, cabecera y navegación funcionales y consistentes, revisables en WordPress Playground. La aprobación visual corresponde a formatos grande y pequeño.
- Menú propuesto aprobado: Inicio; Nosotros (Quiénes somos, Misión, visión y valores, Lo que creemos, Pastores y líderes); Conéctate (Células de Gales, Ministerios, Escuela Bíblica, Escríbenos); Multimedia; Dádivas; Visítanos.
- Dependencias: instalación de Playground, contenido y recursos locales; preparar destinos coherentes y dejar visible cualquier contenido provisional o pendiente. No simular pagos o formularios funcionales.
- Aprobación y pruebas: verificar enlaces y submenús, teclado y foco visible, legibilidad y contraste, lector de pantalla según corresponda, escritorio y móvil. Guardar y mostrar captura real, documentar cambios y pendientes; solicitar aprobación para pasar a la siguiente fase importante.

### Módulo 2: bienvenida y visita — pendiente

- **Objetivo y alcance:** presentar la iglesia, una invitación clara y los datos necesarios para asistir.
- **Elementos incluidos:** mensaje de bienvenida, horarios, dirección e indicaciones relevantes para la visita.
- **Excluye:** funciones ajenas a la visita y el desarrollo de los módulos posteriores.
- **Resultado esperado:** una presentación que permita entender cómo y cuándo visitar la iglesia.
- **Dependencias y pendientes:** contar con horario, dirección y mensaje de bienvenida; marcar como provisional todo dato o texto que falte o requiera confirmación.
- **Aprobación y pruebas:** revisar contenido y propuesta visual; comprobar enlaces, legibilidad y adaptación móvil.

### Módulo 3: identidad y liderazgo — pendiente

- **Objetivo y alcance:** presentar historia, misión, visión, creencias y pastores según el contenido confirmado.
- **Elementos incluidos:** información institucional y fotografías autorizadas de liderazgo.
- **Excluye:** presentar biografías, historia o declaraciones doctrinales inventadas como oficiales.
- **Resultado esperado:** una sección institucional coherente y revisada por la iglesia.
- **Dependencias y pendientes:** nombres correctos, textos y autorización de uso de fotografías. Pueden prepararse textos provisionales identificados claramente, sujetos a revisión pastoral.
- **Aprobación y pruebas:** revisión editorial y pastoral de textos e imágenes; comprobar legibilidad y adaptación móvil.

### Módulo 4: comunidad y mensajes — pendiente

- **Objetivo y alcance:** mostrar los ministerios confirmados y facilitar el acceso a predicaciones o transmisiones.
- **Elementos incluidos:** contenido de ministerios y enlaces o recursos de YouTube aprobados.
- **Excluye:** presentar ministerios no confirmados o integraciones futuras como si ya existieran.
- **Resultado esperado:** acceso claro a la comunidad y a los mensajes disponibles.
- **Dependencias y pendientes:** lista real de ministerios y enlaces de YouTube.
- **Aprobación y pruebas:** revisar contenido y destinos; comprobar enlaces, presentación móvil y estados cuando no exista contenido disponible.

### Módulo 5: contacto y cierre — pendiente

- **Objetivo y alcance:** facilitar la ubicación y el contacto por los canales aprobados y revisar el sitio completo.
- **Elementos incluidos:** datos de ubicación y contacto, y revisión final de calidad.
- **Excluye:** formularios o integraciones no acordados y datos de contacto no verificados.
- **Resultado esperado:** un modo claro de contactar y un sitio revisado para la siguiente decisión del usuario.
- **Dependencias y pendientes:** confirmar datos de contacto y decidir entre formulario y enlaces directos. Si se incluye un formulario, definir antes privacidad, validación, estado de error y confirmación.
- **Aprobación y pruebas:** revisar accesibilidad, navegación, rendimiento y presentación móvil; probar los canales e interacciones efectivamente implementados.

## Dirección visual y accesibilidad

Mantener identidad coherente en colores, contraste, tipografía, imágenes, botones, espaciado y composición. Partir de los activos existentes y de la referencia favorita; definir la propuesta visual antes de ampliarla. Diseñar para diferentes pantallas, tamaños de texto, teclado y lectores de pantalla. Considerar carga, error, vacío y confirmación cuando correspondan. No activar modo oscuro automático si no se ha diseñado y probado para legibilidad. Evitar asumir necesidades idénticas para todas las personas de un grupo.

## Maquetas, recursos y capturas

Guardar maquetas originales y versiones para formatos grandes y pequeños cuando corresponda; conservar recursos y fuentes por separado, con nombres descriptivos, en `design/mockups/` y `design/assets/`, o estructura equivalente. Mantener alternativas separadas e integrar solo la aprobada. Una maqueta es referencia visual, no fuente definitiva de contenido o accesibilidad. Conservar composición aprobada y no inventar elementos al reproducirla sin consultar. No sobrescribir activos existentes sin autorización. Reutilizar iconos existentes adecuados.

Al modificar una pantalla: ejecutar el proyecto cuando sea posible, obtener una captura real, guardarla en la carpeta de capturas o maquetas y mostrarla en el chat. Nunca presentar una imagen generada como captura. Informar cualquier limitación para ejecutar o capturar.

## Guías, seguridad y documentación

Revisar las guías aplicables en `style-guides/`; si no existen, aplicar convenciones reconocidas y señalar su ausencia. Los nombres técnicos deben ser claros y preferiblemente en inglés; el texto visible, en español apropiado para República Dominicana. En flujos con éxito o error, comunicar estado y siguiente paso; conservar datos necesarios si hay fallos.

Para cuentas, datos personales, permisos o servicios: aplicar mínimo acceso y minimización, validar operaciones sensibles en el componente de confianza y considerar recuperación y eliminación. Revisar instrucciones de seguridad antes de integraciones, esquemas u operaciones sensibles. No presentar medidas no implementadas como garantías.

Mantener `README.md` y `CHANGELOG.md` acordes con el estado real desde las primeras pruebas. Por cada cambio de código del sitio web, crear un PDF nuevo en `aprendizaje/`, en español y nivel intermedio, conservando los anteriores. Explicar solicitud, cambios y pendientes; árbol del proyecto y mapa de archivos; funcionamiento, fragmentos con ruta, guías y reglas aplicadas, pruebas y limitaciones, e imágenes cuando aporten valor. En cambios existentes, representar eliminaciones en rojo tachado, adiciones en verde y contexto en negro; archivos o bloques totalmente nuevos en negro. No se requiere PDF para cambios de documentación, instrucciones, configuración del entorno ajena al código del sitio ni si el único cambio es crear una imagen.

Cuando un cambio se realice en el administrador de WordPress y el PDF de cambios de código corresponda, incluir capturas reales de las pantallas administrativas relevantes, si se pueden obtener, y explicar en español la ruta de menús y los pasos para que una persona principiante pueda reproducirlo. No mostrar contraseñas, datos personales ni información sensible; si no es posible capturar o incorporar una pantalla, indicar la limitación. Esta preferencia no amplía los casos en que se debe generar un PDF.

Al cerrar cada módulo indicar qué se implementó, pruebas y resultados, pendientes, y ubicación de captura y PDF cuando correspondan. Esperar aprobación antes de la siguiente fase importante.
