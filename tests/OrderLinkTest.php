<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink\Tests;

use NoorInfotech\WhatsAppOrderLink\Exception\InvalidOrder;
use NoorInfotech\WhatsAppOrderLink\Exception\MessageTooLong;
use NoorInfotech\WhatsAppOrderLink\Money;
use NoorInfotech\WhatsAppOrderLink\OrderItem;
use NoorInfotech\WhatsAppOrderLink\OrderLink;
use PHPUnit\Framework\TestCase;

final class OrderLinkTest extends TestCase
{
    private function cafeOrder(): OrderLink
    {
        return OrderLink::make()
            ->to('98765 43210')
            ->businessName('Example Cafe')
            ->item('Masala Dosa', 2, 12000)
            ->item('Filter Coffee', 1, 6000, 'less sugar')
            ->table('7')
            ->customerName('Ayesha Khan');
    }

    public function testMessageFormatting(): void
    {
        $expected = "Hello Example Cafe, I would like to order:\n\n"
            . "1. Masala Dosa x2 — ₹240.00\n"
            . "2. Filter Coffee x1 — ₹60.00 (less sugar)\n\n"
            . "Subtotal: ₹300.00\n"
            . "*Total: ₹300.00*\n\n"
            . "Name: Ayesha Khan\n"
            . 'Table: 7';
        self::assertSame($expected, $this->cafeOrder()->message());
    }

    public function testUrlEncoding(): void
    {
        $url = $this->cafeOrder()->toUrl();
        self::assertStringStartsWith('https://wa.me/919876543210?text=', $url);
        self::assertStringContainsString('%20', $url);
        self::assertStringContainsString('%0A', $url);
        self::assertStringNotContainsString('+', substr($url, strpos($url, '?text=')));
        // Round-trip: decoded text is exactly the message.
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        self::assertSame($this->cafeOrder()->message(), $query['text']);
    }

    public function testDeliveryChargeAndTotal(): void
    {
        $order = OrderLink::make()
            ->to('9876543210')
            ->items([
                new OrderItem('Atta 10kg', 1, Money::rupees('425.00')),
                new OrderItem('Toor Dal 1kg', 2, Money::rupees('160.50')),
            ])
            ->deliveryChargePaise(4000);
        self::assertSame(74600, $order->subtotal()->paiseValue());
        self::assertSame(78600, $order->total()->paiseValue());
        self::assertStringContainsString('Delivery: ₹40.00', $order->message());
        self::assertStringContainsString('*Total: ₹786.00*', $order->message());
    }

    public function testNoBusinessNameGreeting(): void
    {
        $order = OrderLink::make()->to('9876543210')->item('Tea', 1, 2000);
        self::assertStringStartsWith("Hello, I would like to order:\n", $order->message());
    }

    public function testAddressAndNoteDetails(): void
    {
        $order = OrderLink::make()->to('9876543210')->item('Tea', 1, 2000)
            ->customerAddress('12, MG Road, Malegaon')
            ->note('Less spicy');
        self::assertStringContainsString('Address: 12, MG Road, Malegaon', $order->message());
        self::assertStringContainsString('Note: Less spicy', $order->message());
    }

    public function testHindiItemNameEncoding(): void
    {
        $order = OrderLink::make()->to('9876543210')->item('मसाला डोसा', 1, 12000);
        self::assertStringContainsString('मसाला डोसा', $order->message());
        parse_str((string) parse_url($order->toUrl(), PHP_URL_QUERY), $query);
        self::assertSame($order->message(), $query['text']);
    }

    public function testEmptyOrderRejected(): void
    {
        $this->expectException(InvalidOrder::class);
        OrderLink::make()->to('9876543210')->toUrl();
    }

    public function testMissingPhoneRejected(): void
    {
        $this->expectException(InvalidOrder::class);
        OrderLink::make()->item('Tea', 1, 2000)->toUrl();
    }

    public function testInvalidItemQuantity(): void
    {
        $this->expectException(InvalidOrder::class);
        OrderItem::make('Tea', 0, 2000);
    }

    public function testEmptyItemName(): void
    {
        $this->expectException(InvalidOrder::class);
        OrderItem::make('  ', 1, 2000);
    }

    public function testNegativeItemPrice(): void
    {
        $this->expectException(InvalidOrder::class);
        OrderItem::make('Tea', 1, -100);
    }

    public function testFreeItemAllowed(): void
    {
        $order = OrderLink::make()->to('9876543210')->item('Free Papad', 1, 0);
        self::assertStringContainsString('₹0.00', $order->message());
    }

    public function testMessageTooLongGuard(): void
    {
        $order = OrderLink::make()->to('9876543210');
        for ($i = 1; $i <= 40; $i++) {
            $order->item("Very Long Item Name Number {$i} Special", 1, 10000);
        }
        $this->expectException(MessageTooLong::class);
        $order->toUrl();
    }

    public function testItemsRejectsNonOrderItem(): void
    {
        $this->expectException(InvalidOrder::class);
        OrderLink::make()->items(['Tea']); // @phpstan-ignore-line intentional
    }
}
