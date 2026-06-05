# Developer Footer Link

A simple PHP package for adding a developer credit link to a website footer.

## Installation

composer require peakdistrictseo/developer-footer-link

## Usage

```php
require_once __DIR__ . '/vendor/autoload.php';

use PeakDistrictSEO\DeveloperFooterLink\FooterLink;

echo FooterLink::render('https://peakdistrictseo.co.uk', 'Website by');

## Licence

MIT