# Tita's Malunggay Tea — WordPress Theme

A custom classic WordPress theme for **Tita's Malunggay Tea**, a premium
malunggay (*Moringa oleifera*) herbal tea brand. Built around a natural,
botanical-inspired design system with a custom homepage, Events and Products
content types, Secure Custom Fields (SCF) integration, a contact form, and an
events-only **Event Manager** role.

- **Version:** 1.0.0
- **Text domain:** `titas-malunggay-tea`
- **Requires WordPress:** 6.2+
- **Requires PHP:** 7.4+
- **License:** GPL v2 or later

> **Theme screenshot:** Add a `screenshot.png` (1200×900) to the theme root so
> the theme displays a thumbnail in *Appearance → Themes*.

---

## Requirements

| Requirement | Notes |
| --- | --- |
| WordPress 6.2+ | Tested through 6.7 |
| PHP 7.4+ | |
| **Secure Custom Fields (SCF)** plugin | **Required.** Field groups and the Theme Settings options page are registered in code against the ACF/SCF API. Without it, custom fields and Theme Settings are unavailable. |
| Members plugin | *Optional.* The `event_manager` role works without it; Members provides a UI for editing role capabilities and assigning roles. |
| WooCommerce plugin | *Optional.* Store integration, checkout, customer accounts, and the sandbox test-card gateway. The theme works normally without it. |

---

## Features

- **Custom homepage** assembled from template parts: hero slideshow,
  featured product, about, why-choose, discover-malunggay, latest news,
  upcoming events, and a closing call-to-action.
- **Events** custom post type (`/events/`) with date, time, location,
  registration link, and status (scheduled / postponed / cancelled / completed).
- **Products** custom post type (`/products/`) with gallery, packaging,
  weight, ingredients, preparation, storage, price, and inquiry link.
- **SCF field groups** registered in code (no manual field setup) and exposed
  in the REST API.
- **Page banners & breadcrumbs** on pages and single entries.
- **Contextual section sidebar navigation** on pages and posts.
- **Contact form** with nonce + honeypot spam protection and `wp_mail` delivery.
- **Event Manager role** — events-only capabilities, no access to posts, pages,
  products, settings, or user management.
- **Accessible & responsive** — skip link, focus styles, semantic landmarks,
  ARIA labels, and `prefers-reduced-motion` support.
- **Optional WooCommerce store** — branded shop, cart, checkout and My Account
  pages; header account/cart utility; dynamic shop navigation/footer; featured
  product price and Buy Now button; local sandbox test-card gateway; branded
  transactional emails. Loads only when WooCommerce is active.
- **GSAP animations** — hero timeline and scroll-triggered reveals (GSAP 3.12.5
  and ScrollTrigger are vendored locally).
- **Self-hosted web fonts** — Fraunces (display) and Inter (body); no external
  font requests.

---

## Installation

1. Copy or clone this theme folder into `wp-content/themes/titas-malunggay-tea`:

   ```bash
   # from the repo root
   git clone <repository-url> wp-content/themes/titas-malunggay-tea
   ```

   Or zip the folder and upload it via *Appearance → Themes → Add New → Upload
   Theme*.

2. Go to **Appearance → Themes** and activate **Tita's Malunggay Tea**.

3. Install and activate the **Secure Custom Fields** plugin
   (*Plugins → Add New*). The theme registers its field groups on
   `acf/init`; if SCF is inactive the theme still renders, but custom fields
   and Theme Settings are disabled.

4. Flush permalinks: go to **Settings → Permalinks** and click **Save Changes**
   (no change needed). This registers the `/events/` archive and
   `/products/{slug}/` routes.

---

## Initial Site Setup

The theme does not create pages for you. Create the following pages
(*Pages → Add New*) with an empty editor where noted — content is driven by
SCF fields and the theme templates.

| Page | Slug | Parent | Notes |
| --- | --- | --- | --- |
| Home | `home` | — | Front page; all sections come from **Homepage Content** fields |
| About Us | `about-us` | — | Uses the contextual sidebar for its children |
| Our Story | `our-story` | About Us | |
| Our Vision | `our-vision` | About Us | |
| Our Product | `our-product` | — | |
| Learn About Malunggay | `learn-about-malunggay` | — | |
| How to Prepare | `how-to-prepare` | Learn About Malunggay | |
| Contact Us | `contact-us` | — | Must keep slug `contact-us`; the contact form is output automatically on this page. Use `#inquiry` as the form anchor. |
| News | `news` | — | Set as the **Posts page** — do not add content |

