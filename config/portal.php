<?php

return [
    'company' => [
        'name' => 'PT Jaya Mukti Mandiri',
        'short_name' => 'JMM',
        'portal_name' => 'Portal Aplikasi JMM',
        'logo' => 'images/logo.png',
    ],

    'applications' => [
        [
            'code' => '01',
            'name' => 'Legalitas JMM',
            'url' => 'https://serverjayamuktimandiri.com/',
            'description' => 'Sistem informasi pengelolaan legalitas dan dokumen perizinan perusahaan.',
            'category' => 'Sistem Legalitas',
            'icon' => 'shield-check',
            'accent' => 'jmm',
            'host' => 'serverjayamuktimandiri.com',
            'image' => 'images/apps/company-profile.jpg',
        ],
        [
            'code' => '02',
            'name' => 'BBMTrack JMM',
            'url' => 'http://bbmtrackjmm.my.id/',
            'description' => 'Aplikasi pemantauan dan pengelolaan bahan bakar (BBM).',
            'category' => 'Sistem Operasional',
            'icon' => 'fuel',
            'accent' => 'amber',
            'host' => 'bbmtrackjmm.my.id',
            'image' => 'images/apps/bbmtrack.jpg',
        ],
        [
            'code' => '03',
            'name' => 'Armada JMM',
            'url' => 'https://armada.serverjayamuktimandiri.com/',
            'description' => 'Aplikasi pengelolaan armada dan kendaraan operasional.',
            'category' => 'Manajemen Armada',
            'icon' => 'truck',
            'accent' => 'emerald',
            'host' => 'armada.serverjayamuktimandiri.com',
            'image' => 'images/apps/armada.jpg',
        ],
        [
            'code' => '04',
            'name' => 'JMM Disposisi',
            'url' => 'http://jmmdisposisi.my.id/',
            'description' => 'Aplikasi pengelolaan surat menyurat dan disposisi digital.',
            'category' => 'Sistem Administrasi',
            'icon' => 'file-check',
            'accent' => 'sky',
            'host' => 'jmmdisposisi.my.id',
            'image' => 'images/apps/disposisi.jpg',
        ],
    ],
];
