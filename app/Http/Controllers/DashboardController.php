<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $barangs = Barang::query()
            ->with(['kategori', 'satuan', 'lokasi'])
            ->orderBy('nama')
            ->get();

        $totalBarang = $barangs->count();
        $stokKritisCount = $barangs->filter(fn (Barang $b): bool => $b->stok <= $b->stok_minimum)->count();
        $stokAmanCount = $barangs->filter(fn (Barang $b): bool => $b->stok > $b->stok_minimum)->count();
        $totalSupplier = Supplier::query()->count();
        $totalPenggunaAktif = User::query()->where('is_active', true)->count();

        $barangKritis = $barangs->filter(fn (Barang $b): bool => $b->stok <= $b->stok_minimum)->values();

        return view('dashboard', [
            'isHead' => $user->hasRole(UserRole::KepalaBagianAset),
            'isBagianAset' => $user->hasRole(UserRole::BagianAset),
            'isAdminBidang' => $user->hasRole(UserRole::AdminBidang),
            'totalBarang' => $totalBarang,
            'stokKritisCount' => $stokKritisCount,
            'stokAmanCount' => $stokAmanCount,
            'totalSupplier' => $totalSupplier,
            'totalPenggunaAktif' => $totalPenggunaAktif,
            'barangs' => $barangs,
            'barangKritis' => $barangKritis,
        ]);
    }
}
