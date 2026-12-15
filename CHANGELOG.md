# Changelog

All notable changes to this plugin are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the plugin uses a `major.minor.patch` release string.

## [Unreleased]

## [0.13.2] - 2026-12-15

### Added
- The product's signature, «Aravo, by Oksigenia», small and linked to oksigenia.com: at the foot of the card, the register
  and the page of the visits, and as the last line of the door's notices.

### Changed
- Five help and privacy texts listed what is written down as a string of questions (who, with which key, when, what
  for); they name each thing instead.

## [0.13.1] - 2026-12-10

### Changed
- The common piece of suggestions, copied again from the kit: at most 10 suggestions and questions per person in an
  hour and 30 in a day, the picture read whole and saved again as an image, one vote per person and piece, and only the
  notes the page was given. The question balloon stays inside the window when the part it rounds fills it.
- The button of the door's notices says where it leads («Ver las visitas de…»), since the app shows it as a large
  button; it said only «Visitas».
- The Spanish texts say «enviar» instead of «mandar», and use fewer guillemets: the names of screens go without them.
## [0.13.0] - 2026-12-05

### Added
- The monthly review of the access door, set once as a rule (`cli/door.php --monthly="first tuesday 10:00" --hours=2`):
  the next visit is planned by itself, one at a time, so that nobody has to plan it month by month. The client sees it
  coming on the card, which says that it comes back every month, and can move it; moving one moves only that one.
  `--monthly=off` takes the rule away, and `--status` says it.
- «Sugerencias» and «No entiendo algo», the common piece of the Oksigenia plugins: the button on the card, the register
  and the page of the visits, an idea or something that does not work with the picture of the screen, or a question about
  a part. Each part of the three screens has a name and its own help; the page `proposals.php` gathers what arrives.

### Changed
- Moodle 4.5 to 5.3: 4.1 to 4.4 are no longer supported, since a managed site runs only LTS branches.
- A setting spoke to the reader as «usted»; it says «tú», like the rest of the block.

## [0.12.1] - 2026-12-02

### Fixed
- The door's notices no longer go to accounts nobody can sign in with: the server's, with the «nologin» authentication, and
  suspended ones. The server's account is the first administrator on a hosted site, and each notice piled up in its
  inbox, where nobody reads it.

## [0.12.0] - 2026-12-02

### Added
- Entries to the server, written down by the server as visits of their own (`cli/door.php --server-open`,
  `--server-reason`, `--server-close`): who came in, with which key, from where, when and what for. The client's people
  are told when one begins, the card says who is in the server while it lasts, and when it ends it is sealed in the same
  chain and sent with its mark, like any visit. It does not open the door or touch the accounts, and it can go on while
  the door is open. The same command twice does nothing the second time, so the server can keep the entries while the
  site is down and send them later (`--queued`, which the visit says); a session that was cut ends with `--lost`. The
  download has the address, the key and the command in their own columns.
- A setting, «Entries to the server», so the door and the page of the visits say that those entries are written down
  here; without it they say that the server goes apart.

## [0.11.0] - 2026-11-30

### Added
- The access door, optional and off until it is set up: the provider's accounts in the site, one per person, suspended
  while it is closed and with their role only while it is open. The client opens it from the card or the page of the
  visits, for 1, 2 or 4 hours; a visit agreed for later opens and closes by itself (`cli/door.php --plan`), and the client
  can move it; in an emergency the provider opens it from the server and the client is told at once. Each visit is
  written down with who came in, who opened it, what for and what the account did, sealed with the hash of the one
  before and sent to the client when it closes; a page of the visits by month, with CSV and Excel download.
- When the main administrator has the «nologin» authentication, the page of the visits names it as the account that
  work done from the server is logged under.

### Changed
- Without an hours bag, the card and the register still show the month's included interventions and what is included
  at no cost (the interventions as the last row of that card); before, they went away with the bag.
- The folded card says what it counts and which month: «Interventions for November: 1 of 1». The included card's
  «This month» names the month too, and so does the line of «Your work».
- No middle dots joining data, no arrows after links and no spaced capitals in labels.
- On the register page, the plan's gauges are cards, like the months.

### Fixed
- Folded, the card's hidden content could still be read by a screen reader and reached with Tab; it is now out of
  reach until the card unfolds, and the toggle says which part it controls.
- The bag's ring and the plan's gauges were read twice by a screen reader, as a picture and as text.

## [0.10.1] - 2026-11-21

### Fixed
- In dark mode, the card's link to the full register and the register's link to the central register are no longer
  underlined: Boost underlines every link of the main region that is not a `.btn`, so these two standalone links carry
  `.btn` and drop the button look. They are underlined on hover and on keyboard focus, as before.

## [0.10.0] - 2026-11-17

### Changed
- The register page speaks the card's language instead of Moodle's tables: at the top, the bag ring, this month's
  interventions, what is included at no cost and the plan usage as the card draws them (shared templates `bag` and
  `usage`); each month as a bar of where its time went (included interventions, bag, out of the bag, maintenance and,
  in a month that had one, courtesy), all on one scale; and the work log grouped by month, each work with its day,
  its whole text, its time and how it counts.
