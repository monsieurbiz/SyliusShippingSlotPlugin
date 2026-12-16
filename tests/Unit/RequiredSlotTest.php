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

namespace MonsieurBiz\SyliusShippingSlotPlugin\Tests\Unit;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManagerInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\OrderInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShipmentInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShippingMethodInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShippingSlotConfigInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Generator\SlotGeneratorInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Listener\OrderPreCompleteListener;
use PHPUnit\Framework\TestCase;
use Sylius\Resource\Symfony\EventDispatcher\GenericEvent;
use Symfony\Component\Routing\RouterInterface;

final class RequiredSlotTest extends TestCase
{
    public function testCheckoutCannotCompleteWithoutASlotWhenTheMethodHasConfigurations(): void
    {
        $method = $this->createStub(ShippingMethodInterface::class);
        $method->method('getShippingSlotConfigs')->willReturn(new ArrayCollection([
            $this->createStub(ShippingSlotConfigInterface::class),
        ]));
        $shipment = $this->createStub(ShipmentInterface::class);
        $shipment->method('getMethod')->willReturn($method);
        $order = $this->createStub(OrderInterface::class);
        $order->method('getShipments')->willReturn(new ArrayCollection([$shipment]));
        $router = $this->createStub(RouterInterface::class);
        $router->method('generate')->willReturn('/cart');
        $listener = new OrderPreCompleteListener(
            $router,
            $this->createStub(EntityManagerInterface::class),
            $this->createStub(SlotGeneratorInterface::class),
        );

        $event = new GenericEvent($order);
        $listener->checkSlot($event);

        self::assertTrue($event->isStopped());
    }
}
