<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink;

use NoorInfotech\WhatsAppOrderLink\Exception\InvalidOrder;

/** One cart line: name, quantity, unit price (paise), optional variant note. */
final class OrderItem
{
    public readonly string $name;
    public readonly ?string $note;

    public function __construct(
        string $name,
        public readonly int $quantity,
        public readonly Money $unitPrice,
        ?string $note = null,
    ) {
        $name = trim($name);
        if ($name === '' || mb_strlen($name) > 120) {
            throw new InvalidOrder('Item name must be 1-120 characters.');
        }
        if ($quantity < 1 || $quantity > 999) {
            throw new InvalidOrder('Item quantity must be between 1 and 999.');
        }
        $note = $note !== null ? trim($note) : null;
        if ($note !== null && mb_strlen($note) > 120) {
            throw new InvalidOrder('Item note must be at most 120 characters.');
        }
        $this->name = $name;
        $this->note = $note === '' ? null : $note;
    }

    public static function make(string $name, int $quantity, int $unitPricePaise, ?string $note = null): self
    {
        return new self($name, $quantity, Money::paise($unitPricePaise), $note);
    }

    public function lineTotal(): Money
    {
        return $this->unitPrice->times($this->quantity);
    }
}
