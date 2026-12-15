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
$string['credit'] = 'Aravo, by Oksigenia';
$string['creditline'] = 'Aravo, by Oksigenia: https://oksigenia.com';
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
$string['doorvisitslink'] = 'See the visits of {$a}';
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
$string['privacy:metadata:door:summary'] = 'What the provider\'s account did while the door was open; in an entry to the server, the provider\'s person who came in, their key and the address they came in from.';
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
$string['doorscopewithserver'] = 'This is the door of our accounts in your site. Our entries to its server are written down here too, with the person, their key, the time and the reason, and we tell you at the time; what is done inside is not written down command by command. The company where the server is can come in from its own console, and that does not go through here.';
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

// The visit of each month, planned by itself.
$string['doormonthly'] = 'It comes back every month, on the {$a->week} {$a->weekday} at {$a->time}.';
$string['doormonthlyone'] = 'Changing it changes only this one.';
$string['doormonthreason'] = 'Review of {$a}';
$string['doorweek_first'] = 'first';
$string['doorweek_second'] = 'second';
$string['doorweek_third'] = 'third';
$string['doorweek_fourth'] = 'fourth';
$string['doorweek_last'] = 'last';
$string['doorweekday_monday'] = 'Monday';
$string['doorweekday_tuesday'] = 'Tuesday';
$string['doorweekday_wednesday'] = 'Wednesday';
$string['doorweekday_thursday'] = 'Thursday';
$string['doorweekday_friday'] = 'Friday';
$string['doorweekday_saturday'] = 'Saturday';
$string['doorweekday_sunday'] = 'Sunday';

