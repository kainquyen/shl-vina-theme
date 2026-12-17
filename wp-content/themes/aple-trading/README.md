# APLE Trading Thai WordPress theme

The English homepage uses `front-page.php` and the templates in `template-parts/home/`. Edit the copy, image tags and Tailwind classes directly in the relevant template.

## Catalog and navigation

- `template-parts/home/products.php` lists up to ten published `shl_products` posts, newest first, with the post ID as a tie-breaker. It uses a placeholder for product images.
- `template-parts/home/categories.php` selects top-level categories with published products and excludes the default WordPress category. It also contains the category logos and fallback list. Category links filter by post type because products share the category taxonomy with posts.
- The product and category templates provide sample content when the catalog is empty. The full catalog link uses the product archive or the published Products page. To use a different destination, set the `aple_trading_catalog_url` filter.
- Assign a menu to **Primary Menu** in WordPress. The default navigation links to the homepage sections and the published About and Contact pages. For a custom menu, add those pages directly.
- Edit the header in `header.php`, the footer in `footer.php` and the homepage contact banner in `template-parts/home/production.php`.

The catalog is presented by APLE Trading Thai CO., Ltd. for manufacturing and assembly teams in Thailand. In WordPress, set the Site Title under **Settings → General** to the company name.

## Contact page

In **Pages**, assign the **Contact** template and publish the page. Contact buttons use its permalink. Edit the contact details in `template-contact.php` and the form fields in `template-parts/contact-form.php`. The form validates input in the browser. Email delivery is planned for a later phase.

## Partner logos

Place approved logos in `assets/images/partners/`. Edit the `$partners` array in `template-parts/home/partners.php` for the homepage carousel, or in the partners section of `template-about.php` for the About grid. Each page controls its own list and display order. Both sections skip missing images and are omitted when their list is empty.

## About page

In **Pages**, assign **About APLE Trading Thai** to the company profile. The page title appears above the main heading. Content entered in the editor replaces the default company introduction. A featured image replaces the opening photograph.

Edit the English headings, supporting copy, illustrations and calls to action in `template-about.php`. The product link uses the configured catalog URL or the categories section on the homepage.

## Illustrations and fonts

The homepage, About and Services embed Unsplash photographs directly in their templates. A Services featured image replaces the pair of photographs at the top of that page.

| Template | Photograph |
| --- | --- |
| Homepage, company introduction | [Electronics inspection, ThisisEngineering](https://unsplash.com/photos/R-9lrQEb_Hg) |
| Homepage, production CTA | [Automated production line, Homa Appliances](https://unsplash.com/photos/aG7obD4_EVI) |
| Homepage, News & Events demo | [Printed circuit board, Vishnu Mohanan](https://unsplash.com/photos/4dEDeUB4S3M) |
| About, opening | [Factory engineers, ThisisEngineering](https://unsplash.com/photos/WjOWazUPAss) |
| About, introduction | [Electronics workbench, ThisisEngineering](https://unsplash.com/photos/5hucVDVCH3M) |
| About, materials | [Circuit board, Akshat Sharma](https://unsplash.com/photos/76wMkjguUEA) and [board detail, Chris Ried](https://unsplash.com/photos/bN5XdU-bap4) |
| Services, assembly | [Wire harness soldering, Kumpan Electric](https://unsplash.com/photos/G1Xk2C87Rb8) |
| Services, testing | [Vehicle speaker test, ThisisEngineering](https://unsplash.com/photos/KKk3O7m9P8w) |

The following industrial illustrations remain in the theme's local image library. They were generated with OpenAI ImageGen. Files ending in `-small.webp` are smaller variants, and files ending in `-mobile.webp` use a portrait crop.

| File | Subject |
| --- | --- |
| `factory.webp` | Assembly plant and steel roof structure |
| `production.webp` | Production line and industrial robot |
| `components.webp` | Machined components and a printed circuit board |
| `engineer.webp` | Engineers inspecting assembly equipment |
| `line.webp` | Electronics assembly line |
| `dow-silicone.webp`, `henkel.webp`, `loctite.webp`, `solder.webp`, `uv-curing.webp` | Adhesives, soldering and curing equipment |

The theme self-hosts Fraunces (500) and Be Vietnam Pro (400 and 600) from Fontsource. Font licenses are in `assets/build/fonts/`.

## Development and production builds

Run these commands from the theme directory with Node.js 24 and npm.

```sh
npm ci
npm run dev
```

The development command watches the CSS and JavaScript sources. Tailwind scans the PHP templates and JavaScript files listed in `assets/src/theme.css`. The same stylesheet defines the theme tokens and shared WordPress and carousel styles.

Stop the watcher and run `npm run build` to generate production assets. Include `assets/build/` and `assets/images/` when packaging the theme for cPanel. WordPress serves the built files directly.

Splide initializes the carousels from the rendered HTML. The hero toggle controls autoplay. Lenis uses the GSAP ticker to synchronize with ScrollTrigger on devices with a fine pointer. Touch devices and visitors who prefer reduced motion use native scrolling.
