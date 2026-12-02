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
 * Strings for block_oksigeniaaravo.
 *
 * @package    block_oksigeniaaravo
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['doorhournow'] = 'the one agreed';
$string['pluginname'] = 'Support hours (Oksigenia Aravo)';

// Capabilities.
$string['oksigeniaaravo:addinstance'] = 'Add a support hours block';
$string['oksigeniaaravo:myaddinstance'] = 'Add a support hours block to the dashboard';
$string['oksigeniaaravo:view'] = 'See the support hours: the block, the register and the download';

// Settings.
$string['centralendpoint'] = 'Central registry endpoint';
$string['centralendpoint_desc'] = 'The full HTTPS URL the block reads the support data from.';
$string['centraltoken'] = 'Access token (optional)';
$string['centraltoken_desc'] = 'Only needed for a server that the central does not recognise by its IP. Leave it empty on a managed server.';
$string['provider'] = 'Provider name';
$string['provider_desc'] = 'Shown as the block title when the central does not send one, for example "Oksigenia support".';
$string['pagettl'] = 'Refresh on view (minutes)';
$string['pagettl_desc'] = 'When the register page is opened and the local copy is older than this, it is read again from the central.';

// Scheduled task.
$string['task_refresh'] = 'Read the support hours from the central registry';

// A month and year, as a date format for userdate (%B is the month name).
$string['monthyearformat'] = '%B %Y';

// Durations. Between a figure and its unit goes a non-breaking space (U+00A0), so they never split across lines.
$string['durationhm'] = '{$a->h} h {$a->m} min';
$string['durationh'] = '{$a->h} h';
$string['durationm'] = '{$a->m} min';

// Block and register.
$string['blocktitle'] = 'Support hours';
$string['subtitle'] = 'The support time spent on your services. Only the management sees it';
$string['bagtitle'] = 'Hours bank';
$string['bagline'] = '{$a->remaining} left of {$a->purchased}, and {$a->used} used';
$string['bagof'] = 'of {$a}';
$string['bagstatuslow'] = 'Low balance';
$string['bagstatusempty'] = 'Bag used up';
$string['couldnotupdate'] = 'The data could not be updated; showing the last copy.';
$string['includedtitle'] = 'Included at no cost';
$string['recenttitle'] = 'Latest work';
$string['fullregister'] = 'Full register';
$string['updatedat'] = 'Updated on {$a->date} at {$a->time}';
$string['nodatayet'] = 'The support hours of your platform will show here: the bank, this month\'s interventions and every piece of work done. They appear by themselves as soon as the first data arrives from the support registry.';
$string['nodatayetfailed'] = 'The last read of the central registry did not work ({$a}); it tries again by itself every 15 minutes.';
$string['nodatayetsettings'] = 'Open the settings';
$string['nodatayetsetup'] = 'To start, the address of the central registry is missing from the block settings.';
$string['registertitle'] = 'Support hours';
$string['summarytitle'] = 'By month';
$string['worktitle'] = 'Work log';
$string['downloadregister'] = 'Download the register';
$string['monthtotal'] = '{$a} in all';
$string['partinterventions'] = 'Interventions';
$string['centraladmin'] = 'Open in the central registry (administrators)';

// Collapsible card.
$string['summarybag'] = '{$a} in the bank';
$string['summarymonth'] = 'Interventions for {$a->month}: {$a->used} of {$a->allowed}';
$string['summarymonthnext'] = 'interventions for {$a->month}: {$a->used} of {$a->allowed}';
$string['summarydefault'] = 'See the support provided';
$string['cardintro'] = 'Only the platform management sees this: the support time we spend on your services.';

// The door in «Your work» (block_oksigeniatembiapo).
$string['alertbagempty'] = 'The hours bank is used up';
$string['alertlimitdisk'] = 'The disk has reached the plan limit: {$a}';
$string['alertlimitusers'] = 'Active users have reached the plan limit: {$a}';
$string['doorbaglow'] = 'Low balance: {$a} in the bank';
$string['doormonth'] = '{$a->used} of {$a->allowed} interventions for {$a->month}';
$string['doorweek'] = '{$a} tasks this week';
$string['doorweekone'] = '1 task this week';

// At no cost: included (the contract) and courtesy (discretionary).
$string['includednotbag'] = 'Not taken from your bag';
$string['includedplan'] = 'What your plan includes';
$string['includedmonth'] = 'In {$a}';
$string['includedsince'] = 'Since {$a}';
$string['courtesytitle'] = 'Courtesy';
$string['courtesynote'] = 'Outside the contract, free of charge';
$string['courtesylatest'] = 'The latest';

