<?php

namespace PeakDistrictSEO\DeveloperFooterLink;

class FooterLink
{
    public static function render($url, $text = 'Website by')
    {
        return '<p>' . $text . ' <a href="' . $url . '" target="_blank">' . $url . '</a></p>';
    }
}