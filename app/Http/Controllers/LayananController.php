<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LayananController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:viewAny,'.Layanan::class, only: ['index']),
            new Middleware('can:create,'.Layanan::class, only: ['create', 'store']),
            new Middleware('can:update,layanan', only: ['edit', 'update']),
        ];
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $layanan = Layanan::query()
            ->when($q !== '', fn ($cari) => $cari->where('nama', 'like', "%{$q}%"))
            ->orderBy('kategori')->orderBy('nama')
            ->paginate(15)->withQueryString();

        return view('layanan.index', ['layanan' => $layanan, 'q' => $q]);
    }

    public function create(): View
    {
        return view('layanan.form', ['layanan' => new Layanan()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Layanan::create($this->validasi($request));

        return redirect()->route('layanan.index')->with('sukses', 'Layanan baru tersimpan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('layanan.form', ['layanan' => $layanan]);
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $layanan->update($this->validasi($request));

        return redirect()->route('layanan.index')->with('sukses', 'Layanan diperbarui.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(Layanan::KATEGORI)],
            'cara_hitung' => ['required', 'in:per_m2,tetap'],
            'satuan' => ['sometimes', Rule::in(Layanan::SATUAN)],
            'harga' => ['required', 'numeric', 'min:0.01'],
            'aktif' => ['sometimes', 'boolean'],
        ], [
            'required' => ':attribute wajib diisi.',
            'in' => 'Nilai :attribute tidak valid.',
            'harga.min' => 'Harga harus lebih dari nol.',
        ]);

        if ($data['cara_hitung'] === 'per_m2') {
            $data['satuan'] = 'm²';
        } elseif (($data['satuan'] ?? 'm²') === 'm²') {
            $data['satuan'] = 'pcs';
        }
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
