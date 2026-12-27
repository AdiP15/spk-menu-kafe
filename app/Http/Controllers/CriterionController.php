<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CriterionController extends Controller
{
    public function index(): View
    {
        $criteria = Criterion::orderBy('kode')->get();
        $total = round((float) $criteria->sum('bobot'), 2);

        return view('kriteria.index', compact('criteria', 'total'));
    }

    public function create(): View
    {
        return view('kriteria.form', ['criterion' => new Criterion(['jenis' => 'benefit'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $criterion = Criterion::create($this->validated($request));

        return redirect()->route('kriteria.index')
            ->with('status', "Kriteria {$criterion->kode} ditambahkan. Menu perlu diberi nilai untuk kriteria ini.");
    }

    public function edit(Criterion $criterion): View
    {
        return view('kriteria.form', compact('criterion'));
    }

    public function update(Request $request, Criterion $criterion): RedirectResponse
    {
        $criterion->update($this->validated($request, $criterion));

        return redirect()->route('kriteria.index')->with('status', "Kriteria {$criterion->kode} diperbarui.");
    }

    public function destroy(Criterion $criterion): RedirectResponse
    {
        $criterion->delete();

        return redirect()->route('kriteria.index')->with('status', "Kriteria {$criterion->kode} dihapus beserta nilainya.");
    }

    private function validated(Request $request, ?Criterion $criterion = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:10', Rule::unique('criteria', 'kode')->ignore($criterion)],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', Rule::in(['benefit', 'cost'])],
            'bobot' => ['required', 'numeric', 'gt:0', 'max:100'],
        ]);
    }
}
