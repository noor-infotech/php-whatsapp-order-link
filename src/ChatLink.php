<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink;

use NoorInfotech\WhatsAppOrderLink\Exception\InvalidOrder;
use NoorInfotech\WhatsAppOrderLink\Exception\MessageTooLong;

/**
 * A plain wa.me chat link, optionally with a prefilled message.
 *
 * Encoding uses rawurlencode (RFC 3986): spaces become %20 and
 * newlines %0A, which WhatsApp renders correctly — unlike urlencode,
 * whose "+" for spaces shows up literally in some clients.
 */
final class ChatLink
{
    /** Practical guard: very long prefilled messages get truncated by clients. */
    public const MAX_MESSAGE_LENGTH = 1000;

    private ?PhoneNumber $phone = null;
    private ?string $message = null;

    private function __construct()
    {
    }

    public static function make(): self
    {
        return new self();
    }

    /** One-shot: ChatLink::url('98765 43210', 'Hello!') */
    public static function url(string|PhoneNumber $phone, ?string $message = null): string
    {
        $link = self::make()->to($phone);
        if ($message !== null) {
            $link->message($message);
        }
        return $link->toUrl();
    }

    public function to(string|PhoneNumber $phone): self
    {
        $this->phone = $phone instanceof PhoneNumber ? $phone : new PhoneNumber($phone);
        return $this;
    }

    public function message(string $message): self
    {
        $message = trim($message);
        if (mb_strlen($message) > self::MAX_MESSAGE_LENGTH) {
            throw new MessageTooLong(
                'Message is ' . mb_strlen($message) . ' characters; the limit is '
                . self::MAX_MESSAGE_LENGTH . '. Shorten it so WhatsApp does not truncate it.'
            );
        }
        $this->message = $message === '' ? null : $message;
        return $this;
    }

    public function toUrl(): string
    {
        if ($this->phone === null) {
            throw new InvalidOrder('No phone number set. Call ->to() first.');
        }
        $url = 'https://wa.me/' . $this->phone->digits();
        if ($this->message !== null) {
            $url .= '?text=' . rawurlencode($this->message);
        }
        return $url;
    }

    public function __toString(): string
    {
        return $this->toUrl();
    }
}
