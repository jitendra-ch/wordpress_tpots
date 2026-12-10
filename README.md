# University Programs Theme

A classic WordPress theme built from the "University Website" Figma design, with a custom **Programs** module:

- custom post type and taxonomy
- React admin panel for the program fields
- custom URLs
- reusable program card
- detail page
- Interactivity API filter
- click tracking written to a log file

No plugins are used. Everything is inside this theme.

---

## 1. Requirements

| Item | Version |
|---|---|
| WordPress | 6.7 or newer (tested on 7.2) |
| PHP | 7.4 or newer (tested on 7.4 CLI and 8.1 Apache) |
| Node / npm | Node 18+ (only needed to rebuild the JS) |
| Web server | Apache with `AllowOverride All` (for pretty permalinks and the log folder deny rule) |

## 2. Setup

1. Copy or clone this repository into `wp-content/themes/university-programs`.
2. Go to **Appearance → Themes** and activate **University Programs**. Activation does three things:
   - creates the terms **Undergraduate** and **Postgraduate**
   - schedules the log cleanup job
   - flushes the rewrite rules
3. Go to **Settings → Permalinks** and pick **Post name** (`/%postname%/`).
4. Add the content. Use either option:
   - **Option A (WXR):** **Tools → Import → WordPress**, then import `docs/export/university-programs.xml`. Tick "Download and import file attachments". This adds the 10 programs, the pages, the menus and the images.
   - **Option B (WP-CLI seeder):** run `wp programs seed`. This creates the 10 programs, 5 per type, with images, academic year, duration and content sections. It is safe to run more than once.
5. Finish the settings that a WXR file cannot carry:
   - **Settings → Reading:** set the front page to **Home**.
   - **Appearance → Menus:** assign the menus to **Primary**, **Footer** and **Legal**.
6. Optional: change texts, images, phone, social links and the Apply Now URL in **Appearance → Customize → University Theme**. Every field has a default from the Figma design, so the site looks right without this step.

## 3. Build

The compiled files in `build/` **are committed**, so the theme works without running npm. To rebuild:

```bash
npm install
npm run build        # production build: build/admin and build/frontend
npm run start        # watch mode while developing
npm run lint:js      # ESLint (WordPress rules) for src/ and assets/js/
npm run lint:css     # Stylelint for src/**/*.scss
```

There are two webpack builds (see `webpack.config.js`):

- `src/admin/index.js` → `build/admin/`, a normal script for the React admin panel.
- `src/frontend/view.js` → `build/frontend/`, an ES module for the Interactivity API (`@wordpress/interactivity`).

The other front-end scripts in `assets/js/` are small vanilla JS files and need no build step: menu, slider, lead form and tracking.

## 4. Folder structure

```
university-programs/
├── style.css, functions.php, screenshot.png
├── header.php, footer.php, index.php, page.php, single.php, 404.php
├── front-page.php               Home page (hero slider, careers, our programmes)
├── archive-program.php          /programmes
├── taxonomy-program-type.php    /programmes/undergraduate, /programmes/postgraduate
├── single-program.php           /programmes/{program-slug}
├── inc/                         PHP, one file per feature
│   ├── setup.php                theme supports, menus, image sizes
│   ├── enqueue.php              CSS / JS loading
│   ├── customizer.php           editable texts and images (with Figma defaults)
│   ├── template-functions.php   small helpers (icons, option images, URLs)
│   ├── post-types.php           program CPT + program-type taxonomy + default terms
│   ├── meta.php                 register_post_meta() with schema and sanitizing
│   ├── admin-panel.php          React meta box, nonce + capability checks on save
│   ├── routing.php              rewrite rules, term links, slug-conflict guards, titles
│   ├── breadcrumbs.php          breadcrumb data
│   ├── program-card.php         university_program_card() / university_program_grid()
│   ├── programme-listing.php    listing data, REST GET route, Interactivity state
│   ├── tracking.php             program_track_attr(), REST POST route, log writer, cron
│   ├── schema.php               JSON-LD (Course + BreadcrumbList) on program pages
│   ├── lead-form.php            enquiry popup handler (private "program_lead" post type)
│   └── cli.php                  wp programs seed
├── template-parts/
│   ├── program-card.php         the reusable card
│   ├── programme-listing.php    banner, breadcrumbs, filter bar, results, empty/loading/error
│   ├── filter-bar.php
│   ├── breadcrumbs.php
│   ├── lead-modal.php           "Register your interest" popup + thank you message
│   ├── program/                 detail page: hero, content sections, related programs
│   └── home/                    hero slider, careers, programme type cards
├── src/admin/                   React admin panel (components + SCSS)
├── src/frontend/view.js         Interactivity API store for the filter
├── build/                       compiled admin and frontend files (committed)
├── assets/                      css, js, fonts (Lexend, self-hosted), images
├── tests/tracking-test.php      tests for the tracking helper and endpoint
└── docs/export/                 WXR export
```

