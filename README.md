# 🛍️ Request Manager

### A focused shop catalog manager for keeping item names and prices current.

Request Manager gives a shop team one simple place to view its catalog, add or edit an item, remove outdated entries, and see the combined value of listed prices. The Laravel interface validates changes and sends them to a separate CRUD API, so the API remains the source of truth for catalog data.

<p>
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3 or newer">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/UI-Blade%20%7C%20Bootstrap-7952B3?logo=bootstrap&logoColor=white" alt="Blade and Bootstrap">
  <img src="https://img.shields.io/badge/Integration-REST%20API-0A7EA4" alt="REST API integration">
</p>

---

## ✨ What it helps with

Small shop teams often maintain item names and prices in scattered notes or depend on a developer to make routine catalog changes. Request Manager provides a compact browser-based workflow for those everyday updates:

- **See the current catalog** in one list, including each item’s price.
- **Add items** with a required description and a numeric price of zero or more.
- **Edit an item** in its own form, with validation feedback and submitted values preserved when a change needs correction.
- **Remove an item** after a confirmation prompt.
- **See the sum of listed prices** in the navbar, formatted in Nigerian naira (₦).
- **Use the interface on smaller screens**, where catalog controls stack for easier tapping.

> The displayed “Cart” amount is the sum of all catalog item prices. There are no cart quantities, checkout, orders, or payment processing in the current application.

## 🎯 Objective

Make routine catalog maintenance quicker and more consistent while keeping the browser UI separate from the service that stores catalog records. The application is a useful starting point for a small shop catalog or as a lightweight front end for an existing CRUD service.

## 🧭 How it works

```text
Shop team → Laravel + Blade interface → CRUD API → Catalog records
                    ↓
          validation, feedback,
          responsive item controls,
          total of listed prices
```

Laravel renders the page and validates submitted item descriptions and prices. Guzzle sends list, create, update, and delete requests to the configured-in-code API address. Item records are not stored in this Laravel application’s database.

## 🧰 Technology

| Area | Current implementation |
| --- | --- |
| Application | Laravel 13, PHP 8.3+ |
| Interface | Blade templates, Bootstrap styles and tabs |
| API client | Guzzle HTTP client |
| Catalog storage | External CRUD API |
| Front-end assets | Bootstrap CDN; Google Sans and alert animation libraries are also loaded from CDNs |

## 🚀 Run locally

### Requirements

- PHP 8.3 or newer with the extensions required by Laravel
- Composer
- A reachable CRUD API compatible with the contract below

### Setup

```bash
git clone <repository-url>
cd requestManager
composer install
cp .env.example .env
php artisan key:generate
```

The default `.env.example` uses SQLite and database-backed sessions, cache, and queues. Create the SQLite file and run the included Laravel migrations:

```bash
touch database/database.sqlite
php artisan migrate
```

The catalog API address is currently set directly in `app/Http/Controllers/RequestController.php` to `http://api.co/api/crud/`. Start a compatible API at that address, or change the controller’s base URI to your service before launching the UI.

```bash
php artisan serve
```

Open the local URL printed by Artisan. The page loads Bootstrap and several other front-end resources from CDNs, so the browser needs access to those hosts. The Blade page does not currently load the Vite bundle, so Node.js and npm are not required to run this UI.

## 🔌 CRUD API contract

The API is expected to return a JSON list for `GET /api/crud/`. Each record should include:

```json
{
  "id": 12,
  "item": "Example item",
  "price": 1250
}
```

The application sends these upstream requests:

| User action | Request sent by Laravel | Data |
| --- | --- | --- |
| Load catalog | `GET /api/crud/` | Expects a JSON array of records |
| Add item | `POST /api/crud/` | `item`, `price` |
| Update item | `PUT /api/crud/{id}` | `item`, `price` |
| Delete item | `DELETE /api/crud/{id}` | Record ID in the URL |

The current integration uses form-encoded request bodies for create and update. Adapt the controller if your API uses a different URL, authentication scheme, payload format, or response structure.

## ⚡ Performance and operational profile

- The UI is server-rendered with Blade; it does not ship a single-page application framework.
- Each page load reads the catalog from the upstream API. Each create, update, or delete action makes one corresponding upstream request.
- The combined price is calculated from the records already returned for the page; it does not make an additional API call.
- Browser rendering also depends on the configured CDN resources being reachable; no local front-end bundle is used by the page today.
- There is no catalog cache, request retry policy, or explicit upstream timeout in the current controller. Page and action latency therefore depend on the API’s availability and response time.

## 🏢 Production integration notes

Before exposing this to a public or company-wide audience, teams should adapt the integration to their environment:

- Move the API base URL into environment configuration and use HTTPS.
- Add the authentication and authorization model required by the shop or organization.
- Set upstream connection and response timeouts, handle API errors clearly, and add monitoring.
- Confirm that the API’s data validation and access controls match the organization’s policies.
- Add automated coverage for the app-to-API contract and the main catalog workflows.

These are integration and deployment steps; the current repository does not implement user accounts, roles, checkout, payment processing, stock quantities, or order management.

## 🗺️ Potential next steps

- Configurable API endpoint and credentials
- Better upstream failure states and request logging
- Catalog search, filtering, and pagination for larger lists
- User authentication and role-based access
- Automated integration tests against a documented API contract

## 🤝 Contributing

Bug reports, focused improvements, and integration feedback are welcome. Please include the affected workflow, expected behavior, and any relevant API response details when opening an issue or pull request.

## 📄 License

This project declares the MIT License in `composer.json`.
