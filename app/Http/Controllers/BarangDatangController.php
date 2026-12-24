<?php

namespace App\Http\Controllers;

use App\Enums\JenisMutasiStok;
use App\Enums\TipeReferensiStok;
use App\Http\Requests\StoreBarangDatangRequest;
use App\Models\Barang;
use App\Models\BarangDatang;
use App\Models\DetailBarangDatang;
use App\Models\KartuStok;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BarangDatangController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $penerimaan = BarangDatang::query()
            ->with(['supplier', 'petugas', 'details.barang.satuan'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nomor_transaksi', 'like', "%{$search}%")
                        ->orWhere('nomor_dokumen', 'like', "%{$search}%")
                        ->orWhereHas('supplier', function ($supQuery) use ($search): void {
                            $supQuery->where('nama', 'like', "%{$search}%");
                        })
                        ->orWhereHas('petugas', function ($userQuery) use ($search): void {
                            $userQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('details.barang', function ($barangQuery) use ($search): void {
                            $barangQuery->where('kode', 'like', "%{$search}%")
                                ->orWhere('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('barang-datang.index', [
            'penerimaan' => $penerimaan,
            'search' => $search,
            'suppliers' => Supplier::query()->orderBy('nama')->get(),
            'barangs' => Barang::query()
                ->with('satuan')
                ->where('is_active', true)
                ->orderBy('kode')
                ->get(),
            'nextNomorTransaksi' => BarangDatang::generateNextNomorTransaksi(),
            'defaultTanggalMasuk' => now()->toDateString(),
            'currentPetugas' => $request->user(),
        ]);
    }

    public function store(StoreBarangDatangRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $petugas = $request->user();

        try {
            $result = DB::transaction(function () use ($validated, $petugas): array {
                $jumlahDiterima = (int) $validated['jumlah_diterima'];
                $catatan = isset($validated['catatan']) ? trim($validated['catatan']) : null;
                $catatan = $catatan === '' ? null : $catatan;
                $waktuTransaksi = Carbon::parse($validated['tanggal_masuk'])->setTimeFrom(now());

                $barangDatang = BarangDatang::query()->create([
                    'nomor_transaksi' => $validated['nomor_transaksi'],
                    'tanggal_masuk' => $validated['tanggal_masuk'],
                    'supplier_id' => $validated['supplier_id'],
                    'nomor_dokumen' => trim($validated['nomor_dokumen']),
                    'petugas_id' => $petugas->id,
                    'catatan' => $catatan,
                    'status' => 'Diterima',
                ]);

                DetailBarangDatang::query()->create([
                    'barang_datang_id' => $barangDatang->id,
                    'barang_id' => (int) $validated['barang_id'],
                    'jumlah_diterima' => $jumlahDiterima,
                ]);

                $mutasi = KartuStok::catatMutasi(
                    idBarang: (int) $validated['barang_id'],
                    jenis: JenisMutasiStok::Masuk,
                    jumlah: $jumlahDiterima,
                    tipeReferensi: TipeReferensiStok::BarangDatang,
                    idReferensi: $barangDatang->id,
                    idPengguna: $petugas->id,
                    waktu: $waktuTransaksi,
                );

                return [
                    'nomor_transaksi' => $barangDatang->nomor_transaksi,
                    'nama_barang' => $mutasi['barang']->nama,
                    'jumlah_diterima' => $jumlahDiterima,
                    'saldo_setelah' => $mutasi['saldo_setelah'],
                ];
            });
        } catch (QueryException $exception) {
            if ($this->isUniqueConstraintViolation($exception)) {
                return redirect()
                    ->route('barang-datang.index')
                    ->withInput()
                    ->withErrors([
                        'nomor_transaksi' => 'Nomor transaksi sudah tercatat. Hindari pengiriman ulang form yang sama.',
                    ], 'createBarangDatang');
            }

            throw $exception;
        }

        return redirect()
            ->route('barang-datang.index')
            ->with(
                'success',
                "Penerimaan {$result['nomor_transaksi']} berhasil disimpan. Stok {$result['nama_barang']} bertambah {$result['jumlah_diterima']} menjadi {$result['saldo_setelah']}."
            );
    }

    private function isUniqueConstraintViolation(QueryException $exception): bool
    {
        return ($exception->errorInfo[0] ?? null) === '23000'
            || ($exception->errorInfo[1] ?? null) === 1062;
    }
}
