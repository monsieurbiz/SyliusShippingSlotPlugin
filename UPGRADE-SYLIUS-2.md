# Upgrade to Sylius 2.3

The `upgrade-2.x` branch targets Sylius 2.3 and PHP 8.3 or later. This does
not set the next release number of ShippingSlot.
`SyliusShippingPlugin` is not a dependency.

## Application configuration

The published Flex recipe for Sylius 1 still copies checkout overrides from
`src/Resources`. Do not apply it to this branch. The test application uses
`dist/` and registers the bundle without that recipe.
The separate Flex Recipe workflow checks that the Monsieur Biz endpoint
installs recipe 2.0. The endpoint must publish that recipe before the
workflow can pass.

Update the plugin imports to use
`@MonsieurBizSyliusShippingSlotPlugin/config/config.yaml`,
`@MonsieurBizSyliusShippingSlotPlugin/config/routing/admin.yaml` and
`@MonsieurBizSyliusShippingSlotPlugin/config/routing/shop.yaml`.
Keep the application's admin and shop route prefixes.

Remove or port old Sylius 1 overrides for
`Checkout/SelectShipping/_choice.html.twig` and `Common/Order/_addresses.html.twig`.
The plugin now registers Twig Hooks for the calendar, order details and admin forms.
The hooks are defined in `config/sylius/twig_hooks.yaml`.
If the application copied other plugin templates, check their hook context before reuse.

Replace application-specific Winzou callbacks with Symfony Workflow listeners.
The plugin now listens to `workflow.sylius_order.completed.cancel` and
`workflow.sylius_payment.completed.complete`.
It still removes the order's slots on cancellation and dispatches `ShipmentMessage`
for shipments with slots on payment completion. The message and its payload are unchanged.

The port uses Recurr 5. Recurr 4 cannot be installed with the Doctrine
Collections version required by Sylius 2.3.

Keep the existing ShippingSlot entity extensions and migration namespace.
Published migrations are unchanged and remain in `src/Migrations`.
Do not regenerate the schema of an existing shop to upgrade this plugin.

## Local verification

Verified with Sylius 2.3.4, PHP 8.3 and a fresh MySQL 8 test database, without Shipping:

- The application loads, the plugin routes are registered, the migrations run and
  the demo fixtures load.
- In the browser, switching from a scheduled method to a standard method hides
  the calendar. Selecting a slot shows its time in the order summary and allows
  the customer to confirm the order.
- Unit tests cover the missing-slot check, completion of a payment and cancellation
  of an order.
- The admin list displays the seeded reservations. Each preset filter shows
  the order for its state, and the order page displays the reserved time.

Before release, verify an upgrade from representative Sylius 1 data, the admin
form edit flows, and the consumer installation with a versioned Flex recipe.
Pickup locations and capacity per location are not part of this port.