// Plan usage.
$string['usagetitle'] = 'Plan usage';
$string['usageusers'] = 'Active users (30 days)';
$string['usageusersof'] = '{$a->used} of {$a->limit}';
$string['usagedisk'] = 'Disk';
$string['usagediskof'] = '{$a->used} GB of {$a->limit} GB';
$string['percentformat'] = '{$a}%';

// This month's included interventions.
$string['interventionstitle'] = 'Included interventions';
$string['interventionline'] = 'Interventions for {$a->month}: {$a->used} of {$a->allowed}';
$string['interventionmonth'] = 'Interventions for {$a}';

// Tables.
$string['nofn'] = '{$a->a} of {$a->b}';
$string['colmonth'] = 'Month';
$string['colinterventions'] = 'Included interventions';
$string['colbag'] = 'Bag';
$string['coloutofbag'] = 'Out of bag';
$string['colmaintenance'] = 'Maintenance';
$string['coldate'] = 'Date';
$string['coldescription'] = 'Work';
$string['colminutes'] = 'Minutes';
$string['coltype'] = 'Counts as';
$string['colincluded'] = 'Included';
$string['colreference'] = 'Reference';

// Kinds of work.
$string['type_included'] = 'Included intervention';
$string['type_bag'] = 'From the bag';
$string['type_out_of_bag'] = 'Out of bag';
$string['type_maintenance'] = 'Plan maintenance';
$string['type_courtesy'] = 'Courtesy';

// Privacy.
$string['privacy:metadata:central_registry'] = 'The block shows support data held in the central registry of Oksigenia, and keeps a local copy so it works when the central does not answer. It stores no personal data about the site\'s users.';
$string['privacy:metadata:central_registry:site'] = 'The site address is sent so the central knows which client is asking.';

// The timed access door.
$string['door'] = 'Access door';
$string['door_desc'] = 'Your provider enters this site with one account per person, suspended, with no session and no role until you open the door for a while. It closes by itself.';
$string['dooraccounts'] = 'Provider\'s accounts';
$string['dooraccounts_desc'] = 'Usernames of the provider\'s accounts in this site, one per person, separated by commas. While it is empty, there is no door. <strong>The plugin suspends these accounts whenever the door is closed</strong>, so do not put anyone else\'s. Site administrators do not count.';
$string['doorallvisits'] = 'All the visits';
$string['dooralreadyopen'] = 'The door is open already.';
$string['doorbadrequest'] = 'That door cannot be opened like that.';
$string['doorbroken'] = 'The access door does not work: none of the accounts set can be closed ({$a}).';
$string['doorbusy'] = 'Try again in a moment.';
$string['doorchainbroken'] = 'Visit no. {$a} does not match its seal: something was changed after it closed.';
$string['doorchainone'] = 'The seal of the visit matches its facts.';
$string['doorchainwhole'] = 'The seals of the {$a} visits match one another.';
$string['doorchangeday'] = 'Change the day';
$string['doorclosed'] = 'The door is closed';
$string['doorclosenow'] = 'Close the door now';
$string['doorcloses'] = 'and it closes by itself at {$a}';
$string['doorclosing'] = 'Closing…';
$string['doorcol_actions'] = 'Actions';
$string['doorcol_agreed'] = 'Agreed for';
$string['doorcol_closed'] = 'Closed';
$string['doorcol_hash'] = 'Hash';
$string['doorcol_how'] = 'How it closed';
$string['doorcol_kind'] = 'What for';
$string['doorcol_opened'] = 'Opened';
$string['doorcol_openedby'] = 'Who opened it';
$string['doorcol_people'] = 'Who came in';
$string['doorcol_reason'] = 'Reason';
$string['doordayformat'] = '%A %d %B';
$string['doordone'] = '{$a} actions';
$string['doordoneone'] = '1 action';
$string['doordownload'] = 'Download the visits';
$string['doorempty'] = 'The door has not been opened yet. Every visit will be here, written down and sealed.';
$string['doorfile'] = 'visits';
$string['doorhow_client'] = 'The management closed it';
$string['doorhow_missed'] = 'It did not open';
$string['doorhow_provider'] = '{$a} closed it';
$string['doorhow_timer'] = 'The clock closed it';
$string['doorhowlong'] = 'For how long? Choosing it opens the door.';
$string['doorinside'] = '{$a} has come in';
$string['doorjustclosed'] = 'You have just closed it: the accounts are suspended, with no session.';
$string['doorkind_emergency'] = 'An emergency';
$string['doorkind_other'] = 'Something else';
$string['doorkind_requested'] = 'Something I asked for';
$string['doorkind_review'] = 'The review';
$string['doorlast'] = 'Last time, on {$a->day}, {$a->spent}: “{$a->reason}”. {$a->how}.';
$string['doorlastmissed'] = 'The visit agreed for {$a->day} at {$a->time}, “{$a->reason}”, did not open.';
$string['doormissed'] = 'It was agreed from {$a->from} to {$a->to}.';
$string['doormonthone'] = '1 visit, the door open for {$a}';
$string['doormonthtotal'] = '{$a->n} visits, the door open for {$a->spent}';
$string['doornext'] = 'It opens by itself on {$a->day} at {$a->time} and closes at {$a->until}, for “{$a->reason}”.';
$string['doornoaccount'] = 'The provider\'s accounts are not set up.';
$string['doornobody'] = 'The accounts of {$a} are suspended: nobody can come in with them.';
$string['doornobodycame'] = 'There is no record of anybody coming in';
$string['doornobodyelse'] = 'The other accounts of {$a} are suspended: nobody can come in with them.';
$string['doornotclosed'] = 'This door does not close "{$a}": it is a site administration account, and comes in without going through it.';
$string['doornotfound'] = 'There is no account "{$a}": if the name is written wrong, this door does not close the account it means.';
$string['doornote'] = 'Write down what, if you like';
$string['doornothing'] = 'The logs hold no action of theirs.';
$string['doornotice_emergency'] = 'Your provider has opened the access door in an emergency: {$a->reason}. It closes by itself on {$a->until}.';
$string['doornotice_review'] = 'The access door has opened for what you agreed: {$a->reason}. It closes by itself on {$a->until}.';
$string['doornotice_subject'] = 'The access door has been opened';
$string['doornotyet'] = 'There is no record yet of anybody coming in';
$string['dooropen'] = 'The door is open';
$string['dooropenedby'] = 'opened by {$a->name} at {$a->time}';
$string['dooropenedbypast'] = 'opened by {$a->name}';
$string['dooropenedplan'] = 'it opened by itself at {$a}, on the day agreed';
$string['dooropenedplanpast'] = 'it opened by itself, on the day agreed';
$string['dooropenedserver'] = 'opened by {$a->provider} at {$a->time}; we told you at that moment';
$string['dooropenedserverpast'] = 'opened by {$a->provider} from the server; you were told at {$a->time}';
$string['dooropenit'] = 'Open the door';
$string['doorpast'] = 'That time has passed.';
$string['doorpromise'] = 'When that time is up it closes by itself: the accounts are suspended, with no session.';
$string['doorprovider'] = 'the provider';
$string['doorrole'] = 'Role while the door is open';
$string['doorrole_desc'] = 'The role the account has in the whole site while the door is open. It is taken away when it closes.';
$string['doorscope'] = 'This is the door of our accounts in your platform. Entering the server does not go through here; the work we do in it is written down in the register.';
$string['doorscopeserver'] = 'In your platform\'s activity logs, what we do from the server shows under “{$a}”, an account that cannot sign in on the web.';
$string['doorscopeshort'] = 'It is the door of our accounts; the server goes apart.';
$string['doorseal'] = 'Seal no. {$a}';
$string['doorsealed'] = 'Visit no. {$a->number}: {$a->reason}

