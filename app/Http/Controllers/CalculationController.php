<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Services\SawService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalculationController extends Controller
{
    public function index(Request $request, SawService $saw): View
    {
        $kategori = $this->kategori($request);

        return view('perhitungan.index', [
            'kategori' => $kategori,
            'hasil' => $saw->hitung($kategori),
        ]);
    }

    public function report(Request $request, SawService $saw): View
    {
        $kategori = $this->kategori($request);

        return view('perhitungan.laporan', [
            'kategori' => $kategori,
            'hasil' => $saw->hitung($kategori),
        ]);
    }

    private function kategori(Request $request): ?string
    {
        $k = $request->query('kategori');

        return is_string($k) && array_key_exists($k, Menu::KATEGORI) ? $k : null;
    }
}
