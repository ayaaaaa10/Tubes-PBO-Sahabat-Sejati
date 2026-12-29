<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use App\Models\Pemilik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HewanController extends Controller
{
    public function index(): View
    {
        $hewans = Hewan::with('pemilik')
            ->orderBy('nama_hewan')
            ->paginate(10);

        return view('resepsionis.hewans.index', compact('hewans'));
    }

    public function create(): View
    {
        $pemiliks = Pemilik::orderBy('nama_pemilik')->get();

        return view('resepsionis.hewans.create', compact('pemiliks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_pemilik' => ['required', 'exists:pemiliks,id_pemilik'],
            'nama_hewan' => ['required', 'string', 'max:255'],
            'jenis_hewan' => ['required', 'string', 'max:255'],
            'ras' => ['required', 'string', 'max:255'],
            'umur' => ['required', 'integer', 'min:0'],
            'jenis_kelamin' => ['required', Rule::in(['Jantan', 'Betina'])],
            'berat_badan' => ['required', 'numeric', 'gt:0'],
        ]);

        $hewan = new Hewan($validated);
        $hewan->setBeratBadan((float) $validated['berat_badan']);
        $hewan->save();

        return to_route('resepsionis.hewans.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function edit(Hewan $hewan): View
    {
        $pemiliks = Pemilik::orderBy('nama_pemilik')->get();

        return view('resepsionis.hewans.edit', compact('hewan', 'pemiliks'));
    }

    public function update(Request $request, Hewan $hewan): RedirectResponse
    {
        $validated = $request->validate([
            'id_pemilik' => ['required', 'exists:pemiliks,id_pemilik'],
            'nama_hewan' => ['required', 'string', 'max:255'],
            'jenis_hewan' => ['required', 'string', 'max:255'],
            'ras' => ['required', 'string', 'max:255'],
            'umur' => ['required', 'integer', 'min:0'],
            'jenis_kelamin' => ['required', Rule::in(['Jantan', 'Betina'])],
            'berat_badan' => ['required', 'numeric', 'gt:0'],
        ]);

        $hewan->fill($validated);
        $hewan->setBeratBadan((float) $validated['berat_badan']);
        $hewan->save();

        return to_route('resepsionis.hewans.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Hewan $hewan): RedirectResponse
    {
        $hewan->delete();

        return to_route('resepsionis.hewans.index')
            ->with('success', 'Data hewan berhasil dihapus.');
    }
}
