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
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\OrderInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShipmentInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\SlotInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Message\ShipmentMessage;
use MonsieurBiz\SyliusShippingSlotPlugin\Remover\SlotRemoverInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Transition\OrderCancelTransition;
use MonsieurBiz\SyliusShippingSlotPlugin\Transition\PaymentPaidTransition;
use PHPUnit\Framework\TestCase;
use Sylius\Component\Core\Model\PaymentInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Symfony\Component\Workflow\Marking;

final class SlotWorkflowTest extends TestCase
{
    public function testCancellingAnOrderReleasesItsSlots(): void
    {
        $order = $this->createStub(OrderInterface::class);
        $remover = $this->createMock(SlotRemoverInterface::class);
        $remover->expects(self::once())->method('removeOrderSlots')->with($order);

        (new OrderCancelTransition($remover))->onCompleted(new CompletedEvent($order, new Marking(['cancelled' => 1])));
    }

    public function testCompletingAPaymentDispatchesOnlyShipmentsWithSlots(): void
    {
        $slot = $this->createStub(SlotInterface::class);
        $withSlot = $this->createStub(ShipmentInterface::class);
        $withSlot->method('getSlot')->willReturn($slot);
        $withSlot->method('getId')->willReturn(42);

        $withoutSlot = $this->createStub(ShipmentInterface::class);
        $withoutSlot->method('getSlot')->willReturn(null);

        $order = $this->createStub(OrderInterface::class);
        $order->method('getSlots')->willReturn([$slot]);
        $order->method('getShipments')->willReturn(new ArrayCollection([$withSlot, $withoutSlot]));

        $payment = $this->createStub(PaymentInterface::class);
        $payment->method('getOrder')->willReturn($order);
        $bus = $this->createMock(MessageBusInterface::class);
        $bus->expects(self::once())->method('dispatch')->willReturnCallback(static function (ShipmentMessage $message): Envelope {
            self::assertSame(42, $message->getShipmentId());

            return new Envelope($message);
        });

        (new PaymentPaidTransition($bus))->onCompleted(new CompletedEvent($payment, new Marking(['completed' => 1])));
    }
}
