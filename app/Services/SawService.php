<?php

namespace App\Services;

use App\Models\Criterion;
use App\Models\Menu;
use Illuminate\Support\Collection;

/**
 * Perhitungan Simple Additive Weighting (SAW).
 * Hasil normalisasi dan peringkat dihitung setiap kali dipanggil, tidak disimpan.
 */
class SawService
{
    /** Toleransi untuk membandingkan total bobot dengan 100%. */
    private const TOLERANSI_BOBOT = 0.001;

    /**
     * @param  string|null  $kategori  kosong = semua kategori
     * @return array{
     *     criteria: Collection, totalBobot: float, bobotValid: bool,
     *     menus: Collection, incomplete: Collection, ranking: Collection,
     *     matrix: Collection, normalized: Collection, weighted: Collection
     * }
     */
    public function hitung(?string $kategori = null): array
    {
        $criteria = Criterion::orderBy('kode')->get();
        $menus = Menu::with('scores')
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('id')
            ->get();

        $totalBobot = round((float) $criteria->sum('bobot'), 2);
        $bobotValid = $criteria->isNotEmpty() && abs($totalBobot - 100) < self::TOLERANSI_BOBOT;

        // Menu lengkap = punya nilai > 0 untuk setiap kriteria.
        [$lengkap, $belum] = $menus->partition(function (Menu $menu) use ($criteria) {
            if ($criteria->isEmpty()) {
                return false;
            }
            $nilai = $menu->scores->pluck('nilai', 'criteria_id');

            return $criteria->every(fn ($c) => $nilai->has($c->id) && $nilai[$c->id] > 0);
        });

        $hasil = [
            'criteria' => $criteria,
            'totalBobot' => $totalBobot,
            'bobotValid' => $bobotValid,
            'menus' => $menus,
            'incomplete' => $belum->values(),
            'ranking' => collect(),
        ];

        $hasil['matrix'] = $lengkap->map(fn (Menu $menu) => [
            'menu' => $menu,
            'x' => $menu->scores->pluck('nilai', 'criteria_id')->all(),
        ])->values();

        if (! $bobotValid || $lengkap->isEmpty()) {
            $hasil['normalized'] = collect();
            $hasil['weighted'] = collect();

            return $hasil;
        }

        // Pembanding per kriteria dihitung hanya dari menu yang ikut dihitung.
        $pembanding = [];
        foreach ($criteria as $c) {
            $kolom = $hasil['matrix']->map(fn ($row) => $row['x'][$c->id]);
            $pembanding[$c->id] = $c->jenis === 'benefit' ? $kolom->max() : $kolom->min();
        }

        $hasil['normalized'] = $hasil['matrix']->map(function ($row) use ($criteria, $pembanding) {
            $r = [];
            foreach ($criteria as $c) {
                $x = $row['x'][$c->id];
                $r[$c->id] = $c->jenis === 'benefit'
                    ? $x / $pembanding[$c->id]
                    : $pembanding[$c->id] / $x;
            }

            return ['menu' => $row['menu'], 'r' => $r];
        });

        // Matriks ternormalisasi terbobot: y = (bobot / 100) * r. Jumlah baris = skor V.
        $hasil['weighted'] = $hasil['normalized']->map(function ($row) use ($criteria) {
            $y = [];
            $v = 0.0;
            foreach ($criteria as $c) {
                $y[$c->id] = ($c->bobot / 100) * $row['r'][$c->id];
                $v += $y[$c->id];
            }

            return ['menu' => $row['menu'], 'y' => $y, 'skor' => $v];
        });

        $skor = $hasil['weighted']->map(fn ($row) => ['menu' => $row['menu'], 'skor' => $row['skor']]);

        // Urut skor menurun; seri diurutkan nama agar stabil.
        $hasil['ranking'] = $skor
            ->sort(fn ($a, $b) => [$b['skor'], $a['menu']->nama] <=> [$a['skor'], $b['menu']->nama])
            ->values()
            ->map(fn ($row, $i) => $row + ['peringkat' => $i + 1]);

        return $hasil;
    }
}
