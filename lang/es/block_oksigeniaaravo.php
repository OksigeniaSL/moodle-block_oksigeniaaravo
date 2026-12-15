<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Cadenas de block_oksigeniaaravo.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['doorhournow'] = 'la acordada';
$string['pluginname'] = 'Horas de soporte (Oksigenia Aravo)';

// Capacidades.
$string['oksigeniaaravo:addinstance'] = 'Añadir un bloque de horas de soporte';
$string['oksigeniaaravo:myaddinstance'] = 'Añadir un bloque de horas de soporte al área personal';
$string['oksigeniaaravo:view'] = 'Ver las horas de soporte: el bloque, el registro y la descarga';

// Ajustes.
$string['centralendpoint'] = 'Dirección del registro central';
$string['centralendpoint_desc'] = 'La dirección HTTPS completa de la que el bloque lee los datos de soporte.';
$string['centraltoken'] = 'Clave de acceso (opcional)';
$string['centraltoken_desc'] = 'Solo hace falta para un servidor que el central no reconozca por su IP. En un servidor gestionado, déjala vacía.';
$string['provider'] = 'Nombre del proveedor';
$string['provider_desc'] = 'Se muestra como título del bloque cuando el central no envía uno, por ejemplo «Soporte de Oksigenia».';
$string['pagettl'] = 'Refrescar al abrir (minutos)';
$string['pagettl_desc'] = 'Al abrir el registro, si la copia local es más antigua que esto, se vuelve a leer del central.';

// Tarea programada.
$string['task_refresh'] = 'Leer las horas de soporte del registro central';

// Un mes y un año, como formato de fecha para userdate (%B es el nombre del mes).
$string['monthyearformat'] = '%B de %Y';

// Duraciones. Entre la cifra y su unidad va un espacio duro (U+00A0), para que nunca se partan en dos líneas.
$string['durationhm'] = '{$a->h} h {$a->m} min';
$string['durationh'] = '{$a->h} h';
$string['durationm'] = '{$a->m} min';

// Bloque y registro.
$string['blocktitle'] = 'Horas de soporte';
$string['subtitle'] = 'El tiempo de soporte dedicado a tus servicios. Solo lo ve la gestión';
$string['bagtitle'] = 'Bolsa de horas';
$string['bagline'] = 'Quedan {$a->remaining} de {$a->purchased} y se han usado {$a->used}';
$string['bagof'] = 'de {$a}';
$string['bagstatuslow'] = 'Saldo bajo';
$string['bagstatusempty'] = 'Bolsa agotada';
$string['couldnotupdate'] = 'No se han podido actualizar los datos; se muestra la última copia.';
$string['includedtitle'] = 'Incluido sin coste';
$string['recenttitle'] = 'Últimos trabajos';
$string['fullregister'] = 'Registro completo';
$string['updatedat'] = 'Actualizado el {$a->date} a las {$a->time}';
$string['credit'] = 'Aravo, de Oksigenia';
$string['creditline'] = 'Aravo, de Oksigenia: https://oksigenia.com';
$string['nodatayet'] = 'Aquí saldrán las horas de soporte de tu plataforma: la bolsa, las intervenciones del mes y cada trabajo hecho. Aparecen solas en cuanto llega el primer dato del registro de soporte.';
$string['nodatayetfailed'] = 'La última lectura del registro central no ha funcionado ({$a}); se vuelve a intentar sola cada 15 minutos.';
$string['nodatayetsettings'] = 'Abrir los ajustes';
$string['nodatayetsetup'] = 'Para empezar, falta la dirección del registro central en los ajustes del bloque.';
$string['registertitle'] = 'Horas de soporte';
$string['summarytitle'] = 'Por mes';
$string['worktitle'] = 'Registro de trabajos';
$string['downloadregister'] = 'Descargar el registro';
$string['monthtotal'] = '{$a} en total';
$string['partinterventions'] = 'Intervenciones';
$string['centraladmin'] = 'Abrir en el registro central (administradores)';

// Tarjeta plegable.
$string['summarybag'] = '{$a} en la bolsa';
$string['summarymonth'] = 'Intervenciones de {$a->month}: {$a->used} de {$a->allowed}';
$string['summarymonthnext'] = 'intervenciones de {$a->month}: {$a->used} de {$a->allowed}';
$string['summarydefault'] = 'Ver el soporte dedicado';
$string['cardintro'] = 'Esto solo lo ve la gestión de la plataforma: el tiempo de soporte que dedicamos a tus servicios.';

// La puerta en «Tu trabajo» (block_oksigeniatembiapo).
$string['alertbagempty'] = 'La bolsa de horas está agotada';
$string['alertlimitdisk'] = 'El disco ha llegado al límite del plan: {$a}';
$string['alertlimitusers'] = 'Los usuarios activos han llegado al límite del plan: {$a}';
$string['doorbaglow'] = 'Saldo bajo: {$a} en la bolsa';
$string['doormonth'] = '{$a->used} de {$a->allowed} intervenciones de {$a->month}';
$string['doorweek'] = '{$a} trabajos esta semana';
$string['doorweekone'] = '1 trabajo esta semana';

// Sin coste: incluido (el contrato) y cortesía (a criterio de Oksigenia).
$string['includednotbag'] = 'No descuenta de tu bolsa';
$string['includedplan'] = 'Lo incluido en tu plan';
$string['includedmonth'] = 'En {$a}';
$string['includedsince'] = 'Desde el {$a}';
$string['courtesytitle'] = 'Cortesía';
$string['courtesynote'] = 'Fuera del contrato y sin cargo';
$string['courtesylatest'] = 'La última';

// Uso del plan.
$string['usagetitle'] = 'Uso del plan';
$string['usageusers'] = 'Usuarios activos (30 días)';
$string['usageusersof'] = '{$a->used} de {$a->limit}';
$string['usagedisk'] = 'Disco';
$string['usagediskof'] = '{$a->used} GB de {$a->limit} GB';
$string['percentformat'] = '{$a} %';