## 5. What was built (by task)

**Figma pages**
- Home, programme listing, lead form popup and thank you message.
- Header and footer are separate files.
- The Lexend font is self-hosted.
- Desktop matches the Figma frame (1728px, container 1200px). Tablet and mobile layouts were added, because Figma has desktop only.

**Content structure**
- CPT `program` (label "Programs", rewrite slug `programmes`).
- Hierarchical taxonomy `program-type` with Undergraduate and Postgraduate.
- 10 programs, 5 per type, each with a featured image, a title and all meta.

**Custom fields**
- `program_academic_year` (text), `program_duration` (text) and `program_content_sections` (array of `{title, description, image_id}`).
- All are registered with `register_post_meta()`, `show_in_rest`, a JSON schema, a sanitize callback and an `auth_callback`.

**React admin panel**
- Custom-styled cards, not default WP fields.
- The repeater supports add, remove (with confirm), move up/down, collapse/expand, and an image from the media library.
- On save: nonce, autosave/revision checks and `edit_post` capability.
- Every value is sanitized. An invalid academic year (it must look like `2025-26`) is not saved, and an admin notice explains why.

**Routing**
- `/programmes`: all programs, grouped by type with a heading per type.
- `/programmes/undergraduate` and `/programmes/postgraduate`.
- `/programmes/{program-slug}`.
- Unknown slugs return a real 404.
- The rewrite rules only match real term slugs, so a type URL never collides with a program URL.
- A program cannot use a type slug, and a type cannot use a program slug: both are guarded.
- Rewrites are flushed on theme activation and whenever a type is added, renamed or deleted.
- The page title and breadcrumbs follow the current context.

**Program card**
- One template part, used through `university_program_card( $post_id )` or `university_program_grid( $ids )` from any template.
- It shows only the image, title, academic year and duration.
- Grid is 3 / 2 / 1 columns.
- Semantic `<article>`, alt text and visible focus styles.

**Detail page**
- Featured image, title, type (linked to its archive), academic year and duration.
- Main content and the repeater sections.
- Back to programmes, Apply now and Enquire now (opens the popup).
- Related programs of the same type.

**Interactivity API**
- Filter bar: All / Undergraduate / Postgraduate.
- The links are real links, so filtering works without JavaScript.
- With JavaScript, a click loads the cards from REST (`GET /wp-json/programs/v1/programs?type=`) with no page reload, and updates the URL with `history.pushState`. The h1, breadcrumbs and document title change too.
- Back and Forward work.
- There are loading, empty and error states.
- The first render is done on the server with `wp_interactivity_process_directives()`, so there is no flash of empty content.

**Click tracking:** see section 6.

**Bonus** (all five optional items are done)
- **Caching:** transients for the listing data and for the per-type program list used by "Related Programmes". Both are cleared when a program or type is saved, deleted or trashed.
- **JSON-LD:** schema markup on every program page, see below.
- **Tests:** tests for the tracking helper and endpoint (section 7).
- **Seeder:** the WP-CLI seeder `wp programs seed`.
- **Log cleanup:** daily log files, with a WP-Cron cleanup of logs older than 30 days.

**JSON-LD** (`inc/schema.php`)
- Program pages print one `<script type="application/ld+json">` with an `@graph`:
  - **Course:** name, description, URL, image, `educationalLevel` (program type), `timeToComplete` (duration turned into ISO 8601, e.g. "4 Years" → `P4Y`), `provider` (CollegeOrUniversity), and `hasCourseInstance` (onsite, academic year in its name).
  - **BreadcrumbList:** the same breadcrumbs the page shows.
- It is encoded with `JSON_HEX_TAG`, so text from the editor cannot close the script tag.
- The filter `university_program_schema` can change the Course data.
- Check it with Google's Rich Results Test or validator.schema.org.

## 6. Click tracking

### Helper

All `data-track` attributes come from one PHP helper. Templates never write the JSON by hand.

```php
<a href="<?php echo esc_url( $url ); ?>" <?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); ?>>
```

