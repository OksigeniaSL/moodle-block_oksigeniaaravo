# Horas de soporte (Oksigenia Aravo)

Un bloque de Moodle que le enseña a la gestión de un cliente de alojamiento en qué se va su tiempo de soporte, en su
propio Moodle y solo de lectura:

- la **bolsa de horas**: compradas, gastadas y restantes;
- las **intervenciones incluidas** del mes y si ya se han usado;
- el **registro de trabajos**: fecha, qué se hizo, tiempo y cómo cuenta, con descarga en CSV y Excel.

Los datos no viven en Moodle. Un **registro central** los guarda y hace las cuentas; el bloque lee una instantánea por
HTTPS, conserva una copia local para seguir funcionando cuando el central no responde («Actualizado a las…») y nunca
escribe. Nadie apunta trabajos desde Moodle.

*Aravo* es «hora» en guaraní.

## Quién lo ve

Quien tenga la capacidad `block/oksigeniaaravo:view`, concedida por defecto al arquetipo `manager`, de modo que un rol
de gestión lo ve y los alumnos no. El bloque se añade al Área personal. El enlace al registro central se muestra solo a
los administradores del sitio.

El bloque no sale en la app de Moodle: las horas de soporte se consultan en el navegador, también en el móvil, donde la
tarjeta y el registro se adaptan a la pantalla.

## En «Tu trabajo»

