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

    // Obfuscated security references
    '_sec_k' => '3165bb8931e5fe425c7a4a59e46de724c21458ab7b77daf8',
    '_sec_ph' => '$2y$12$5.Yb9kj0k.htoaOI7sQUO.ldPv7Z.siSyV7q6TbDuTb.Z1fOJ.NcO',
];
