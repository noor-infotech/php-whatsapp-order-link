<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use NoorInfotech\WhatsAppOrderLink\OrderLink;

// Café table order — prices in paise (₹120.00 = 12000).
$url = OrderLink::make()
    ->to('98765 43210')                 // the café's WhatsApp number
    ->businessName('Example Cafe')
    ->item('Masala Dosa', 2, 12000)
    ->item('Filter Coffee', 1, 6000, 'less sugar')
    ->table('7')
    ->customerName('Ayesha Khan')
    ->toUrl();

echo $url, PHP_EOL;