Opened: {$a->opened}
Closed: {$a->closed}. {$a->how}.
Who came in: {$a->who}
Actions in the logs: {$a->actions}

Its mark: {$a->hash}

Keep this message. In the page of the visits, this visit has to carry this same mark: if one day it carries another, or the visit is not there, it was changed or taken away after it closed.';
$string['doorsealed_subject'] = 'The access door has closed: visit no. {$a}';
$string['doorsealhash'] = 'Its mark';
$string['doorsealhelp'] = 'The mark comes from the facts of the visit and from the mark of the one before it. If a visit is changed and all the ones after it are not made again, it stops matching. When each visit ends, the mark is also sent to whoever looks after the door: compare it with that message.';
$string['doorsealkey'] = 'The key it came in with';
$string['doorsealprev'] = 'The mark of the visit before';
$string['doorseconds'] = '{$a} s';
$string['doorsetadmin'] = 'The door does not close these accounts, because they are site administrators: {$a}';
$string['doorsetmissing'] = 'There is no user with these names: {$a}';
$string['doorsomeone'] = 'someone of the management';
$string['doorspent'] = '{$a->spent} of {$a->planned}';
$string['doortag_broken'] = 'Does not match';
$string['doortag_emergency'] = 'Emergency';
$string['doortag_missed'] = 'It did not open';
$string['doortag_now'] = 'Right now';
$string['doortimes'] = '{$a->from} to {$a->to}';
$string['doorunknown'] = 'What was done is not known: when the door closed, the site had no logs to read.';
$string['dooruntil'] = 'until {$a}';
$string['doorvisits'] = 'Visits';
$string['doorvisitstitle'] = 'The visits of {$a}';
$string['doorwhatfor'] = 'What for?';
$string['doorwhichday'] = 'Which day?';
$string['doorwhichhour'] = 'At what time? Choosing it moves the visit.';
$string['event_door_closed'] = 'Access door closed';
$string['event_door_opened'] = 'Access door opened';
$string['messageprovider:doornotice'] = 'The provider\'s access door';
$string['messageprovider:doorsealed'] = 'Each visit through the provider\'s access door, with its mark';
$string['oksigeniaaravo:door'] = 'Open and close the provider\'s access door';
$string['privacy:metadata:door'] = 'The visits through the provider\'s access door.';
$string['privacy:metadata:door:openedat'] = 'When the door opened.';
$string['privacy:metadata:door:openedby'] = 'Who of the site opened the door.';
$string['privacy:metadata:door:reason'] = 'What the door was opened for.';
$string['privacy:metadata:door:summary'] = 'What the provider\'s account did while the door was open; in an entry to the server, who of the provider came in, with which key and from which address.';
$string['task_door'] = 'The clock of the access door';
$string['doorcol_command'] = 'Command';
$string['doorcol_from'] = 'From where';
$string['doorcol_key'] = 'Key';
$string['doorcol_queued'] = 'With the site down';
$string['doorhow_lost'] = 'The session was cut; the time it ended is approximate';
$string['doorhow_server'] = 'Left the server';
$string['doorkind_server'] = 'An entry to the server';
$string['doornotice_server'] = '{$a->who} has come into the server of your site on {$a->time}, from {$a->from}.';
$string['doornotice_serverafter'] = 'When they leave, you will get the entry with its reason and its mark.';
$string['doornotice_servercommand'] = 'They came in without a terminal, to run: {$a}';
$string['doornotice_serverqueued'] = 'The site was down: we tell you now that it is back.';
$string['doornotice_serversubject'] = 'Someone has come into the server of your site';
$string['doorsealed_keep'] = 'Keep this message. On the page of the visits, this entry has to carry this same mark: if one day it carries another, or the entry is not there, it was changed or taken away after it was written down.';
$string['doorsealed_server'] = 'Entry to the server no. {$a->number}: {$a->reason}

