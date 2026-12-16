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

use App\Entity\Shipping\Slot;
use DateTime;
use DateTimeInterface;
use DateTimeZone;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShipmentInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShippingMethodInterface;
use MonsieurBiz\SyliusShippingSlotPlugin\Entity\ShippingSlotConfigInterface;
use Sylius\Bundle\CoreBundle\Fixture\Factory\OrderExampleFactory;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\OrderCheckoutTransitions;
use Symfony\Component\DependencyInjection\Attribute\Exclude;
use Webmozart\Assert\Assert;

#[Exclude]
final class ScheduledOrderExampleFactory extends OrderExampleFactory
{
    public function create(array $options = []): OrderInterface
    {
        $paidOnly = $options['paid_only'] ?? false;
        unset($options['paid_only']);
        $order = parent::create($options);
        if ($paidOnly) {
            $this->completePayments($order);
        }

        $shipment = $order->getShipments()->first();
        Assert::isInstanceOf($shipment, ShipmentInterface::class);
        $method = $shipment->getMethod();
        Assert::isInstanceOf($method, ShippingMethodInterface::class);
        $config = $method->getShippingSlotConfigs()->first();
        Assert::isInstanceOf($config, ShippingSlotConfigInterface::class);

        $start = new DateTime('tomorrow', new DateTimeZone($config->getTimezone() ?? 'UTC'));
        $end = (clone $start)->modify('+7 days');
        $recurrence = $config->getRecurrences($start, $end)[0];
        $timestamp = DateTime::createFromInterface($recurrence->getStart());

        if ($options['fulfilled'] ?? false) {
            $timestamp->modify('-7 days');
        }
        $timestamp->setTimezone(new DateTimeZone('UTC'));

        $slot = new Slot();
        $slot->setShipment($shipment);
        $slot->setTimestamp($timestamp);
        $slot->setShippingSlotConfig($config);
        $slot->setDurationRange($config->getDurationRange());
        $slot->setPreparationDelay($config->getPreparationDelay());
        $slot->setPickupDelay($config->getPickupDelay());
        $shipment->setSlot($slot);
        $this->orderManager->persist($slot);

        return $order;
    }

    protected function selectShipping(OrderInterface $order, DateTimeInterface $createdAt): void
    {
        $method = $this->shippingMethodRepository->findOneBy(['code' => 'courier_delivery']);
        Assert::isInstanceOf($method, ShippingMethodInterface::class);

        foreach ($order->getShipments() as $shipment) {
            $shipment->setMethod($method);
            $shipment->setCreatedAt($createdAt);
        }

        $this->applyCheckoutStateTransition($order, OrderCheckoutTransitions::TRANSITION_SELECT_SHIPPING);
    }
}