- `program_track_attr()` builds the payload as a PHP array and returns `data-track="…"`, encoded with `wp_json_encode()` and escaped with `esc_attr()`.
- It is listed as a custom escaping function in `phpcs.xml.dist`.
- Menu links get the attribute through the `nav_menu_link_attributes` filter, which uses the same helper.
- Cards loaded by the filter get it from the REST data (`data-wp-bind--data-track`), which is built by the same helper.

Tracked elements:

| Element | label | sectionName | uiComponent |
|---|---|---|---|
| Program card link | program slug, e.g. `bachelor-of-engineering` | `programme-listing` / `related-programmes` | `componentCard` |
| Filter items | `filter-all`, `filter-undergraduate`, `filter-postgraduate` | `programme-listing` | `componentFilter` |
| Breadcrumb links | `breadcrumb-home`, `breadcrumb-programmes`, `breadcrumb-{type}` | `programme-listing` / `programme-overview` | `componentBreadcrumb` |
| Program type link | `programme-type-{type}` | `programme-overview` | `componentLink` |
| Back to programmes | `back-to-programmes` | `programme-overview` | `componentLink` |
| Apply now | `apply-now` | `programme-overview` / `site-header` | `componentLink` |
| Enquire now | `open-enquiry-form` (event `button`) | `programme-overview` | `componentButton` |
| Extra | menus, logo, slider, home cards, social links, popup close/submit | `site-header`, `site-footer`, `home-*`, `lead-form` | various |

### Front end (`assets/js/tracking.js`)

- There is one delegated listener on `document`, in the capture phase, for `click` and middle-click.
- So cards added later by the filter are tracked with no re-binding.
- It finds `closest('[data-track]')` and runs `JSON.parse` inside `try/catch`. Invalid JSON is ignored.
- It sends with `navigator.sendBeacon()`, with `fetch( …, { keepalive: true } )` as fallback.
- Navigation is never blocked or delayed, and errors are swallowed.

### Endpoint: `POST /wp-json/programs/v1/track`

**Why it is public:** visitors are not logged in, so the route cannot require a capability. Its `permission_callback` is explicit (`university_track_permission`), and these things protect it:

1. **REST nonce:** the page prints the endpoint URL with `_wpnonce` (`wp_rest`). The nonce is checked for guests too; a missing or wrong nonce returns **403**.
2. **Rate limit:** 60 events per minute per visitor, otherwise **429**. The IP is only used as an md5 hash, with the salt, inside a transient key. It is never stored or logged.
3. **Size limit:** a body over 1 KB returns **413**.
4. **Strict validation:** otherwise **400**.
   - `type` must be `click`.
   - `event` must be `link` or `button`, and the label object must use the same key.
   - The label and `sectionName` must be short slugs (`a-z0-9-`, max 64).
   - `uiComponent` must be letters only (max 40).
   - Malformed JSON is rejected.
   - The server rebuilds the payload from the known keys only, so unknown keys are dropped.
5. Valid events return **204 No Content**.

### Log file

| | |
|---|---|
| Location | `wp-content/uploads/logs/data-track-YYYY-MM-DD.log` (one file per day, UTC) |
| Format | JSON Lines, one event per line |
| Added by server | `timestamp` (ISO 8601, UTC) and `page_url` (path only, from the Referer header; no host, query string or hash) |
| Protection | The folder is created automatically with an `.htaccess` deny rule and an empty `index.php`. Direct requests return 403. |
| Writing | `file_put_contents( …, FILE_APPEND \| LOCK_EX )`. If the write fails, the endpoint returns 503 and the page is not affected. |
| Filter | `university_track_log_file`, to move the file (for example outside the web root on Nginx, where `.htaccess` does not work). |
| Cleanup | A daily WP-Cron job deletes logs older than 30 days (filter `university_track_log_days`). |
| Personal data | No IP, email, cookies or query strings are logged. |
| Git | Logs are ignored (`*.log`, `logs/`). The log file is shared separately with the other deliverables. |

The brief mentions both "daily log files" and the name `data-track.log`. I used daily files with that name as the prefix: `data-track-2026-12-10.log`.

Sample lines from a real browser session:

