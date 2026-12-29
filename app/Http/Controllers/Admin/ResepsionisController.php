<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResepsionisController extends Controller
{
    public function index(): View
    {
        $resepsionis = DB::table('resepsionis')->orderBy('nama_resepsionis')->paginate(10);

        return view('admin.resepsionis.index', compact('resepsionis'));
    }

    public function create(): View
    {
        return view('admin.resepsionis.create', ['resepsionis' => (object) []]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:resepsionis,username'],
            'password' => ['required', 'string', 'min:8'],
            'nama_resepsionis' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'shift' => ['required', Rule::in(['Pagi', 'Siang', 'Sore'])],
        ]);
        $validated['password'] = Hash::make($validated['password']);

        $now = now();
        DB::table('resepsionis')->insert($validated + ['created_at' => $now, 'updated_at' => $now]);

        return to_route('admin.resepsionis.index')->with('success', 'Data resepsionis berhasil ditambahkan.');
    }

    public function edit(int $resepsionis): View
    {
        $resepsionis = DB::table('resepsionis')->where('id_resepsionis', $resepsionis)->firstOrFail();

        return view('admin.resepsionis.edit', compact('resepsionis'));
    }

    public function update(Request $request, int $resepsionis): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('resepsionis', 'username')->ignore($resepsionis, 'id_resepsionis')],
            'password' => ['nullable', 'string', 'min:8'],
            'nama_resepsionis' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'shift' => ['required', Rule::in(['Pagi', 'Siang', 'Sore'])],
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        DB::table('resepsionis')
            ->where('id_resepsionis', $resepsionis)
            ->update($validated + ['updated_at' => now()]);

        return to_route('admin.resepsionis.index')->with('success', 'Data resepsionis berhasil diperbarui.');
    }

    public function destroy(int $resepsionis): RedirectResponse
    {
        try {
            DB::table('resepsionis')->where('id_resepsionis', $resepsionis)->delete();
        } catch (QueryException) {
            return back()->with('error', 'Resepsionis tidak dapat dihapus karena masih terkait dengan antrean.');
        }

        return to_route('admin.resepsionis.index')->with('success', 'Data resepsionis berhasil dihapus.');
    }
}