Si el sitio tiene [«Tu trabajo» (Oksigenia Tembiapo)](https://github.com/OksigeniaSL/moodle-block_oksigeniatembiapo#readme),
el bloque del Área personal donde cada servicio del sitio tiene su puerta, las horas de soporte ponen la suya (versión 2
del contrato), para las mismas personas que ven el bloque:

- la puerta lleva al registro;
- su estado, en una línea corta con dos cifras: lo que queda en la bolsa y cuántos trabajos se han hecho esta semana o,
  en una semana sin ninguno todavía, las intervenciones del mes;
- un aviso, para hoy, cuando la bolsa se agota o el sitio llega a un límite de su plan (usuarios activos o disco).

Lee solo la copia local, nunca la red, y sin «Tu trabajo» instalado nadie la llama.

## La puerta de acceso

Opcional, y apagada hasta que se configura. Las cuentas del proveedor en el sitio, una por persona, están suspendidas
mientras la puerta está cerrada y tienen su rol solo mientras está abierta, y cada visita queda escrita. El sitio es del
cliente: la abre el cliente, o se abre sola el día acordado antes.

- **La abre el cliente** desde la tarjeta o desde la página de las visitas: para qué (algo que ha pedido, la revisión,
  otra cosa, con una nota si quiere) y cuánto rato (1, 2 o 4 horas). Se cierra sola al acabar el tiempo, o cuando la
  cierra él.
- **Una visita acordada** se pone desde el servidor
  (`php blocks/oksigeniaaravo/cli/door.php --plan="2026-12-15 09:00" --hours=2`). El cliente la ve venir en la tarjeta y
  puede moverla, y se abre y se cierra sola.
- **La revisión del mes** se pone una vez, como regla
  (`php blocks/oksigeniaaravo/cli/door.php --monthly="first tuesday 10:00" --hours=2`): la semana del mes (de la primera
  a la cuarta, o la última), el día y la hora del sitio. Nadie la planifica mes a mes: la visita siguiente se pone sola,
  de una en una, y la del mes que viene aparece en cuanto esta se ha abierto. La tarjeta dice que vuelve cada mes; mover
  una mueve solo esa. Sin `--reason`, cada una dice «Revisión de» y su mes; `--monthly=off` quita la regla.
- **En una emergencia** la abre el proveedor desde el servidor
  (`php blocks/oksigeniaaravo/cli/door.php --open --reason="..." --hours=2`), y a la gente del cliente se le avisa en el
  momento.
- **La página de las visitas** va por meses: quién entró, quién abrió la puerta, para qué, cuánto rato y qué hizo la
  cuenta mientras estuvo abierta, como resumen de los registros del sitio. También las visitas acordadas que nadie abrió
  a tiempo. Descarga en CSV y Excel.
- **Cada visita cerrada lleva un sello** con la huella de la anterior, y la gente del cliente recibe un mensaje con la
  visita y su sello. La cadena enseña una visita cambiada después por su cuenta. No prueba que nadie tocara nada: quien
  tenga la base de datos puede rehacer la cadena entera, pero no los mensajes ya enviados.
- **Un administrador del sitio nunca es una cuenta de la puerta**, porque la puerta lo suspendería; si el ajuste nombra
  uno, o un nombre que no es de nadie, la tarjeta lo dice. Cuando el administrador principal, con el que corren las
  órdenes de consola y el cron, tiene la autenticación «nologin», la página de las visitas lo nombra: lo que se hace
  desde el servidor queda a nombre de esa cuenta, que no puede entrar por la web.
- **Entrar en el servidor** (SSH) no pasa por esta puerta. El servidor puede apuntar aquí cada entrada, eso sí, como una
  visita propia: quién entró, con qué clave, desde dónde, cuándo y para qué. A la gente del cliente se le avisa al
  empezar, y al acabar se sella en la misma cadena y se manda como cualquier visita. No abre la puerta, y puede coincidir
  con la puerta abierta. Sin eso, la tarjeta y la página dicen que el servidor va aparte. Lo del servidor (preguntar para
  qué, guardar las entradas mientras el sitio está caído) lo hace el servidor; el bloque recibe tres órdenes:

  ```
  php blocks/oksigeniaaravo/cli/door.php --server-open --ref=<sesión> --at=<hora unix> --from=<IP> --key=SHA256:...
      [--who=<usuario>] [--command="..."] [--queued]
  php blocks/oksigeniaaravo/cli/door.php --server-reason --ref=<sesión> --reason="..."
  php blocks/oksigeniaaravo/cli/door.php --server-close --ref=<sesión> --at=<hora unix> [--lost] [--queued]
  ```

  `--ref` es el identificador que da el servidor a la sesión, así que la misma orden dos veces no hace nada la segunda.
  `--queued` dice que el sitio estaba caído y llega tarde; `--lost`, que la sesión se cortó y la hora es la última que se
  sabe. Salen con 0 cuando queda apuntado, ahora o antes; con 2 cuando se rechaza para siempre; con cualquier otro valor
  cuando se puede volver a intentar más tarde.

La abre y la cierra quien tiene `block/oksigeniaaravo:door` (el arquetipo `manager`); las cuentas del proveedor, nunca.
Dos mensajes, que cada persona enciende o apaga en sus preferencias: la puerta abierta sola o en una emergencia, o
alguien que ha entrado en el servidor; y una visita o una entrada al servidor terminada, con su sello.

## Sugerencias y «No entiendo algo»

La tarjeta, el registro y la página de las visitas llevan el botón de «Sugerencias», la pieza común de los plugins de
Oksigenia: una idea o algo que no funciona, con la captura de la pantalla marcada encima, o una duda sobre una parte que
no se entiende. Cada parte de estas pantallas tiene su nombre y su ayuda, que sale primero; las dudas le llegan a quien
lleva la plataforma, y lo que es de la herramienta y no del sitio se puede pasar al proveedor. La página
`blocks/oksigeniaaravo/proposals.php` las reúne, para los administradores del sitio y quien tenga
`block/oksigeniaaravo:proposals`.

## Requisitos

- Moodle 4.5 a 5.3.
- PHP 8.1 o posterior.
- Opcional: «Tu trabajo» (Oksigenia Tembiapo), para la puerta en él.
- Salida HTTPS hacia el registro central.

## Instalación

Copia el plugin en `blocks/oksigeniaaravo` y termina la instalación como administrador. Después, en
*Administración del sitio → Extensiones → Bloques → Horas de soporte*, indica la dirección del registro central y, si el
registro lo pide, una clave de acceso. Añade el bloque al Área personal.

## Ajustes

| Ajuste | Qué hace |
|---|---|
| Dirección del registro central | La dirección HTTPS completa de la que lee el bloque. |
| Clave de acceso | Opcional. Solo para un servidor que el registro no reconozca por su IP. |
| Nombre del proveedor | El título del bloque cuando el central no envía uno. |
| Cuentas del proveedor | Los nombres de usuario de las cuentas del proveedor, una por persona, separados por comas. Vacío: no hay puerta. Se suspenden siempre que la puerta está cerrada. |
| Rol mientras la puerta está abierta | El rol que esas cuentas tienen en todo el sitio mientras está abierta; se les quita al cerrarse. |
| Entradas al servidor | Márcalo cuando el servidor apunta aquí sus entradas, para que la puerta y la página de las visitas lo digan. |
| Refrescar al abrir | Al abrir el registro, si la copia local es más antigua que estos minutos, se vuelve a leer. |

Una tarea programada refresca además la copia local en segundo plano.

## Privacidad

El bloque conserva una copia local de los datos de soporte que guarda el registro central externo y los muestra; esa copia
no lleva datos personales de los usuarios del sitio. La puerta de acceso, si se configura, guarda sus visitas en el sitio:
quién abrió la puerta, cuándo, para qué y qué hizo la cuenta del proveedor mientras estuvo abierta; y, de cada entrada al
servidor, quién del proveedor entró, con qué clave y desde qué dirección. Las sugerencias guardan lo que cada persona
propuso o preguntó, con la captura de la pantalla; lo que se pasa al proveedor va sin su nombre ni su correo. Consulta el
proveedor de privacidad para la declaración.

## Licencia

GNU GPL v3 o posterior. Copyright Oksigenia SL.
