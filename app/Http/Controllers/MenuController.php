<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('menu.index', ['menus' => Menu::orderBy('kategori')->orderBy('nama')->get()]);
    }

    public function create(): View
    {
        return view('menu.form', ['menu' => new Menu(['kategori' => 'kopi'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $menu = Menu::create($this->validated($request));

        return redirect()->route('nilai.edit', $menu)
            ->with('status', "Menu {$menu->nama} ditambahkan. Lanjutkan dengan mengisi nilainya.");
    }

    public function edit(Menu $menu): View
    {
        return view('menu.form', compact('menu'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $menu->update($this->validated($request));

        return redirect()->route('menu.index')->with('status', "Menu {$menu->nama} diperbarui.");
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('menu.index')->with('status', "Menu {$menu->nama} dihapus beserta nilainya.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(array_keys(Menu::KATEGORI))],
        ]);
    }
}