// Las intervenciones incluidas del mes.
$string['interventionstitle'] = 'Intervenciones incluidas';
$string['interventionline'] = 'Intervenciones de {$a->month}: {$a->used} de {$a->allowed}';
$string['interventionmonth'] = 'Intervenciones de {$a}';

// Tablas.
$string['nofn'] = '{$a->a} de {$a->b}';
$string['colmonth'] = 'Mes';
$string['colinterventions'] = 'Intervenciones incluidas';
$string['colbag'] = 'Bolsa';
$string['coloutofbag'] = 'Fuera de bolsa';
$string['colmaintenance'] = 'Mantenimiento';
$string['coldate'] = 'Fecha';
$string['coldescription'] = 'Trabajo';
$string['colminutes'] = 'Minutos';
$string['coltype'] = 'Cómo cuenta';
$string['colincluded'] = 'Incluida';
$string['colreference'] = 'Referencia';

// Tipos de trabajo.
$string['type_included'] = 'Intervención incluida';
$string['type_bag'] = 'Con cargo a la bolsa';
$string['type_out_of_bag'] = 'Fuera de bolsa';
$string['type_maintenance'] = 'Mantenimiento del plan';
$string['type_courtesy'] = 'Cortesía';

// Privacidad.
$string['privacy:metadata:central_registry'] = 'El bloque muestra los datos de soporte que guarda el registro central de Oksigenia y conserva una copia local para funcionar cuando el central no responde. No guarda datos personales de los usuarios del sitio.';
$string['privacy:metadata:central_registry:site'] = 'Se envía la dirección del sitio para que el central sepa qué cliente pregunta.';

// La puerta de acceso con reloj.
$string['door'] = 'Puerta de acceso';
$string['door_desc'] = 'Tu proveedor entra en este sitio con una cuenta por persona, suspendidas, sin sesión y sin rol hasta que abres la puerta un rato. Se cierra sola.';
$string['dooraccounts'] = 'Cuentas del proveedor';
$string['dooraccounts_desc'] = 'Nombres de usuario de las cuentas del proveedor en este sitio, una por persona, separados por comas. Mientras esté vacío, no hay puerta. <strong>El complemento suspende estas cuentas siempre que la puerta está cerrada</strong>, así que no pongas la de nadie más. Las de administrador del sitio no cuentan.';
$string['doorallvisits'] = 'Todas las visitas';
$string['dooralreadyopen'] = 'La puerta ya está abierta.';
$string['doorbadrequest'] = 'Esa puerta no se puede abrir así.';
$string['doorbroken'] = 'La puerta de acceso no funciona: ninguna de las cuentas puestas se puede cerrar ({$a}).';
$string['doorbusy'] = 'Inténtalo de nuevo en un momento.';
$string['doorchainbroken'] = 'La visita n.º {$a} no cuadra con su sello: algo se cambió después de cerrarse.';
$string['doorchainone'] = 'El sello de la visita cuadra con sus datos.';
$string['doorchainwhole'] = 'Los sellos de las {$a} visitas cuadran entre sí.';
$string['doorchangeday'] = 'Cambiar el día';
$string['doorclosed'] = 'La puerta está cerrada';
$string['doorclosenow'] = 'Cerrar la puerta ya';
$string['doorcloses'] = 'y se cierra sola a las {$a}';
$string['doorclosing'] = 'Cerrándose…';
$string['doorcol_actions'] = 'Acciones';
$string['doorcol_agreed'] = 'Acordada para';
$string['doorcol_closed'] = 'Se cerró';
$string['doorcol_hash'] = 'Huella';
$string['doorcol_how'] = 'Cómo se cerró';
$string['doorcol_kind'] = 'Para qué';
$string['doorcol_opened'] = 'Se abrió';
$string['doorcol_openedby'] = 'Quién la abrió';
$string['doorcol_people'] = 'Quién entró';
$string['doorcol_reason'] = 'Motivo';
$string['doordayformat'] = '%A %d de %B';
$string['doordone'] = '{$a} acciones';
$string['doordoneone'] = '1 acción';
$string['doordownload'] = 'Descargar las visitas';
$string['doorempty'] = 'La puerta todavía no se ha abierto. Cada visita quedará aquí, escrita y sellada.';
$string['doorfile'] = 'visitas';
$string['doorhow_client'] = 'La cerró la gestión';
$string['doorhow_missed'] = 'No se abrió';
$string['doorhow_provider'] = 'La cerró {$a}';
$string['doorhow_timer'] = 'La cerró el reloj';
$string['doorhowlong'] = '¿Cuánto rato? Al elegirlo se abre.';
$string['doorinside'] = '{$a} ha entrado';
$string['doorjustclosed'] = 'La acabas de cerrar: las cuentas están suspendidas y sin sesión.';
$string['doorkind_emergency'] = 'Una emergencia';
$string['doorkind_other'] = 'Otra cosa';
$string['doorkind_requested'] = 'Algo que he pedido';
$string['doorkind_review'] = 'La revisión';
$string['doorlast'] = 'La última vez, el {$a->day}, {$a->spent}: «{$a->reason}». {$a->how}.';
$string['doorlastmissed'] = 'La acordada para el {$a->day} a las {$a->time}, «{$a->reason}», no se abrió.';
$string['doormissed'] = 'Estaba acordada de {$a->from} a {$a->to}.';
$string['doormonthone'] = '1 visita, con la puerta abierta {$a}';
$string['doormonthtotal'] = '{$a->n} visitas, con la puerta abierta {$a->spent}';
$string['doornext'] = 'Se abre sola el {$a->day} a las {$a->time} y se cierra a las {$a->until}, para «{$a->reason}».';
$string['doornoaccount'] = 'Las cuentas del proveedor no están configuradas.';
$string['doornobody'] = 'Las cuentas de {$a} están suspendidas: nadie puede entrar con ellas.';
$string['doornobodycame'] = 'No consta que entrara nadie';
$string['doornobodyelse'] = 'Las demás cuentas de {$a} están suspendidas: nadie puede entrar con ellas.';
$string['doornotclosed'] = 'Esta puerta no cierra «{$a}»: es cuenta de administración del sitio y entra sin pasar por ella.';
$string['doornotfound'] = 'No hay ninguna cuenta «{$a}»: si el nombre está mal escrito, esta puerta no cierra la cuenta de verdad.';
$string['doornote'] = 'Apunta qué, si quieres';
$string['doornothing'] = 'Los registros no recogen ninguna acción suya.';
$string['doornotice_emergency'] = 'Tu proveedor ha abierto la puerta de acceso por una emergencia: {$a->reason}. Se cierra sola el {$a->until}.';
$string['doornotice_review'] = 'La puerta de acceso se ha abierto para lo acordado: {$a->reason}. Se cierra sola el {$a->until}.';
$string['doornotice_subject'] = 'La puerta de acceso se ha abierto';
$string['doornotyet'] = 'Todavía no consta que haya entrado nadie';
$string['dooropen'] = 'La puerta está abierta';
$string['dooropenedby'] = 'la abrió {$a->name} a las {$a->time}';
$string['dooropenedbypast'] = 'la abrió {$a->name}';
$string['dooropenedplan'] = 'se abrió sola a las {$a}, el día acordado';
$string['dooropenedplanpast'] = 'se abrió sola, el día acordado';
$string['dooropenedserver'] = 'la abrió {$a->provider} a las {$a->time}; te avisamos en ese momento';
$string['dooropenedserverpast'] = 'la abrió {$a->provider} desde el servidor; te avisamos a las {$a->time}';
$string['dooropenit'] = 'Abrir la puerta';
$string['doorpast'] = 'Esa hora ya ha pasado.';
$string['doorpromise'] = 'Al acabar ese rato se cierra sola: las cuentas quedan suspendidas y sin sesión.';
$string['doorprovider'] = 'el proveedor';
$string['doorrole'] = 'Rol mientras la puerta está abierta';
$string['doorrole_desc'] = 'El rol que tiene la cuenta en todo el sitio mientras la puerta está abierta. Se le quita al cerrarse.';
$string['doorscope'] = 'Esta puerta es la de nuestras cuentas en tu plataforma. Las entradas al servidor no pasan por aquí; los trabajos que hacemos en él se apuntan en el registro.';
$string['doorscopeserver'] = 'En los registros de actividad de tu plataforma, lo que hacemos desde el servidor sale a nombre de «{$a}», una cuenta que no puede entrar por la web.';
$string['doorscopeshort'] = 'Es la puerta de nuestras cuentas; el servidor va aparte.';
$string['doorseal'] = 'Sello n.º {$a}';
$string['doorsealed'] = 'Visita n.º {$a->number}: {$a->reason}

