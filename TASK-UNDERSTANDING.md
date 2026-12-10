# Task Understanding – WordPress Practical Test

## 1. Summary

I will build a **classic WordPress theme** (`university-programs`) that recreates the University Website Figma design (Home page, Related Programs screen, Lead Form popup, Thank You alert) and adds a self-contained **Programs module**. The module registers a `program` post type (rewrite slug `programmes`) with a hierarchical `program-type` taxonomy (Undergraduate / Postgraduate). Programs have three meta fields (Academic Year, Duration, and a repeater of Content Sections), edited through a custom-styled React panel built with `@wordpress/scripts`. Custom rewrite rules serve `/programmes`, `/programmes/{type}` and `/programmes/{program}` without collisions. A reusable program card and a detail page render the content. A filter bar built with the Interactivity API filters cards without a reload. Every clickable element carries a `data-track` JSON payload that is sent to a validated REST endpoint and written to a daily JSON Lines log file.

## 2. Task breakdown (in order, 8 h budget)

| # | Work item | Branch | Estimate |
|---|-----------|--------|----------|
| 1 | Read brief, Task Understanding doc + video, repo and branches | `feature/task-understanding` | 0:30 |
| 2 | Theme base: header/footer, enqueue, design tokens from Figma | `feature/theme-setup` | 0:30 |
| 3 | CPT, taxonomy, terms, `register_post_meta()`, sample-data seeder (WP-CLI) | `feature/cpt-setup` | 0:45 |
| 4 | React admin panel: fields, repeater (add/remove/reorder/collapse), MediaUpload, nonce + capability save | `feature/admin-ui` | 1:00 |
| 5 | Rewrite rules, template routing, breadcrumbs, document titles | `feature/routing` | 0:45 |
| 6 | Home page + Related Programs screen from Figma, program card, detail page, Lead popup, Thank You alert | `feature/frontend` | 2:15 |
| 7 | Interactivity API filter bar + REST listing endpoint, loading/empty states | `feature/interactivity` | 0:45 |
| 8 | Tracking helper, delegated click listener, REST `/track` route, logger | `feature/tracking` | 0:45 |
| 9 | README, WXR export, log samples, PRs dev → uat → main | `feature/docs` | 0:45 |
| | **Total** | | **8:00** |

Each feature branch is created from the latest `dev` and merged back into `dev` through a PR before the next one starts.

## 3. Architecture

Everything lives in the theme. The brief allows no third-party plugins and no custom plugins, so the module is split into small, single-purpose files under `inc/` and loaded from `functions.php`.

```
university-programs/
├── style.css                 Theme header
├── functions.php             Loads inc/ files only
├── header.php / footer.php / index.php / front-page.php / page.php / 404.php
├── archive-program.php       /programmes and /programmes/{type}
├── single-program.php        /programmes/{program}
├── inc/
│   ├── setup.php             Theme supports, menus, image sizes, assets
│   ├── post-types.php        program CPT + program-type taxonomy + default terms
│   ├── meta.php              register_post_meta() + sanitize callbacks
│   ├── admin-panel.php       Meta box mount point, React assets, nonce/cap save
│   ├── routing.php           Rewrite rules, slug-conflict guard, titles
│   ├── breadcrumbs.php       Context-aware breadcrumbs
│   ├── template-tags.php     university_program_card() and other helpers
│   ├── rest-programs.php     GET programs/v1/programs (filter bar)
│   ├── tracking.php          program_track_attr() helper
│   ├── rest-track.php        POST programs/v1/track + validation
│   ├── class-track-logger.php  JSONL writer (LOCK_EX, daily files, filterable path)
│   ├── lead-form.php         Lead popup submit handler
│   ├── cron.php              Cleanup of logs older than 30 days
│   └── cli.php               `wp programs seed` sample-data command
├── template-parts/
│   ├── program-card.php      The single reusable card
│   ├── breadcrumbs.php
│   ├── filter-bar.php
│   ├── lead-modal.php / thank-you.php
│   └── home/*.php            Home page sections from Figma
├── src/
│   ├── admin/                React panel (components, SCSS)
│   ├── frontend/             view.js (Interactivity store), track.js, SCSS
├── build/                    Compiled assets (committed, stated in README)
├── assets/images, assets/fonts
├── package.json, .gitignore, README.md, TASK-UNDERSTANDING.md
```

**Why a classic theme:** PHP templates give direct control over rewrite-based routing, `get_template_part()` with arguments for the reusable card, and escaping at output time. The Interactivity API works in classic themes through `wp_enqueue_script_module()` and server-rendered `data-wp-*` directives.

## 4. Technical approach

