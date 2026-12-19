<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink;

use NoorInfotech\WhatsAppOrderLink\Exception\InvalidPhoneNumber;

/**
 * A WhatsApp-reachable phone number, normalised to the digits-only
 * international form wa.me expects (no "+", no spaces).
 *
 * India-first: Indian mobiles are accepted as "98765 43210",
 * "09876543210", "919876543210" or "+91 98765 43210" and normalised to
 * "919876543210". An explicit international number in +<country code>
 * form (e.g. "+1 415 555 0132") is also accepted as-is.
 *
 * This validates the *format only*. It cannot confirm the number is
 * registered on WhatsApp — only WhatsApp can do that, when the link
 * is opened.
 */
final class PhoneNumber
{
    private readonly string $digits;

    public function __construct(string $number)
    {
        $raw = trim($number);
        $hasPlus = str_contains($raw, '+');

        // Strip the separators people actually type.
        $digits = preg_replace('/[\s\-().]/', '', $raw) ?? '';
        if ($hasPlus) {
            $digits = ltrim($digits, '+');
        }

        if ($digits === '' || !ctype_digit($digits)) {
            throw new InvalidPhoneNumber("Invalid phone number: \"{$number}\".");
        }

        if ($hasPlus && !str_starts_with($digits, '91')) {
            // Explicit international number: E.164 allows 8-15 digits.
            if (strlen($digits) < 8 || strlen($digits) > 15) {
                throw new InvalidPhoneNumber("Invalid international phone number: \"{$number}\".");
            }
            $this->digits = $digits;
            return;
        }

        // Indian forms: 0XXXXXXXXXX, 91XXXXXXXXXX, +91XXXXXXXXXX, XXXXXXXXXX.
        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        } elseif (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }

        if (!preg_match('/^[6-9]\d{9}$/', $digits)) {
            throw new InvalidPhoneNumber(
                "Invalid Indian mobile number: \"{$number}\". Expected 10 digits starting with 6-9, "
                . 'optionally prefixed with +91, 91 or 0.'
            );
        }

        $this->digits = '91' . $digits;
    }

    public static function isValid(string $number): bool
    {
        try {
            new self($number);
            return true;
        } catch (InvalidPhoneNumber) {
            return false;
        }
    }

    /** Digits-only international form for wa.me, e.g. "919876543210". */
    public function digits(): string
    {
        return $this->digits;
    }

    /** Display form, e.g. "+91 98765 43210" for Indian numbers. */
    public function formatted(): string
    {
        if (str_starts_with($this->digits, '91') && strlen($this->digits) === 12) {
            $local = substr($this->digits, 2);
            return '+91 ' . substr($local, 0, 5) . ' ' . substr($local, 5);
        }
        return '+' . $this->digits;
    }

    public function __toString(): string
    {
        return $this->digits;
    }
}
