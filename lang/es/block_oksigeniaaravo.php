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
$string['centraltoken_desc'] = 'Solo hace falta para un servidor que el central no reconozca por su IP. En un servidor gestionado, déjela vacía.';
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
$string['doorsealhelp'] = 'La huella sale de los datos de la visita y de la huella de la anterior. Si se cambia una visita y no se rehacen todas las de después, deja de cuadrar. Al acabar cada visita, la huella se manda también a quien lleva la puerta: compárala con la de ese mensaje.';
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
$string['privacy:metadata:door:summary'] = 'Lo que hizo la cuenta del proveedor con la puerta abierta; en una entrada al servidor, quién del proveedor entró, con qué clave y desde qué dirección.';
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
$string['doorscopewithserver'] = 'Esta puerta es la de nuestras cuentas en tu plataforma. Nuestras entradas a su servidor también se apuntan aquí, con quién, con qué clave, cuándo y para qué, y te avisamos en el momento; lo que se hace dentro no queda escrito orden por orden. La empresa donde está el servidor puede entrar desde su propia consola, y eso no pasa por aquí.';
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
