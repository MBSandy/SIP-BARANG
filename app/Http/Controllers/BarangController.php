<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Satuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $barangs = Barang::query()
            ->with(['kategori', 'satuan', 'lokasi'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode')
            ->paginate(15)
            ->withQueryString();

        $nextNumber = Barang::query()->count() + 1;
        $nextCode = 'BRG-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('barang.index', [
            'barangs' => $barangs,
            'search' => $search,
            'kategoris' => Kategori::query()->orderBy('nama')->get(),
            'satuans' => Satuan::query()->orderBy('nama')->get(),
            'lokasis' => Lokasi::query()->orderBy('nama')->get(),
            'nextCode' => $nextCode,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createBarang', [
            'kode' => ['required', 'string', 'max:50', 'unique:barangs,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'satuan_id' => ['required', 'exists:satuans,id'],
            'lokasi_id' => ['required', 'exists:lokasis,id'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Barang::query()->create([
            'kode' => $validated['kode'],
            'nama' => $validated['nama'],
            'kategori_id' => $validated['kategori_id'],
            'satuan_id' => $validated['satuan_id'],
            'lokasi_id' => $validated['lokasi_id'],
            'stok' => 0,
            'stok_minimum' => $validated['stok_minimum'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('barangs', 'kode')->ignore($barang->id)],
            'nama' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'satuan_id' => ['required', 'exists:satuans,id'],
            'lokasi_id' => ['required', 'exists:lokasis,id'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $barang->update([
            'kode' => $validated['kode'],
            'nama' => $validated['nama'],
            'kategori_id' => $validated['kategori_id'],
            'satuan_id' => $validated['satuan_id'],
            'lokasi_id' => $validated['lokasi_id'],
            'stok_minimum' => $validated['stok_minimum'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function stokGudang(): View
    {
        $barangs = Barang::query()
            ->with(['kategori', 'satuan', 'lokasi'])
            ->orderBy('nama')
            ->get();

        return view('stok.index', [
            'barangs' => $barangs,
            'totalJenis' => $barangs->count(),
            'stokAman' => $barangs->filter(fn (Barang $b): bool => $b->stok > $b->stok_minimum)->count(),
            'stokMenipis' => $barangs->filter(fn (Barang $b): bool => $b->stok > 0 && $b->stok <= $b->stok_minimum)->count(),
            'stokHabis' => $barangs->filter(fn (Barang $b): bool => $b->stok === 0)->count(),
        ]);
    }

    public function katalog(): View
    {
        $barangs = Barang::query()
            ->with(['kategori', 'satuan'])
            ->where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view('katalog.index', [
            'barangs' => $barangs,
        ]);
    }

    public function monitoring(): View
    {
        $barangs = Barang::query()
            ->with(['kategori', 'satuan', 'lokasi'])
            ->orderBy('stok')
            ->get();

        $kritis = $barangs->filter(fn (Barang $b): bool => $b->stok <= $b->stok_minimum)->values();

        return view('monitoring.index', [
            'totalJenis' => $barangs->count(),
            'stokAman' => $barangs->filter(fn (Barang $b): bool => $b->stok > $b->stok_minimum)->count(),
            'stokKritis' => $kritis->count(),
            'stokHabis' => $barangs->filter(fn (Barang $b): bool => $b->stok === 0)->count(),
            'barangKritis' => $kritis,
        ]);
    }
}