Se abrió: {$a->opened}
Se cerró: {$a->closed}. {$a->how}.
Quién entró: {$a->who}
Acciones en los registros: {$a->actions}

Su huella: {$a->hash}

Guarda este mensaje. En la página de las visitas, esta visita tiene que llevar esta misma huella: si un día lleva otra o la visita no está, se cambió o se quitó después de cerrarse.';
$string['doorsealed_subject'] = 'La puerta de acceso se ha cerrado: visita n.º {$a}';
$string['doorsealhash'] = 'Su huella';
$string['doorsealhelp'] = 'La huella sale de los datos de la visita y de la huella de la anterior. Si se cambia una visita y no se rehacen todas las de después, deja de cuadrar. Al acabar cada visita, la huella se envía también a quien lleva la puerta: compárala con la de ese mensaje.';
$string['doorsealkey'] = 'La clave con la que entró';
$string['doorsealprev'] = 'La huella de la visita anterior';
$string['doorseconds'] = '{$a} s';
$string['doorsetadmin'] = 'La puerta no cierra estas cuentas, porque son de administración del sitio: {$a}';
$string['doorsetmissing'] = 'No hay ningún usuario con estos nombres: {$a}';
$string['doorsomeone'] = 'alguien de la gestión';
$string['doorspent'] = '{$a->spent} de {$a->planned}';
$string['doortag_broken'] = 'No cuadra';
$string['doortag_emergency'] = 'Emergencia';
$string['doortag_missed'] = 'No se abrió';
$string['doortag_now'] = 'Ahora mismo';
$string['doortimes'] = '{$a->from} a {$a->to}';
$string['doorunknown'] = 'No se sabe qué hizo: al cerrarse la puerta, la plataforma no tenía registros que leer.';
$string['dooruntil'] = 'hasta las {$a}';
$string['doorvisits'] = 'Visitas';
$string['doorvisitslink'] = 'Ver las visitas de {$a}';
$string['doorvisitstitle'] = 'Las visitas de {$a}';
$string['doorwhatfor'] = '¿Para qué?';
$string['doorwhichday'] = '¿Qué día?';
$string['doorwhichhour'] = '¿A qué hora? Al elegirla queda cambiado.';
$string['event_door_closed'] = 'Puerta de acceso cerrada';
$string['event_door_opened'] = 'Puerta de acceso abierta';
$string['messageprovider:doornotice'] = 'La puerta de acceso del proveedor';
$string['messageprovider:doorsealed'] = 'Cada visita por la puerta de acceso del proveedor, con su huella';
$string['oksigeniaaravo:door'] = 'Abrir y cerrar la puerta de acceso del proveedor';
$string['privacy:metadata:door'] = 'Las visitas por la puerta de acceso del proveedor.';
$string['privacy:metadata:door:openedat'] = 'Cuándo se abrió la puerta.';
$string['privacy:metadata:door:openedby'] = 'Quién del sitio abrió la puerta.';
$string['privacy:metadata:door:reason'] = 'Para qué se abrió la puerta.';
$string['privacy:metadata:door:summary'] = 'Lo que hizo la cuenta del proveedor con la puerta abierta; en una entrada al servidor, la persona del proveedor que entró, su clave y la dirección desde la que entró.';
$string['task_door'] = 'El reloj de la puerta de acceso';
$string['doorcol_command'] = 'Orden';
$string['doorcol_from'] = 'Desde dónde';
$string['doorcol_key'] = 'Clave';
$string['doorcol_queued'] = 'Con la plataforma caída';
$string['doorhow_lost'] = 'La sesión se cortó; la hora del final es aproximada';
$string['doorhow_server'] = 'Salió del servidor';
$string['doorkind_server'] = 'Una entrada al servidor';
$string['doornotice_server'] = '{$a->who} ha entrado en el servidor de tu plataforma el {$a->time}, desde {$a->from}.';
$string['doornotice_serverafter'] = 'Cuando salga, te llegará la entrada con su motivo y su huella.';
$string['doornotice_servercommand'] = 'Ha entrado sin terminal, para ejecutar: {$a}';
$string['doornotice_serverqueued'] = 'La plataforma estaba caída: te avisamos ahora que ha vuelto.';
$string['doornotice_serversubject'] = 'Alguien ha entrado en el servidor de tu plataforma';
$string['doorsealed_keep'] = 'Guarda este mensaje. En la página de las visitas, esta entrada tiene que llevar esta misma huella: si un día lleva otra o la entrada no está, se cambió o se quitó después de apuntarse.';
$string['doorsealed_server'] = 'Entrada al servidor n.º {$a->number}: {$a->reason}

