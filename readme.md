# Ronas Shop

A WooCommerce store built with a custom classic theme and a custom functionality plugin — no page builders. The project demonstrates WooCommerce customization through hooks, the WooCommerce Blocks checkout, the REST API, and HPOS-compatible admin screens.

## Features

### Plugin — `ronas-shop-core`

- **Custom checkout fields** — a required _delivery time_ select and an optional _gift message_, registered with the WooCommerce Blocks Additional Checkout Fields API, with server-side validation (max 100 characters, multibyte-safe for Persian text).
- **Admin order columns** — delivery time and gift message shown in the orders list (HPOS `wc-orders` screen).
- **Percentage sale badge** — replaces the default "Sale!" badge with the discount percentage; for variable products it shows the highest discount across variations.
- **Custom REST endpoint** — `GET /wp-json/ronas/v1/orders` returns the latest orders, restricted to users with the `manage_woocommerce` capability.
- **Order completed email** — notifies the site admin when an order status changes to _completed_.

### Theme — `ronas-shop`

- Custom classic theme with WooCommerce template overrides (shop archive, single product).
- Homepage with featured in-stock products (`wc_get_products`), product categories and latest products.
- Promo section editable from the **Customizer** (title, text, button text, button URL) with sanitized settings.
- Custom menu, logo and sidebar support.

## Architecture

Business logic lives in the plugin; the theme is responsible only for presentation.
This keeps features such as checkout fields, order emails and the REST API working even if the theme is changed.

The plugin is object-oriented: each feature is a single class in its own file, and every class registers its own hooks in its constructor.

```
plugins/ronas-shop-core/
├── ronas-shop-core.php                    # Bootstrap: loads and instantiates the classes
└── includes/
    ├── class-ronas-checkout-fields.php    # Blocks checkout fields + validation
    ├── class-ronas-admin-orders.php       # Custom columns in the admin orders list
    ├── class-ronas-sale-badge.php         # Discount percentage badge
    ├── class-ronas-rest-api.php           # /ronas/v1/orders endpoint
    └── class-ronas-order-emails.php       # Admin email on completed orders

themes/ronas-shop/
├── functions.php                          # Theme setup, assets, Customizer
├── front-page.php                         # Homepage sections
├── template-parts/
└── woocommerce/                           # WooCommerce template overrides
```

## REST API

**Endpoint**

```
GET /wp-json/ronas/v1/orders
```

**Authentication:** WordPress [Application Passwords](https://make.wordpress.org/core/2020/11/05/application-passwords-integration-guide/). The user must have the `manage_woocommerce` capability; otherwise the API returns `401 rest_forbidden`.

```bash
curl -u "username:application-password" https://example.com/wp-json/ronas/v1/orders
```

**Example response**

```json
[
  {
    "id": 51,
    "customer": "Sara Ahmadi",
    "total": 1250000,
    "status": "completed",
    "delivery_time": "evening"
  }
]
```

`delivery_time` is `null` for orders placed before the field existed.

## Requirements

- WordPress 6.5+ (uses the `Requires Plugins` header)
- WooCommerce 8.9+ (Additional Checkout Fields API)
- PHP 8.0+
- Cart and Checkout pages built with WooCommerce Blocks

## Installation

1. Install and activate WooCommerce.
2. Copy `themes/ronas-shop` to `wp-content/themes/` and activate the theme.
3. Copy `plugins/ronas-shop-core` to `wp-content/plugins/` and activate the plugin.
4. Configure the homepage promo in **Appearance → Customize → Homepage Promo**.

## Screenshots

![Homepage Hero](./screenshots/Homepage-hero.png)
![Homepage Promo](./screenshots/Homepage-promo.png)
![Checkout Page](./screenshots/Checkoutpage.png)
![Dashboard Fields](./screenshots/Dashboard-fields.png)

## Author

**Borzoo Ghaderi** — WordPress developer
GitHub: [@borzooghaderi](https://github.com/borzooghaderi)
