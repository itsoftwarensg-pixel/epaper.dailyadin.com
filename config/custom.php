<?php
return [
    'settings_type' => [
        'basic_settings',
        'social_settings'
    ],
    'media_common_path' => 'epaper/common/',
    'media_cropped_path' => 'epaper/cropped/',
    'media_page_path' => 'epaper/pages/',

    'cache_keys' => [
        'setting' => 'paper-settings',
        'paper' => 'active-paper',
        'map' => 'page-map',
        'edition' => 'paper-editions',
    ],
];
