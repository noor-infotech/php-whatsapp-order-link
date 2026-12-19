<?php

declare(strict_types=1);

namespace NoorInfotech\WhatsAppOrderLink;

use NoorInfotech\WhatsAppOrderLink\Exception\InvalidOrder;
use NoorInfotech\WhatsAppOrderLink\Exception\MessageTooLong;

/**
 * Builds a wa.me link whose prefilled message is a formatted order:
 * item lines with quantities and line totals, subtotal, optional
 * delivery charge, grand total, and optional customer/table details.
 *
 * Prices are integer paise throughout, so the total the customer sees
 * is exact. This only builds a link — it does not send anything, and
 * the customer still reviews and taps Send in WhatsApp themselves.
 */
final class OrderLink
{
    private ?PhoneNumber $phone = null;
    private ?string $businessName = null;
    /** @var list<OrderItem> */
    private array $items = [];
    private ?Money $deliveryCharge = null;
    private ?string $customerName = null;
    private ?string $customerAddress = null;
    private ?string $table = null;
    private ?string $note = null;

    private function __construct()
    {
    }

    public static function make(): self
    {
        return new self();
    }

    /** The business number that receives the order. */
    public function to(string|PhoneNumber $phone): self
    {
        $this->phone = $phone instanceof PhoneNumber ? $phone : new PhoneNumber($phone);
        return $this;
    }

    public function businessName(string $name): self
    {
        $this->businessName = self::clean($name, 'Business name', 80);
        return $this;
    }

    public function addItem(OrderItem $item): self
    {
        $this->items[] = $item;
        return $this;
    }

    /** Convenience: ->item('Masala Dosa', 2, 12000) — price in paise. */
    public function item(string $name, int $quantity, int $unitPricePaise, ?string $note = null): self
    {
        return $this->addItem(OrderItem::make($name, $quantity, $unitPricePaise, $note));
    }

    /** @param list<OrderItem> $items */
    public function items(array $items): self
    {
        foreach ($items as $item) {
            if (!$item instanceof OrderItem) {
                throw new InvalidOrder('items() expects a list of OrderItem objects.');
            }
            $this->addItem($item);
        }
        return $this;
    }

    public function deliveryChargePaise(int $paise): self
    {
        $this->deliveryCharge = Money::paise($paise);
        return $this;
    }

    public function customerName(string $name): self
    {
        $this->customerName = self::clean($name, 'Customer name', 80);
        return $this;
    }

    public function customerAddress(string $address): self
    {
        $this->customerAddress = self::clean($address, 'Customer address', 250);
        return $this;
    }

    /** For café/restaurant table orders, e.g. ->table('7'). */
    public function table(string $table): self
    {
        $this->table = self::clean($table, 'Table', 30);
        return $this;
    }

    public function note(string $note): self
    {
        $this->note = self::clean($note, 'Note', 250);
        return $this;
    }

    public function subtotal(): Money
    {
        $total = Money::paise(0);
        foreach ($this->items as $item) {
            $total = $total->plus($item->lineTotal());
        }
        return $total;
    }

    public function total(): Money
    {
        $total = $this->subtotal();
        if ($this->deliveryCharge !== null) {
            $total = $total->plus($this->deliveryCharge);
        }
        return $total;
    }

    /** The formatted order message, before URL encoding. */
    public function message(): string
    {
        if ($this->items === []) {
            throw new InvalidOrder('Cannot build an order link with no items.');
        }

        $lines = [];
        $lines[] = $this->businessName !== null
            ? "Hello {$this->businessName}, I would like to order:"
            : 'Hello, I would like to order:';
        $lines[] = '';

        foreach ($this->items as $i => $item) {
            $line = ($i + 1) . ". {$item->name} x{$item->quantity} — {$item->lineTotal()->format()}";
            if ($item->note !== null) {
                $line .= " ({$item->note})";
            }
            $lines[] = $line;
        }

        $lines[] = '';
        $lines[] = 'Subtotal: ' . $this->subtotal()->format();
        if ($this->deliveryCharge !== null) {
            $lines[] = 'Delivery: ' . $this->deliveryCharge->format();
        }
        $lines[] = '*Total: ' . $this->total()->format() . '*';

        $details = [];
        if ($this->customerName !== null) {
            $details[] = 'Name: ' . $this->customerName;
        }
        if ($this->table !== null) {
            $details[] = 'Table: ' . $this->table;
        }
        if ($this->customerAddress !== null) {
            $details[] = 'Address: ' . $this->customerAddress;
        }
        if ($this->note !== null) {
            $details[] = 'Note: ' . $this->note;
        }
        if ($details !== []) {
            $lines[] = '';
            array_push($lines, ...$details);
        }

        $message = implode("\n", $lines);
        if (mb_strlen($message) > ChatLink::MAX_MESSAGE_LENGTH) {
            throw new MessageTooLong(
                'Order message is ' . mb_strlen($message) . ' characters; the limit is '
                . ChatLink::MAX_MESSAGE_LENGTH . '. Reduce items or shorten names/notes '
                . 'so WhatsApp does not truncate the order.'
            );
        }
        return $message;
    }

    public function toUrl(): string
    {
        if ($this->phone === null) {
            throw new InvalidOrder('No phone number set. Call ->to() first.');
        }
        return 'https://wa.me/' . $this->phone->digits() . '?text=' . rawurlencode($this->message());
    }

    public function __toString(): string
    {
        return $this->toUrl();
    }

    private static function clean(string $value, string $label, int $max): string
    {
        $value = trim($value);
        if ($value === '' || mb_strlen($value) > $max) {
            throw new InvalidOrder("{$label} must be 1-{$max} characters.");
        }
        return $value;
    }
}
