<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink\Tests;

use NoorInfotech\WhatsAppOrderLink\Exception\InvalidOrder;
use NoorInfotech\WhatsAppOrderLink\Money;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    #[DataProvider('formats')]
    public function testFormatIndianGrouping(int $paise, string $expected): void
    {
        self::assertSame($expected, Money::paise($paise)->format());
    }

    public static function formats(): array
    {
        return [
            [0, '₹0.00'],
            [1, '₹0.01'],
            [6000, '₹60.00'],
            [49950, '₹499.50'],
            [125000, '₹1,250.00'],
            [12500000, '₹1,25,000.00'],
            [100000000, '₹10,00,000.00'],
        ];
    }

    public function testRupeesStringParsing(): void
    {
        self::assertSame(49950, Money::rupees('499.50')->paiseValue());
        self::assertSame(49900, Money::rupees('499')->paiseValue());
        self::assertSame(49950, Money::rupees('499.5')->paiseValue());
    }

    #[DataProvider('invalidAmounts')]
    public function testInvalidRupeesRejected(string $amount): void
    {
        $this->expectException(InvalidOrder::class);
        Money::rupees($amount);
    }

    public static function invalidAmounts(): array
    {
        return [[''], ['-10'], ['10.999'], ['1,000.00'], ['abc'], ['10.']];
    }

    public function testNegativePaiseRejected(): void
    {
        $this->expectException(InvalidOrder::class);
        Money::paise(-1);
    }

    public function testArithmetic(): void
    {
        self::assertSame(24000, Money::paise(12000)->times(2)->paiseValue());
        self::assertSame(34000, Money::paise(30000)->plus(Money::paise(4000))->paiseValue());
    }
}
