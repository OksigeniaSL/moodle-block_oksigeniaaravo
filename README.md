# Support hours (Oksigenia Aravo)

A Moodle block that shows a hosting client's management how their support time is spent, inside their own Moodle and
read only:

- the **hours bank**: purchased, used and remaining;
- the **included interventions** of the month and whether they have been used;
- the **work log**: date, what was done, time and how it counts, with a CSV and Excel download.

The data is not kept in Moodle. A **central registry** holds it and does the sums; the block reads a snapshot over HTTPS,
keeps a local copy so it still works when the central does not answer ("Updated at…"), and never writes. Nobody records
work from Moodle.

*Aravo* means "hour" in Guaraní.

## Who sees it

Whoever has the `block/oksigeniaaravo:view` capability, given by default to the `manager` archetype, so a management role
sees it and students do not. Add the block to the dashboard. The link to the central registry is shown to site
administrators only.

The block does not show in the Moodle mobile app: the support hours are read in the browser, also on a phone, where the
card and the register adapt to the screen.

## In «Your work»

When the site has [«Your work» (Oksigenia Tembiapo)](https://github.com/OksigeniaSL/moodle-block_oksigeniatembiapo#readme),
the dashboard block where each service of the site has a door, the support hours add theirs (contract version 2), for
the same people who see the block:

- the door opens the register;
- its state, in one short line with two figures: what is left in the bank and how many tasks were done this week or, in
  a week with none yet, this month's interventions;
- an alert, for today, when the bank is used up or the site reaches a limit of its plan (active users or disk).

It reads only the local copy, never the network, and without «Your work» installed nothing calls it.

## The access door

Optional, and off until it is set up. The provider's accounts in the site, one per person, stay suspended while the door
is closed and have their role only while it is open, and each visit is written down. The site is the client's: the
client opens the door, or it opens by itself on a day agreed beforehand.

- **The client opens it** from the card or from the page of the visits: what for (something they asked for, the review,
  something else, with a note if they wish) and for how long (1, 2 or 4 hours). It closes by itself when the time is up,
  or when they close it.
- **An agreed visit** is set from the server
  (`php blocks/oksigeniaaravo/cli/door.php --plan="2026-12-15 09:00" --hours=2`). The client sees it coming on the card
  and can move it, and it opens and closes by itself.
- **The monthly review** is set once, as a rule
  (`php blocks/oksigeniaaravo/cli/door.php --monthly="first tuesday 10:00" --hours=2`): the week of the month (first to
  fourth, or last), the day and the site's time. Nobody plans it month by month: the next visit is planned by itself, one
  at a time, and the next month's appears once this one has opened. The card says it comes back every month; moving one
  moves only that one. Without `--reason`, each says «Review of» and its month; `--monthly=off` takes the rule away.
- **In an emergency** the provider opens it from the server
  (`php blocks/oksigeniaaravo/cli/door.php --open --reason="..." --hours=2`), and the client's people are told at once.
- **The page of the visits** goes month by month: who came in, who opened the door, what for, for how long, and what the
  account did while it was open, as a summary of the site's logs. It also lists the agreed visits nobody opened in time.
  CSV and Excel download.
- **Each closed visit is sealed** with the hash of the one before it, and the client's people get a message with the
  visit and its seal. The chain shows a visit that was changed on its own afterwards. It does not prove that nobody
  touched anything: whoever has the database can make the whole chain again, but not the messages already sent.
- **A site administrator is never an account of the door**, since the door would suspend them; if the setting names
  one, or a name that is nobody's, the card says so. When the main administrator, the one command-line scripts and the
  cron run as, has the «nologin» authentication, the page of the visits names it: what is done from the server is
  logged under that account, which cannot sign in on the web.
- **Entering the server** (SSH) does not go through this door. The server can write each entry down here, though, as a
  visit of its own: who came in, with which key, from where, when and what for. The client's people are told when it
  begins, and when it ends it is sealed in the same chain and sent like any visit. It does not open the door, and it can
  go on while the door is open. Without it, the card and the page say that the server goes apart. The server's side
  (asking what for, keeping the entries while the site is down) is the server's; the block takes three commands:

  ```
  php blocks/oksigeniaaravo/cli/door.php --server-open --ref=<session> --at=<unix time> --from=<IP> --key=SHA256:...
      [--who=<username>] [--command="..."] [--queued]
  php blocks/oksigeniaaravo/cli/door.php --server-reason --ref=<session> --reason="..."
  php blocks/oksigeniaaravo/cli/door.php --server-close --ref=<session> --at=<unix time> [--lost] [--queued]
  ```

  `--ref` is the server's own id of the session, so the same command twice does nothing the second time. `--queued` says
  the site was down and it comes late; `--lost`, that the session was cut and the time is the last one known. They exit
  with 0 when it is written down, now or before; with 2 when it is refused for good; with anything else when it can be
  tried again later.

Whoever has `block/oksigeniaaravo:door` (the `manager` archetype) opens and closes it; the provider's accounts never
can. Two messages, which each person can turn on or off in their preferences: the door opened by itself or in an
emergency, or someone came into the server; and a visit or an entry to the server ended, with its seal.

## Suggestions and «I don't understand something»

The card, the register and the page of the visits carry the button of «Sugerencias», the common piece of the Oksigenia
plugins: an idea or something that does not work, with a picture of the screen marked on top, or a question about a
part that is not clear. Each part of these screens has a name and its own help, which shows first; the questions go to
whoever looks after the platform, and what is about the tool and not the site can be passed to the provider. The page
`blocks/oksigeniaaravo/proposals.php` lists them, for the site administrators and whoever has
`block/oksigeniaaravo:proposals`.

## Requirements

- Moodle 4.5 to 5.3.
- PHP 8.1 or later.
- Optional: «Your work» (Oksigenia Tembiapo), for the door in it.
- Outbound HTTPS to the central registry.

## Install

Copy the plugin to `blocks/oksigeniaaravo` and finish the install as an administrator. Then, under
*Site administration → Plugins → Blocks → Support hours*, set the central registry endpoint and, if the registry asks
for one, an access token. Add the block to the dashboard.

## Settings

| Setting | What it does |
|---|---|
| Central registry endpoint | The full HTTPS URL the block reads from. |
| Access token | Optional. Only for a server the registry does not recognise by its IP. |
| Provider name | The block title when the central does not send one. |
| Provider's accounts | The usernames of the provider's accounts, one per person, separated by commas. Empty: no door. They are suspended whenever the door is closed. |
| Role while the door is open | The role those accounts have in the whole site while it is open; it is taken away when it closes. |
| Entries to the server | Tick it when the server writes its entries down here, so the door and the page of the visits say so. |
| Refresh on view | When the register page is opened and the local copy is older than this many minutes, it is read again. |

A scheduled task also refreshes the local copy in the background.

## Privacy

The block keeps a local copy of the support data held in the external central registry and shows it; that copy holds no
personal data about the site's users. The access door, once set up, keeps its visits in the site: who opened the door,
when, what for, and what the provider's account did while it was open; and, for each entry to the server, who of the
provider came in, with which key and from which address. The suggestions keep what each person proposed or asked, with
the picture of the screen; what is passed to the provider goes without their name or email. See the privacy provider
for the declaration.

## Licence

GNU GPL v3 or later. Copyright Oksigenia SL.
