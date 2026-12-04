# Demo 6: `wp_kses()` rebuilt on the HTML API

In WordPress 7.2, `wp_kses()` parses markup with the HTML API (`WP_HTML_Tag_Processor`) instead of the old regex-based parser. Same function, same allowed-HTML rules, but malformed markup is handled the way a browser would read it. The `wp_kses_force_legacy_parser` filter switches back to the old parser.

- Site: http://wp72-kses.wp.local (log in with `admin` / `password`)
- Demo page: http://wp72-kses.wp.local/kses-demo/
- Code: `wp72-kses-demo/wp72-kses-demo.php` (shortcode `[wp72_kses]`)

## Before you go on stage

1. Run `./setup.sh 6` from the repo root (starts the site if it's stopped).
2. Open the demo page. The banner at the top should say **This site is using the HTML API parser.**
3. Open `wp72-kses-demo/wp72-kses-demo.php` in your editor.

## On stage

1. **Code:** `wp72_kses_demo_run()` runs the same input through `wp_kses_post()` twice: once with the filter forcing the new parser, once forcing the legacy parser.
2. **Page:** four pieces of malformed markup. Each table shows the input, then the output of the 7.2 parser (green) next to the legacy parser (red), escaped and rendered. Point out:
   - **A script inside a paragraph:** both remove the `<script>` tag. Legacy leaves `alert("hi")` behind as visible text; the HTML API drops the script's contents.
   - **Text that looks like tags:** legacy treats `< 6 && 7 >` as a tag and deletes it, leaving `5  3`, then leaves `steal()` as text. The HTML API keeps the sentence intact (`5 &lt; 6 &amp;&amp; 7 &gt; 3`) and drops the script.
   - **A broken-up script tag:** legacy reassembles `<scr<script>ipt>` into the text `&lt;script&gt;alert(2)`, so a script tag shows up on the page. The HTML API removes the real `<script>` and leaves only the harmless leftovers `ipt&gt;alert(2)`.
   - **Unquoted attributes and CSS:** both quote `class="intro"`, normalize `</p >` and strip `onerror`. Legacy leaves the `<style>` contents (`body{display:none}`) as visible text; the HTML API drops them.
3. **Site-wide switch:** uncomment this line near the top of the plugin and reload:

   ```php
   add_filter( 'wp_kses_force_legacy_parser', '__return_true', 20 );
   ```

   The banner changes to **This site is using the legacy parser.** The comparison tables stay the same, because they force each parser at priority 99.
4. Comment the line out again.

## Things to mention

- Core turns the new parser on in `default-filters.php` with `add_filter( 'wp_kses_force_legacy_parser', '__return_false' )`. The filter's own default inside `wp_kses()` is `true`, so code running without default filters stays on the legacy parser.
- The new implementation is `wp_sanitize_html_kses()`, a private function built on `WP_HTML_Tag_Processor`.
- Use the filter as a temporary escape hatch if a site depends on the old output, not as a long-term setting.

## Reset

Make sure the `add_filter( 'wp_kses_force_legacy_parser', '__return_true', 20 )` line is commented out again (check with `git diff`).
