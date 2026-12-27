<p align="center">
    <img src="img/seatreg.png" alt="SeatReg">
</p>

# SeatReg - Create and manage online registrations
Create and manage online registrations. Design your own registration layout and manage bookings.

## Install
Clone this project to your local WordPress installation plugins directory. Make sure you name the folder as `seatreg`. Activate the plugin through the 'Plugins' menu in WordPress. You can also download it directly from the WordPress plugins directory: https://wordpress.org/plugins/seatreg/

## System requirements

| Requirement | Version |
|---|---|
| PHP | >= 7.2.28 |
| WordPress | >= 5.3 |
| Node.js | >= 20.0.0 |
| Docker | Required for wp-env local development |

## Development options

### Option 1 — wp-env (recommended)
Uses `@wordpress/env` to spin up a local WordPress environment in Docker. No existing WordPress installation needed.

```bash
npm ci
npm run wp-env:start   # starts WordPress at http://localhost:8889, admin / password
```

```bash
npm run wp-env:stop
npm run wp-env:reset
npm run wp-env:cli -- wp option get siteurl   # run WP-CLI commands
```

### Option 2 — existing WordPress installation
Clone the repo into your WordPress `wp-content/plugins/` directory and activate the plugin.

### Option 3 — WordPress Playground
Runs WordPress with PHP compiled to WebAssembly, the same runtime as the Live Preview on wordpress.org. No Docker needed. Data is not kept between runs.

```bash
npm ci
npm run playground     # starts WordPress at http://127.0.0.1:9400 with the Live Preview demo registration, logged in as admin
```

## Build

```bash
npm run registration-styles   # registration page styles
npm run builder-styles        # layout builder styles
npm run admin-styles          # admin styles
npm run pages-styles          # payment return, booking confirm and booking status pages
npm run build:emails          # MJML email templates into HTML
npm run watch                 # rebuild registration page styles and scripts on change
```

## Testing

### E2E tests (Playwright)
Run against the wp-env site, so Docker needs to be running. The tests live in `tests/e2e`.

```bash
npx playwright install chromium   # first time only
npm run test:e2e                  # starts wp-env then runs all tests
npm run test:e2e:ci               # runs all tests, wp-env already running
npm run test:e2e:headed           # visible browser
npm run test:e2e:ui               # Playwright UI mode
npm run test:e2e:debug            # Playwright debugger
npm run test:e2e:codegen          # Playwright recorder against the wp-env site
```

The WooCommerce tests are tagged `@woocommerce` and skip themselves without WooCommerce, which is left out of wp-env because it slows every other test down.

```bash
npm run wp-env:woocommerce        # installs WooCommerce in wp-env and sets the store up for the tests
npm run test:e2e:woocommerce      # starts wp-env, sets up WooCommerce and runs only the @woocommerce tests
npm run test:e2e:woocommerce:ci   # runs only the @woocommerce tests, WooCommerce already set up
npm run wp-env:cli -- wp plugin deactivate woocommerce   # before running the other tests again
```

### API tests (Postman / Newman)
The public REST API is tested with the Postman collection `tests/api/seatreg.postman_collection.json` against the wp-env site. `tests/api/seed.php` puts the data the collection asks about into the site.

```bash
npm run test:api        # starts wp-env, seeds the data and runs the collection
npm run test:api:ci     # seeds and runs, wp-env already running
npm run test:api:seed   # seeds the data only
```

To edit the tests, import the collection into Postman, run `npm run test:api:seed` once, change the requests and export the collection (v2.1) back over the file.

## Translations
Translations are loaded from https://translate.wordpress.org/projects/wp-plugins/seatreg/

`languages/seatreg.pot` lists every translatable string, so translation plugins like Loco Translate can offer the ones translate.wordpress.org has not translated yet. Regenerate it before each release, with wp-env running:

```bash
npm run make-pot
```

## Capabilities
Two capabilities control access to the admin area. Administrators have both out of the box.

| Capability | Access |
|---|---|
| `seatreg_manage_bookings` | Admin areas for managing bookings |
| `seatreg_manage_events` | Admin areas for managing events |

## Plugin actions
Hook into these actions to run your own code. Each gets the booking ID as parameter.

| Action | Triggered when |
|---|---|
| `seatreg_action_booking_submitted` | A booking is submitted on the registration page |
| `seatreg_action_booking_manually_added` | A booking is added with the booking manager |
| `seatreg_action_booking_pending` | A booking gets pending status |
| `seatreg_action_booking_pending_via_manager` | A booking is set to pending in the booking manager |
| `seatreg_action_booking_approved` | A booking gets approved status |
| `seatreg_action_booking_approved_via_manager` | A booking is approved in the booking manager |
| `seatreg_action_booking_removed` | A booking is removed |