- The download is a link for CSV and one for Excel, with no select and no script; a site with neither on gets a link
  for each format it has on.

### Fixed
- A work's date is read as a day in the viewer's timezone: midnight in the server's timezone could show the day
  before to a viewer west of it, in the register, the download and the included time's start date.

## [0.9.0] - 2026-11-14

### Changed
- In the card, each of the latest tasks shows in two lines at most; the register keeps the whole text.

### Fixed
- The download's file name keeps the leading zero of the day: from the 1st to the 9th of each month it was
  `aravo-2026112` (Moodle's `userdate()` drops that zero by default) and is now `aravo-20261102`.

## [0.8.0] - 2026-11-09

### Added
- A door in «Your work» (`block_oksigeniatembiapo`, contract version 2) through
  `block_oksigeniaaravo_oksigenia_work()` in `lib.php`: for whoever may see the block, it opens the register and says in
  one short line, with two figures, what is left in the bank (or that the balance is low) and how many tasks were done
  this week, counted from the first day of the week of the person's calendar, or, in a week with none yet, this month's
  interventions. It gives an alert for today when the bank is used up or the site reaches a limit of its plan. It reads
  only the local copy.
- Before the first data arrives, the block and the register say what will show there and when; a site administrator
  also sees what is missing (the central address, with a link to the settings) or why the last read did not work.

### Fixed
- The block's settings page now shows in the site administration (*Plugins → Blocks → Support hours*). The block said it
  had no site settings (`has_config()` was false), so Moodle never loaded `settings.php`, and the central address could
  only be set from the command line.

### Changed
- A figure and its unit never split across lines: non-breaking spaces in the durations, the disk and the percentage.
- The provider's name is marked `translate="no"`, so the browser's translator leaves it as it is.
- The README says that the block does not show in the Moodle mobile app and that the support hours are read in the
  browser.

## [0.7.1] and earlier - 2026-10-26

### Fixed
- A half-moon gauge at 0% no longer shows a stray second dot at the far end of the arc (the round-capped
  `stroke-dasharray` pattern repeated); the gap is now longer than the path so only the start dot shows.

### Added
- "At no cost" cards next to the ring: the contract's included work (interventions, the welcome allowance and plan
  maintenance) as a headline figure with the accumulated total, its period, a split bar by type and this month's
  amount; and, apart, the discretionary "Courtesy" (work Oksigenia chooses not to charge, outside the contract), shown
  when the central sends `courtesy` entries. Replaces the small "included" chip.

### Added
- Central notice: when the snapshot carries a `notice` (a `label` and a `text`), the block and the register show it on
  top — also when the card is folded. It is meant for the central to mark a site (for example a demo showing sample
  data); absent on real clients, so nothing shows. The text comes ready from the central; the block only displays it.

### Changed
- On load the bag ring and the usage gauges sweep up from zero to their value (CSS animation, `prefers-reduced-motion`).

### Changed
- Visual redesign of the card: the bag is a ring (with the emblem's ñandutí lace inside and the balance at the
  centre), this month's interventions are pips, the plan usage shows as half-moon gauges, and there is a subtitle.
  States carry a word as well as a colour. All colours come from the theme variables (light, dark and each client's
  brand), and the layout adapts to the block's own width with container queries. Oksigenia's symbol appears in the
  foot signature and in the collapsed summary. Inline SVGs, no CDN. The register page keeps its earlier look.

### Added
- The card opens on entry, shows a one-time note that only the management sees it, then folds itself to a compact
  one-line summary (bag balance and this month's interventions) that the manager can re-open with a click. Progressive
  enhancement (an inline AMD module): with JavaScript off the card stays fully shown. Honours `prefers-reduced-motion`.
- "Included at no cost" figure: the support time done for the client that does not discount the bag (included
  interventions, the first-month courtesy and plan maintenance), so the value of the work is visible.

### Changed
- The bars rise from zero on load and the card eases in (CSS only, guarded by `prefers-reduced-motion`); the figure
  carries more weight and the bars a subtle depth and sheen that read the same in light and dark.

### Added
- Plan usage: a section with active users (last 30 days) and disk, each against the client's limit, measured locally
  and compared to the limits the central sends per client (`client.limits`). Shown only when limits are set.

## [0.1.0]

### Added
- First skeleton of the block: reads a snapshot from the central registry over HTTPS, keeps a local copy, and shows the
  hours bank, this month's included intervention and the latest work on the dashboard card.
- Register page with the per-month summary, the full work log and a CSV/Excel download.
- Global settings (central endpoint, optional token, provider name, refresh interval), a scheduled task to refresh the
  local copy, capabilities, and the privacy provider.
- PHPUnit tests for the snapshot reading, the duration formatting, the presenter, and every branch of keeping the local
  copy from a central read; a Behat scenario for the manager's walkthrough.
- Continuous integration from Moodle 4.1 to 5.3.