### Reading settings

Go to **Settings → Reading**:

- *Your homepage displays:* **A static page**
  - Homepage: **Home**
  - Posts page: **News**

### Theme Settings

A **Theme Settings** options page is added under **Appearance → Theme Settings**
(visible to users with `edit_posts`):

| Tab | Fields | Used by |
| --- | --- | --- |
| Contact | `contact_email`, `contact_phone`, `contact_address`, `contact_hours` | Footer, contact page, contact form recipient |
| Social | `social_facebook`, `social_instagram`, `social_tiktok` | Header/footer social links |
| Footer | `footer_blurb` | Footer description |

If `contact_email` is left empty, the contact form falls back to the site's
**Administration Email Address** (*Settings → General*).

### Navigation

The primary header navigation is **hardcoded** in
`titas_primary_nav_items()` (`inc/template-tags.php`) so it works before any
menus exist. It links to the page slugs above (Home, About Us, Our Product,
Learn About Malunggay, News, Events, Contact Us).

Two menu locations — Primary Menu and Footer Menu — and one widget area —
**Blog Sidebar** (`sidebar-1`) — are registered, but the header/footer do not
currently render assigned menus. To edit navigation items, edit
`titas_primary_nav_items()` or replace the header call with `wp_nav_menu()`.

### Featured images