Quién: {$a->who}
Desde: {$a->opened}
Hasta: {$a->closed}. {$a->how}.

Su huella: {$a->hash}';
$string['doorsealed_serversubject'] = 'Alguien ha salido del servidor de tu plataforma: entrada n.º {$a}';
$string['doorscopeshortserver'] = 'Es la puerta de nuestras cuentas; aquí se apuntan también nuestras entradas al servidor.';
$string['doorscopewithserver'] = 'Esta puerta es la de nuestras cuentas en tu plataforma. Nuestras entradas a su servidor también se apuntan aquí, con la persona, su clave, la hora y el motivo, y te avisamos en el momento; lo que se hace dentro no queda escrito orden por orden. La empresa donde está el servidor puede entrar desde su propia consola, y eso no pasa por aquí.';
$string['doorserverby'] = '{$a->name}, con la clave {$a->key}, desde {$a->from}';
$string['doorserverbyend'] = '{$a->name}, con la clave que acaba en {$a->key}, desde {$a->from}';
$string['doorserverbykeyless'] = 'Una clave sin nombre, {$a->key}, desde {$a->from}';
$string['doorserverbykeylessend'] = 'Una clave sin nombre, que acaba en {$a->key}, desde {$a->from}';
$string['doorservercommand'] = 'Sin terminal: {$a}';
$string['doorserverkeyless'] = 'Alguien con una clave sin nombre';
$string['doorserverkeylesskey'] = 'Alguien con una clave sin nombre ({$a})';
$string['doorservernoreason'] = 'Sin motivo';
$string['doorservernoreasonyet'] = 'Todavía sin motivo';
$string['doorservernow'] = '{$a->who} está en el servidor desde las {$a->time}, para «{$a->reason}».';
$string['doorservernowcommand'] = '{$a->who} está en el servidor desde las {$a->time}, sin terminal, para ejecutar {$a->command}.';
$string['doorservernowwhy'] = '{$a->who} está en el servidor desde las {$a->time}; todavía no ha dicho para qué.';
$string['doorserverqueued_both'] = 'La plataforma estaba caída al entrar y al salir: se apuntó cuando volvió.';
$string['doorserverqueued_close'] = 'La plataforma estaba caída al salir: la salida se apuntó cuando volvió.';
$string['doorserverqueued_open'] = 'La plataforma estaba caída al entrar: la entrada se apuntó cuando volvió.';
$string['doorserverrefused'] = 'Entrada al servidor rechazada: {$a}';
$string['doortag_server'] = 'Servidor';
$string['doortimesfrom'] = 'desde las {$a}';
$string['privacy:metadata:door:ref'] = 'El identificador que da el servidor a cada sesión, para no apuntar dos veces la misma entrada.';
$string['serverentries'] = 'Entradas al servidor';
$string['serverentries_desc'] = 'Márcalo si el servidor de esta plataforma apunta aquí cada entrada de las personas del proveedor (con cli/door.php --server-open). La puerta y la página de las visitas lo dicen.';
$string['doormonthserverone'] = '1 entrada al servidor, {$a}';
$string['doormonthservertotal'] = '{$a->n} entradas al servidor, {$a->spent}';

// La visita de cada mes, que se pone sola.
$string['doormonthly'] = 'Vuelve cada mes, el {$a->week} {$a->weekday} a las {$a->time}.';
$string['doormonthlyone'] = 'Si lo cambias, cambia solo esta.';
$string['doormonthreason'] = 'Revisión de {$a}';
$string['doorweek_first'] = 'primer';
$string['doorweek_second'] = 'segundo';
$string['doorweek_third'] = 'tercer';
$string['doorweek_fourth'] = 'cuarto';
$string['doorweek_last'] = 'último';
$string['doorweekday_monday'] = 'lunes';
$string['doorweekday_tuesday'] = 'martes';
$string['doorweekday_wednesday'] = 'miércoles';
$string['doorweekday_thursday'] = 'jueves';
$string['doorweekday_friday'] = 'viernes';
$string['doorweekday_saturday'] = 'sábado';
$string['doorweekday_sunday'] = 'domingo';

