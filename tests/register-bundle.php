<?php

/*
 * This file is part of Monsieur Biz' Shipping Slot plugin for Sylius.
 *
 * (c) Monsieur Biz <sylius@monsieurbiz.com>
 *
 * For the full copyright and license information, please view the LICENSE.txt
 * file that was distributed with this source code.
 */

declare(strict_types=1);

use MonsieurBiz\SyliusShippingSlotPlugin\MonsieurBizSyliusShippingSlotPlugin;

$path = __DIR__ . '/Application/config/bundles.php';
$bundles = require $path;
if (!isset($bundles[MonsieurBizSyliusShippingSlotPlugin::class])) {
    $bundles[MonsieurBizSyliusShippingSlotPlugin::class] = ['all' => true];
    file_put_contents($path, "<?php\n\nreturn " . var_export($bundles, true) . ";\n");
}
