<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Services\SawService;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(SawService $saw): View
    {
        $hasil = $saw->hitung();
        $ranking = $hasil['ranking'];

        // Juara per kategori: normalisasi dihitung ulang di dalam tiap kategori.
        $juara = collect(Menu::KATEGORI)->map(function ($label, $kunci) use ($saw) {
            $baris = $saw->hitung($kunci)['ranking'];

            return ['label' => $label, 'jumlah' => $baris->count(), 'juara' => $baris->first()];
        })->filter(fn ($k) => $k['juara'] !== null);

        // Rincian skor menu terbaik, langkah demi langkah.
        $contoh = null;
        if ($ranking->isNotEmpty()) {
            $teratas = $ranking->first();
            $normal = $hasil['normalized']->firstWhere(fn ($r) => $r['menu']->id === $teratas['menu']->id);
            $x = $hasil['matrix']->firstWhere(fn ($r) => $r['menu']->id === $teratas['menu']->id)['x'];
            $contoh = [
                'menu' => $teratas['menu'],
                'skor' => $teratas['skor'],
                'baris' => $hasil['criteria']->map(fn ($c) => [
                    'kriteria' => $c,
                    'x' => $x[$c->id],
                    'r' => $normal['r'][$c->id],
                    'kontribusi' => ($c->bobot / 100) * $normal['r'][$c->id],
                ]),
            ];
        }

        return view('landing', [
            'hasil' => $hasil,
            'ranking' => $ranking,
            'juara' => $juara,
            'contoh' => $contoh,
        ]);
    }
}
