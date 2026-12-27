<?php

namespace App\Http\Controllers;

use App\Services\SawService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(SawService $saw): View
    {
        $hasil = $saw->hitung();

        return view('dashboard', [
            'jumlahMenu' => $hasil['menus']->count(),
            'jumlahKriteria' => $hasil['criteria']->count(),
            'top' => $hasil['ranking']->take(5),
            'hasil' => $hasil,
        ]);
    }
}
