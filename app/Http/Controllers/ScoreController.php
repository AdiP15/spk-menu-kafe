<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\Menu;
use App\Models\Score;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScoreController extends Controller
{
    public function index(): View
    {
        return view('nilai.index', [
            'criteria' => Criterion::orderBy('kode')->get(),
            'menus' => Menu::with('scores')->orderBy('kategori')->orderBy('nama')->get(),
        ]);
    }

    public function edit(Menu $menu): View
    {
        return view('nilai.edit', [
            'menu' => $menu,
            'criteria' => Criterion::orderBy('kode')->get(),
            'nilai' => $menu->scores()->pluck('nilai', 'criteria_id'),
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $criteria = Criterion::orderBy('kode')->get();

        $rules = [];
        $names = [];
        foreach ($criteria as $c) {
            $rules["nilai.{$c->id}"] = ['nullable', 'numeric', 'gt:0', 'max:999999999999'];
            $names["nilai.{$c->id}"] = "Nilai {$c->kode}";
        }
        $data = $request->validate($rules, [], $names);

        foreach ($criteria as $c) {
            $nilai = $data['nilai'][$c->id] ?? null;

            if ($nilai === null || $nilai === '') {
                Score::where(['menu_id' => $menu->id, 'criteria_id' => $c->id])->delete();
            } else {
                Score::updateOrCreate(
                    ['menu_id' => $menu->id, 'criteria_id' => $c->id],
                    ['nilai' => $nilai],
                );
            }
        }

        return redirect()->route('nilai.index')->with('status', "Nilai {$menu->nama} disimpan.");
    }
}
