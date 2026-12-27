<?php

namespace Tests\Feature;

use App\Models\Criterion;
use App\Models\Menu;
use App\Models\Score;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AplikasiTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_halaman_wajib_login(): void
    {
        foreach (['/ringkasan', '/menu', '/kriteria', '/nilai', '/perhitungan', '/laporan'] as $url) {
            $this->get($url)->assertRedirect('/masuk');
        }
    }

    public function test_login_dan_logout_akun_seeder(): void
    {
        $this->seed();

        $this->post('/masuk', ['email' => 'admin@kafesenja.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->post('/masuk', ['email' => 'admin@kafesenja.test', 'password' => 'password'])
            ->assertRedirect('/ringkasan');
        $this->assertAuthenticated();

        $this->post('/keluar')->assertRedirect('/masuk');
        $this->assertGuest();
    }

    public function test_dashboard_menampilkan_jumlah_dan_lima_teratas(): void
    {
        $this->seed();

        $this->actingAs($this->admin())->get('/ringkasan')
            ->assertOk()
            ->assertSeeInOrder(['Americano', 'Kopi Pagi (Kopag)', 'Butterscotch', 'Cafe Latte', 'Cappuccino'])
            ->assertDontSee('Kwetiau');
    }

    public function test_crud_menu(): void
    {
        $this->actingAs($this->admin());

        $this->post('/menu', ['nama' => 'Espresso', 'kategori' => 'kopi'])->assertRedirect();
        $menu = Menu::where('nama', 'Espresso')->firstOrFail();

        $this->post('/menu', ['nama' => 'X', 'kategori' => 'minuman'])->assertSessionHasErrors('kategori');

        $this->put("/menu/{$menu->id}", ['nama' => 'Espresso Double', 'kategori' => 'kopi']);
        $this->assertDatabaseHas('menus', ['nama' => 'Espresso Double']);

        $this->delete("/menu/{$menu->id}");
        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
    }

    public function test_crud_kriteria_dan_kode_unik(): void
    {
        $this->actingAs($this->admin());

        $this->post('/kriteria', ['kode' => 'C1', 'nama' => 'A', 'jenis' => 'benefit', 'bobot' => 50])->assertRedirect();
        $this->post('/kriteria', ['kode' => 'C1', 'nama' => 'B', 'jenis' => 'cost', 'bobot' => 50])
            ->assertSessionHasErrors('kode');
        $this->post('/kriteria', ['kode' => 'C2', 'nama' => 'B', 'jenis' => 'tengah', 'bobot' => 50])
            ->assertSessionHasErrors('jenis');
    }

    public function test_nilai_harus_lebih_dari_nol_dan_kosong_berarti_belum_lengkap(): void
    {
        $this->seed();
        $this->actingAs($this->admin());
        $menu = Menu::where('nama', 'Americano')->first();
        $c = Criterion::orderBy('kode')->get();

        $this->put("/nilai/{$menu->id}", ['nilai' => [$c[0]->id => 0]])->assertSessionHasErrors("nilai.{$c[0]->id}");
        $this->put("/nilai/{$menu->id}", ['nilai' => [$c[0]->id => -5]])->assertSessionHasErrors("nilai.{$c[0]->id}");

        $this->put("/nilai/{$menu->id}", ['nilai' => [$c[0]->id => 250, $c[1]->id => '']])->assertRedirect('/nilai');
        $this->assertSame(1, $menu->scores()->count());
        $this->assertDatabaseMissing('scores', ['menu_id' => $menu->id, 'criteria_id' => $c[1]->id]);

        $this->get('/perhitungan')->assertOk()->assertSee('1 menu belum lengkap');
    }

    public function test_hapus_menu_menghapus_nilainya(): void
    {
        $this->seed();
        $menu = Menu::first();
        $this->assertGreaterThan(0, Score::where('menu_id', $menu->id)->count());

        $menu->delete();

        $this->assertSame(0, Score::where('menu_id', $menu->id)->count());
    }

    public function test_bobot_tidak_100_menampilkan_peringatan_tanpa_peringkat(): void
    {
        $this->seed();
        Criterion::where('kode', 'C1')->update(['bobot' => 20]);

        $this->actingAs($this->admin())->get('/perhitungan')
            ->assertOk()
            ->assertSee('bukan 100%', false)
            ->assertDontSee('Skor dan peringkat');
    }

    public function test_filter_kategori_dan_laporan_cetak(): void
    {
        $this->seed();
        $this->actingAs($this->admin());

        $this->get('/perhitungan?kategori=makanan')->assertOk()->assertSee('<math display="block"', false)->assertSee('Bobot saat ini')->assertDontSee('Rumus yang dipakai')
            ->assertSeeInOrder(['1. Matriks keputusan', '2. Matriks normalisasi', '3. Matriks terbobot', '4. Skor akhir dan peringkat'])->assertSee('Mie Goreng')->assertDontSee('Americano');
        $this->get('/laporan?kategori=non-kopi')->assertOk()->assertSee('Red Velvet')->assertDontSee('Kwetiau')
            ->assertSeeInOrder(['1. Matriks keputusan', '2. Matriks normalisasi', '3. Matriks terbobot', '4. Skor akhir dan peringkat']);
    }

    public function test_landing_page_publik_menampilkan_hasil_nyata(): void
    {
        $this->seed();

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['Americano', '0,861'])
            ->assertSee('Kwetiau')
            ->assertSee('<math display="block"', false)
            ->assertSee('Satya Bintara Putra')
            ->assertSee('Dafa Nabil Aldiansyah')
            ->assertSee('images/cafe.jpg', false)
            ->assertSee('Ilustrasi secangkir kopi', false)
            ->assertSee('Ilustrasi sepiring mi', false)
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_landing_membaca_menu_dari_database(): void
    {
        $this->seed();
        $menu = Menu::create(['nama' => 'Menu Uji Baru', 'kategori' => 'kopi']);
        foreach (Criterion::all() as $c) {
            Score::create(['menu_id' => $menu->id, 'criteria_id' => $c->id, 'nilai' => 100]);
        }
        $kosong = Menu::create(['nama' => 'Menu Belum Lengkap', 'kategori' => 'makanan']);

        $this->get('/')->assertOk()
            ->assertSee('Menu Uji Baru')
            ->assertSee('20 menu, semua kategori digabung')
            ->assertSee('Belum ikut dihitung karena nilainya belum lengkap: Menu Belum Lengkap');

        $menu->delete();
        $this->get('/')->assertDontSee('Menu Uji Baru');
    }

    public function test_landing_page_punya_keadaan_kosong(): void
    {
        $this->get('/')->assertOk()->assertSee('Belum ada data untuk ditampilkan');
    }

    public function test_tombol_ubah_membuka_popup_dan_galat_membuka_popup_yang_sama(): void
    {
        $this->seed();
        $this->actingAs($this->admin());
        $menu = Menu::where('nama', 'Americano')->first();
        $c1 = Criterion::where('kode', 'C1')->first();

        $this->get('/menu')->assertOk()
            ->assertSee('data-dialog="ubah-menu-'.$menu->id.'"', false)
            ->assertSee('<dialog id="ubah-menu-'.$menu->id.'"', false);
        $this->get('/kriteria')->assertOk()->assertSee('data-dialog="ubah-kriteria-'.$c1->id.'"', false);

        $this->from('/menu')->put("/menu/{$menu->id}", ['_dialog' => 'ubah-menu-'.$menu->id, 'nama' => '', 'kategori' => 'kopi'])
            ->assertRedirect('/menu')->assertSessionHasErrors('nama');
        $this->followingRedirects()->from('/menu')
            ->put("/menu/{$menu->id}", ['_dialog' => 'ubah-menu-'.$menu->id, 'nama' => '', 'kategori' => 'kopi'])
            ->assertSee('data-buka', false)->assertSee('Nama wajib diisi.');

        $this->from('/kriteria')->put("/kriteria/{$c1->id}", ['_dialog' => 'ubah-kriteria-'.$c1->id, 'kode' => 'C1', 'nama' => 'Baru', 'jenis' => 'benefit', 'bobot' => 30])
            ->assertRedirect('/kriteria');
        $this->assertDatabaseHas('criteria', ['id' => $c1->id, 'nama' => 'Baru']);
    }

    public function test_isi_nilai_membuka_popup_dan_galat_membuka_popup_yang_sama(): void
    {
        $this->seed();
        $this->actingAs($this->admin());
        $menu = Menu::where('nama', 'Americano')->first();
        $c1 = Criterion::where('kode', 'C1')->first();

        $this->get('/nilai')->assertOk()
            ->assertSee('data-dialog="nilai-'.$menu->id.'"', false)
            ->assertSee('<dialog id="nilai-'.$menu->id.'"', false);

        $this->followingRedirects()->from('/nilai')
            ->put("/nilai/{$menu->id}", ['_dialog' => 'nilai-'.$menu->id, 'nilai' => [$c1->id => 0]])
            ->assertSee('data-buka', false)
            ->assertSee('Nilai C1 harus lebih dari 0.');

        $this->from('/nilai')->put("/nilai/{$menu->id}", ['_dialog' => 'nilai-'.$menu->id, 'nilai' => [$c1->id => 275]])
            ->assertRedirect('/nilai');
        $this->assertDatabaseHas('scores', ['menu_id' => $menu->id, 'criteria_id' => $c1->id, 'nilai' => 275]);
    }

    public function test_tambah_menu_dan_kriteria_lewat_popup(): void
    {
        $this->actingAs($this->admin());

        // Popup tersedia walau data masih kosong.
        $this->get('/menu')->assertOk()
            ->assertSee('data-dialog="tambah-menu"', false)->assertSee('<dialog id="tambah-menu"', false);
        $this->get('/kriteria')->assertOk()
            ->assertSee('data-dialog="tambah-kriteria"', false)->assertSee('<dialog id="tambah-kriteria"', false);

        $this->followingRedirects()->from('/menu')
            ->post('/menu', ['_dialog' => 'tambah-menu', 'nama' => '', 'kategori' => 'kopi'])
            ->assertSee('data-buka', false)->assertSee('Nama wajib diisi.');

        $this->followingRedirects()->from('/kriteria')
            ->post('/kriteria', ['_dialog' => 'tambah-kriteria', 'kode' => '', 'nama' => 'A', 'jenis' => 'cost', 'bobot' => 10])
            ->assertSee('data-buka', false)->assertSee('Kode wajib diisi.');

        $this->from('/kriteria')->post('/kriteria', ['_dialog' => 'tambah-kriteria', 'kode' => 'C9', 'nama' => 'Uji', 'jenis' => 'cost', 'bobot' => 10])
            ->assertRedirect('/kriteria');
        $this->assertDatabaseHas('criteria', ['kode' => 'C9']);
    }

    public function test_akun_admin_bisa_diatur_lewat_konfigurasi(): void
    {
        config(['spk.admin' => ['name' => 'Admin Uji', 'email' => 'uji@contoh.test', 'password' => 'rahasia-panjang-123']]);

        $this->seed();

        $this->post('/masuk', ['email' => 'uji@contoh.test', 'password' => 'rahasia-panjang-123'])->assertRedirect('/ringkasan');
        $this->assertDatabaseMissing('users', ['email' => 'admin@kafesenja.test']);
    }

    public function test_seeder_aman_dijalankan_tiap_deploy(): void
    {
        $this->seed();
        Criterion::where('kode', 'C1')->update(['bobot' => 40]);
        Criterion::where('kode', 'C2')->update(['bobot' => 20]);

        $this->seed();

        $this->assertSame(19, Menu::count());
        $this->assertSame(95, Score::count());
        $this->assertSame(1, User::count());
        $this->assertEquals(40, Criterion::where('kode', 'C1')->value('bobot'));
    }
}