**(a) How I will build it**
- CPT `program` with `rewrite => ['slug' => 'programmes', 'with_front' => false]`, `has_archive => 'programmes'`, `show_in_rest => true`. Taxonomy `program-type` is hierarchical. Its term URLs are served by custom rules.
- Routing: one rewrite rule per `program-type` term (`^programmes/(undergraduate|postgraduate)/?$`) is added at the top, so term URLs win over the single-program rule. A `wp_unique_post_slug` filter stops a program from taking a term's slug, and the rules are regenerated when terms change. Rewrites are flushed on `after_switch_theme` (the theme equivalent of plugin activation).
- Meta: `register_post_meta()` with `show_in_rest`, a typed schema (array of objects for sections) and `sanitize_callback`. The React panel (`@wordpress/element` + `@wordpress/components`, custom CSS) is mounted in a meta box. It writes JSON into a hidden field, and the save is checked with a nonce, `current_user_can( 'edit_post' )`, autosave/revision guards and per-field sanitising.
- Card: `get_template_part( 'template-parts/program-card', null, [ 'post_id' => $id ] )` wrapped in `university_program_card( $post_id )`, so it can be used on any page. CSS grid gives 3 / 2 / 1 columns.

**(b) Data tracking**
- `program_track_attr( $event, $label, $section, $component )` builds the payload array and returns `esc_attr( wp_json_encode( ... ) )`. All templates use only this helper.
- A small vanilla ES module puts one delegated `click` listener on `document`. On click it finds `closest('[data-track]')`, runs `JSON.parse` in a `try/catch`, and sends the payload with `navigator.sendBeacon()` (falling back to `fetch` with `keepalive`). It never calls `preventDefault`, so navigation is never blocked. Delegation means cards that the filter re-renders are tracked without re-binding.
- `POST /wp-json/programs/v1/track`: `permission_callback => '__return_true'` (anonymous visitors must be tracked). The route is protected by a body-size limit (413), a strict whitelist schema (400 for malformed data, unknown keys dropped), slug sanitising and a light per-IP-hash transient rate limit (429). The logger appends one JSON line with `timestamp` and `page_url` (path only, no query string, IP, cookies or email) using `LOCK_EX`. It writes to `wp-content/uploads/logs/` (created on demand with `.htaccess` deny + `index.php`), the path can be changed through `apply_filters( 'programs_track_log_path', ... )`, and write failures fail gracefully.

**(c) Interactivity API**
- The filter bar on `/programmes` is a `data-wp-interactive="university/programs"` region. Each item is a real `<a href="/programmes/undergraduate">` link, so it still works without JS. `data-wp-on--click` calls a store action that prevents the default, calls `history.pushState`, sets `state.isLoading`, fetches cards from `GET programs/v1/programs?type=...` (bonus: REST instead of pre-rendering everything) and renders them. `data-wp-bind--aria-current`, `data-wp-class--is-active` and `data-wp-bind--hidden` drive the active filter, the loading skeleton and the empty state. A `popstate` handler keeps Back/Forward working.

## 5. Assumptions

1. **Log file name:** the brief asks for daily files (`tracking-2026-10-01.log`) and also for `uploads/logs/data-track.log`. I will write daily files named `data-track-YYYY-MM-DD.log` in `wp-content/uploads/logs/`, which satisfies both.
2. **"No custom plugins":** all module code goes in the theme. "Flush rewrites on activation" therefore means theme activation (`after_switch_theme`).
3. **Responsive:** Figma shows desktop. I will match desktop pixel-closely and use sensible tablet/mobile layouts.
4. **Related programs screen = `/programmes` listing** (and the type archives). The detail page will also show a "Related programs" block of the same type.
5. **Lead form:** submissions are validated (nonce + sanitise) and stored as a private, non-public `program_lead` post type so nothing is lost. Then the Thank You alert is shown. No email delivery.
6. **Apply now:** points to a URL taken from the program if one is set, otherwise it opens the lead form. No hardcoded URLs.
7. **Images:** placeholder images for the 10 seeded programs are bundled in the theme and imported by the seeder.
8. **`build/` is committed** so reviewers can activate the theme without Node. This is stated in the README.

## 6. Questions

1. Which log file name do you want: one `data-track.log` or daily `data-track-YYYY-MM-DD.log`? (Assumption 1 is used until you reply.)
2. Should lead-form submissions be stored, emailed, or only shown as a UI flow?
3. Is there a mobile design, or are responsive layouts at my discretion?
4. Where should "Apply now" point: an external application URL or the lead form?

## 7. Risks and what I would cut first

- **Pixel-matching the Figma Home page** is the largest unknown and could take longer than planned. I will build the Programs module requirements first and time-box the visual polish.
- **Interactivity API in a classic theme** (script modules + server-side directive processing) may need debugging time.
- **Rewrite collisions** between term URLs and single URLs need careful testing.
- **Cut first if time is short:** bonus items (JSON-LD, tests, caching, log cleanup cron), then drag-and-drop reorder (up/down buttons stay), then non-essential Home page animations.

## 8. AI disclosure

AI assistance: **Claude Code (Anthropic, Claude Opus 5.5)**, used for planning and code generation. Every change is reviewed by me. The prompts are shared in a separate document as requested.
