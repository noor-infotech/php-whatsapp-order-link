# php-whatsapp-order-link

Build **WhatsApp order links** (`wa.me`) in plain PHP — Indian mobile
normalisation, cart-to-message formatting, paise-exact totals, correct
encoding, zero dependencies, no framework required.

By [Noor Infotech & Software Solutions](https://noorinfotech.co.in),
Malegaon, India. Pairs naturally with
[php-upi-payload](https://github.com/noor-infotech/php-upi-payload):
take the order on WhatsApp, collect payment via UPI.

## Install

```bash
composer require noor-infotech/php-whatsapp-order-link
```

Requires PHP 8.2+.

## 30-second example

```php
use NoorInfotech\WhatsAppOrderLink\OrderLink;

$url = OrderLink::make()
    ->to('98765 43210')                 // the café's WhatsApp number
    ->businessName('Example Cafe')
    ->item('Masala Dosa', 2, 12000)     // price in paise: ₹120.00
    ->item('Filter Coffee', 1, 6000, 'less sugar')
    ->table('7')
    ->customerName('Ayesha Khan')
    ->toUrl();
```

The customer taps the link and WhatsApp opens with this message prefilled:

```text
Hello Example Cafe, I would like to order:

1. Masala Dosa x2 — ₹240.00
2. Filter Coffee x1 — ₹60.00 (less sugar)

Subtotal: ₹300.00
*Total: ₹300.00*

Name: Ayesha Khan
Table: 7
```

They review it and tap Send themselves — nothing is sent automatically.

## More examples

Shop order with delivery charge and address (prices as exact decimal
strings via `Money::rupees()`):

```php
use NoorInfotech\WhatsAppOrderLink\Money;
use NoorInfotech\WhatsAppOrderLink\OrderItem;
use NoorInfotech\WhatsAppOrderLink\OrderLink;

$order = OrderLink::make()
    ->to('+91 98765 43210')
    ->businessName('Example Kirana Store')
    ->items([
        new OrderItem('Atta 10kg', 1, Money::rupees('425.00')),
        new OrderItem('Toor Dal 1kg', 2, Money::rupees('160.50')),
    ])
    ->deliveryChargePaise(4000)         // ₹40.00
    ->customerName('Ramesh Patil')
    ->customerAddress('12, MG Road, Malegaon')
    ->note('Please call before delivery');

echo $order->message();   // formatted order text
echo $order->toUrl();     // https://wa.me/919876543210?text=...
```

Plain chat link, e.g. an admission enquiry button on a school website:

```php
use NoorInfotech\WhatsAppOrderLink\ChatLink;

$url = ChatLink::url(
    '098765 43210',
    'Hello Example Public School, I want admission enquiry for Class 8. Please share fees and documents required.'
);
// https://wa.me/919876543210?text=Hello%20Example%20Public%20School%2C%20...
```

Runnable versions are in [`examples/`](examples/).

## Phone numbers

India-first normalisation — all of these become `919876543210`, the
digits-only form wa.me expects:

| Input | Normalised |
|---|---|
| `9876543210` | `919876543210` |
| `98765 43210` | `919876543210` |
| `09876543210` | `919876543210` |
| `+91 98765 43210` | `919876543210` |
| `+91-98765-43210` | `919876543210` |

Indian mobiles must be 10 digits starting with 6–9. An explicit
international number (`+1 415 555 0132`) is accepted as-is. Anything
else throws `InvalidPhoneNumber`. Validation is format-only — it
cannot confirm a number is registered on WhatsApp.

## Validation rules

- Item quantity 1–999; unit price integer paise, zero allowed (free
  items), negative rejected. No float money anywhere.
- Amounts format with Indian digit grouping: `₹1,25,000.00`.
- Encoding is RFC 3986 (`rawurlencode`): spaces `%20`, newlines
  `%0A`, Hindi/Urdu/emoji preserved — not `urlencode`, whose `+`
  shows up literally in some clients.
- Messages are capped at 1000 characters (`MessageTooLong`) so a huge
  cart fails loudly in your code instead of being silently truncated
  by WhatsApp.
- Typed exceptions: `InvalidPhoneNumber`, `InvalidOrder`,
  `MessageTooLong`.

## What this does not do

- **Not affiliated with WhatsApp or Meta.** "WhatsApp" is a trademark
  of Meta Platforms, Inc. This is an independent link builder.
- No WhatsApp Business API, no message sending, no automation, no
  bulk messaging. It only builds a `wa.me` link a customer chooses
  to open. Do not use it for spam or unsolicited marketing — that
  violates WhatsApp's terms and can get the number banned.
- No order management, payment confirmation, or delivery tracking.
  The message is whatever the customer sends; verify orders and
  payments through your own process.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Tests: `composer test`
(60 PHPUnit tests).

## Licence

MIT — see [LICENSE](LICENSE).

Built by [Noor Infotech](https://noorinfotech.co.in), Malegaon — we build
school ERP, custom software and web platforms for businesses across
India. DM us for a free consultation.