```jsonl
{"timestamp":"2026-12-10T15:34:20+00:00","page_url":"/programmes","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentFilter"}}}
{"timestamp":"2026-12-10T15:34:21+00:00","page_url":"/programmes/postgraduate","payload":{"type":"click","event":"link","link":{"label":"master-of-business-administration"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-10T15:34:23+00:00","page_url":"/programmes/master-of-business-administration","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T15:34:24+00:00","page_url":"/programmes/master-of-business-administration","payload":{"type":"click","event":"button","button":{"label":"close-enquiry-form"},"content_data":{"sectionName":"lead-form","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T15:34:24+00:00","page_url":"/programmes/master-of-business-administration","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-10T15:34:25+00:00","page_url":"/programmes/master-of-business-administration","payload":{"type":"click","event":"link","link":{"label":"programme-type-postgraduate"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-10T15:34:27+00:00","page_url":"/programmes/postgraduate","payload":{"type":"click","event":"link","link":{"label":"breadcrumb-home"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentBreadcrumb"}}}
{"timestamp":"2026-12-10T15:34:28+00:00","page_url":"/","payload":{"type":"click","event":"link","link":{"label":"see-more-undergraduate"},"content_data":{"sectionName":"home-programmes","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-10T15:34:31+00:00","page_url":"/programmes/bachelor-of-engineering","payload":{"type":"click","event":"link","link":{"label":"back-to-programmes"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-10T15:38:40+00:00","page_url":"/programmes/undergraduate","payload":{"type":"click","event":"link","link":{"label":"filter-all"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentFilter"}}}
{"timestamp":"2026-12-10T15:38:44+00:00","page_url":"/programmes/master-of-business-administration","payload":{"type":"click","event":"link","link":{"label":"breadcrumb-postgraduate"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentBreadcrumb"}}}
{"timestamp":"2026-12-10T15:38:48+00:00","page_url":"/","payload":{"type":"click","event":"link","link":{"label":"nav-study"},"content_data":{"sectionName":"site-header","uiComponent":"componentNav"}}}
{"timestamp":"2026-12-10T15:39:34+00:00","page_url":"/","payload":{"type":"click","event":"link","link":{"label":"nav-student-policies"},"content_data":{"sectionName":"site-footer","uiComponent":"componentNav"}}}
{"timestamp":"2026-12-10T15:39:39+00:00","page_url":"/","payload":{"type":"click","event":"link","link":{"label":"nav-contact-us"},"content_data":{"sectionName":"site-footer","uiComponent":"componentNav"}}}
```

## 7. Tests

```bash
# from the WordPress root
wp eval-file wp-content/themes/university-programs/tests/tracking-test.php
```

This runs 19 checks:

- the helper output and escaping
- valid link and button payloads (204)
- every rejection case (400 / 413)
- that unknown keys are dropped
- that only the path is logged
- that the log folder gets its deny rule

The test writes to a temp folder, not the real log.

Checked by hand in the browser:

- every route, including a 404 for an unknown slug
- filter with and without JavaScript, Back/Forward, and the loading, empty and error states
- the admin panel (add, move, collapse, remove, media and invalid year)
- lead form validation and the thank you message
- tracking of cards rendered after a filter click

## 8. Decisions

- **Classic theme:**
  - PHP templates make the custom rewrite rules and template hierarchy easy to control.
  - `get_template_part()` with args is a clean way to reuse the card.
  - The Interactivity API works in a classic theme through `wp_interactivity_state()` and `wp_interactivity_process_directives()`.
- **Everything in the theme:** the brief does not allow plugins, so "on activation" means theme activation (`after_switch_theme`).
- **Listing data:** the same PHP function feeds the server render and the REST route, so the page looks the same with and without JavaScript. It is cached in a transient.
- **Card content:** the Figma card also shows a short description, but the brief says image, title, academic year and duration only. I followed the brief and kept the Figma style.
- **Apply now / Enquire now:**
  - Both open the "Register your interest" popup, with the current program pre-selected.
  - If an Apply Now URL is set in the Customizer, "Apply now" links there instead.
- **Lead form:**
  - Entries are saved as a private post type (`program_lead`, shown under Programs → Leads).
  - The form has a nonce, a honeypot field, a rate limit and server-side validation.
  - No email is sent.
  - It works without JavaScript too (redirects back with the thank you message).
- **Editable content:** home page texts and images are Customizer options, with the Figma content as defaults.
- **`build/` is committed** so the theme can be installed without Node.

## 9. Git workflow

Repository: <https://github.com/jitendra-ch/wordpress_tpots>

- Branches: `main → uat → dev → feature/*`. `uat` was created from `main`, and `dev` from `uat`.
- Nothing was committed directly to `main`, `uat` or `dev`. Every change reached them through a pull request.
- Commits are small, in the `feat: / fix: / style: / build: / perf: / docs: / test: / chore:` format.
- Each PR has a title and a description: what changed, how to test, and known limitations.

