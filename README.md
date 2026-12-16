[![Banner of Sylius Shipping Slot plugin](docs/images/banner.jpg)](https://monsieurbiz.com/agence-web-experte-sylius)

<h1 align="center">Shipping Slot</h1>

[![Shipping Slot Plugin license](https://img.shields.io/github/license/monsieurbiz/SyliusShippingSlotPlugin?public)](LICENCE.txt)
[![Tests](https://github.com/monsieurbiz/SyliusShippingSlotPlugin/actions/workflows/tests.yaml/badge.svg)](https://github.com/monsieurbiz/SyliusShippingSlotPlugin/actions/workflows/tests.yaml)
[![Security](https://github.com/monsieurbiz/SyliusShippingSlotPlugin/actions/workflows/security.yaml/badge.svg)](https://github.com/monsieurbiz/SyliusShippingSlotPlugin/actions/workflows/security.yaml)
[![Standalone installation](https://github.com/monsieurbiz/SyliusShippingSlotPlugin/actions/workflows/recipe.yaml/badge.svg)](https://github.com/monsieurbiz/SyliusShippingSlotPlugin/actions/workflows/recipe.yaml)

Shipping Slot lets customers choose a delivery date and time at checkout. In
the admin, merchants configure recurring hours, preparation delays and slot
capacity. The **Shipping slots** list shows reservations and lets merchants
filter them by order, payment or shipping state.

The plugin does not require `SyliusShippingPlugin`. Multiple calendars for a
shipping method do not represent pickup locations. Selecting a store and
tracking capacity per location are not part of this version.

## Compatibility

| Sylius | PHP |
| --- | --- |
| 2.3 | 8.3 or later in the PHP 8 series |

Verified with Sylius 2.3.4 and PHP 8.3. For an existing Sylius 1 installation,
see the [upgrade guide](UPGRADE-SYLIUS-2.md).

## Installation

This port targets Shipping Slot 2.0 and Sylius 2.3. The 2.0 Symfony Flex recipe
registers the bundle and imports the routes and configuration. When testing
before the new recipe is published, register them manually. Do not apply the
1.0 recipe to the Sylius 2 port.

<details>
<summary>Register the bundle and imports</summary>
<p>
1. Add the plugin to your `config/bundles.php` file:

```php
return [
    // ...
    MonsieurBiz\SyliusShippingSlotPlugin\MonsieurBizSyliusShippingSlotPlugin::class => ['all' => true],
];
```

2. Import the plugin's configuration by creating a new file `config/packages/monsieurbiz_sylius_shipping_slot_plugin.yaml` with the following content:

```yaml
imports:
    - { resource: "@MonsieurBizSyliusShippingSlotPlugin/config/config.yaml" }
```

3. Import the plugin's routing by creating a new file `config/routes/monsieurbiz_sylius_shipping_slot_plugin.yaml` with the following content:

```yaml
monsieurbiz_shipping_slot_admin:
    resource: "@MonsieurBizSyliusShippingSlotPlugin/config/routing/admin.yaml"
    prefix: /admin

monsieurbiz_shipping_slot_shop:
    resource: "@MonsieurBizSyliusShippingSlotPlugin/config/routing/shop.yaml"
    prefix: /{_locale}
```

</p>
</details>

After that, follow the next steps:

1. Your `Order` entity should implement the `MonsieurBiz\SyliusShippingSlotPlugin\Entity\OrderInterface` and use the `MonsieurBiz\SyliusShippingSlotPlugin\Entity\OrderTrait` trait:

```diff
namespace App\Entity\Order;

use Doctrine\ORM\Mapping as ORM;
+use MonsieurBiz\SyliusShippingSlotPlugin\Entity\OrderInterface as MonsieurBizOrderInterface;
+use MonsieurBiz\SyliusShippingSlotPlugin\Entity\OrderTrait;
use Sylius\Component\Core\Model\Order as BaseOrder;

/**
 * @ORM\Entity
 * @ORM\Table(name="sylius_order")
 */
#[ORM\Entity]
#[ORM\Table(name: 'sylius_order')]
-class Order extends BaseOrder
+class Order extends BaseOrder implements MonsieurBizOrderInterface
{
+    use OrderTrait;
}
```

2. Your `ProductVariant` entity should implement the `MonsieurBiz\SyliusShippingSlotPlugin\Entity\ProductVariantInterface` and use the `MonsieurBiz\SyliusShippingSlotPlugin\Entity\ProductVariantTrait` trait:

```diff
namespace App\Entity\Product;

use Doctrine\ORM\Mapping as ORM;
+use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ProductVariantInterface as MonsieurBizProductVariantInterface;
+use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ProductVariantTrait;
use Sylius\Component\Core\Model\ProductVariant as BaseProductVariant;
use Sylius\Component\Product\Model\ProductVariantTranslationInterface;

/**
 * @ORM\Entity
 * @ORM\Table(name="sylius_product_variant")
 */
#[ORM\Entity]
#[ORM\Table(name: 'sylius_product_variant')]
-class ProductVariant extends BaseProductVariant
+class ProductVariant extends BaseProductVariant implements MonsieurBizProductVariantInterface
{
+    use ProductVariantTrait;
+
    protected function createTranslation(): ProductVariantTranslationInterface
    {
        return new ProductVariantTranslation();
    }
}
```

3. Your `Shipment` entity should implement the `MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShipmentInterface` and use the `MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShipmentTrait` trait:

```diff
namespace App\Entity\Shipping;

use Doctrine\ORM\Mapping as ORM;
+use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShipmentInterface as MonsieurBizShipmentInterface;
+use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShipmentTrait;
use Sylius\Component\Core\Model\Shipment as BaseShipment;

/**
 * @ORM\Entity
 * @ORM\Table(name="sylius_shipment")
 */
#[ORM\Entity]
#[ORM\Table(name: 'sylius_shipment')]
-class Shipment extends BaseShipment
+class Shipment extends BaseShipment implements MonsieurBizShipmentInterface
{
+    use ShipmentTrait;
}
```

4. Your `ShippingMethod` entity should implement the `MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShippingMethodInterface` and use the `MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShippingMethodTrait` trait:

```diff
namespace App\Entity\Shipping;

use Doctrine\ORM\Mapping as ORM;
+use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShippingMethodInterface as MonsieurBizShippingMethodInterface;
+use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShippingMethodTrait;
use Sylius\Component\Core\Model\ShippingMethod as BaseShippingMethod;
use Sylius\Component\Shipping\Model\ShippingMethodTranslationInterface;

/**
 * @ORM\Entity
 * @ORM\Table(name="sylius_shipping_method")
 */
#[ORM\Entity]
#[ORM\Table(name: 'sylius_shipping_method')]
-class ShippingMethod extends BaseShippingMethod
+class ShippingMethod extends BaseShippingMethod implements MonsieurBizShippingMethodInterface
{
+    use ShippingMethodTrait {
+        ShippingMethodTrait::__construct as private shippingMethodTraitConstruct;
+    }
+
+    public function __construct()
+    {
+        parent::__construct();
+        $this->shippingMethodTraitConstruct();
+    }
+
    protected function createTranslation(): ShippingMethodTranslationInterface
    {
        return new ShippingMethodTranslation();
    }
}
```

5. Add concrete `Slot` and `ShippingSlotConfig` entities that extend the plugin
models. Set their classes in `sylius_resource`. See the [test application
entities](dist/src/Entity/Shipping) and [resource
configuration](dist/config/packages/monsieurbiz_sylius_shipping_slot_plugin.yaml).
Do not copy the test application's migration configuration into your shop.

6. Run the existing migrations. Generate and review any additional migration
for your application before applying it.

```bash
bin/console doctrine:migrations:migrate
bin/console doctrine:migrations:diff
bin/console doctrine:migrations:migrate
```

## Development

See [DEVELOPMENT.md](DEVELOPMENT.md) for setup and [TESTING.md](TESTING.md) for
the checkout and admin list scenarios.
