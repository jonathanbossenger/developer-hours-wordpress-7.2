# Demo 1: A custom control that follows hover/focus states

WordPress 7.2 lets you style a block's states (Hover, Focus and so on) in the block inspector. This plugin adds a **Letter spacing** control to the Button block that reads and writes the style for whichever state is selected.

- Site: http://wp72-style-states.wp.local (log in with `admin` / `password`)
- Demo page: http://wp72-style-states.wp.local/style-states-demo/
- Code: `src/index.js` (built into `build/`), loaded by `wp72-demo-style-states.php`

## Before you go on stage

1. Run `./setup.sh 1` from the repo root (starts the site if it's stopped).
2. Open the demo page in one tab and the page editor in another (**Pages > Style states demo > Edit**).
3. Open `src/index.js` in your editor.

## On stage

1. **Front end:** hover the "Hover me" button. The letter spacing widens on hover. The page ships with `0` by default and `0.3em` on `:hover`.
2. **Editor:** select the button. In the block inspector's Styles tab, find the **Letter spacing (default)** panel showing **None**.
3. Switch the block's state to **Hover**. The panel title changes to **Letter spacing (:hover)** and shows **Widest**. Same control, different slice of `style`.
4. Pick **Wider** while on Hover, switch back to Default, and show that Default is still **None**.
5. Optional: switch to **Focus**, pick a value, save, then tab to the button on the front end.
6. **Code** (`src/index.js`), three steps:
   - `getSelectedBlockStyleState( clientId )` from the block editor store returns `{ viewport, pseudo }`, for example `{ viewport: 'default', pseudo: ':hover' }`.
   - `getStyleForState( attributes.style, state )` reads that state's slice.
   - `setStyleForState( attributes.style, state, newStyle )` writes it back.
   - The control is rendered twice: in `<InspectorControls group="styles">` (Default) and `<InspectorControls group="style-state">` (any other state).

## Things to mention

- In 7.2, pseudo states only exist on `core/button` and `core/navigation-link`, which is why the demo targets Buttons.
- Hover styles are saved in the block's `style` attribute under the pseudo selector key, e.g. `"style":{":hover":{"typography":{"letterSpacing":"0.3em"}}}`. Show it in the Code editor view if useful.

## Reset

Don't save during the demo, or reload the editor and discard changes. To start completely fresh, trash the page and empty the trash, then run `./setup.sh 1` again to recreate it.

## Changing the code

```sh
cd demos/1-style-states
npm install
npm run build   # or `npm start` to rebuild on save
```