| Branch | Content | PR into `dev` |
|---|---|---|
| `feature/task-understanding` | TASK-UNDERSTANDING.md | [#1](https://github.com/jitendra-ch/wordpress_tpots/pull/1) |
| `feature/theme-setup` | theme base, header, footer, fonts, Customizer | [#2](https://github.com/jitendra-ch/wordpress_tpots/pull/2) |
| `feature/cpt-setup` | CPT, taxonomy, meta, seeder | [#3](https://github.com/jitendra-ch/wordpress_tpots/pull/3) |
| `feature/routing` | rewrite rules, breadcrumbs, titles, card, listing | [#4](https://github.com/jitendra-ch/wordpress_tpots/pull/4) |
| `feature/frontend` | detail page, lead popup, thank you | [#5](https://github.com/jitendra-ch/wordpress_tpots/pull/5) |
| `feature/admin-ui` | React admin panel | [#6](https://github.com/jitendra-ch/wordpress_tpots/pull/6) |
| `feature/interactivity` | filter, REST listing route | [#7](https://github.com/jitendra-ch/wordpress_tpots/pull/7) |
| `feature/tracking` | data-track helper, endpoint, log | [#8](https://github.com/jitendra-ch/wordpress_tpots/pull/8) |
| `feature/docs` | README, WXR export, tests, AI prompts | [#9](https://github.com/jitendra-ch/wordpress_tpots/pull/9) |
| `feature/schema` | JSON-LD, cached related programmes | [#10](https://github.com/jitendra-ch/wordpress_tpots/pull/10) |
| `feature/git-workflow-note` | this Git workflow note with PR links | [#11](https://github.com/jitendra-ch/wordpress_tpots/pull/11) |

Then the code moved up through two more PRs:

- `dev → uat`: [#12](https://github.com/jitendra-ch/wordpress_tpots/pull/12)
- `uat → main`: [#13](https://github.com/jitendra-ch/wordpress_tpots/pull/13)

How the branches were handled:

- The feature branches were written one after another on my machine.
- Before each PR, the branch was rebased onto the latest `dev`, so it starts from `dev` and the PR shows only its own commits.
- The PRs were merged in order with merge commits, so `git log --first-parent dev` shows one merge per feature.

## 10. Plan vs Actual

| Plan (TASK-UNDERSTANDING) | Actual | Why |
|---|---|---|
| `inc/template-tags.php`, `rest-programs.php`, `rest-track.php`, `class-track-logger.php` | `program-card.php`, `programme-listing.php`, `tracking.php` | Fewer, feature-named files were easier to follow. The tracking code is small enough for one file. |
| One listing template | `archive-program.php` + `taxonomy-program-type.php`, both rendering one shared template part | Uses the normal template hierarchy, with no duplicated markup. |
| Home page texts in templates | Customizer options with Figma defaults | Content can be changed without editing code. |
| Merge each feature into `dev` before starting the next | Branches were written one after another, then each was rebased onto `dev` and merged through its PR, in order | The GitHub repository was set up after the coding started. |
| `/programmes/*` 404 on the local server | Fixed in Apache (`AllowOverride All`), and the routing also supports `index.php` permalinks | The local server ignored `.htaccess`. This took extra time. |
| Bonus items "if time" | All five done: transient cache, JSON-LD, tests, seeder, log cleanup cron | The main tasks were finished first, then the bonus items were added in `feature/docs` and `feature/schema`. |
| Filter state only in JS | Derived state also in PHP | Without it, the server HTML did not show the active filter and `aria-current`. |

## 11. Known limitations

- The `.htaccess` deny rule only works on Apache. On Nginx, add a `location` deny rule or move the log with the `university_track_log_file` filter.
- The tracking nonce lasts 12–24 hours. With full-page caching, a cached page may carry an expired nonce and its events will get a 403. That is the safe failure, and the page itself is not affected.
- WXR does not carry the front page setting, menu locations or Customizer options (see Setup step 5).
- The lead form saves entries but does not send email.
- Figma has no mobile design, so the tablet and mobile layouts are my own.

## 12. AI use

I used **Claude Code** (an AI coding assistant) while doing this task, for:

- planning
- reading measurements from the Figma exports
- writing and reviewing code
- browser tests
- these docs

I reviewed, ran and tested the result myself. The prompts are listed in [AI-PROMPTS.md](AI-PROMPTS.md).