// «Sugerencias» y «No entiendo algo», del kit común.
$string['messageprovider:proposal'] = 'Sugerencias que llegan: lo que no funciona, al momento, y las ideas del día';
$string['messageprovider:proposalanswer'] = 'Cómo acabaron tus sugerencias';
$string['notes:adopt'] = 'Y que sea la ayuda de este sitio';
$string['notes:and'] = '{$a->first} y {$a->last}';
$string['notes:answer'] = 'Responder';
$string['notes:asked:many'] = 'Lo preguntan {$a}';
$string['notes:asked:one'] = 'Lo pregunta 1';
$string['notes:doubt:card'] = 'Una duda en {$a}';
$string['notes:doubt:subject'] = 'Duda sobre «{$a->label}» en {$a->tool}';
$string['notes:doubts'] = 'Dudas por responder';
$string['notes:itshelp'] = 'Su ayuda:';
$string['notes:line:answer'] = 'Preguntó {$a->who}. Respondió {$a->by}';
$string['notes:line:answernone'] = 'Respondió {$a}';
$string['notes:line:answers'] = 'Preguntaron {$a->who}. Respondió {$a->by}';
$string['notes:line:answeryou'] = 'Lo preguntaste tú. Respondió {$a}';
$string['notes:line:centre'] = 'Nota del centro, de {$a}';
$string['notes:line:centrenone'] = 'Nota del centro';
$string['notes:line:public'] = 'Respuesta del centro, de {$a}';
$string['notes:lost'] = 'Notas sin sitio';
$string['notes:lost:line'] = 'Ya no está en su pantalla. Sus notas no se pierden.';
$string['notes:lost:why'] = 'la pantalla ha cambiado';
$string['notes:missed'] = 'No le aclaró a {$a}.';
$string['notes:move'] = 'Ponerlas en otro sitio';
$string['notes:move:one'] = 'Ponerla en otro sitio';
$string['notes:nohelp'] = 'Este sitio no tiene ayuda: tu respuesta puede serlo.';
$string['notes:public'] = 'Que se quede en este sitio para todos';
$string['notes:reach'] = 'A quién le llega';
$string['notes:reach:help'] = 'Y que salga como su ayuda';
$string['notes:reach:only'] = 'Solo a {$a}';
$string['notes:reach:pinned'] = 'También pegada en «{$a}», para todos';
$string['notes:remove'] = 'Quitarlas';
$string['notes:remove:one'] = 'Quitarla';
$string['notes:sealed:help'] = 'Respondida. A {$a->who} le llega aquí y por correo; queda pegada en «{$a->label}» y es su ayuda.';
$string['notes:sealed:only'] = 'Respondida. A {$a->who} le llega aquí y por correo.';
$string['notes:sealed:pinned'] = 'Respondida. A {$a->who} le llega aquí y por correo; queda pegada en «{$a->label}».';
$string['notes:sealed:told'] = 'Ya le ha llegado.';
$string['notes:seeit'] = 'Verlo en su sitio';
$string['notes:tell:asked'] = 'Lo que preguntaste';
$string['notes:tell:line'] = '{$a->by} ha respondido tu duda sobre «{$a->label}»:';
$string['notes:tell:reason'] = 'Te llega porque preguntaste una duda desde No entiendo algo.';
$string['notes:tell:see'] = 'Verla en su sitio';
$string['notes:tell:signoff'] = 'Un saludo,';
$string['notes:tell:subject'] = 'Respuesta a tu duda sobre «{$a}»';
$string['notes:tooksigenia'] = 'Pasar a Oksigenia';
$string['notes:undo'] = 'Deshacer';
$string['notes:you'] = 'tú';
$string['notes:youranswer'] = 'Tu respuesta';
$string['oksigeniaaravo:proposals'] = 'Leer y cerrar las propuestas de mejora';
$string['oksigeniaaravo:propose'] = 'Proponer una mejora de una herramienta';
$string['privacy:metadata:help'] = 'La ayuda de una pieza hecha con una respuesta.';
$string['privacy:metadata:help:body'] = 'La ayuda.';
$string['privacy:metadata:help:userid'] = 'Quien la hizo ayuda.';
$string['privacy:metadata:note'] = 'Las notas pegadas en una pieza de una pantalla: del centro, o la respuesta a unas dudas.';
$string['privacy:metadata:note:body'] = 'Lo que dice la nota.';
$string['privacy:metadata:note:questions'] = 'Las dudas que responde, con quién las preguntó.';
$string['privacy:metadata:note:userid'] = 'Quien pegó la nota o respondió.';
$string['privacy:metadata:proposal'] = 'Las propuestas de mejora de las herramientas del sitio, con una captura de la pantalla';
$string['privacy:metadata:proposal:anchors'] = 'Lo que rodeó cada marca en la página: su nombre, sus palabras y su lugar.';
$string['privacy:metadata:proposal:body'] = 'Lo que la persona cambiaría';
$string['privacy:metadata:proposal:browser'] = 'El navegador, el sistema, el tamaño de la ventana y si iba en claro u oscuro.';
$string['privacy:metadata:proposal:doneby'] = 'Quién la cerró';
$string['privacy:metadata:proposal:note'] = 'Lo que se contestó al cerrarla.';
$string['privacy:metadata:proposal:pageurl'] = 'La dirección de la página desde la que se propuso';
$string['privacy:metadata:proposal:remoteby'] = 'Quién la pasó a Oksigenia.';
$string['privacy:metadata:proposal:timecreated'] = 'Cuándo se propuso';
$string['privacy:metadata:proposal:userid'] = 'Quién la propuso';
$string['privacy:metadata:proposalreceiver'] = 'Lo que se pasa a Oksigenia cuando una sugerencia es de la herramienta y no del sitio, sin el nombre ni el correo de la persona.';
$string['privacy:metadata:proposalreceiver:body'] = 'Lo que escribió.';
$string['privacy:metadata:proposalreceiver:browser'] = 'El navegador, en palabras.';
$string['privacy:metadata:proposalreceiver:image'] = 'La captura de la pantalla, con sus marcas.';
$string['privacy:metadata:proposalreceiver:pageurl'] = 'La dirección de la página.';
$string['proposal:button'] = 'Sugerencias';
$string['proposal:card'] = 'Propuesta de mejora en {$a}';
$string['proposal:cardissue'] = 'Algo no funciona en {$a}';
$string['proposal:digest:many'] = '{$a} ideas nuevas en Sugerencias';
$string['proposal:digest:one'] = 'Una idea nueva en Sugerencias';
$string['proposal:from'] = 'De {$a}';
$string['proposal:issue:subject'] = 'No funciona en {$a->tool}: {$a->line}';
$string['proposal:js:again'] = 'Marcar otra vez';
$string['proposal:js:alsogoes'] = 'Se envía también:';
$string['proposal:js:back'] = 'Volver';
$string['proposal:js:backtopage'] = 'Volver a la página';
$string['proposal:js:browserin'] = '{browser} en {system}';
$string['proposal:js:captured'] = 'Captura de esta pantalla';
$string['proposal:js:clear'] = 'Borrar';
$string['proposal:js:close'] = 'Cerrar';
$string['proposal:js:dark'] = 'oscuro';
$string['proposal:js:doneidea'] = 'Enviada, con tu captura';
$string['proposal:js:doneissue'] = 'Avisado, con tu captura y los datos de la página';
$string['proposal:js:doubtsent'] = 'Enviada';
$string['proposal:js:doubtsenttext'] = 'Te llegará la respuesta aquí, en este mismo sitio, y a tu correo.';
$string['proposal:js:dunno'] = 'No entiendo algo';
$string['proposal:js:dunnodesc'] = 'Rodéalo en la pantalla y mira su ayuda; si no te aclara, pregunta.';
$string['proposal:js:escexit'] = 'Esc para salir.';
$string['proposal:js:exit'] = 'Salir';
$string['proposal:js:failed'] = 'No se ha podido enviar. Prueba otra vez dentro de un rato.';
$string['proposal:js:goes'] = 'Las ideas y los fallos van con tu nombre y una captura; las dudas, sin captura.';
$string['proposal:js:goesdoubt'] = 'Va el nombre de esta pantalla, «{label}», tu pregunta y la versión; ninguna captura.';
$string['proposal:js:gone'] = 'Esa nota ya no está en esta pantalla';
$string['proposal:js:helpno'] = 'No me aclara, pregunto';
$string['proposal:js:helpok'] = 'Me vale';
$string['proposal:js:hidenotes'] = 'Ocultar notas ({n})';
$string['proposal:js:idea'] = 'Tengo una idea';
$string['proposal:js:ideadesc'] = 'Algo que cambiarías o que echas de menos. Lo lee quien coordina las mejoras y te contesta.';
$string['proposal:js:ideashort'] = 'Idea';
$string['proposal:js:intro'] = '¿Qué nos quieres contar de esta pantalla?';
$string['proposal:js:issue'] = 'Algo no funciona';
$string['proposal:js:issuedesc'] = 'Un error, algo que no carga o que no hace lo que debe. Se avisa ahora mismo a quien coordina las mejoras.';
$string['proposal:js:issueshort'] = 'No funciona';
$string['proposal:js:light'] = 'claro';
$string['proposal:js:markidea'] = 'Marca con el ratón lo que cambiarías';
$string['proposal:js:markideatouch'] = 'Marca con el dedo lo que cambiarías';
$string['proposal:js:markissue'] = 'Marca con el ratón dónde está el fallo';
$string['proposal:js:markissuetouch'] = 'Marca con el dedo dónde está el fallo';
$string['proposal:js:marks0'] = 'La captura, sin marcas';
$string['proposal:js:marks1'] = 'La captura, con 1 marca';
$string['proposal:js:marksn'] = 'La captura, con {n} marcas';
$string['proposal:js:needtext'] = 'Escribe qué cambiarías o qué ha pasado.';
$string['proposal:js:next'] = 'Seguir';
$string['proposal:js:nextidea'] = 'Te contestan aquí y por correo';
$string['proposal:js:nextideahint'] = 'Si se hace, con la versión en que llega; si no, con el porqué.';
$string['proposal:js:nextissue'] = 'Cuando esté arreglado, te llega un aviso aquí y un correo';
$string['proposal:js:nextissuehint'] = 'Con la versión que lo arregla.';
$string['proposal:js:nohelp'] = 'Esto todavía no tiene ayuda.';
$string['proposal:js:nopicture'] = 'No se ha podido hacer la captura de esta pantalla. Puedes enviarlo igual.';
$string['proposal:js:notehere'] = 'Nota sobre {label}';
$string['proposal:js:notwhat'] = 'No sé qué has rodeado';
$string['proposal:js:notwhattext'] = 'Rodéalo un poco más de cerca, que quede dentro del círculo.';
$string['proposal:js:pin'] = 'Pegarla aquí';
$string['proposal:js:pinhere'] = 'Dejar una nota aquí';
$string['proposal:js:pinheredesc'] = 'Rodea un sitio de la pantalla y pega una nota del centro para todos.';
$string['proposal:js:pinlead'] = 'Deja una nota del centro en este sitio. La verá todo el que pase por aquí.';
$string['proposal:js:pinplaceholder'] = 'Aquí, en nuestro centro…';
$string['proposal:js:removenote'] = 'Quitar';
$string['proposal:js:rounded'] = 'Has rodeado {label}';
$string['proposal:js:roundhint'] = 'Rodea con el dedo o con el ratón lo que no entiendas.';
$string['proposal:js:roundmove'] = 'Rodea el sitio nuevo de las notas de «{label}».';
$string['proposal:js:roundpin'] = 'Rodea el sitio donde va la nota.';
$string['proposal:js:seeguide'] = 'Ver la guía';
$string['proposal:js:seesteps'] = 'Ver cómo se hace';
$string['proposal:js:senddoubt'] = 'Enviar la duda';
$string['proposal:js:sendidea'] = 'Enviar la idea';
$string['proposal:js:sending'] = 'Enviando…';
$string['proposal:js:sendissue'] = 'Enviar el aviso';
$string['proposal:js:sentwithidea'] = 'Enviada con tu idea';
$string['proposal:js:sentwithissue'] = 'Enviada con tu aviso';
$string['proposal:js:shownotes'] = 'Ver notas ({n})';
$string['proposal:js:sideidea'] = 'Lo que marques se envía con tu idea';
$string['proposal:js:sideissue'] = 'Lo que marques se envía con tu aviso';
$string['proposal:js:taking'] = 'Preparando la captura de la pantalla…';
$string['proposal:js:thanksidea'] = 'Gracias';
$string['proposal:js:thanksideatext'] = 'Tu idea ya está con quien coordina las mejoras.';
$string['proposal:js:thanksissue'] = 'Gracias por avisar';
$string['proposal:js:thanksissuetext'] = 'Ya lo sabe quien coordina las mejoras: le ha llegado ahora mismo.';
$string['proposal:js:title'] = 'Sugerencias';
$string['proposal:js:today'] = 'Hoy, a las {time}';
$string['proposal:js:toomany'] = 'Has enviado muchas en poco tiempo. Prueba otra vez más tarde.';
$string['proposal:js:whatdunno'] = '¿Qué no entiendes?';
$string['proposal:js:whatidea'] = '¿Qué cambiarías?';
$string['proposal:js:whatissue'] = '¿Qué ha pasado?';
$string['proposal:js:whoidea'] = 'La lee quien coordina las mejoras.';
$string['proposal:js:whoissue'] = 'Le llega ahora mismo a quien coordina las mejoras.';
$string['proposal:open'] = 'Ver las sugerencias';
$string['proposal:platform'] = 'La plataforma';
$string['proposal:prompt'] = 'Una persona propone una mejora de una herramienta de la plataforma, desde la pantalla «{$a->screen}» de {$a->tool}. Esto es lo que escribió:

