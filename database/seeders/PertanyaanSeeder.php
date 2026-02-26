<?php

namespace Database\Seeders;

use App\Models\Pertanyaan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PertanyaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pertanyaan = [
            ['teks' => 'Saya ingin mendatangi suatu tempat makan yang disarankan teman. Maka saya akan:'],
            ['teks' => 'Suatu situs internet memiliki video mengenai cara membuat suatu grafik khusus. Di situs itu ada orang yang sedang berbicara, ada daftar langkah pembuatan video, dan ada beberapa diagram. Saya paling memahami isi dari situs itu dengan cara:'],
            ['teks' => 'Saya ingin mengetahui lebih dalam mengenai suatu tur wisata yang saya rencanakan untuk liburan. Saya akan:'],
            ['teks' => 'Dalam memilih karir atau jurusan pendidikan, yang paling penting bagi saya adalah:'],
            ['teks' => 'Saat belajar, saya lebih memahami materi dengan:'],
            ['teks' => 'Jika saya ingin menabung lebih banyak dengan mempertimbangkan beberapa cara. Yang saya akan lakukan:'],
            ['teks' => 'Saya ingin mempelajari suatu jenis permainan kartu yang baru. Saya akan:'],
            ['teks' => 'Apabila saya mempunyai masalah dengan jantung. Saya lebih suka dokter yang menjelaskan dengan:'],
            ['teks' => 'Saya ingin mempelajari suatu program baru yang ada di komputer. Saya akan:'],
            ['teks' => 'Ketika belajar sesuatu dari internet, saya lebih menyukai:'],
            ['teks' => 'Jika saya ingin mempelajari suatu proyek kerja yang baru. Saya akan meminta:'],
            ['teks' => 'Saya ingin belajar cara memotret dengan lebih baik dan benar. Maka saya akan:'],
            ['teks' => 'Saya lebih suka pembicara yang dalam presentasinya menyampaikan dengan menggunakan:'],
            ['teks' => 'Saya baru saja menyelesaikan suatu lomba atau suatu ujian dan saya ingin umpan balik orang lain. Saya akan mengharapkan:'],
            ['teks' => 'Apabila saya tertarik dengan suatu rumah atau apartemen. Sebelum berkunjung saya akan:'],
            ['teks' => 'Saya akan merakit satu set meja kayu yang belum jadi. Saya paling mengerti jika:'],
        ];

        foreach ($pertanyaan as $p) {
            Pertanyaan::create($p);
        }
    }
}
