<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use NoorInfotech\WhatsAppOrderLink\ChatLink;

// Plain chat link — e.g. an admission enquiry button on a school website.
$url = ChatLink::url(
    '098765 43210',
    'Hello Example Public School, I want admission enquiry for Class 8. Please share fees and documents required.'
);

echo $url, PHP_EOL;
