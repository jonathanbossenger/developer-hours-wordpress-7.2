# Demo 5: Interactivity API, `state.navigating` and `data-wp-html`

Two Interactivity API changes in WordPress 7.2:

- The `core/router` store has a new `state.navigating`, truthy while a client-side navigation runs. It replaces `state.navigation.hasStarted` / `hasFinished`.
- The new `data-wp-html` directive renders HTML, but only HTML you have marked as trusted. Use `wp_interactivity_as_dangerous_html()` in PHP or `asDangerousHTML()` in JS.

- Site: http://wp72-interactivity.wp.local (log in with `admin` / `password`; `SCRIPT_DEBUG` is on)
- Demo page: http://wp72-interactivity.wp.local/interactivity-demo/
- Code: `wp72-interactivity-demo/wp72-interactivity-demo.php` (PHP: loading bar, shortcode, server state), `wp72-interactivity-demo/view.js` (the store). No build step.

## Before you go on stage

1. Run `./setup.sh 5` from the repo root (starts the site if it's stopped).
2. Open the demo page with the browser console open (it shows the warning in step 4).
3. Open `view.js` and the plugin PHP file in your editor.

## On stage

### `data-wp-html`

1. On the page, the dashed box shows the **Server tip**. Its HTML comes from PHP: `wp_interactivity_state()` with `wp_interactivity_as_dangerous_html( '<p>…</p>' )`.
2. View source and search for `wpServerHtml`. The server prints `{"wpServerHtml":true}` in the state instead of repeating the HTML, because the HTML is already in the page.
3. Click **Show a client tip**. The box now shows HTML set in the store with `asDangerousHTML()` (`actions.showClientTip` in `view.js`).
4. Click **Try a plain string**. The box empties, and the console logs a warning (`SCRIPT_DEBUG`). Plain strings are never rendered as HTML.

### `state.navigating`

5. Scroll to the posts and use the Query Loop pagination (3 posts a page). A thin **blue bar** runs across the top while each page loads.
6. **Code:** in `view.js`, the derived `state.isLoading` returns `!! store( 'core/router' ).state.navigating`. In PHP, the bar is printed from `wp_body_open`, outside the router region, with `data-wp-class--is-loading="state.isLoading"`.
7. Point out core's own **black** loading bar, which appears after about 400 ms. `state.navigating` has no delay, so the blue bar starts first.

## Things to mention

- `wp_interactivity_as_dangerous_html()` and `asDangerousHTML()` mark markup as trusted. They **don't** sanitize it. Only use them on markup you wrote or escaped yourself.
- Shortcode output isn't processed for directives automatically, so the shortcode calls `wp_interactivity_process_directives()` itself.
- The plugin slows paginated requests by 0.8 s (`template_redirect`), so the bar is visible on a fast local site. Demo only.

## Reset

Reload the page. Nothing is saved.
