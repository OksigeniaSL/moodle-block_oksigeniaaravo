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
$string['subtitle'] = 'El tiempo de soporte dedicado a tus servicios · solo lo ve la gestión';
$string['bagtitle'] = 'Bolsa de horas';
$string['bagline'] = 'Quedan {$a->remaining} de {$a->purchased} · usadas {$a->used}';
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
$string['summarymonth'] = '{$a->used} de {$a->allowed} este mes';
$string['summarydefault'] = 'Ver el soporte dedicado';
$string['cardintro'] = 'Esto solo lo ve la gestión de la plataforma: el tiempo de soporte que dedicamos a tus servicios.';

// La puerta en «Tu trabajo» (block_oksigeniatembiapo).
$string['alertbagempty'] = 'La bolsa de horas está agotada';
$string['alertlimitdisk'] = 'El disco ha llegado al límite del plan: {$a}';
$string['alertlimitusers'] = 'Los usuarios activos han llegado al límite del plan: {$a}';
$string['doorbaglow'] = 'Saldo bajo: {$a} en la bolsa';
$string['doormonth'] = '{$a->used} de {$a->allowed} intervenciones este mes';
$string['doorweek'] = '{$a} trabajos esta semana';
$string['doorweekone'] = '1 trabajo esta semana';

// Sin coste: incluido (el contrato) y cortesía (a criterio de Oksigenia).
$string['includednotbag'] = 'No descuenta de tu bolsa';
$string['includedmonth'] = 'Este mes';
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
$string['door_desc'] = 'Tu proveedor entra en este sitio con una sola cuenta, que está suspendida, sin sesión y sin rol, hasta que abres la puerta un rato. Se cierra sola.';
$string['dooraccount'] = 'Cuenta del proveedor';
$string['dooraccount_desc'] = 'Nombre de usuario de la cuenta del proveedor en este sitio. Mientras esté vacío, no hay puerta. El complemento la suspende siempre que la puerta está cerrada.';
$string['dooralreadyopen'] = 'La puerta ya está abierta.';
$string['doorbadrequest'] = 'Esa puerta no se puede abrir así.';
$string['doorbusy'] = 'Inténtalo de nuevo en un momento.';
$string['doorclosed'] = 'La puerta está cerrada';
$string['doornoaccount'] = 'La cuenta del proveedor no está configurada.';
$string['doornotice_emergency'] = 'Tu proveedor ha abierto la puerta de acceso por una urgencia: {$a->reason}. Se cierra sola el {$a->until}.';
$string['doornotice_review'] = 'La puerta de acceso se ha abierto para lo acordado: {$a->reason}. Se cierra sola el {$a->until}.';
$string['doornotice_subject'] = 'Tu proveedor ha entrado';
$string['dooropen'] = 'La puerta está abierta';
$string['doorpast'] = 'Esa hora ya ha pasado.';
$string['doorrole'] = 'Rol mientras la puerta está abierta';
$string['doorrole_desc'] = 'El rol que tiene la cuenta en todo el sitio mientras la puerta está abierta. Se le quita al cerrarse.';
$string['event_door_closed'] = 'Puerta de acceso cerrada';
$string['event_door_opened'] = 'Puerta de acceso abierta';
$string['messageprovider:doornotice'] = 'La puerta de acceso del proveedor';
$string['oksigeniaaravo:door'] = 'Abrir y cerrar la puerta de acceso del proveedor';
$string['privacy:metadata:door'] = 'Las visitas por la puerta de acceso del proveedor.';
$string['privacy:metadata:door:openedat'] = 'Cuándo se abrió la puerta.';
$string['privacy:metadata:door:openedby'] = 'Quién del sitio abrió la puerta.';
$string['privacy:metadata:door:reason'] = 'Para qué se abrió la puerta.';
$string['privacy:metadata:door:summary'] = 'Lo que hizo la cuenta del proveedor con la puerta abierta.';
$string['privacy:metadata:door:userid'] = 'La cuenta del proveedor que entró.';
$string['task_door'] = 'El reloj de la puerta de acceso';
