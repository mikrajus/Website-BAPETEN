<?php

namespace Database\Seeders;

use App\Models\MainMenu;
use App\Models\Menu;
use App\Services\Portal\HeaderNavigationService;
use Illuminate\Database\Seeder;

class PortalMenuSeeder extends Seeder
{
    /**
     * Seeder untuk memastikan sub-menu Ruang Lingkup (parent = 55)
     * dan sinkronisasi induk Menu Utama tersedia di database saat deploy ke production.
     */
    public function run(): void
    {
        app(HeaderNavigationService::class)->syncMainMenusToMenuParents();

        // Pastikan Lingkup Kegiatan / Ruang Lingkup (id: 55) memiliki 3 sub-menu kedeputian di DB
        $ruangLingkupParent = Menu::find(55);
        if ($ruangLingkupParent) {
            $subItems = [
                [
                    'name' => 'Sekretariat Utama',
                    'english_name' => 'Main Secretariat',
                    'route' => '/profil?tab=ruang-lingkup',
                    'order' => 1,
                ],
                [
                    'name' => 'Kedeputian Perizinan dan Inspeksi',
                    'english_name' => 'Deputy for Licensing and Inspection',
                    'route' => '/profil?tab=ruang-lingkup',
                    'order' => 2,
                ],
                [
                    'name' => 'Kedeputian Pengkajian Keselamatan Nuklir',
                    'english_name' => 'Deputy for Nuclear Safety Assessment',
                    'route' => '/profil?tab=ruang-lingkup',
                    'order' => 3,
                ],
            ];

            foreach ($subItems as $item) {
                Menu::firstOrCreate(
                    [
                        'parent' => 55,
                        'name' => $item['name'],
                        'type' => '2',
                    ],
                    [
                        'english_name' => $item['english_name'],
                        'content' => '',
                        'route' => $item['route'],
                        'order' => $item['order'],
                        'data' => null,
                        'position' => 2,
                        'is_active' => 1,
                        'is_header' => 0,
                        'kolom' => null,
                    ]
                );
            }
        }
    }
}