{$a->body}

Responde solo con dos líneas, sin nada más:
Resumen: la propuesta en una línea, de menos de 120 caracteres, en el idioma del sitio.
Herramienta: el nombre corto de la herramienta de la que trata, de esta lista:
{$a->tools}';
$string['proposal:tell:another'] = 'Si se te ocurre otra cosa, Sugerencias está arriba en cada pantalla.';
$string['proposal:tell:dateformat'] = '%e de %B';
$string['proposal:tell:hello'] = 'Hola, {$a}:';
$string['proposal:tell:idea:done'] = 'Tu idea ya está hecha';
$string['proposal:tell:idea:done:release'] = 'Tu idea ya está hecha, en la versión {$a}';
$string['proposal:tell:idea:heading'] = 'Hecho';
$string['proposal:tell:idea:heading:release'] = 'Hecho, en la versión {$a}';
$string['proposal:tell:idea:line'] = 'Lo que propusiste ya está hecho. Ya lo tienes en «{$a}».';
$string['proposal:tell:idea:no'] = 'Tu idea, esta vez no';
$string['proposal:tell:idea:noline'] = 'Hemos leído tu idea con calma y esta vez no la vamos a hacer. Te contamos por qué:';
$string['proposal:tell:idea:proposed'] = 'Lo que propusiste el {$a}';
$string['proposal:tell:issue:done'] = 'Lo que avisaste ya está arreglado';
$string['proposal:tell:issue:done:release'] = 'Lo que avisaste ya está arreglado, en la versión {$a}';
$string['proposal:tell:issue:heading'] = 'Arreglado';
$string['proposal:tell:issue:heading:release'] = 'Arreglado, en la versión {$a}';
$string['proposal:tell:issue:line'] = 'Lo que avisaste ya está arreglado. Ya lo tienes en «{$a}».';
$string['proposal:tell:issue:no'] = 'Lo que avisaste, esta vez no';
$string['proposal:tell:issue:noline'] = 'Hemos mirado con calma lo que avisaste y esta vez no lo vamos a cambiar. Te contamos por qué:';
$string['proposal:tell:issue:proposed'] = 'Lo que avisaste el {$a}';
$string['proposal:tell:makers'] = 'Quienes hacen {$a}';
$string['proposal:tell:no:heading'] = 'Esta vez no';
$string['proposal:tell:no:noreason'] = 'Quien coordina las mejoras no ha dejado el porqué.';
$string['proposal:tell:picture'] = 'Tu captura';
$string['proposal:tell:picture:marked'] = 'Tu captura, con lo que marcaste';
$string['proposal:tell:reason'] = 'Te llega porque enviaste esta sugerencia desde la plataforma.';
$string['proposal:tell:role'] = 'Coordina las mejoras';
$string['proposal:tell:see'] = 'Abrir la página';
$string['proposal:tell:signoff:idea'] = 'Gracias por proponerlo,';
$string['proposal:tell:signoff:issue'] = 'Gracias por avisar,';
$string['proposal:tell:team'] = 'El equipo de {$a}';
$string['proposal:toomany'] = 'Has enviado muchas en poco tiempo. Prueba otra vez más tarde.';
$string['proposals:bigger'] = 'Ver la captura en grande';
$string['proposals:done:idea'] = 'Hecho, en la versión';
$string['proposals:done:issue'] = 'Arreglado, en la versión';
$string['proposals:forward'] = 'Pasar a Oksigenia';
$string['proposals:ideas'] = 'Ideas';
$string['proposals:issues'] = 'No funciona';
$string['proposals:late'] = 'Ya le ha llegado: no se puede deshacer.';
$string['proposals:lead'] = 'Lo que proponen, lo que no les funciona y lo que no entienden las personas del sitio. Las ideas y los fallos, con su captura; las dudas, sin ella. Primero, lo que no funciona.';
$string['proposals:marked'] = 'Marcó {$a}';
$string['proposals:meta'] = '{$a->who}, {$a->when}, en {$a->where}.';
$string['proposals:no'] = 'Esto no, por esto…';
$string['proposals:none:away'] = 'Nada en Oksigenia.';
$string['proposals:none:done'] = 'Todavía no se ha cerrado ninguna.';
$string['proposals:none:doubts'] = 'Ninguna duda por responder.';
$string['proposals:none:new'] = 'Nada por atender.';
$string['proposals:nopicture'] = 'Sin captura';
$string['proposals:open'] = 'Abrir la página';
$string['proposals:remote:failed'] = 'No se pudo pasar a Oksigenia en un día. Pásala otra vez o ciérrala aquí.';
$string['proposals:remote:lost'] = 'Oksigenia ya no la tiene. Ciérrala aquí o pásala otra vez.';
$string['proposals:remote:refused'] = 'Oksigenia no la ha aceptado. Ciérrala aquí o pásala otra vez.';
$string['proposals:save'] = 'Guardar';
$string['proposals:seal:idea'] = 'Hecho.';
$string['proposals:seal:idea:release'] = 'Hecho, en la versión {$a}.';
$string['proposals:seal:issue'] = 'Arreglado.';
$string['proposals:seal:issue:release'] = 'Arreglado, en la versión {$a}.';
$string['proposals:seal:no'] = 'Esta vez no: {$a}';
$string['proposals:seal:telling'] = 'A {$a} le llegan el aviso y el correo dentro de un momento.';
$string['proposals:seal:told'] = 'A {$a} ya le ha llegado.';
$string['proposals:sealoks'] = 'En Oksigenia desde el {$a}.';
$string['proposals:sealoks:tail'] = 'Cuando contesten, a {$a} le llega la respuesta sola.';
$string['proposals:tab:away'] = 'En Oksigenia';
$string['proposals:tab:done'] = 'Cerradas';
$string['proposals:tab:doubts'] = 'Dudas';
$string['proposals:tab:new'] = 'Por atender';
$string['proposals:title'] = 'Sugerencias';
$string['proposals:undo'] = 'Deshacer';
$string['proposals:version'] = 'La versión en que está hecho';
$string['proposals:when:day'] = 'el {$a->day} a las {$a->hour}';
$string['proposals:when:today'] = 'hoy a las {$a}';
$string['proposals:when:yesterday'] = 'ayer a las {$a}';
$string['proposals:why'] = 'Por qué no, en una línea';
$string['proposals:whyhint'] = 'Se guarda al pulsar Intro, y a {$a} le llega con lo que propuso.';
$string['task:proposalround'] = 'Sugerencias: lo que va a Oksigenia y el resumen de las ideas del día';

