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

namespace App\Fixture;

use Sylius\Bundle\CoreBundle\Fixture\OrderFixture;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\DependencyInjection\Attribute\Exclude;

#[Exclude]
final class ScheduledOrderFixture extends OrderFixture
{
    public function getName(): string
    {
        return 'shipping_slot_demo_order';
    }

    protected function configureOptionsNode(ArrayNodeDefinition $optionsNode): void
    {
        parent::configureOptionsNode($optionsNode);

        $optionsNode->children()->booleanNode('paid_only')->defaultFalse();
    }
}
