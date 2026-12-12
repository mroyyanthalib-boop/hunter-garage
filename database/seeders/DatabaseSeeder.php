<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@huntergarage.local'],
            ['name' => 'Admin Hunter Garage', 'password' => Hash::make('password123'), 'role' => 'admin', 'is_active' => true]
        );

        User::updateOrCreate(
            ['email' => 'pembina@huntergarage.local'],
            ['name' => 'Pembina Hunter Garage', 'password' => Hash::make('password123'), 'role' => 'pembina', 'is_active' => true]
        );

        if (DB::table('spareparts')->count() === 0) {
            DB::table('spareparts')->insert([
                ['kode_sku' => 'SP-OLI-001', 'nama_sparepart' => 'Oli Mesin MPX2 0.8L', 'kategori' => 'Oli', 'merk' => 'AHM', 'tipe_kendaraan' => 'Beat / Vario / Scoopy', 'lokasi_rak' => 'RAK-A1', 'satuan' => 'botol', 'stok_minimum' => 5, 'harga_modal' => 42000, 'harga_jual' => 55000, 'stok' => 20, 'created_at' => now(), 'updated_at' => now()],
                ['kode_sku' => 'SP-KMP-002', 'nama_sparepart' => 'Kampas Rem Depan', 'kategori' => 'Pengereman', 'merk' => 'Nissin', 'tipe_kendaraan' => 'Vario 125 / 150', 'lokasi_rak' => 'RAK-B2', 'satuan' => 'set', 'stok_minimum' => 4, 'harga_modal' => 48000, 'harga_jual' => 65000, 'stok' => 12, 'created_at' => now(), 'updated_at' => now()],
                ['kode_sku' => 'SP-BUS-003', 'nama_sparepart' => 'Busi Iridium', 'kategori' => 'Pengapian', 'merk' => 'NGK', 'tipe_kendaraan' => 'NMAX / Aerox', 'lokasi_rak' => 'RAK-A3', 'satuan' => 'pcs', 'stok_minimum' => 6, 'harga_modal' => 65000, 'harga_jual' => 85000, 'stok' => 4, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (DB::table('jasa_servis')->count() === 0) {
            DB::table('jasa_servis')->insert([
                ['kode_jasa' => 'JS-001', 'nama_jasa' => 'Servis Ringan & Tune Up', 'tarif' => 50000, 'estimasi_menit' => 45, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
                ['kode_jasa' => 'JS-002', 'nama_jasa' => 'Ganti Oli & Cek Rem', 'tarif' => 20000, 'estimasi_menit' => 20, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
                ['kode_jasa' => 'JS-003', 'nama_jasa' => 'Servis CVT Lengkap', 'tarif' => 65000, 'estimasi_menit' => 60, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (DB::table('mekaniks')->count() === 0) {
            DB::table('mekaniks')->insert([
                ['nama' => 'Rizky Pratama', 'no_hp' => '081255001101', 'spesialisasi' => 'Mesin & Injeksi', 'komisi_per_servis' => 15000, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
                ['nama' => 'Fajar Hidayat', 'no_hp' => '081255001102', 'spesialisasi' => 'CVT & Kaki-kaki', 'komisi_per_servis' => 15000, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        if (DB::table('suppliers')->count() === 0) {
            DB::table('suppliers')->insert([
                ['nama_supplier' => 'PT Borneo Part Motor', 'kontak' => '08115009988', 'alamat' => 'Banjarbaru, Kalimantan Selatan', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}