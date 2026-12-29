<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokterController extends Controller
{
    public function index(): View
    {
        $dokters = Dokter::query()->orderBy('nama_dokter')->paginate(10);

        return view('admin.dokters.index', compact('dokters'));
    }

    public function create(): View
    {
        return view('admin.dokters.create', ['dokter' => new Dokter]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:dokters,username'],
            'password' => ['required', 'string', 'min:8'],
            'nama_dokter' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'jadwal_praktik' => ['required', 'string', 'max:255'],
        ]);
        $validated['password'] = Hash::make($validated['password']);

        Dokter::create($validated);

        return to_route('admin.dokters.index')->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter): View
    {
        return view('admin.dokters.edit', compact('dokter'));
    }

    public function update(Request $request, Dokter $dokter): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('dokters', 'username')->ignore($dokter->id_dokter, 'id_dokter')],
            'password' => ['nullable', 'string', 'min:8'],
            'nama_dokter' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'jadwal_praktik' => ['required', 'string', 'max:255'],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $dokter->update($validated);

        return to_route('admin.dokters.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter): RedirectResponse
    {
        try {
            $dokter->delete();
        } catch (QueryException) {
            return back()->with('error', 'Dokter tidak dapat dihapus karena masih terkait dengan antrean atau pemeriksaan.');
        }

        return to_route('admin.dokters.index')->with('success', 'Data dokter berhasil dihapus.');
    }
}
