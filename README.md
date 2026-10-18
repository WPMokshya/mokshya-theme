# Mokshya

Mokshya is a lightweight, customizable WordPress theme for blogs and small
content-focused sites.

## Development

Install the Node.js development dependencies and compile the Sass sources:

```sh
npm install
npx gulp sass
```

Use the watcher while developing:

```sh
npx gulp watch
```

Create an installable release archive after compiling the stylesheet:

```sh
npm run zip
```

This writes `mokshya.zip` in the theme directory. The archive contains the
runtime theme files under a `mokshya/` directory; exclusions are managed in
`.distignore`.

The Sass entry point is `assets/scss/style.scss`. Compilation writes the
generated stylesheet to `style.css` in the theme root.

## Structure

- `assets/`: Sass, JavaScript, and image assets.
- `inc/`: Theme hooks, template helpers, tags, patterns, and Customizer code.
- `integrations/`: Optional integrations such as WooCommerce.
- `page-templates/`: Full-width and blank page templates.
- `patterns/`: Block pattern definitions.
- `template-parts/`: Reusable content, header, and footer templates.
- Root PHP files: Theme bootstrap and primary templates.

## Licensing

Mokshya is distributed under the GNU General Public License v2 or later. See
`readme.txt` for third-party resource credits and licensing details.

## Icons

The theme uses custom inline SVG icons for its interface controls. No third-party icon bundle or remote icon stylesheet is required.