// «Sugerencias» and «No entiendo algo», from the common kit.
$string['messageprovider:proposal'] = 'Suggestions that come: what does not work, at once, and the ideas of the day';
$string['messageprovider:proposalanswer'] = 'How your suggestions ended';
$string['notes:adopt'] = 'And make it the help of this place';
$string['notes:and'] = '{$a->first} and {$a->last}';
$string['notes:answer'] = 'Answer';
$string['notes:asked:many'] = 'Asked by {$a}';
$string['notes:asked:one'] = 'Asked by 1';
$string['notes:doubt:card'] = 'A doubt in {$a}';
$string['notes:doubt:subject'] = 'A doubt about «{$a->label}» in {$a->tool}';
$string['notes:doubts'] = 'Doubts to answer';
$string['notes:itshelp'] = 'Its help:';
$string['notes:line:answer'] = 'Asked by {$a->who}. Answered by {$a->by}';
$string['notes:line:answernone'] = 'Answered by {$a}';
$string['notes:line:answers'] = 'Asked by {$a->who}. Answered by {$a->by}';
$string['notes:line:answeryou'] = 'You asked. Answered by {$a}';
$string['notes:line:centre'] = 'Note of the centre, by {$a}';
$string['notes:line:centrenone'] = 'Note of the centre';
$string['notes:line:public'] = 'Answer of the centre, by {$a}';
$string['notes:lost'] = 'Notes without a place';
$string['notes:lost:line'] = 'It is no longer on its screen. Its notes are not lost.';
$string['notes:lost:why'] = 'the screen has changed';
$string['notes:missed'] = 'It did not make it clear to {$a}.';
$string['notes:move'] = 'Put them somewhere else';
$string['notes:move:one'] = 'Put it somewhere else';
$string['notes:nohelp'] = 'This place has no help: your answer can be it.';
$string['notes:public'] = 'Keep it in this place for everyone';
$string['notes:reach'] = 'Who gets it';
$string['notes:reach:help'] = 'And shown as its help';
$string['notes:reach:only'] = 'Only to {$a}';
$string['notes:reach:pinned'] = 'Also pinned on «{$a}», for everyone';
$string['notes:remove'] = 'Remove them';
$string['notes:remove:one'] = 'Remove it';
$string['notes:sealed:help'] = 'Answered. {$a->who} gets it here and by mail; it stays pinned on «{$a->label}» and is its help.';
$string['notes:sealed:only'] = 'Answered. {$a->who} gets it here and by mail.';
$string['notes:sealed:pinned'] = 'Answered. {$a->who} gets it here and by mail; it stays pinned on «{$a->label}».';
$string['notes:sealed:told'] = 'It has reached them.';
$string['notes:seeit'] = 'See it in its place';
$string['notes:tell:asked'] = 'What you asked';
$string['notes:tell:line'] = '{$a->by} answered your doubt about «{$a->label}»:';
$string['notes:tell:reason'] = 'You get this because you asked a doubt from «I do not understand something».';
$string['notes:tell:see'] = 'See it in its place';
$string['notes:tell:signoff'] = 'Best regards,';
$string['notes:tell:subject'] = 'An answer to your doubt about «{$a}»';
$string['notes:tooksigenia'] = 'Pass to Oksigenia';
$string['notes:undo'] = 'Undo';
$string['notes:you'] = 'you';
$string['notes:youranswer'] = 'Your answer';
$string['oksigeniaaravo:proposals'] = 'Read and close the proposals of improvement';
$string['oksigeniaaravo:propose'] = 'Propose an improvement of a tool';
$string['privacy:metadata:help'] = 'The help of a piece made from an answer.';
$string['privacy:metadata:help:body'] = 'The help.';
$string['privacy:metadata:help:userid'] = 'Who made it the help.';
$string['privacy:metadata:note'] = 'The notes pinned on a piece of a screen: of the centre, or the answer to some doubts.';
$string['privacy:metadata:note:body'] = 'What the note says.';
$string['privacy:metadata:note:questions'] = 'The doubts it answers, with who asked them.';
$string['privacy:metadata:note:userid'] = 'Who pinned the note or answered.';
$string['privacy:metadata:proposal'] = 'The proposals of improvement of the tools of the site, with a picture of the screen';
$string['privacy:metadata:proposal:anchors'] = 'What each mark rounded on the page: its name, its words and its place.';
$string['privacy:metadata:proposal:body'] = 'What the person would change';
$string['privacy:metadata:proposal:browser'] = 'The browser, the system, the size of the window and whether it was light or dark.';
$string['privacy:metadata:proposal:doneby'] = 'Who closed it';
$string['privacy:metadata:proposal:note'] = 'What was answered when it was closed.';
$string['privacy:metadata:proposal:pageurl'] = 'The address of the page where it was proposed';
$string['privacy:metadata:proposal:remoteby'] = 'Who passed it to Oksigenia.';
$string['privacy:metadata:proposal:timecreated'] = 'When it was proposed';
$string['privacy:metadata:proposal:userid'] = 'Who proposed it';
$string['privacy:metadata:proposalreceiver'] = 'What goes to Oksigenia when a suggestion is about the tool and not about the site, without the name or the mail of the person.';
$string['privacy:metadata:proposalreceiver:body'] = 'What they wrote.';
$string['privacy:metadata:proposalreceiver:browser'] = 'The browser, in words.';
$string['privacy:metadata:proposalreceiver:image'] = 'The picture of the screen, with its marks.';
$string['privacy:metadata:proposalreceiver:pageurl'] = 'The address of the page.';
$string['proposal:button'] = 'Suggestions';
$string['proposal:card'] = 'Proposal of improvement in {$a}';
$string['proposal:cardissue'] = 'Something does not work in {$a}';
$string['proposal:digest:many'] = '{$a} new ideas in Suggestions';
$string['proposal:digest:one'] = 'A new idea in Suggestions';
$string['proposal:from'] = 'From {$a}';
$string['proposal:issue:subject'] = 'Not working in {$a->tool}: {$a->line}';
$string['proposal:js:again'] = 'Mark again';
$string['proposal:js:alsogoes'] = 'It also sends:';
$string['proposal:js:back'] = 'Back';
$string['proposal:js:backtopage'] = 'Back to the page';
$string['proposal:js:browserin'] = '{browser} on {system}';
$string['proposal:js:captured'] = 'Picture of this screen';
$string['proposal:js:clear'] = 'Clear';
$string['proposal:js:close'] = 'Close';
$string['proposal:js:dark'] = 'dark';
$string['proposal:js:doneidea'] = 'Sent, with your picture';
$string['proposal:js:doneissue'] = 'Reported, with your picture and the details of the page';
$string['proposal:js:doubtsent'] = 'Sent';
$string['proposal:js:doubtsenttext'] = 'The answer will reach you here, in this same place, and by mail.';
$string['proposal:js:dunno'] = 'I do not understand something';
$string['proposal:js:dunnodesc'] = 'Round it on the screen and see its help; if it does not make it clear, ask.';
$string['proposal:js:escexit'] = 'Esc to leave.';
$string['proposal:js:exit'] = 'Leave';
$string['proposal:js:failed'] = 'It could not be sent. Try again in a while.';
$string['proposal:js:goes'] = 'Ideas and faults go with your name and a picture; doubts, without a picture.';
$string['proposal:js:goesdoubt'] = 'The name of this screen, «{label}», your question and the version go; no picture.';
$string['proposal:js:gone'] = 'That note is no longer on this screen';
$string['proposal:js:helpno'] = 'Not clear, I ask';
$string['proposal:js:helpok'] = 'That does it';
$string['proposal:js:hidenotes'] = 'Hide notes ({n})';
$string['proposal:js:idea'] = 'I have an idea';
$string['proposal:js:ideadesc'] = 'Something you would change or that you miss. Whoever coordinates the improvements reads it and answers you.';
$string['proposal:js:ideashort'] = 'Idea';
$string['proposal:js:intro'] = 'What do you want to tell us about this screen?';
$string['proposal:js:issue'] = 'Something does not work';
$string['proposal:js:issuedesc'] = 'An error, something that does not load or does not do what it should. Whoever coordinates the improvements hears it right now.';
$string['proposal:js:issueshort'] = 'Not working';
$string['proposal:js:light'] = 'light';
$string['proposal:js:markidea'] = 'Mark with the mouse what you would change';
$string['proposal:js:markideatouch'] = 'Mark with your finger what you would change';
$string['proposal:js:markissue'] = 'Mark with the mouse where it fails';
$string['proposal:js:markissuetouch'] = 'Mark with your finger where it fails';
$string['proposal:js:marks0'] = 'The picture, without marks';
$string['proposal:js:marks1'] = 'The picture, with 1 mark';
$string['proposal:js:marksn'] = 'The picture, with {n} marks';
$string['proposal:js:needtext'] = 'Write what you would change or what happened.';
$string['proposal:js:next'] = 'Next';
$string['proposal:js:nextidea'] = 'They answer you here and by mail';
$string['proposal:js:nextideahint'] = 'If it is done, with the version it comes in; if not, with the reason.';
$string['proposal:js:nextissue'] = 'When it is fixed, a notice comes here and a mail';
$string['proposal:js:nextissuehint'] = 'With the version that fixes it.';
$string['proposal:js:nohelp'] = 'This has no help yet.';
$string['proposal:js:nopicture'] = 'The picture of this screen could not be taken. You can send it all the same.';
$string['proposal:js:notehere'] = 'Note about {label}';
$string['proposal:js:notwhat'] = 'I do not know what you rounded';
$string['proposal:js:notwhattext'] = 'Round it a little closer, so that it stays inside the circle.';
$string['proposal:js:pin'] = 'Pin it here';
$string['proposal:js:pinhere'] = 'Leave a note here';
$string['proposal:js:pinheredesc'] = 'Round a place of the screen and pin a note of the centre for everyone.';
$string['proposal:js:pinlead'] = 'Leave a note of the centre in this place. Everyone who comes by will see it.';
$string['proposal:js:pinplaceholder'] = 'Here, in our centre…';
$string['proposal:js:removenote'] = 'Remove';
$string['proposal:js:rounded'] = 'You rounded {label}';
$string['proposal:js:roundhint'] = 'Round with your finger or the mouse what you do not understand.';
$string['proposal:js:roundmove'] = 'Round the new place of the notes of «{label}».';
$string['proposal:js:roundpin'] = 'Round the place the note goes.';
$string['proposal:js:seeguide'] = 'See the guide';
$string['proposal:js:seesteps'] = 'See how it is done';
$string['proposal:js:senddoubt'] = 'Send the doubt';
$string['proposal:js:sendidea'] = 'Send the idea';
$string['proposal:js:sending'] = 'Sending…';
$string['proposal:js:sendissue'] = 'Send the report';
$string['proposal:js:sentwithidea'] = 'Sent with your idea';
$string['proposal:js:sentwithissue'] = 'Sent with your report';
$string['proposal:js:shownotes'] = 'Show notes ({n})';
$string['proposal:js:sideidea'] = 'What you mark goes with your idea';
$string['proposal:js:sideissue'] = 'What you mark goes with your report';
$string['proposal:js:taking'] = 'Taking a picture of the screen…';
$string['proposal:js:thanksidea'] = 'Thank you';
$string['proposal:js:thanksideatext'] = 'Your idea is with whoever coordinates the improvements.';
$string['proposal:js:thanksissue'] = 'Thank you for reporting it';
$string['proposal:js:thanksissuetext'] = 'Whoever coordinates the improvements knows it: they got it right now.';
$string['proposal:js:title'] = 'Suggestions';
$string['proposal:js:today'] = 'Today, at {time}';
$string['proposal:js:toomany'] = 'You have sent many in a short while. Try again later.';
$string['proposal:js:whatdunno'] = 'What do you not understand?';
$string['proposal:js:whatidea'] = 'What would you change?';
$string['proposal:js:whatissue'] = 'What happened?';
$string['proposal:js:whoidea'] = 'Whoever coordinates the improvements reads it.';
$string['proposal:js:whoissue'] = 'Whoever coordinates the improvements gets it right now.';
$string['proposal:open'] = 'See the suggestions';
$string['proposal:platform'] = 'The platform';
$string['proposal:prompt'] = 'A person proposes an improvement of a tool of the platform, from the screen «{$a->screen}» of {$a->tool}. This is what they wrote:

