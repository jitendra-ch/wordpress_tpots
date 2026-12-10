# AI Prompts

**Tool:** Claude Code (an AI coding assistant, run in VS Code on the local machine).

The prompts were written in Hindi. Below they are translated into English and lightly shortened, in the order they were given. Passwords and other private details are left out.

## How the AI was used

- Reading the brief and the Figma exports, and planning the work.
- Writing the theme code, the React admin panel, the Interactivity API store and the tracking endpoint.
- Measuring the Figma frames (font sizes, spacing, colours) from the exported images, to get the layout close to pixel-perfect.
- Testing in a headless browser (Puppeteer) and with curl:
  - routes and 404s
  - filter, Back/Forward, loading/empty/error states
  - admin panel save and validation
  - lead form
  - tracking payloads and log lines
- Fixing the bugs found in those tests (see "Bugs found during testing" below).
- Writing the README, the tests and this file.

I reviewed the code, ran the site, checked the pages against Figma, and decided on the open points (classic theme, no plugins, function naming, Apply now behaviour, log file naming).

## Prompts

1. **Brief:** "I have a practical assessment that HR shared with me as this document (`DOC/WordPress_Practical.docx (3).pdf`). Read it and explain what has to be done."
2. **Start:** "Here is the Figma link. I prefer a classic theme. What is the first step? Let's start the work."
3. **Task understanding:** "Write the TASK-UNDERSTANDING.md content in simple language. The Figma images are in the `figma` folder."
4. **Theme setup:** "Start the theme setup now.
   - It should be pixel-perfect with the Figma design: the same font families and the same images.
   - Header and footer in their own files, with proper template files.
   - Do not use any plugin.
   - Keep the code standard and simple, with proper function names (not names like `my_theme`).
   - Integrate the images and content properly."
5. **Review:** "First tell me whether all pages are complete as per Figma. Also add the theme screenshot image. Clicking 'See More' in the Our Programmes section gives a 404, so check and fix that first."
6. **404 follow-up:** "With plain permalinks it works, but with Post name it gives a 404. Check and fix it." (The cause was Apache `AllowOverride None` on the local server.)
7. **Server access:** "Open the terminal and make whatever settings are needed to fix it." I then gave sudo access, used once to enable `AllowOverride All` for the site folder.
8. "Yes, start `feature/frontend`."
9. "Yes, start `feature/admin-ui`."
10. "Yes, start `feature/interactivity`."
11. "Yes, start `feature/tracking`."
12. "Yes, start `feature/docs`."

## Bugs found during testing (and fixed)

| Problem | Cause | Fix |
|---|---|---|
| `/programmes/*` returned 404 | Apache ignored `.htaccess` | `AllowOverride All` for the site, plus routing that also works with `index.php` permalinks |
| Lead form posted to a 404 | `form.action` returned the hidden input named `action` | Used `form.getAttribute( 'action' )` |
| REST listing returned 500 when `type` was missing | `sanitize_title()` received the request object as its second argument | Used `sanitize_key()` |
| Browser Back reloaded the whole page | `pushState` removed the Interactivity runtime's session id from `history.state` | Kept the existing state when pushing |
| Server HTML had no active filter | The getters existed only in JavaScript | Added the same derived state in PHP |
