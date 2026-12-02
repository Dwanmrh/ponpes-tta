<?php

namespace Database\Seeders;

use App\Enums\JenisMutasi;
use App\Models\ProgramDonasi;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk melihat tampilan program donasi di lokal.
 * Bukan data asli pesantren; hapus sebelum website dipakai sungguhan.
 */
class ContohDonasiSeeder extends Seeder
{
    public function run(): void
    {
        $karpet = ProgramDonasi::query()->updateOrCreate(['slug' => 'karpet-baru'], [
            'judul' => 'Karpet baru untuk pesantren',
            'ringkasan' => 'Contoh program: mengganti karpet ruang mengaji yang sudah usang.',
            'cerita' => "Contoh cerita program. Di sini pengurus menjelaskan kenapa karpet perlu diganti, untuk ruangan apa, dan berapa yang dibutuhkan.\n\nSemua angka di halaman ini hanya contoh tampilan.",
            'target' => 15_000_000,
            'urutan' => 1,
        ]);

        $cabang = ProgramDonasi::query()->updateOrCreate(['slug' => 'pembangunan-cabang'], [
            'judul' => 'Pembangunan lokasi cabang',
            'ringkasan' => 'Contoh program: membangun lokasi cabang untuk menampung santri baru.',
            'cerita' => 'Contoh cerita program. Semua angka di halaman ini hanya contoh tampilan.',
            'target' => 250_000_000,
            'urutan' => 2,
        ]);

        foreach ([$karpet, $cabang] as $program) {
            $program->mutasi()->delete();
            $program->kabar()->delete();
        }

        $karpet->mutasi()->createMany([
            ['tanggal' => '2026-11-02', 'jenis' => JenisMutasi::Masuk, 'keterangan' => 'Contoh donasi masuk', 'jumlah' => 5_000_000],
            ['tanggal' => '2026-11-10', 'jenis' => JenisMutasi::Masuk, 'keterangan' => 'Contoh donasi masuk', 'jumlah' => 4_000_000],
            ['tanggal' => '2026-11-20', 'jenis' => JenisMutasi::Keluar, 'keterangan' => 'Contoh: uang muka pembelian karpet', 'jumlah' => 3_000_000],
        ]);

        $karpet->kabar()->create([
            'tanggal' => '2026-11-21',
            'judul' => 'Contoh kabar: karpet sudah dipesan',
            'isi' => 'Contoh kabar terbaru. Pengurus bisa menambahkan foto dan keterangan singkat.',
        ]);

        $cabang->mutasi()->create(['tanggal' => '2026-11-15', 'jenis' => JenisMutasi::Masuk, 'keterangan' => 'Contoh donasi masuk', 'jumlah' => 62_500_000]);
    }
}