{$a->body}

Answer only with two lines, nothing else:
Summary: the proposal in a line, under 120 characters, in the language of the site.
Tool: the short name of the tool it is about, from this list:
{$a->tools}';
$string['proposal:tell:another'] = 'If something else comes to mind, «Suggestions» is at the top of every screen.';
$string['proposal:tell:dateformat'] = '%e %B';
$string['proposal:tell:hello'] = 'Hello {$a},';
$string['proposal:tell:idea:done'] = 'Your idea is done';
$string['proposal:tell:idea:done:release'] = 'Your idea is done, in version {$a}';
$string['proposal:tell:idea:heading'] = 'Done';
$string['proposal:tell:idea:heading:release'] = 'Done, in version {$a}';
$string['proposal:tell:idea:line'] = 'What you proposed is done. You have it in «{$a}».';
$string['proposal:tell:idea:no'] = 'Your idea, not this time';
$string['proposal:tell:idea:noline'] = 'We read your idea carefully and we will not do it this time. This is why:';
$string['proposal:tell:idea:proposed'] = 'What you proposed on {$a}';
$string['proposal:tell:issue:done'] = 'What you reported is fixed';
$string['proposal:tell:issue:done:release'] = 'What you reported is fixed, in version {$a}';
$string['proposal:tell:issue:heading'] = 'Fixed';
$string['proposal:tell:issue:heading:release'] = 'Fixed, in version {$a}';
$string['proposal:tell:issue:line'] = 'What you reported is fixed. You have it in «{$a}».';
$string['proposal:tell:issue:no'] = 'What you reported, not this time';
$string['proposal:tell:issue:noline'] = 'We looked carefully at what you reported and we will not change it this time. This is why:';
$string['proposal:tell:issue:proposed'] = 'What you reported on {$a}';
$string['proposal:tell:makers'] = 'The people who make {$a}';
$string['proposal:tell:no:heading'] = 'Not this time';
$string['proposal:tell:no:noreason'] = 'Whoever coordinates the improvements did not leave the reason.';
$string['proposal:tell:picture'] = 'Your picture';
$string['proposal:tell:picture:marked'] = 'Your picture, with what you marked';
$string['proposal:tell:reason'] = 'You get it because you sent this suggestion from the platform.';
$string['proposal:tell:role'] = 'Coordinates the improvements';
$string['proposal:tell:see'] = 'Open the page';
$string['proposal:tell:signoff:idea'] = 'Thank you for proposing it,';
$string['proposal:tell:signoff:issue'] = 'Thank you for reporting it,';
$string['proposal:tell:team'] = 'The team of {$a}';
$string['proposal:toomany'] = 'You have sent many in a short while. Try again later.';
$string['proposals:bigger'] = 'See the picture big';
$string['proposals:done:idea'] = 'Done, in version';
$string['proposals:done:issue'] = 'Fixed, in version';
$string['proposals:forward'] = 'Pass to Oksigenia';
$string['proposals:ideas'] = 'Ideas';
$string['proposals:issues'] = 'Not working';
$string['proposals:late'] = 'They already got it: it cannot be undone.';
$string['proposals:lead'] = 'What the people of the site propose, what does not work for them and what they do not understand. Ideas and faults with their picture; doubts without. First, what does not work.';
$string['proposals:marked'] = 'Marked {$a}';
$string['proposals:meta'] = '{$a->who}, {$a->when}, in {$a->where}.';
$string['proposals:no'] = 'Not this, because…';
$string['proposals:none:away'] = 'Nothing at Oksigenia.';
$string['proposals:none:done'] = 'None closed yet.';
$string['proposals:none:doubts'] = 'No doubts to answer.';
$string['proposals:none:new'] = 'Nothing to attend.';
$string['proposals:nopicture'] = 'No picture';
$string['proposals:open'] = 'Open the page';
$string['proposals:remote:failed'] = 'It could not go to Oksigenia in a day. Pass it again or close it here.';
$string['proposals:remote:lost'] = 'Oksigenia does not have it any more. Close it here or pass it again.';
$string['proposals:remote:refused'] = 'Oksigenia did not take it. Close it here or pass it again.';
$string['proposals:save'] = 'Save';
$string['proposals:seal:idea'] = 'Done.';
$string['proposals:seal:idea:release'] = 'Done, in version {$a}.';
$string['proposals:seal:issue'] = 'Fixed.';
$string['proposals:seal:issue:release'] = 'Fixed, in version {$a}.';
$string['proposals:seal:no'] = 'Not this time: {$a}';
$string['proposals:seal:telling'] = '{$a} gets the notice and the mail in a moment.';
$string['proposals:seal:told'] = '{$a} already got it.';
$string['proposals:sealoks'] = 'At Oksigenia since {$a}.';
$string['proposals:sealoks:tail'] = 'When they answer, {$a} gets the answer by itself.';
$string['proposals:tab:away'] = 'At Oksigenia';
$string['proposals:tab:done'] = 'Closed';
$string['proposals:tab:doubts'] = 'Doubts';
$string['proposals:tab:new'] = 'To attend';
$string['proposals:title'] = 'Suggestions';
$string['proposals:undo'] = 'Undo';
$string['proposals:version'] = 'The version it is done in';
$string['proposals:when:day'] = 'on {$a->day} at {$a->hour}';
$string['proposals:when:today'] = 'today at {$a}';
$string['proposals:when:yesterday'] = 'yesterday at {$a}';
$string['proposals:why'] = 'Why not, in a line';
$string['proposals:whyhint'] = 'Saved on Enter, and {$a} gets it with what they proposed.';
$string['task:proposalround'] = 'Suggestions: what goes to Oksigenia and the summary of the ideas of the day';

