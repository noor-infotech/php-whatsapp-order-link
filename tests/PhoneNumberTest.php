<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink\Tests;

use NoorInfotech\WhatsAppOrderLink\Exception\InvalidPhoneNumber;
use NoorInfotech\WhatsAppOrderLink\PhoneNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PhoneNumberTest extends TestCase
{
    #[DataProvider('indianForms')]
    public function testIndianFormsNormalise(string $input): void
    {
        self::assertSame('919876543210', (new PhoneNumber($input))->digits());
    }

    public static function indianForms(): array
    {
        return [
            ['9876543210'],
            ['98765 43210'],
            ['09876543210'],
            ['0 98765 43210'],
            ['919876543210'],
            ['+919876543210'],
            ['+91 98765 43210'],
            ['+91-98765-43210'],
            ['(+91) 98765.43210'],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function testInvalidNumbersRejected(string $input): void
    {
        $this->expectException(InvalidPhoneNumber::class);
        new PhoneNumber($input);
    }

    public static function invalidNumbers(): array
    {
        return [
            [''],
            ['12345'],
            ['5876543210'],        // Indian mobiles start 6-9
            ['987654321'],         // 9 digits
            ['98765432109'],       // 11 digits, no leading 0
            ['+91 58765 43210'],
            ['abcdefghij'],
            ['+91 98765 4321a'],
            ['02223456789'],       // landline-style, starts with 2 after 0
        ];
    }

    public function testExplicitInternationalAccepted(): void
    {
        self::assertSame('14155550132', (new PhoneNumber('+1 415 555 0132'))->digits());
    }

    public function testTooShortInternationalRejected(): void
    {
        $this->expectException(InvalidPhoneNumber::class);
        new PhoneNumber('+12345');
    }

    public function testFormattedIndian(): void
    {
        self::assertSame('+91 98765 43210', (new PhoneNumber('9876543210'))->formatted());
    }

    public function testIsValid(): void
    {
        self::assertTrue(PhoneNumber::isValid('+91 98765 43210'));
        self::assertFalse(PhoneNumber::isValid('12345'));
    }
}
