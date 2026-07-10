<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\Buku;

class DataDummySeeder extends Seeder
{
    public function run(): void
    {
        // Data Anggota
        $anggotas = [
            ['nama' => 'Andi Pratama', 'alamat' => 'Jl. Merdeka No.10, Jakarta', 'no_hp' => '081234567890', 'email' => 'andi@example.com'],
            ['nama' => 'Budi Santoso', 'alamat' => 'Jl. Sudirman No.20, Bandung', 'no_hp' => '082345678901', 'email' => 'budi@example.com'],
            ['nama' => 'Citra Dewi', 'alamat' => 'Jl. Diponegoro No.5, Surabaya', 'no_hp' => '083456789012', 'email' => 'citra@example.com'],
            ['nama' => 'Dian Permata', 'alamat' => 'Jl. Thamrin No.15, Medan', 'no_hp' => '084567890123', 'email' => 'dian@example.com'],
            ['nama' => 'Eko Wijaya', 'alamat' => 'Jl. Gatot Subroto No.25, Semarang', 'no_hp' => '085678901234', 'email' => 'eko@example.com'],
            ['nama' => 'Fani Rahma', 'alamat' => 'Jl. Ahmad Yani No.8, Yogyakarta', 'no_hp' => '086789012345', 'email' => 'fani@example.com'],
            ['nama' => 'Gilang Saputra', 'alamat' => 'Jl. Pemuda No.30, Malang', 'no_hp' => '087890123456', 'email' => 'gilang@example.com'],
            ['nama' => 'Hana Safira', 'alamat' => 'Jl. Veteran No.12, Palembang', 'no_hp' => '088901234567', 'email' => 'hana@example.com'],
            ['nama' => 'Irfan Hakim', 'alamat' => 'Jl. MT Haryono No.18, Makassar', 'no_hp' => '089012345678', 'email' => 'irfan@example.com'],
            ['nama' => 'Joko Susilo', 'alamat' => 'Jl. Urip Sumoharjo No.7, Balikpapan', 'no_hp' => '080123456789', 'email' => 'joko@example.com'],
            ['nama' => 'Kiki Amelia', 'alamat' => 'Jl. Raya Bogor No.3, Depok', 'no_hp' => '081987654321', 'email' => 'kiki@example.com'],
            ['nama' => 'Lutfi Hasan', 'alamat' => 'Jl. Kaliurang No.9, Sleman', 'no_hp' => '082345670912', 'email' => 'lutfi@example.com'],
        ];

        foreach ($anggotas as $data) {
            Anggota::create($data);
        }

        // Data Buku
        $bukus = [
            ['kode_buku' => 'BK001', 'judul' => 'Belajar Laravel 11', 'penulis' => 'John Doe', 'penerbit' => 'Gramedia', 'tahun' => 2025, 'stok' => 5],
            ['kode_buku' => 'BK002', 'judul' => 'Mastering Bootstrap 5', 'penulis' => 'Jane Smith', 'penerbit' => 'Erlangga', 'tahun' => 2024, 'stok' => 3],
            ['kode_buku' => 'BK003', 'judul' => 'Panduan MySQL', 'penulis' => 'Ahmad Fauzi', 'penerbit' => 'Andi Offset', 'tahun' => 2023, 'stok' => 4],
            ['kode_buku' => 'BK004', 'judul' => 'Dasar-Dasar PHP', 'penulis' => 'Rina Nur', 'penerbit' => 'Informatika', 'tahun' => 2022, 'stok' => 0],
            ['kode_buku' => 'BK005', 'judul' => 'Algoritma Pemrograman', 'penulis' => 'Bambang Irawan', 'penerbit' => 'Graha Ilmu', 'tahun' => 2021, 'stok' => 6],
            ['kode_buku' => 'BK006', 'judul' => 'Framework CodeIgniter', 'penulis' => 'Dian Sastro', 'penerbit' => 'Elex Media', 'tahun' => 2023, 'stok' => 2],
            ['kode_buku' => 'BK007', 'judul' => 'JavaScript Modern', 'penulis' => 'Sari Dewi', 'penerbit' => 'Penerbit Andi', 'tahun' => 2024, 'stok' => 7],
            ['kode_buku' => 'BK008', 'judul' => 'CSS Grid & Flexbox', 'penulis' => 'Rudi Hartono', 'penerbit' => 'Buku Seru', 'tahun' => 2025, 'stok' => 3],
            ['kode_buku' => 'BK009', 'judul' => 'Database PostgreSQL', 'penulis' => 'Indah Permata', 'penerbit' => 'Informatika', 'tahun' => 2022, 'stok' => 1],
            ['kode_buku' => 'BK010', 'judul' => 'Web API dengan Laravel', 'penulis' => 'Fahmi Idris', 'penerbit' => 'Gramedia', 'tahun' => 2025, 'stok' => 4],
            ['kode_buku' => 'BK011', 'judul' => 'Pengantar UI/UX', 'penulis' => 'Nadia Putri', 'penerbit' => 'Erlangga', 'tahun' => 2023, 'stok' => 5],
            ['kode_buku' => 'BK012', 'judul' => 'Manajemen Proyek IT', 'penulis' => 'Galih Pranowo', 'penerbit' => 'Graha Ilmu', 'tahun' => 2021, 'stok' => 2],
        ];

        foreach ($bukus as $data) {
            Buku::create($data);
        }
    }
}