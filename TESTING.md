# Testing

## Requirements

You'll need:

- PHP 8.3 minimum.
- docker, for the database.
- symfony CLI, to run the local server.
- composer, to install PHP dependencies.
- npm and yarn, to install ui dependencies and build the JS/CSS files.

## Installation

```bash
make install
```

This will run a Sylius app (the one in `tests/Application/`) with the plugin
installed and all Sylius' sample data. It uses the symfony binary.

## Usage

### List all available commands

```bash
make help
```

### Demo scenarios

Run `make apply_dist sylius.fixtures` to reload the local demo data. This
replaces the test application's existing orders and carts.

- In checkout, use **Vibrant Voyage Cap** as a product without a special
  preparation delay. **Adventurous Aurora Cap** requires 12 hours;
  **Blissful Breeze Cap** requires 24 hours. Put both in one cart to check
  that the longer delay takes priority.
- **Standard delivery (no time slot)** has no calendar. **Courrier delivery**
  has one calendar. **Click'n'Collect** has two configurations with different
  hours. These are calendars, not separate pickup locations.
- In the admin **Shipping slots** grid, the fixtures seed an order awaiting
  payment, one paid and ready to prepare, and one already shipped. Use the
  preset filters to find each case and open its order. To test **Reserved**,
  select a slot in the shop and leave that cart without completing checkout.
- Capacity per pickup location is not available yet. These fixtures do not
  prove that two customers cannot reserve the same final place.

### Running minimum plugin tests

- PHPUnit

    ```bash
    make test.phpunit
    ```

- PHP CS fixer

    ```bash
    make test.phpcs
    ```

    > Tip: You can fix your code with `make test.phpcs.fix`!

- PHPSpec

    ```bash
    make test.phpspec
    ```

- PHPStan

    ```bash
    make test.phpstan
    ```

> Tip: You can run all tests with `make test.all`!
