<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kasir;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(): View
    {
        $kasirs = Kasir::query()->orderBy('nama_kasir')->paginate(10);

        return view('admin.kasirs.index', compact('kasirs'));
    }

    public function create(): View
    {
        return view('admin.kasirs.create', ['kasir' => new Kasir]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:kasirs,username'],
            'password' => ['required', 'string', 'min:8'],
            'nama_kasir' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'loket' => ['required', 'string', 'max:255'],
        ]);
        $validated['password'] = Hash::make($validated['password']);

        Kasir::create($validated);

        return to_route('admin.kasirs.index')->with('success', 'Data kasir berhasil ditambahkan.');
    }

    public function edit(Kasir $kasir): View
    {
        return view('admin.kasirs.edit', compact('kasir'));
    }

    public function update(Request $request, Kasir $kasir): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('kasirs', 'username')->ignore($kasir->id_kasir, 'id_kasir')],
            'password' => ['nullable', 'string', 'min:8'],
            'nama_kasir' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'loket' => ['required', 'string', 'max:255'],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $kasir->update($validated);

        return to_route('admin.kasirs.index')->with('success', 'Data kasir berhasil diperbarui.');
    }

    public function destroy(Kasir $kasir): RedirectResponse
    {
        try {
            $kasir->delete();
        } catch (QueryException) {
            return back()->with('error', 'Kasir tidak dapat dihapus karena masih terkait dengan pembayaran.');
        }

        return to_route('admin.kasirs.index')->with('success', 'Data kasir berhasil dihapus.');
    }
}
