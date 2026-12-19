<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink\Tests;

use NoorInfotech\WhatsAppOrderLink\ChatLink;
use NoorInfotech\WhatsAppOrderLink\Exception\InvalidOrder;
use NoorInfotech\WhatsAppOrderLink\Exception\MessageTooLong;
use PHPUnit\Framework\TestCase;

final class ChatLinkTest extends TestCase
{
    public function testPlainLinkWithoutMessage(): void
    {
        self::assertSame('https://wa.me/919876543210', ChatLink::url('98765 43210'));
    }

    public function testLinkWithMessage(): void
    {
        self::assertSame(
            'https://wa.me/919876543210?text=Hello%20there%21',
            ChatLink::url('+91 98765 43210', 'Hello there!')
        );
    }

    public function testAmpersandAndPlusEncoded(): void
    {
        $url = ChatLink::url('9876543210', 'Fees & charges + GST?');
        self::assertStringContainsString('Fees%20%26%20charges%20%2B%20GST%3F', $url);
    }

    public function testNewlineEncoded(): void
    {
        self::assertStringContainsString('Line1%0ALine2', ChatLink::url('9876543210', "Line1\nLine2"));
    }

    public function testBuilderForm(): void
    {
        $url = ChatLink::make()->to('09876543210')->message('Admission enquiry')->toUrl();
        self::assertSame('https://wa.me/919876543210?text=Admission%20enquiry', $url);
    }

    public function testEmptyMessageOmitsText(): void
    {
        self::assertSame('https://wa.me/919876543210', ChatLink::url('9876543210', '   '));
    }

    public function testMessageTooLong(): void
    {
        $this->expectException(MessageTooLong::class);
        ChatLink::url('9876543210', str_repeat('a', ChatLink::MAX_MESSAGE_LENGTH + 1));
    }

    public function testMissingPhone(): void
    {
        $this->expectException(InvalidOrder::class);
        ChatLink::make()->message('Hi')->toUrl();
    }
}
