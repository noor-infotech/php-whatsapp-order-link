<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use NoorInfotech\WhatsAppOrderLink\Money;
use NoorInfotech\WhatsAppOrderLink\OrderItem;
use NoorInfotech\WhatsAppOrderLink\OrderLink;

// Grocery shop order with delivery charge and address.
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

echo $order->message(), PHP_EOL, PHP_EOL;
echo $order->toUrl(), PHP_EOL;
