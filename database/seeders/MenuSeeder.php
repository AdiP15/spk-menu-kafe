<?php

namespace Database\Seeders;

use App\Models\Criterion;
use App\Models\Menu;
use App\Models\Score;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /** nama, kategori, [C1, C2, C3, C4, C5] */
    public const DATA = [
        ['Mocchachino', 'kopi', [190, 12000, 9000, 5, 8]],
        ['Cafe Latte', 'kopi', [260, 12000, 8000, 5, 7]],
        ['Americano', 'kopi', [250, 12000, 4000, 3, 5]],
        ['Cappuccino', 'kopi', [180, 13000, 8000, 6, 7]],
        ['Montblanc', 'kopi', [130, 15000, 11000, 7, 11]],
        ['Butterscotch', 'kopi', [280, 13000, 9000, 5, 9]],
        ['Kopi Pagi (Kopag)', 'kopi', [340, 8000, 5000, 3, 6]],
        ['V60', 'kopi', [110, 14000, 7000, 8, 5]],
        ['Vietnam Drip', 'kopi', [150, 10000, 5000, 7, 6]],
        ['Filter Arabica', 'kopi', [90, 13000, 8000, 9, 6]],
        ['Kopsu Banana', 'kopi', [200, 12000, 9000, 5, 10]],
        ['Mocktail Strawberry Punch', 'non-kopi', [120, 13000, 9000, 6, 12]],
        ['Red Velvet', 'non-kopi', [160, 12000, 9000, 5, 10]],
        ['Taro Latte', 'non-kopi', [150, 12000, 9000, 5, 11]],
        ['Mix Platter', 'makanan', [170, 14000, 13000, 12, 13]],
        ['Kentang Goreng', 'makanan', [300, 8000, 7000, 8, 15]],
        ['Kwetiau', 'makanan', [175, 10000, 11000, 13, 12]],
        ['Mie Goreng', 'makanan', [290, 9000, 8000, 10, 10]],
        ['Mie Jawa', 'makanan', [210, 10000, 10000, 14, 12]],
    ];

    public function run(): void
    {
        // Aman dijalankan berulang (tiap deploy): bila sudah ada menu, data tidak digandakan.
        if (Menu::exists()) {
            return;
        }

        $criteria = Criterion::orderBy('kode')->get();

        foreach (self::DATA as [$nama, $kategori, $nilai]) {
            $menu = Menu::create(compact('nama', 'kategori'));

            foreach ($criteria as $i => $criterion) {
                Score::create([
                    'menu_id' => $menu->id,
                    'criteria_id' => $criterion->id,
                    'nilai' => $nilai[$i],
                ]);
            }
        }
    }
}
