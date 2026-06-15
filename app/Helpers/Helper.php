<?php

namespace App\Helpers;

class Helper
{
    // Tidak digunakan, tapi biarkan
    public static function updatePageConfig($configs = [])
    {
        return '';
    }

    // Setting layout
    public static function appClasses()
    {
        return [
            'menuAttributes' => [
                'data-scroll' => 'true',
                'data-active' => 'menu',
            ],
        ];
    }

    // ======= FUNGSI YANG KURANG — WAJIB ADA =======
    public static function menu()
    {
        // Contoh struktur minimal agar verticalMenu tidak error
        return json_decode(json_encode([
            (object)[
                'menu' => [

                    // Menu Dashboard
                    (object)[
                        'name' => 'Dashboard',
                        'icon' => 'menu-icon tf-icons bx bx-home-circle',
                        'url' => '/',
                    ],

                    // Header
                    (object)[
                        'menuHeader' => 'Management',
                    ],

                    // Menu User Management
                    (object)[
                        'name' => 'User Management',
                        'icon' => 'menu-icon tf-icons bx bx-user',
                        'url' => '/users',
                    ],

                    // Menu Barang
                    (object)[
                        'name' => 'Barang',
                        'icon' => 'menu-icon tf-icons bx bx-package',
                        'url' => '/barang',
                    ],

                ]
            ]
        ]));
    }
}
