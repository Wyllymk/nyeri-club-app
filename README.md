# Nyeri Club App — theme

The interface for the Nyeri Club app: light, fast, and installable as a PWA.

It draws every screen for every role in one design: sign in, book a tee time,
my bookings, my guests, the tee sheet, the gate desk, members, suppliers,
accommodation, reports, audit log and settings.

The plugin holds the rules and the data: [nyeri-club-plugin](https://github.com/Wyllymk/nyeri-club-plugin).

- **Version:** 2.9.33
- **Requires:** WordPress 6.4+, PHP 8.0+
- **Repo:** https://github.com/Wyllymk/nyeri-club-app

## Build

```bash
npm install
npm run build      # Tailwind + esbuild + manifest + service worker into assets/dist
npm run dev        # Tailwind in watch mode
```

`assets/dist/` is committed, because the site serves it as is.

## Install

1. Put the folder `nyeri-club-app` in `wp-content/themes/`.
2. Activate it in **Appearance → Themes**.
3. Activate the plugin `nyeri-club-plugin`.

## Updates

The theme updates itself from GitHub releases. The release asset is downloaded
straight from GitHub, so the update works even when this site is not reachable
from the internet. When the repo is private, set a server-side token so the
download can authenticate:

```php
// wp-config.php
define( 'NCA_GITHUB_TOKEN', 'github_pat_...' );
```

The token stays on the server and is attached to the download request only.

The update screen asks GitHub on every check, so a new release appears at once. WordPress may auto-update this theme.

## Release a new version

1. Change the version in `style.css` (`Version:`) and in `functions.php` (`NCA_THEME_VERSION`).
2. Add the change to the changelog below.
3. Commit and push.
4. Tag it: `git tag v2.1.1 && git push origin v2.1.1`.
5. GitHub Actions builds the assets and `nyeri-club-app.zip`, then makes the release.

## Structure

```
style.css                   theme header
functions.php               setup, asset loading, page frame helpers
inc/classes.php             the class set every screen uses
inc/updater.php             updates from GitHub releases
templates/                  one file per route
template-parts/layout/      guest, member and staff frames
assets/src/css/app.css      Tailwind source
assets/src/js/              Alpine components, one per screen
assets/dist/                built CSS, JS, service worker
```

## Checks

```bash
npm ci
npm run build
```

CI runs this on every push and fails if the build does not finish.

## Pages

Every page is a virtual route. The plugin guards access by role; the theme draws the screen.

| Address | Page | Who can open it |
|---|---|---|
| `/login`, `/login/verify` | Sign in | Anyone not signed in |
| `/home` | Member home | Members |
| `/my-guests` | My guests | Members |
| `/profile` | Profile | Any signed-in user |
| `/book` | Book a tee time | Members with booking rights |
| `/dashboard` | Dashboard | Staff |
| `/tee-sheet` | Tee sheet | Staff with sheet rights |
| `/members` | Members | Staff |
| `/reciprocal` | Reciprocal Members | Staff |
| `/team` | Staff accounts | General manager only |
| `/settings` | Settings | Staff |
| `/sms-logs` | SMS logs | Staff |
| `/audit-logs` | Audit logs | Staff |
| `/desk` | Desk home | Desk, visitor or sheet rights |
| `/visitors` | Front desk | Desk, visitor or sheet rights |
| `/guests` | Guest register | Visitor or sheet rights |
| `/suppliers` | Supplier register | Visitor or sheet rights |
| `/accommodation` | Accommodation | Visitor or sheet rights |
| `/clubs` | Reciprocating clubs | Visitor or sheet rights |
| `/reports` | Reports | Reports right |
| `/help` | Help | Any signed-in user |
| `/privacy`, `/terms` | Privacy and terms | Anyone |

## Roles

Member, Reception, Gate, Golf admin, Club admin, Chairman, General manager, Administrator. Modules can be switched off in Settings.

## Changelog

### 2.9.33 — 24 December 2026

- Settings, Visitors now has Check accommodation guests out after, in days. The default is 7 and the range is 1 to 365. The plugin checks out open stays after that many days.

### 2.9.32 — 23 December 2026

- Accommodation now loads only the tab that is open. The Guests tab or the Stays tab makes one API request instead of two, so the page opens faster.

### 2.9.31 — 23 December 2026

- Version aligned with plugin 2.9.31 for the API security header update.

### 2.9.30 — 23 December 2026

- Turnstile now uses a Managed widget with `interaction-only`, like the App for Cloudflare plugin. It stays hidden until Cloudflare needs a click, and Cloudflare handles retries.
- Sign in waits for the running Turnstile challenge and no longer resets it in a loop, so the security check no longer fails or repeats.

### 2.9.29 — 22 December 2026

- Accommodation now opens on the Guests tab, with Stays second, matching the Guests and Guest visits order.
- The Who is coming today and Next tee times rows on the dashboard are clear cards with a border and fill in both light and dark mode.

### 2.9.28 — 22 December 2026

- The sign in card is centred in the space above the footer and stays compact on tablets.
- Light mode fields, soft buttons, tabs and steppers have clear borders so they are easy to see.
- The bottom menu uses a short label for Accommodation so labels do not overlap.

### 2.9.27 — 22 December 2026

- The privacy page now references the Cloudflare Turnstile Privacy Addendum for invisible security checks.

### 2.9.26 — 22 December 2026

- The bottom menu shows as many items as fit on phones and tablets; the rest stay under More. Items are evenly spaced.
- Cloudflare Turnstile now resets and retries on its own, stays hidden, and does not send the same token twice.
- Dashboard, desk, tee sheet, book, member home, front desk and settings use the first-screen data in the HTML boot block instead of a second API call.
- Desk home loads today's visitors and tee sheet in one request.
- Links now prefetch the next page HTML on hover, focus and touch; API data is prefetched for screens that still load by API and kept private for 15 seconds.

### 2.9.25 — 21 December 2026

- Reciprocal Members now loads its list and the club picker in one API call, and Clubs loads its clubs and visits in one API call.
- An admin notice now warns when the Nyeri Club App plugin is inactive after an update, with an Activate button, and when the plugin and theme versions differ.

### 2.9.15 — 16 December 2026

- Front desk cards no longer show phone numbers and keep balanced In/Out cells on mobile.
- Action buttons are responsive and organized for every visit state and guest type.
- Reciprocal visit form and profile show casual visit limits.
- Added a list of pages and role permissions in the documentation.

### 2.9.14 — 16 December 2026

- Guest, supplier, accommodation and reciprocal member registers search existing records before adding, show the existing details and let you reuse them. Saving also registers the visit or stay.
- All sign-ins require an ID number that matches the record on file, and sign-in is blocked before the visit date.
- Reciprocal golf is now Reciprocal members, with member and visit registration and sign-in on the page.
- The profile opens as a modal with a close button for members, the same as admin accounts.
- Fixed the reciprocal visitor PDF type and the activity trail in the reciprocal drawer.

### 2.9.13 — 15 December 2026

- Sign in button shows Checking browser while Cloudflare runs.
- Disabled buttons stay visible with a muted background.
- Cloudflare card: use a Managed Turnstile widget in the Cloudflare dashboard. The code uses `interaction-only`, so it stays hidden until Cloudflare needs a click.

### 2.9.12 — 15 December 2026

- Staff form offers Golf admin.
- Staff page is for the general manager only.

### 2.9.11 — 15 December 2026

- Version aligned with the plugin. No theme changes.

### 2.9.10 — 15 December 2026

- The theme site link points to the GitHub repository.

### 2.9.9 — 15 December 2026

- The confirm sign-in page has better contrast in light and dark mode.
- The Back to sign in button is visible in light mode.
- The theme has a new screenshot and author details.
- The name is Nyeri Club App on the login page.
- Tested on WordPress 7.2.

### 2.9.8 — 15 December 2026

- The security check no longer blocks sign-in before it finishes.
- The check box shows only when Cloudflare needs it.
- No empty space under the login form.

### 2.9.7 — 15 December 2026

- Better contrast in light and dark mode.
- The profile avatar now shows a tap hint.
- Members get a Profile tab in the phone bottom menu.
- The tee times page no longer scrolls sideways on a phone.
- Slot labels wrap instead of being cut off.
- Styles and scripts update at once after an update.

### 2.9.6 — 14 December 2026

- Fixed updates: download from the direct release URL instead of the GitHub API URL, so the package installs correctly.

### 2.9.5 — 14 December 2026

- Removed the trouble-signing-in card from the sign-in page.

### 2.9.4 — 14 December 2026

- The theme details screen now shows a screenshot, an FAQ and a full changelog, with author and home page links.

### 2.9.3 — 14 December 2026

- Updates now download the release asset straight from GitHub instead of through this site. This removes the "Service Unavailable" failure when the site is not live, and lets the update work on a local or offline site.
- The server-side token is attached to the download request only, when the repo is private.

### 2.9.2 — 14 December 2026

- Every reciprocal member, club, supplier and accommodation guest sheet now shows an activity log: each visit and stay in their name, the time, the result and the staff member who did it.
- Reciprocal member history shows the real check-in time and the Approved state.
- Card text no longer cuts a name, an email, a club or a number on a phone. Search boxes and the main buttons fill the width.
- Report dates and settings opening hours stack on a phone instead of running into each other.
- An empty value shows None, and a club with no country no longer leaves a stray dot.

### 2.9.1 — 13 December 2026

- Added a maskable 192px app icon. Android pads a plain icon with a white plate, which showed as a ring around the splash icon and the home screen icon. A maskable icon keeps the club green to the edge at both sizes.
- The browser tab icon is the club logo on its own, with no background and no border.

### 2.9.0 — 13 December 2026

- Members now get the phone bottom bar: Home, Book and My guests as tabs, and the rest under **More**. It is the same bar administrators use.
- Staff screens show the profile picture at the top right on a phone, not a generic icon.
- The theme switch sits above the bottom bar, so it no longer covers **More**.
- The app icons now sit on the club green `#0f6145`, with no white square, and the manifest starts in portrait with the same green splash. Remove and reinstall an installed app once to pick up the new icon.
- Sign in sends one six-digit code by email and by SMS. The email also holds the sign-in link.

### 2.8.6 — 13 December 2026

- The theme now allows WordPress to auto-update it.
- The update check asks GitHub on every run, so a new release shows at once.
- The chairman is a member, not staff. The general manager can make a member chairman and change him back.
- Required inputs show a red asterisk across the app.
- Every delete button uses the red danger button style.
- The offline page, login page, help centre and privacy page now describe the Nyeri Club app for golf and visitor management, not only tee bookings.
- Removed the white square behind the maskable app icon and the square ring around the desktop login logo. The manifest and browser icons now carry a version so a new icon is picked up.

### 2.8.4 — 12 December 2026

- Fixed the login trouble-signing-in box contrast in dark mode, removed the email and club website links, and simplified the call button.
- Kept the theme version in step with the plugin at 2.8.4.

### 2.8.2 — 12 December 2026

- Removed the Quick actions box from the dashboard. The failed SMS notice stays as a banner.

### 2.8.1 — 12 December 2026

- Sign in now works behind Cloudflare. Turnstile verification no longer sends the visitor IP.
- The Cloudflare widget sits below the password field.
- The sign in page has a clear, clickable phone number for the club office.
- GitHub updater token handling matches the plugin.

### 2.8.0 — 12 December 2026

- Required fields carry a red asterisk, with a screen reader word for it. Labels use the same
  style on every form.
- Focus rings show on every link, button and field. Check boxes and radios look the same in light
  and dark mode, ticked or not. The close button on a sheet stays visible in dark mode.
- Cards and sheets are less round, so the screens read as a club system, not a toy.
- A 360px phone is the smallest supported width. The tee sheet day strip, booking rows and sheets
  fit without a sideways scroll.
- Search boxes say what they search, and members and guests add a scope picker.
- A member or guest record shows the activity trail and a Profile PDF button.
- The tee sheet asks for one place or the whole flight before it saves.
- Recent bookings on the member sheet show the time again.

### 2.7.0 — 12 December 2026

- Dashboard shows the course and the gate in one view, with golf numbers, visitor numbers,
  who is coming today, the next tee times and quick actions for both.
- Side menu scrolls, and the order is: Dashboard, Today, Front desk, Tee sheet, Guests, Suppliers,
  Accommodation, Reciprocal Members, Clubs, Members, Staff, Reports, Settings, logs, Book for myself.
  "Book for myself" shows only to staff.
- New date stepper and icon buttons for back, next, refresh and profile, with dark mode styles.
  The refresh icon turns while the page loads.
- PDF buttons on members, staff, guests, suppliers, accommodation, reciprocal visitors, tee times,
  the audit log and reports. The download keeps the club logo and the chosen period.
- Register a visit asks for the host. The desk picks a member, or the chairman and general manager
  pick a courtesy host. The save button checks the choice before it sends.
- Phone fields get a Contacts button on phones that allow it, so the name and number are filled in
  one tap.
- Member home has two large buttons: book a tee time and register a guest. The guest sheet opens
  straight from the link.
- Reports show golf and visitor numbers together, with PDF and CSV downloads.

### 2.6.0 — 11 December 2026

- The service worker matches cached files without the version query, so a cached file is used on
  the first try. It still stores no signed in page and no API data.
- Offline check: the worker is active, scope `/`, and the cache holds the stylesheet, scripts,
  font and icon.

### 2.5.0 — 11 December 2026

- Desk home (`/desk`): reception and gate land here. Today's visitors and today's flights sit
  side by side, with approve, sign in and sign out on the row.
- A Visitors tab in settings for the limits, identity checks and auto sign out.

### 2.4.0 — 11 December 2026

- Member home (`/home`): the next tee time, the rounds after it and your guests.
- My guests (`/my-guests`): book a visit for an existing guest or a new one, and cancel an
  upcoming visit.
- Profile page (`/profile`) with the same form as the profile sheet: name, email, phone,
  message choices, picture and password.
- The member header links to home, the tee sheet, my guests and the profile.

### 2.3.0 — 11 December 2026

- New screens, all in the same glass language: the gate desk (`/visitors`), guests (`/guests`),
  suppliers (`/suppliers`), accommodation (`/accommodation`), reciprocating clubs (`/clubs`)
  and visitor reports (`/reports`).
- The gate desk shows who is expected, who is inside and who is late, with sign in and sign out
  on each row.
- Guests, suppliers and clubs share one directory layout (`template-parts/visitor-directory.php`):
  a search field, a status filter, a list and a side sheet for the record.
- Reports show visit counts per kind and a CSV export.
- The side menu is now filtered by capability, so each role sees only the pages it may open.
- The phone bottom bar shows the first three menu items as tabs and puts the rest under **More**.
- New `.nca-sheet` panel: solid, readable, light and dark, used by every dialog.
- The strict content security policy stays intact: WordPress background prefetch rules are off.

### 2.2.0 — 11 December 2026

- New look: glassmorphism. Frosted panels over a soft emerald and brass light, in light and dark.
  One glass language for cards, fields, buttons, menus and dialogs.
- New sign in screen: club panel beside the form, password or link, on every screen size.
- Staff shell: dark emerald glass side menu with a brass accent on the active item.
- Rename: theme helpers `nca_*`, boot object `nca-boot`, virtual query vars `nca_page` / `nca_asset`.

### 2.1.0 — 10 December 2026

- Add self-updates from GitHub releases, with a signed download link for the private repo.
- Add CI (asset build) and a release workflow.
- Add this README.

### 2.0.0 — 10 December 2026

- First version of the Nyeri Club App theme: the booking interface with a new name and folder.
