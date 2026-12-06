<p align="center">
    <img src="img/seatreg.png" alt="SeatReg">
</p>


# SeatReg - Create and manage online registrations
Create and manage online registrations. Design your own registration layout and manage bookings.

## Install
Clone this project to your local WordPress installation plugins directory. Make sure you name the folder as seatreg.
Activate the plugin through the ‘Plugins’ menu in WordPress. You can also download it directly from WordPress plugins directory https://wordpress.org/plugins/seatreg/

## Translations
Translations are taken from https://translate.wordpress.org/projects/wp-plugins/seatreg/

## Capabilities
The plugin utilizes two capabilities to control access to admin area. Administrators have these capabilities out of the box. 

**seatreg_manage_bookings**\
Has access to admin areas to manage bookings.

**seatreg_manage_events**\
Has access to admin areas to manage events.

## Plugin actions
SeatReg exposes couple of actions you can hook into to run your own code.

**seatreg_action_booking_submitted**\
Triggered when booking is submitted with registration page. Gets booking ID as parameter.

**seatreg_action_booking_manually_added**\
Triggered when booking is added with booking manager. Gets booking ID as parameter.

**seatreg_action_booking_pending**\
Triggered when booking gets pending status. Gets booking ID as parameter.

**seatreg_action_booking_pending_via_manager**\
Triggered when booking gets pending status manually with booking manager. Gets booking ID as parameter.

**seatreg_action_booking_approved**\
Triggered when booking gets approved status. Gets booking ID as parameter.

**seatreg_action_booking_approved_via_manager**\
Triggered when booking gets approved status manually with booking manager. Gets booking ID as parameter.

**seatreg_action_booking_removed**
Triggered when booking gets removed. Gets booking ID as parameter.

## NPM Scripts

### registration-styles
Compiles registration view styles

### registration-scripts
Compiles registration view scripts (currently not used)

### watch
Watches and compiles registration view styles and scripts

### builder-styles
Compiles map builder styles

### admin-styles
Compiles admin styles

### pages-styles
Compiles the styles of the pages the booker lands on (payment return, booking confirm and booking status)

### build:emails
Compiles the MJML email templates into HTML

## E2E tests
End to end tests run with [Playwright](https://playwright.dev/) against a disposable WordPress site started by [wp-env](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/). Docker needs to be running.

First time setup:
```
npm install
npx playwright install chromium
```

The tests live in `tests/e2e`. The site runs on http://localhost:8889 and the admin user is `admin` / `password`.

### test:e2e
Starts wp-env and runs all tests

### test:e2e:ci
Runs all tests, expects wp-env to be running already

### test:e2e:headed
Runs the tests in a visible browser

### test:e2e:ui
Opens the Playwright UI mode

### test:e2e:debug
Runs the tests in the Playwright debugger

### test:e2e:codegen
Opens the Playwright recorder against the wp-env site

### test:e2e:woocommerce
Starts wp-env, installs and sets up WooCommerce, and runs only the tests tagged `@woocommerce`. WooCommerce stays installed afterwards and slows the other tests down, so deactivate it before running them: `npm run wp-env:cli -- wp plugin deactivate woocommerce`

### test:e2e:woocommerce:ci
Runs only the `@woocommerce` tests, expects wp-env to be running with WooCommerce set up already

### wp-env:start / wp-env:stop / wp-env:reset / wp-env:cli
Start, stop and reset the WordPress test environment. `wp-env:cli` runs WP-CLI commands against it

### wp-env:woocommerce
Installs WooCommerce in the wp-env site and sets the store up for the tests: offline payment methods on, onboarding and "coming soon" off

## API tests
The public REST API is tested with a Postman collection, `tests/api/seatreg.postman_collection.json`, run by [Newman](https://github.com/postmanlabs/newman) against the same wp-env site. `tests/api/seed.php` puts the registrations, tokens and bookings the collection asks about into the site, replacing what an earlier run left.

To edit the tests, import the collection into Postman, run `npm run test:api:seed` once, change the requests and export the collection (v2.1) back over the file.

### test:api
Starts wp-env, seeds the test data and runs the collection

### test:api:ci
Seeds the test data and runs the collection, expects wp-env to be running already

### test:api:seed
Seeds the test data only, for working on the collection in Postman
