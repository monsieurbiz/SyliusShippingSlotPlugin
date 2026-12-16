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

use DateTimeImmutable;
use Locale;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Extension\CoreExtension;
use Twig\Extra\Intl\IntlExtension;
use Twig\Loader\FilesystemLoader;

final class SlotDateTemplateTest extends TestCase
{
    public function testTheDateAndTimeUseTheSlotTimezoneAcrossMidnight(): void
    {
        $twig = new Environment(new FilesystemLoader(\dirname(__DIR__, 2) . '/templates'));
        $twig->getExtension(CoreExtension::class)->setTimezone('UTC');
        $twig->addExtension(new IntlExtension());

        $previousLocale = Locale::getDefault();
        Locale::setDefault('fr_FR');

        try {
            $html = $twig->render('Shop/Order/Common/_slot.html.twig', [
                'slot' => [
                    'timestamp' => new DateTimeImmutable('2026-12-16T23:30:00+00:00'),
                    'timezone' => 'Europe/Paris',
                    'durationRange' => 30,
                ],
            ]);
        } finally {
            Locale::setDefault($previousLocale);
        }

        self::assertMatchesRegularExpression('#17/12/2026\s*<div class="detail">\s*00:30\s*-\s*01:00#', $html);
    }
}
