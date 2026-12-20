<?php

// SEO defaults. Page-level texts can be changed from the admin
// (Settings table) with keys like: seo.home.title / seo.home.description.
return [
    'og_image' => 'images/og-cover.png',
    'og_image_width' => 1200,
    'og_image_height' => 630,
    'og_image_alt' => 'CODIB — Digital Technology & AI',
    'twitter_card' => 'summary_large_image',
    'twitter_site' => null,

    'organization' => [
        'name' => 'CODIB',
        'legal_name' => 'CODIB',
        'email' => 'info@codib.ir',
        'description_key' => 'brand.tagline',
        'same_as' => [],
    ],
];
