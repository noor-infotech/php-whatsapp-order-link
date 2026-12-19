<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink;

use NoorInfotech\WhatsAppOrderLink\Exception\InvalidOrder;

/**
 * Rupee amounts as integer paise — never floats, so totals in the
 * order message always add up exactly.
 */
final class Money
{
    private function __construct(private readonly int $paise)
    {
    }

    public static function paise(int $paise): self
    {
        if ($paise < 0) {
            throw new InvalidOrder('Amount cannot be negative.');
        }
        return new self($paise);
    }

    /** Exact decimal string, e.g. "499.50". Rejects floats-as-strings junk. */
    public static function rupees(string $amount): self
    {
        $amount = trim($amount);
        if (!preg_match('/^\d+(\.\d{1,2})?$/', $amount)) {
            throw new InvalidOrder("Invalid amount: \"{$amount}\". Expected something like \"499.50\".");
        }
        [$rupees, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        return new self((int) $rupees * 100 + (int) str_pad($fraction, 2, '0'));
    }

    public function paiseValue(): int
    {
        return $this->paise;
    }

    public function times(int $quantity): self
    {
        return new self($this->paise * $quantity);
    }

    public function plus(self $other): self
    {
        return new self($this->paise + $other->paise);
    }

    /** "₹1,25,000.00" — Indian digit grouping, exactly two decimals. */
    public function format(): string
    {
        $rupees = intdiv($this->paise, 100);
        $fraction = $this->paise % 100;

        $digits = (string) $rupees;
        if (strlen($digits) > 3) {
            $last3 = substr($digits, -3);
            $rest = substr($digits, 0, -3);
            $parts = [];
            while (strlen($rest) > 2) {
                array_unshift($parts, substr($rest, -2));
                $rest = substr($rest, 0, -2);
            }
            array_unshift($parts, $rest);
            $digits = implode(',', $parts) . ',' . $last3;
        }

        return '₹' . $digits . '.' . str_pad((string) $fraction, 2, '0', STR_PAD_LEFT);
    }

    public function __toString(): string
    {
        return $this->format();
    }
}