Set a featured image on each post, event, and product. When no image is set,
templates fall back to bundled reference imagery in `reference/` (see
[Customization](#customization)).

---

## Content Types

### Events (`events`)

Public archive at `/events/`; single URLs at `/events/{slug}/`.
Events are shown as *upcoming* on the homepage when `event_date` is today or
later **and** `event_status` is not `cancelled`.

| Field | Name | Type | Notes |
| --- | --- | --- | --- |
| Event Date | `event_date` | date picker | Stored `Ymd`; used for ordering and upcoming logic |
| Start Time | `event_start_time` | time picker | |
| End Time | `event_end_time` | time picker | |
| Location | `event_location` | text | |
| Registration / Inquiry Link | `registration_link` | URL | |
| Event Status | `event_status` | select | `scheduled` (default), `postponed`, `cancelled`, `completed` |

Supports: title, editor, featured image, excerpt, custom fields. REST-enabled
(`/wp-json/wp/v2/events`). Capability type is `event` (see
[Roles & Permissions](#roles--permissions)).

### Products (`products`)

Single URLs at `/products/{slug}/` (no public archive). Products appear on the
homepage "Featured Product" section and can be linked from the closing CTA.

| Field | Name | Type |
| --- | --- | --- |
| Short Description | `product_short_desc` | textarea |
| Product Gallery | `product_gallery` | gallery |
| Packaging | `packaging` | text |
| Net Weight | `net_weight` | text |
| Ingredients | `ingredients` | textarea |
| Preparation Instructions | `preparation` | textarea |
| Storage Instructions | `storage` | textarea |
| Price | `price` | text |
| Inquiry / Purchase Link | `inquiry_link` | URL |

Supports: title, editor, featured image, excerpt, custom fields. REST-enabled
(`/wp-json/wp/v2/products`).

---

## SCF Field Groups

All field groups are defined in `inc/scf.php` and registered on `acf/init`.
They are available in the REST API (`acf` key), which is how the seed script
populates them.

| Group | Location | Fields |
| --- | --- | --- |
| **Homepage Content** | Static front page (matched by `page_on_front` ID) | `hero_slides` (repeater: `slide_image`, `slide_headline`, `slide_description`, `slide_button_label`, `slide_link`), `product_eyebrow`, `product_heading`, `product_desc`, `product_ingredient_note`, `product_highlights` (repeater), `product_cta_label`, `product_cta_link`, `about_eyebrow`, `about_heading`, `about_text`, `about_image`, `about_cta_label`, `about_cta_link`, `why_eyebrow`, `why_heading`, `why_intro`, `why_items` (repeater), `discover_eyebrow`, `discover_heading`, `discover_text`, `discover_image`, `discover_cta_label`, `discover_cta_link`, `news_eyebrow`, `news_heading`, `news_cta_label`, `news_cta_link`, `events_eyebrow`, `events_heading`, `events_cta_label`, `events_cta_link`, `cta_heading`, `cta_text`, `cta_primary_label`, `cta_primary_link`, `cta_secondary_label`, `cta_secondary_link` |
| **Page Banner** | All pages | `banner_image`, `banner_intro` |
| **Product Details** | `products` post type | `product_short_desc`, `product_gallery`, `packaging`, `net_weight`, `ingredients`, `preparation`, `storage`, `price`, `inquiry_link` |
| **Event Details** | `events` post type | `event_date`, `event_start_time`, `event_end_time`, `event_location`, `registration_link`, `event_status` |
| **Theme Settings** | Options page `theme-settings` | `contact_email`, `contact_phone`, `contact_address`, `contact_hours`, `social_facebook`, `social_instagram`, `social_tiktok`, `footer_blurb` |

Helpers: `titas_setting( $name, $default )` reads a Theme Settings value with a
fallback; `titas_banner_image_id()` resolves the page banner image.

> **Note:** Field groups are registered in code. If you edit field definitions,
> update `inc/scf.php` — database-only changes made in the SCF UI are not the
> source of truth. The Homepage Content group matches the front page by ID via
> `titas_home_location_rules()`, so it works even if the page is not literally
> named "Home".

---

## Roles & Permissions

### Event Manager (`event_manager`)

Created automatically by `inc/roles.php` on `init`. Assign it under
**Users → All Users → Edit User → Role**.

| Capability | Allows |
| --- | --- |
| `read` | Access to the WordPress dashboard |
| `upload_files` | Upload media and set event featured images |
| `edit_events`, `edit_others_events`, `edit_published_events`, `edit_private_events` | Create and edit events |
| `publish_events` | Publish events |
| `read_private_events` | View private events |
| `delete_events`, `delete_others_events`, `delete_published_events`, `delete_private_events` | Delete / trash events |

Event Managers **cannot** edit posts, pages, or products, change site settings,
manage users, or promote themselves. The role is additive-synced: if a
capability is missing it is re-added on the next request, but extra capabilities
you add through the Members plugin UI are preserved.

The `events` post type uses a custom capability type (`event`), and the
administrator role is granted the matching event capabilities automatically
(`titas_grant_admin_event_caps()` in `inc/cpt.php`).

---

## Contact Form

- **Where:** rendered automatically on the page with slug `contact-us`
  (`page.php`); markup in `template-parts/contact-form.php`.
- **Handler:** `titas_handle_contact_form()` in `inc/contact-form.php` via
  `admin-post.php` action `titas_contact` (and `nopriv` for guests).
- **Protection:** nonce `titas_contact_submit` plus a hidden honeypot field
  (`titas_website`) and server-side sanitization/validation.
- **Delivery:** `wp_mail()` to the Theme Settings **Contact Email** (fallback:
  WordPress admin email), with `Reply-To` set to the sender.
- **Response:** redirects back to `/contact-us/` with
  `?contact=success|error|invalid|failed` for the status notice.
- Ensure your server can send mail (use an SMTP plugin in production); the form
  does not store submissions.

---

## WooCommerce Store (optional)

When WooCommerce is active, the theme switches to a branded storefront without
changing the custom theme design. If WooCommerce is inactive, the integration
code is skipped and the site works as before.

- **Templates & integration:** root `woocommerce.php` renders shop archives and
  single products; `inc/woocommerce.php` provides:
  - Header **My Account** and **Cart** links with a live cart count.
  - A **Shop** item in the primary navigation and a footer **Shop & Orders**
    column.
  - WooCommerce-aware breadcrumbs and page banner titles, plus a single archive
    `<h1>` (the default duplicate archive title is suppressed).
  - Loop excerpts and **View Product** buttons, without archive add-to-cart
    buttons.
  - Homepage featured-product price and **Buy Now** button when a WooCommerce
    product exists.
  - Pre-checked **Create an account?** option at checkout.
  - Event Manager admin-access compatibility (`edit_events` users are not
    redirected away from wp-admin).
- **Store pages:** use the classic shortcodes `[woocommerce_cart]`,
  `[woocommerce_checkout]` and `[woocommerce_my_account]` on the Cart, Checkout
  and My Account pages. Guest checkout is supported; customers can also create
  an account during checkout and receive a set-password email.
- **Sandbox test-card gateway:** `inc/class-titas-test-gateway.php` registers
  `titas_test_gateway` (**Tita's Sandbox Test Card (Test Mode)**). Enable it at
  **WooCommerce → Settings → Payments**. It only simulates payments: it never
  contacts a processor, never stores a full card number or CVC, and rejects
  real card numbers. Only the brand + last four digits and a `TEST-` reference
  are saved on the order.
  - **Approved test cards:** `4242 4242 4242 4242` (Visa),
    `4000 0566 5566 5556` (Visa debit), `5555 5555 5555 4444` (Mastercard),
    `3782 822463 10005` (Amex), `6011 1111 1111 1117` (Discover).
  - **Declined test cards:** `4000 0000 0000 0002` (declined),
    `4000 0000 0000 9995` (insufficient funds), `4000 0000 0000 0127`
    (incorrect CVC), `4000 0000 0000 0069` (expired),
    `4000 0000 0000 0119` (processing error).
  - Use any future expiry (for example `12/34`) and any 3-digit CVC (4 digits
    for Amex). Approved payments move the order to **Processing**; declined or
    rejected payments move it to **Failed** with a clear notice at checkout.
  - Orders store `_titas_sandbox_gateway=yes`, `_titas_sandbox_card`,
    `_titas_sandbox_outcome` and `_titas_sandbox_reference`, and show sandbox
    notices on the order details page and in wp-admin.
- **Email branding:** `woocommerce_email_styles` adds the theme's brand colours
  and footer to WooCommerce emails. If no email header image is configured, the
  theme falls back to `assets/img/logo-email.png`.
- **Before going live:** disable the sandbox gateway and configure a real
  payment gateway; replace the placeholder **₱0 Standard Delivery** shipping
  method with real rates; complete the Terms and Conditions and Order
  Information pages and review the Privacy/Refund policies; serve the store
  over HTTPS and configure SMTP for reliable email delivery. Never enable the
  sandbox gateway on a live store.

---

## Customization

### Design tokens

Edit the `:root` custom properties at the top of `assets/css/main.css`.

| Token | Value | Role |
| --- | --- | --- |
| `--c-forest` | `#1B4332` | Primary dark green (brand) |
| `--c-forest-deep` | `#143326` | Deep green (shadows/footer) |
| `--c-leaf` | `#4C9A2A` | Accent leaf green |
| `--c-leaf-bright` | `#5FB338` | Highlight green |
| `--c-sage` | `#E7EFE6` | Tints/backgrounds |
| `--c-cream` | `#FAF7F0` | Page background |
| `--c-beige` | `#E4D9C5` | Borders/warm neutral |
| `--c-charcoal` | `#2A2E2B` | Body text |
| `--c-danger` | `#B3402A` | Error state |
| `--c-success` | `#2D6A4F` | Success state |

Fonts: **Fraunces** (display/headings, variable with italic) and **Inter**
(body, variable), self-hosted in `assets/fonts/`.

### Fallback imagery

- `reference/` holds demo/fallback photos (malunggay leaves, etc.). Templates
  use `reference/malunggay.jpg` (About) and `reference/malunggay2.jpg`
  (Discover) when no SCF image is selected.
- `assets/img/packshot.png` is the default product packshot used by the
  Featured Product section when no product image is available.
- Replace these files (keep the filenames) or upload images through the media
  library and select them in SCF fields.

### Theme image sizes

Registered in `inc/setup.php`:

| Name | Size (cropped) |
| --- | --- |
| `titas-hero` | 1920 × 1080 |
| `titas-banner` | 1600 × 560 |
| `titas-card` | 800 × 600 |
| `titas-product` | 900 × 1100 |
| `titas-square` | 700 × 700 |

---

## Theme Structure

```text
titas-malunggay-tea/
├── style.css                  WordPress theme header (all CSS is in assets/css/main.css)
├── functions.php              Constants + loads every inc/ module
├── header.php / footer.php    Site header (hardcoded nav) and footer
├── front-page.php             Homepage: composes template-parts/home-*.php
├── page.php                   Pages: banner, sidebar nav, content, contact form on `contact-us`
├── single.php                 Blog post: banner, content, sidebar, comments
├── single-events.php          Single event
├── single-products.php        Single product
├── home.php                   News / blog index
├── archive.php                Default archive
├── archive-events.php         Events archive (/events/)
├── search.php / searchform.php
├── 404.php                    Not found
├── comments.php               Comments template
├── index.php                  Fallback template
├── woocommerce.php            WooCommerce shop/product template wrapper
├── inc/
│   ├── setup.php              Theme supports, image sizes, menus, widgets, excerpts
│   ├── enqueue.php            CSS/JS: main.css, GSAP, ScrollTrigger, main/hero/animations
│   ├── cpt.php                Events + Products CPTs, event queries, admin event caps
│   ├── scf.php                SCF field groups, Theme Settings page, helpers
│   ├── template-tags.php      Wordmark, hardcoded nav, breadcrumbs, sidebar nav, settings, fallbacks
│   ├── contact-form.php       Contact form admin-post handler
│   ├── roles.php              Event Manager role registration
│   ├── woocommerce.php        WooCommerce integration, store helpers and hooks
│   └── class-titas-test-gateway.php Sandbox test-card payment gateway
├── template-parts/
│   ├── home-hero.php          Homepage: hero slideshow
│   ├── home-product.php       Homepage: featured product
│   ├── home-about.php         Homepage: about
│   ├── home-why.php           Homepage: why choose
│   ├── home-discover.php      Homepage: discover malunggay
│   ├── home-news.php          Homepage: latest news
│   ├── home-events.php        Homepage: upcoming events
│   ├── home-cta.php           Homepage: closing call-to-action
│   ├── content-card.php       Post card (news/archive)
│   ├── content-event-card.php Event card
│   ├── page-banner.php        Page/single banner + breadcrumbs
│   └── contact-form.php       Contact form markup
├── assets/
│   ├── css/main.css           Design system + all styles
│   ├── css/woocommerce.css    Branded store, cart, checkout, account & email styles
│   ├── js/main.js             Mobile nav, misc interactivity
│   ├── js/hero.js             Hero GSAP timeline (front page only)
│   ├── js/animations.js       ScrollTrigger reveal animations
│   ├── js/woocommerce.js      Store interactions (quantity, payment, cart UI)
│   ├── vendor/gsap.min.js     GSAP 3.12.5
│   ├── vendor/ScrollTrigger.min.js
│   ├── fonts/                 Fraunces + Inter (woff2, self-hosted)
│   ├── img/packshot.png       Default product packshot
│   └── img/logo-email.png     Default WooCommerce email header logo
├── reference/                 Demo/fallback imagery
├── tools/seed.py              Optional REST API demo-content seeder
├── .env.example               Credentials template for the seeder
├── .gitignore                 Ignores .env
└── README.md
```

---

## Demo Content Seeding (optional)

`tools/seed.py` is a dependency-free Python 3 script that seeds the site via
the WordPress REST API: it imports `reference/` images into the media library,
creates pages (with hierarchy), posts, events, products, assigns featured
images, writes SCF field values, and sets Reading options and permalinks.

> **Use only on a fresh/site-you-control installation.** It creates content and
> changes settings (`page_on_front`, `page_for_posts`, permalink structure).

### 1. Configure credentials

The script reads configuration from environment variables or from a `.env`
file in the theme root. Copy the template and fill in your values:

```bash
cp .env.example .env
```

```dotenv
WP_DOMAIN=http://titas-malunggay-tea.local
WP_USERNAME=admin
WP_PASSWORD=xxxx xxxx xxxx xxxx xxxx xxxx
```

| Variable | Meaning |
| --- | --- |
| `WP_DOMAIN` | Site URL, no trailing slash |
| `WP_USERNAME` | WordPress user with content/settings permissions |
| `WP_PASSWORD` | WordPress **Application Password** (*Users → Profile → Application Passwords*); spaces are allowed |

`.env` is git-ignored — never commit it. You can also pass variables inline
instead of using a file:

```bash
WP_DOMAIN=http://example.test WP_USERNAME=admin WP_PASSWORD="xxxx xxxx xxxx" \
  python3 tools/seed.py
```

### 2. Run

```bash
python3 tools/seed.py
```

Ensure the SCF plugin is active before seeding so the script can write custom
field values.

---

## License

This theme is licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

## Credits

- [GSAP](https://gsap.com/) 3.12.5 and ScrollTrigger — vendored under
  `assets/vendor/`; use is subject to GreenSock's license terms.
- [Fraunces](https://fonts.google.com/specimen/Fraunces) and
  [Inter](https://fonts.google.com/specimen/Inter) typefaces — self-hosted,
  licensed under the SIL Open Font License.
- Photography in `reference/` and `assets/img/` is included as demo/fallback
  imagery — replace with licensed brand assets for production.
