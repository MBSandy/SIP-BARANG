<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Satuan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReferensiController extends Controller
{
    /**
     * @return array<string, array{model: class-string<Model>, table: string, label: string}>
     */
    private function typeMap(): array
    {
        return [
            'kategori' => ['model' => Kategori::class, 'table' => 'kategoris', 'label' => 'Kategori'],
            'satuan' => ['model' => Satuan::class, 'table' => 'satuans', 'label' => 'Satuan'],
            'lokasi' => ['model' => Lokasi::class, 'table' => 'lokasis', 'label' => 'Lokasi'],
            'bidang' => ['model' => Bidang::class, 'table' => 'bidangs', 'label' => 'Bidang'],
        ];
    }

    public function index(): View
    {
        return view('referensi.index', [
            'sections' => [
                'kategori' => ['label' => 'Kategori', 'items' => Kategori::query()->orderBy('nama')->get()],
                'satuan' => ['label' => 'Satuan', 'items' => Satuan::query()->orderBy('nama')->get()],
                'lokasi' => ['label' => 'Lokasi', 'items' => Lokasi::query()->orderBy('nama')->get()],
                'bidang' => ['label' => 'Bidang', 'items' => Bidang::query()->orderBy('nama')->get()],
            ],
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $map = $this->typeMap();
        if (! isset($map[$type])) {
            abort(404);
        }

        $meta = $map[$type];
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:' . $meta['table'] . ',nama'],
        ]);

        $meta['model']::query()->create(['nama' => $validated['nama']]);

        return redirect()->route('referensi.index')->with('success', $meta['label'] . ' berhasil ditambahkan.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $map = $this->typeMap();
        if (! isset($map[$type])) {
            abort(404);
        }

        $meta = $map[$type];
        $record = $meta['model']::query()->findOrFail($id);

        try {
            $record->delete();
        } catch (QueryException) {
            return redirect()->route('referensi.index')
                ->with('error', $meta['label'] . ' tidak dapat dihapus karena masih digunakan oleh data lain.');
        }

        return redirect()->route('referensi.index')->with('success', $meta['label'] . ' berhasil dihapus.');
    }
}
