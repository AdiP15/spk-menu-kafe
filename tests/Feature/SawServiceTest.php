<?php

namespace Tests\Feature;

use App\Models\Criterion;
use App\Models\Menu;
use App\Models\Score;
use App\Services\SawService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SawServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_pengujian_adalah_sqlite_in_memory(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
    }

    public function test_peringkat_semua_kategori_sesuai_hasil_validasi(): void
    {
        $this->seed();

        $hasil = app(SawService::class)->hitung();
        $ranking = $hasil['ranking'];

        $this->assertTrue($hasil['bobotValid']);
        $this->assertCount(19, $ranking);

        $diharapkan = [
            1 => ['Americano', 0.861],
            2 => ['Kopi Pagi (Kopag)', 0.805],
            3 => ['Butterscotch', 0.717],
            4 => ['Cafe Latte', 0.712],
            5 => ['Cappuccino', 0.651],
        ];

        foreach ($diharapkan as $urutan => [$nama, $skor]) {
            $baris = $ranking[$urutan - 1];
            $this->assertSame($nama, $baris['menu']->nama);
            $this->assertEqualsWithDelta($skor, $baris['skor'], 0.0005);
        }

        $terakhir = $ranking->last();
        $this->assertSame('Kwetiau', $terakhir['menu']->nama);
        $this->assertEqualsWithDelta(0.495, $terakhir['skor'], 0.0005);
    }

    public function test_filter_kategori_menghitung_ulang_normalisasi(): void
    {
        $this->seed();

        $hasil = app(SawService::class)->hitung('makanan');

        $this->assertCount(5, $hasil['ranking']);
        // Di dalam kategori, menu terbaik pada tiap kriteria mendapat r = 1.
        $c1 = Criterion::where('kode', 'C1')->first()->id;
        $this->assertEqualsWithDelta(1.0, $hasil['normalized']->max(fn ($r) => $r['r'][$c1]), 1e-9);
        $this->assertSame('Mie Goreng', $hasil['ranking'][0]['menu']->nama);
        $this->assertEqualsWithDelta(0.844, $hasil['ranking'][0]['skor'], 0.0005);
    }

    public function test_menu_dengan_nilai_belum_lengkap_tidak_ikut_dihitung(): void
    {
        $this->seed();
        $menu = Menu::create(['nama' => 'Menu Baru', 'kategori' => 'kopi']);
        Score::create([
            'menu_id' => $menu->id,
            'criteria_id' => Criterion::where('kode', 'C1')->first()->id,
            'nilai' => 100,
        ]);

        $hasil = app(SawService::class)->hitung();

        $this->assertCount(19, $hasil['ranking']);
        $this->assertSame(['Menu Baru'], $hasil['incomplete']->pluck('nama')->all());
    }

    public function test_peringkat_tidak_dihitung_jika_total_bobot_bukan_100(): void
    {
        $this->seed();
        Criterion::where('kode', 'C1')->update(['bobot' => 25]);

        $hasil = app(SawService::class)->hitung();

        $this->assertFalse($hasil['bobotValid']);
        $this->assertEquals(95, $hasil['totalBobot']);
        $this->assertTrue($hasil['ranking']->isEmpty());
    }

    public function test_matriks_terbobot_dijumlah_menjadi_skor(): void
    {
        $this->seed();

        $hasil = app(SawService::class)->hitung();
        $bobot = $hasil['criteria']->pluck('bobot', 'id');

        $this->assertCount(19, $hasil['weighted']);
        foreach ($hasil['weighted'] as $i => $row) {
            $this->assertEqualsWithDelta(array_sum($row['y']), $row['skor'], 1e-12);
            foreach ($row['y'] as $id => $y) {
                $this->assertEqualsWithDelta($bobot[$id] / 100 * $hasil['normalized'][$i]['r'][$id], $y, 1e-12);
            }
        }
    }
}
