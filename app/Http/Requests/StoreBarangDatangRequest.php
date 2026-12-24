<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

class StoreBarangDatangRequest extends FormRequest
{
    /**
     * The error bag used when validation fails so the create modal reopens automatically.
     *
     * @var string
     */
    protected $errorBag = 'createBarangDatang';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->is_active && $user->hasRole(UserRole::BagianAset);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nomor_transaksi' => [
                'required',
                'string',
                'max:50',
                'regex:/^BD-\d{4}-\d{3,}$/',
                'unique:barang_datang,nomor_transaksi',
            ],
            'tanggal_masuk' => ['required', 'date'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'nomor_dokumen' => ['required', 'string', 'max:100'],
            'barang_id' => ['required', 'integer', 'exists:barangs,id'],
            'jumlah_diterima' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom validation error messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nomor_transaksi.required' => 'Nomor transaksi wajib diisi.',
            'nomor_transaksi.regex' => 'Format nomor transaksi harus mengikuti pola BD-TAHUN-NOMOR (contoh: BD-2026-007).',
            'nomor_transaksi.unique' => 'Nomor transaksi sudah tercatat. Hindari pengiriman ulang form yang sama.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date' => 'Tanggal masuk tidak valid.',
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'supplier_id.exists' => 'Supplier yang dipilih tidak ditemukan.',
            'nomor_dokumen.required' => 'Nomor dokumen wajib diisi.',
            'barang_id.required' => 'Barang wajib dipilih.',
            'barang_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'jumlah_diterima.required' => 'Jumlah diterima wajib diisi.',
            'jumlah_diterima.integer' => 'Jumlah diterima harus berupa bilangan bulat.',
            'jumlah_diterima.min' => 'Jumlah diterima harus lebih besar dari 0.',
        ];
    }
}
