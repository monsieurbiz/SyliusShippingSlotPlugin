# Development

The test application uses Sylius Standard 2.3. Use PHP 8.3, the Symfony CLI,
Docker Compose, Yarn and Node 22.13 or later in the Node 22 series.

Run `make install` to install the test application and load its demo data.
This target resets the plugin's local test database. It generates an app-only
migration to reconcile the Standard payment plugins' schema with their
current mappings. This migration stays in the ignored test application.
Run `make test.all` for the project checks.

`make sylius.assets` builds the test application's assets and installs the
plugin's existing distribution files from `public/`. It does not rebuild the
plugin's legacy asset sources.