// La ayuda de cada pieza con nombre (data-oks-anchor), para «No entiendo algo».
$string['help:hours.bag'] = 'Las horas de soporte contratadas aparte del plan. Cada trabajo con cargo a la bolsa descuenta de aquí su tiempo; lo incluido en el plan y la cortesía no la tocan. El anillo enseña lo que queda y cambia de color cuando queda poco o se agota.';
$string['help:hours.interventions'] = 'Los trabajos que tu plan incluye cada mes sin descontar de la bolsa: cuántos se han usado este mes de los que tienes. La cuenta vuelve a empezar cada mes.';
$string['help:hours.included'] = 'El tiempo dedicado a tu plataforma que entra en lo que ya pagas, como las intervenciones incluidas y el mantenimiento del plan. La cifra suma desde la fecha que se indica; la barra lo reparte por tipo, y debajo sale lo del mes.';
$string['help:hours.courtesy'] = 'Trabajos que el proveedor ha hecho sin cargo aunque no entraban en el contrato. No descuentan de la bolsa ni de las intervenciones del mes.';
$string['help:hours.usage'] = 'Lo que usa tu plataforma frente a los límites de tu plan: las personas que han entrado en los últimos 30 días y el espacio en disco. Lo mide la propia plataforma cada pocas horas.';
$string['help:hours.recent'] = 'Los últimos trabajos hechos en tu plataforma, con el día, el tiempo y cómo cuenta cada uno. En el registro completo están todos, con su descripción entera.';
$string['help:hours.months'] = 'El tiempo de soporte de cada mes y adónde fue: intervenciones incluidas, bolsa, fuera de bolsa, mantenimiento y cortesía. Todas las barras van a la misma escala, para comparar un mes con otro.';
$string['help:hours.register'] = 'Cada trabajo hecho en tu plataforma, mes a mes, con su día, lo que se hizo, el tiempo que llevó y una etiqueta que dice cómo cuenta.';
$string['help:hours.download'] = 'El mismo registro en un fichero, para guardarlo o abrirlo en una hoja de cálculo.';
$string['help:door.state'] = 'Nuestras cuentas en tu plataforma están suspendidas salvo cuando se abre esta puerta. Abierta, podemos entrar a trabajar; se cierra sola al acabar el tiempo o cuando la cierras, y cada visita queda apuntada con quién entró y qué hizo.';
$string['help:door.next'] = 'Una visita acordada: ese día, a esa hora, la puerta se abre sola y se cierra al acabar. Si no te viene bien, cambia el día o la hora.';
$string['help:door.open'] = 'Para abrirnos la puerta ahora: dices para qué y por cuánto tiempo, y se cierra sola al acabar.';
$string['help:door.server'] = 'Alguien de nuestro equipo está ahora en el servidor de tu plataforma. Cada entrada al servidor se apunta como una visita, con la persona, su clave, la hora a la que entró y el motivo.';
$string['help:visits.list'] = 'Todas nuestras visitas, de la más reciente a la más antigua, cada una con la persona que entró, la hora, el motivo, lo que hizo dentro y cómo se cerró. Salen también las entradas al servidor y las visitas acordadas que no llegaron a abrirse.';
$string['help:visits.chain'] = 'Cada visita cerrada lleva un sello con la huella de la anterior. Si alguna se cambiara después, dejaría de cuadrar y aquí lo diría.';
$string['help:visits.seal'] = 'El sello de la visita, con su huella: la misma que te llegó por mensaje al cerrarse. Si un día no coinciden, la visita se cambió.';
$string['help:visits.download'] = 'Todas las visitas en un fichero, con sus huellas, para guardarlas fuera de la plataforma.';
