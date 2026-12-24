<?php

namespace App\Http\Controllers;

use App\Enums\JenisMutasiStok;
use App\Enums\TipeReferensiStok;
use App\Models\Barang;
use App\Models\BarangDatang;
use App\Models\KartuStok;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KartuStokController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $barangId = $request->query('barang_id');
        $jenis = $request->query('jenis');

        $allowedJenis = JenisMutasiStok::values();
        $selectedJenis = is_string($jenis) && in_array($jenis, $allowedJenis, true) ? $jenis : '';
        $selectedBarangId = is_numeric($barangId) ? (int) $barangId : null;

        $mutasi = KartuStok::query()
            ->with(['barang.satuan', 'pengguna'])
            ->when($selectedBarangId !== null, function ($query) use ($selectedBarangId): void {
                $query->where('id_barang', $selectedBarangId);
            })
            ->when($selectedJenis !== '', function ($query) use ($selectedJenis): void {
                $query->where('jenis', $selectedJenis);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $matchingBarangDatangIds = BarangDatang::query()
                    ->where('nomor_transaksi', 'like', "%{$search}%")
                    ->pluck('id');

                $query->where(function ($sub) use ($search, $matchingBarangDatangIds): void {
                    $sub->where('tipe_referensi', 'like', "%{$search}%")
                        ->orWhereHas('barang', function ($barangQuery) use ($search): void {
                            $barangQuery->where('kode', 'like', "%{$search}%")
                                ->orWhere('nama', 'like', "%{$search}%");
                        })
                        ->orWhereHas('pengguna', function ($userQuery) use ($search): void {
                            $userQuery->where('name', 'like', "%{$search}%");
                        });

                    if ($matchingBarangDatangIds->isNotEmpty()) {
                        $sub->orWhere(function ($refQuery) use ($matchingBarangDatangIds): void {
                            $refQuery->where('tipe_referensi', TipeReferensiStok::BarangDatang->value)
                                ->whereIn('id_referensi', $matchingBarangDatangIds);
                        });
                    }
                });
            })
            ->orderByDesc('waktu')
            ->orderByDesc('id_kartu')
            ->paginate(15)
            ->withQueryString();

        // Batch-load Barang Datang transaction numbers without touching unmapped Distribusi records.
        $barangDatangIds = $mutasi->getCollection()
            ->filter(fn (KartuStok $item): bool => $item->tipe_referensi === TipeReferensiStok::BarangDatang && $item->id_referensi !== null)
            ->pluck('id_referensi')
            ->unique()
            ->values();

        $barangDatangNomorMap = $barangDatangIds->isNotEmpty()
            ? BarangDatang::query()
                ->whereIn('id', $barangDatangIds)
                ->pluck('nomor_transaksi', 'id')
            : collect();

        return view('kartu-stok.index', [
            'mutasi' => $mutasi,
            'barangDatangNomorMap' => $barangDatangNomorMap,
            'barangs' => Barang::query()->orderBy('kode')->get(),
            'search' => $search,
            'selectedBarangId' => $selectedBarangId,
            'selectedJenis' => $selectedJenis,
            'jenisOptions' => JenisMutasiStok::cases(),
        ]);
    }
}
