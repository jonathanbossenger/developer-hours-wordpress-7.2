# Demo 2: Text shadow presets in `theme.json`

WordPress 7.2 adds text shadow presets to `theme.json`, and turns on text shadow (plus shadow and background) support for the Paragraph and Heading blocks. This demo is a child theme of Ipsum (7.2's default theme) that does everything in `theme.json`.

- Site: http://wp72-text-shadow.wp.local (log in with `admin` / `password`)
- Demo page: http://wp72-text-shadow.wp.local/text-shadow-demo/
- Code: `theme.json` (presets and styles), `functions.php` (registers the "Callout" Paragraph style), `style.css` (child theme header)

## Before you go on stage

1. Run `./setup.sh 2` from the repo root (starts the site if it's stopped).
2. Open the demo page, the page editor (**Pages > Text shadow demo > Edit**) and **Appearance > Editor > Styles**.
3. Open `theme.json` in your editor.

## On stage

1. **Code first** (`theme.json`): `settings.typography.textShadowPresets` defines three presets (Soft, Glow, Retro). Each has `name`, `slug` and a `textShadow` value, and can use other presets such as `var(--wp--preset--color--accent-1)`.
2. **Front end:** open the demo page.
   - The heading has the **Soft** shadow, set for every Heading block in `styles.blocks.core/heading` with `var:preset|text-shadow|soft`.
   - The next two paragraphs use **Glow** and **Retro**, picked per block.
   - The **Callout** paragraph uses Paragraph's newly enabled shadow and background support, all from `styles.blocks.core/paragraph.variations.callout`.
3. **Editor:** select a paragraph, open **Typography** in the Styles tab, and pick a preset from **Text shadow**. Core's Light and Strong presets show alongside the theme's.
4. Select the plain paragraph at the bottom and apply the **Callout** style from **Styles**.
5. **Site editor:** in **Styles > Typography**, show the **Text shadow presets** list.
6. Optional: view source on the front end. Each preset becomes a CSS variable `--wp--preset--text-shadow--{slug}` and a class `.has-{slug}-text-shadow`.

## Things to mention

- The preset value key is `textShadow` (not `shadow`, which is the box shadow preset).
- Set `settings.typography.defaultTextShadowPresets` to `false` to hide core's Light and Strong presets.
- In 7.2, only Paragraph and Heading support text shadow.

## Reset

Don't save during the demo, or reload the editor and discard changes. Changes made in the Site Editor's Styles are saved to the database: use **Styles > ⋮ > Reset styles** to undo them. To recreate the page, trash it, empty the trash and run `./setup.sh 2`.
