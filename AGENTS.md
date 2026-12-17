# Drbotax — Agent Instructions

Drbotax is a premium WooCommerce storefront for cosmetics, skincare, beauty, and personal care. Work only in the custom theme:

`wordpress/wp-content/themes/drbotax`

Text domain and PHP prefix: `drbotax`. Local shop: `http://localhost:8080`.

## What to build

A product-first beauty retail experience: large photography, quiet typography, generous space, calm motion, and a short path from product to cart. The storefront must feel designed for beauty commerce — not a generic WordPress theme.

## Non-goals

- Do not edit WordPress core, plugins, uploads, or anything outside the theme directory.
- Do not implement features in this session unless asked; follow the rules in `.cursor/rules/` when building.
- Do not add frontend frameworks, CSS-in-JS, or heavy UI libraries without a clear architectural need.
- Do not hardcode brand colors, fonts, spacing, logo, or social links — use Theme Customizer + design tokens.

## Rule map

| Concern | Rule file |
|---------|-----------|
| Philosophy, stack, boundaries | `.cursor/rules/project.mdc` |
| Theme directory & PHP layout | `.cursor/rules/architecture.mdc` |
| PHP standards, escaping, APIs | `.cursor/rules/wordpress-php.mdc` |
| WooCommerce hooks & overrides | `.cursor/rules/woocommerce.mdc` |
| Template parts & markup | `.cursor/rules/templates.mdc` |
| Reusable UI components | `.cursor/rules/components.mdc` |
| SCSS modules & design tokens | `.cursor/rules/scss.mdc` |
| Beauty brand UI / UX | `.cursor/rules/ui-design.mdc` |
| Motion & transitions | `.cursor/rules/motion.mdc` |
| Breakpoints & mobile-first | `.cursor/rules/responsive.mdc` |
| Frontend JavaScript | `.cursor/rules/javascript.mdc` |
| Performance & Core Web Vitals | `.cursor/rules/performance.mdc` |
| Accessibility | `.cursor/rules/accessibility.mdc` |
| SEO & GEO | `.cursor/rules/seo-geo.mdc` |

## Working agreements

1. Prefer WordPress and WooCommerce APIs over custom infrastructure.
2. Prefer hooks/filters over template overrides; override only the markup the design requires.
3. Prefer CSS (SCSS) for presentation and motion; use JS only when CSS cannot express the behavior.
4. One responsibility per function, SCSS partial, JS file, and template part.
5. Compile `scss/styles.scss` → `assets/css/main.css` and commit the CSS. Keep `style.css` as the theme header only.
6. After changing Customizer-related tokens, keep SCSS defaults and `inc/defaults.php` / customizer settings in sync.
