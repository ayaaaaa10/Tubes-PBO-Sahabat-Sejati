<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use App\Models\Pemilik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemilikController extends Controller
{
    public function index(): View
    {
        $pemiliks = Pemilik::withCount('hewans')
            ->orderBy('nama_pemilik')
            ->paginate(10);

        return view('resepsionis.pemiliks.index', compact('pemiliks'));
    }

    public function create(): View
    {
        return view('resepsionis.pemiliks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ]);

        Pemilik::create($validated);

        return to_route('resepsionis.pemiliks.index')
            ->with('success', 'Data pemilik berhasil ditambahkan.');
    }

    public function edit(Pemilik $pemilik): View
    {
        return view('resepsionis.pemiliks.edit', compact('pemilik'));
    }

    public function update(Request $request, Pemilik $pemilik): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pemilik' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ]);

        $pemilik->update($validated);

        return to_route('resepsionis.pemiliks.index')
            ->with('success', 'Data pemilik berhasil diperbarui.');
    }

    public function destroy(Pemilik $pemilik): RedirectResponse
    {
        $pemilik->delete();

        return to_route('resepsionis.pemiliks.index')
            ->with('success', 'Data pemilik berhasil dihapus.');
    }
}