Who: {$a->who}
From: {$a->opened}
To: {$a->closed}. {$a->how}.

Its mark: {$a->hash}';
$string['doorsealed_serversubject'] = 'Someone has left the server of your site: entry no. {$a}';
$string['doorscopeshortserver'] = 'It is the door of our accounts; our entries to the server are written down here too.';
$string['doorscopewithserver'] = 'This is the door of our accounts in your site. Our entries to its server are written down here too, with who, which key, when and what for, and we tell you at the time; what is done inside is not written down command by command. The company where the server is can come in from its own console, and that does not go through here.';
$string['doorserverby'] = '{$a->name}, with the key {$a->key}, from {$a->from}';
$string['doorserverbyend'] = '{$a->name}, with the key ending in {$a->key}, from {$a->from}';
$string['doorserverbykeyless'] = 'A key with no name, {$a->key}, from {$a->from}';
$string['doorserverbykeylessend'] = 'A key with no name, ending in {$a->key}, from {$a->from}';
$string['doorservercommand'] = 'Without a terminal: {$a}';
$string['doorserverkeyless'] = 'Someone with a key with no name';
$string['doorserverkeylesskey'] = 'Someone with a key with no name ({$a})';
$string['doorservernoreason'] = 'No reason';
$string['doorservernoreasonyet'] = 'No reason yet';
$string['doorservernow'] = '{$a->who} has been in the server since {$a->time}, for "{$a->reason}".';
$string['doorservernowcommand'] = '{$a->who} has been in the server since {$a->time}, without a terminal, to run {$a->command}.';
$string['doorservernowwhy'] = '{$a->who} has been in the server since {$a->time}, and has not said what for yet.';
$string['doorserverqueued_both'] = 'The site was down when they came in and when they left: it was written down when it came back.';
$string['doorserverqueued_close'] = 'The site was down when they left: the exit was written down when it came back.';
$string['doorserverqueued_open'] = 'The site was down when they came in: the entry was written down when it came back.';
$string['doorserverrefused'] = 'Entry to the server refused: {$a}';
$string['doortag_server'] = 'Server';
$string['doortimesfrom'] = 'since {$a}';
$string['privacy:metadata:door:ref'] = 'The id the server gives each session, so the same entry is never written down twice.';
$string['serverentries'] = 'Entries to the server';
$string['serverentries_desc'] = 'Tick it if the server of this site writes down here each entry of the provider\'s people (with cli/door.php --server-open). The door and the page of the visits say so.';
$string['doormonthserverone'] = '1 entry to the server, {$a}';
$string['doormonthservertotal'] = '{$a->n} entries to the server, {$a->spent}';