// The help of each piece with a name (data-oks-anchor), for «No entiendo algo».
$string['help:hours.bag'] = 'The support hours bought apart from the plan. Each piece of work charged to the bank takes its time from here; what the plan includes and courtesy work leave it alone. The ring shows what is left and changes colour when little is left or it runs out.';
$string['help:hours.interventions'] = 'The work your plan includes every month without taking from the bank: how many have been used this month out of those you have. The count starts again every month.';
$string['help:hours.included'] = 'The time given to your platform that is part of what you already pay, such as the included interventions and the plan maintenance. The figure adds up from the date shown; the bar splits it by kind, and the month\'s is below.';
$string['help:hours.courtesy'] = 'Work the provider has done free of charge although the contract did not include it. It takes nothing from the bank or from the month\'s interventions.';
$string['help:hours.usage'] = 'What your platform uses against the limits of your plan: the people who have signed in over the last 30 days and the disk space. The platform itself measures it every few hours.';
$string['help:hours.recent'] = 'The latest work done on your platform, with the day, the time and how each piece counts. The full register has all of it, with the whole descriptions.';
$string['help:hours.months'] = 'The support time of each month and where it went: included interventions, the bank, outside the bank, maintenance and courtesy. All the bars use the same scale, so one month can be compared with another.';
$string['help:hours.register'] = 'Each piece of work done on your platform, month by month, with its day, the work itself, the time it took and a label that says how it counts.';
$string['help:hours.download'] = 'The same register in a file, to keep it or open it in a spreadsheet.';
$string['help:door.state'] = 'Our accounts on your platform stay suspended except while this door is open. While it is open we can come in to work; it closes by itself when the time is up or when you close it, and each visit is written down with who came in and what they did.';
$string['help:door.next'] = 'An agreed visit: on that day, at that time, the door opens by itself and closes when it ends. If it does not suit you, change the day or the time.';
$string['help:door.open'] = 'To open the door for us now: say what for and for how long, and it closes by itself when the time is up.';
$string['help:door.server'] = 'Someone of our team is in the server of your platform now. Each entry to the server is written down as a visit, with the person, their key, the time they came in and the reason.';
$string['help:visits.list'] = 'All our visits, the newest first, each with the person who came in, the time, the reason, the work done and how it closed. The entries to the server are here too, and the agreed visits that never opened.';
$string['help:visits.chain'] = 'Each closed visit carries a seal with the mark of the one before. If one were changed afterwards, it would stop matching and this would say so.';
$string['help:visits.seal'] = 'The seal of the visit, with its mark: the same one you got in a message when it closed. If one day they do not match, the visit was changed.';
$string['help:visits.download'] = 'All the visits in a file, with their marks, to keep them outside the platform.';
