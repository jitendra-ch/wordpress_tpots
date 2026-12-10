# Task Understanding

## 1. Summary

I will make a classic WordPress theme for the university website from the Figma design. It will have the Home page, the programme listing page, the "Register your interest" popup and the thank you message.

Inside the same theme I will build a Programs module. It has a "Programs" post type and a "Program Type" category (Undergraduate / Postgraduate). Each program has Academic Year, Duration and repeatable content sections, which are edited from a custom admin panel made in React.

The site will have clean URLs like `/programmes`, `/programmes/undergraduate` and `/programmes/{program-name}`. The listing page will have a filter (All / Undergraduate / Postgraduate) that works without reloading the page.

Every important link and button will send a click event to the server, and the server will save it in a log file.

## 2. What I saw in the Figma design

- **Header:** logo, menu (Study, Admission, About Us, Alumni, Contact Us), yellow "Apply Now" button and a "University of Aberdeen UK" link.
- **Home page:**
  - A hero slider with 3 slides, left/right arrows and dots. The text turns green on hover.
  - A "Careers and Employability" section with an image, text and a "See More" button.
  - An "Our Programmes" section with two cards (Undergraduate and Postgraduate), each with a "See More" link.
- **Programme listing page:** a dark banner with the heading (for example "Undergraduate Programmes"), one intro line, then the program cards in a grid.
- **Register your interest popup:** these fields, all required:
  - Enquiring as, Level of interest, Programme of interest
  - First name, Last name
  - Country, City
  - Phone (+91), Email
  - A consent text and a Submit button
- **Thank you:** a green success message shown inside the same popup.
- **Footer:** address, phone, links, social icons, and a bottom bar with Privacy / Accessibility / Cookies.

## 3. Work plan and time

| # | Work | Branch | Time |
|---|------|--------|------|
| 1 | Read the task, write this document, set up Git branches | feature/task-understanding | 0:30 |
| 2 | Theme base: header, footer, fonts, colours | feature/theme-setup | 0:30 |
| 3 | Programs post type, Program Type, fields, 10 sample programs | feature/cpt-setup | 0:45 |
| 4 | React admin panel for the fields (repeater with add, remove, move up/down, open/close, image) | feature/admin-ui | 1:00 |
| 5 | URLs, breadcrumbs and page titles | feature/routing | 0:45 |
| 6 | Home page, listing page, program card, detail page, popup and thank you | feature/frontend | 2:15 |
| 7 | Filter bar without page reload (Interactivity API) | feature/interactivity | 0:45 |
| 8 | Click tracking and log file | feature/tracking | 0:45 |
| 9 | README, data export, log samples, final PRs | feature/docs | 0:45 |
| | **Total** | | **8:00** |

I will finish one branch, merge it into `dev` with a PR, and then start the next branch from `dev`.

## 4. Folder structure

All code stays in the theme, because the task does not allow any plugins.

```
university-programs/
├── style.css, functions.php
├── header.php, footer.php, index.php, front-page.php, page.php, 404.php
├── archive-program.php      listing pages (/programmes, /programmes/undergraduate ...)
├── single-program.php       program detail page
├── inc/                     PHP code, one file per feature
│   ├── setup.php            theme support, menus, CSS/JS loading
│   ├── post-types.php       Programs + Program Type
│   ├── meta.php             custom fields
│   ├── admin-panel.php      React admin panel and saving
│   ├── routing.php          custom URLs
│   ├── breadcrumbs.php
│   ├── template-tags.php    program card helper
│   ├── rest-programs.php    API for the filter
│   ├── tracking.php         data-track helper
│   ├── rest-track.php       API that receives clicks
│   ├── class-track-logger.php  writes the log file
│   ├── lead-form.php        popup form submit
│   └── cli.php              command to add the sample programs
├── template-parts/          program card, breadcrumbs, filter bar, popup, home sections
├── src/                     React admin code, frontend JS, styles
├── build/                   compiled files
└── assets/                  images, fonts, icons
```

I chose a **classic theme** because PHP templates make it easier to control custom URLs and to reuse the program card with `get_template_part()`. The Interactivity API also works in a classic theme.

## 5. How I will build it

**a) Main build**
- The Programs post type uses the URL `programmes`. Program Type is a parent/child category with the terms Undergraduate and Postgraduate.
- I will add my own URL rules for `/programmes/undergraduate` and `/programmes/postgraduate` so that they do not clash with program pages. A program will not be allowed to use the same slug as a program type. The URL rules are refreshed when the theme is activated.
- The fields are registered with `register_post_meta()` and `show_in_rest`. The admin panel is built in React with `@wordpress/scripts`, and the image is picked from the media library. On save I check the nonce and the user permission, and I clean every value.
- The program card is one template part that can be used on any page by passing a `post_id`. It shows the image, title, academic year and duration in a 3 / 2 / 1 column grid.

**b) Click tracking**
- One PHP helper, `program_track_attr()`, creates the `data-track` value. All templates use this helper.
- One click listener on the page reads `data-track` and sends it with `navigator.sendBeacon()`. Wrong JSON is ignored, and links open normally without any delay. Because there is only one listener, it also works for cards that the filter loads later.
- The REST route `POST /wp-json/programs/v1/track` accepts only valid data and rejects big or wrong requests. Each click is saved as one JSON line in `wp-content/uploads/logs/`, and that folder is blocked from public access. No IP, email or cookies are saved.

**c) Interactivity API**
- The filter bar has normal links, so it still works without JavaScript. With JavaScript, clicking a filter loads the cards from a REST API, updates the URL and shows a loading state. If there are no programs, it shows an empty message. The browser back button also works.

## 6. Assumptions

1. **Log file name:** the task mentions both daily log files and `data-track.log`. I will use daily files named `data-track-YYYY-MM-DD.log` inside `uploads/logs/`.
2. **No plugins:** because of this rule, everything is inside the theme, and "on activation" means theme activation.
3. **Card content:** the Figma card shows a short description, but the task says the card shows only image, title, academic year and duration. I will follow the task document and keep the Figma style.
4. **Home page cards:** the two cards in "Our Programmes" will open `/programmes/undergraduate` and `/programmes/postgraduate`.
5. **Lead form:**
   - The form will be saved in the admin as a private entry, and then the thank you message will be shown.
   - "Programme of interest" will list programs from the selected level.
6. **Mobile:** Figma has only the desktop design, so I will create the tablet and mobile layouts myself.
7. **Hero slider:** I will make it with plain JavaScript, without jQuery or any library.

## 7. Questions

1. Should the log be one `data-track.log` file or one file per day?
2. Should the lead form send an email, or is saving it enough?
3. Is there a mobile design?
4. Should "Apply Now" open the popup or go to another page?

## 8. Risks

- Making the Home page match Figma exactly can take more time.
- Custom URLs need careful testing so that no page gives a 404.
- If time is short, I will skip these first:
  1. the bonus items
  2. drag-and-drop in the repeater (I will keep the up/down buttons)
  3. small animations

## 9. Tools used

I used Claude Code (AI assistant) for help with planning and code. I checked and tested everything myself. The prompts are shared in a separate document, as the task asks.
