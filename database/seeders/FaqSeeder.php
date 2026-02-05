<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Bagaimana cara menyewa mainan?',
                'answer' => 'Pilih mainan yang diinginkan, masukkan ke keranjang, lakukan checkout, dan upload bukti pembayaran. Setelah diverifikasi, mainan akan dikirim.',
                'sort_order' => 1,
            ],
            [
                'question' => 'Berapa lama durasi sewa?',
                'answer' => 'Kami menyediakan opsi sewa harian (1-6 hari), mingguan (1-4 minggu), dan bulanan (1-3 bulan) sesuai kebutuhan Anda.',
                'sort_order' => 2,
            ],
            [
                'question' => 'Bagaimana jika mainan rusak?',
                'answer' => 'Kerusakan ringan akibat pemakaian normal tidak dikenakan biaya. Kerusakan berat akan dikenakan biaya perbaikan sesuai kondisi.',
                'sort_order' => 3,
            ],
            [
                'question' => 'Apakah bisa perpanjang sewa?',
                'answer' => 'Ya, Anda bisa perpanjang sewa dengan menghubungi customer support kami sebelum masa sewa berakhir.',
                'sort_order' => 4,
            ],
            [
                'question' => 'Area pengiriman mana saja?',
                'answer' => 'Saat ini kami melayani pengiriman untuk area Jabodetabek dengan gratis ongkir untuk pesanan minimal tertentu.',
                'sort_order' => 5,
            ],
            [
                'question' => 'Bagaimana cara pembayaran?',
                'answer' => 'Pembayaran dilakukan via transfer bank. Upload bukti transfer di halaman order, dan tim kami akan verifikasi dalam 1x24 jam.',
                'sort_order' => 6,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
