<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Pertanyaan;
use App\Models\Jawaban;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PilihanJawabanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        $pertanyaan = Pertanyaan::all();

        $jawabans = [
            // Untuk pertanyaan 1
            [
                'pertanyaan_id' => 1,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Mencari tempat makan itu berdasarkan tempat lain di sekitar situ yang sudah saya tahu',
                'nilai_cf' => -0.5
            ],
            [
                'pertanyaan_id' => 1,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Bertanya pada teman yang tahu arah tempat makan itu',
                'nilai_cf' => 0.7
            ],
            [
                'pertanyaan_id' => 1,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Menuliskan alamat lengkap dan daftar belokan yang harus saya ingat',
                'nilai_cf' => 0.4
            ],
            [
                'pertanyaan_id' => 1,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Menggunakan peta yang menunjukkan lokasi dari tempat makan itu',
                'nilai_cf' => 0.6
            ],
            // Untuk pertanyaan 2
            [
                'pertanyaan_id' => 2,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Mengamati diagram petunjuknya',
                'nilai_cf' => 0.8
            ],
            [
                'pertanyaan_id' => 2,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Mendengar suara yang menjelaskan',
                'nilai_cf' => -0.4
            ],
            [
                'pertanyaan_id' => 2,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Membaca instruksi yang tertulis',
                'nilai_cf' => 0.7
            ],
            [
                'pertanyaan_id' => 2,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Melihat tindakan orangnya',
                'nilai_cf' => 0.6
            ],
            // Untuk pertanyaan 3
            [
                'pertanyaan_id' => 3,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Melihat detail kegiatan dan aktivitas yang akan dilakukan',
                'nilai_cf' => 0.6
            ],
            [
                'pertanyaan_id' => 3,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Melihat petanya dan mengamati lokasi-lokasi turnya',
                'nilai_cf' => 0.4
            ],
            [
                'pertanyaan_id' => 3,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Membaca perincian jadwal kegiatan tur tersebut',
                'nilai_cf' => 0.6
            ],
            [
                'pertanyaan_id' => 3,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Berbicara dengan pengelola atau peserta lain di tur itu',
                'nilai_cf' => -0.5
            ],
            // Untuk pertanyaan 4
            [
                'pertanyaan_id' => 4,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Aplikasi ilmu pada kondisi nyata yang dihadapi',
                'nilai_cf' => 0.6
            ],
            [
                'pertanyaan_id' => 4,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Berkomunikasi dengan orang dengan berdiskusi',
                'nilai_cf' => -0.4
            ],
            [
                'pertanyaan_id' => 4,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Pekerjaan yang memakai desain, peta, atau bagan',
                'nilai_cf' => -0.6
            ],
            [
                'pertanyaan_id' => 4,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Penggunaan kata yang tepat dalam komunikasi tertulis',
                'nilai_cf' => -0.4
            ],
            // Untuk pertanyaan 5
            [
                'pertanyaan_id' => 5,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Berdiskusi bersama teman ataupun guru',
                'nilai_cf' => 0.2
            ],
            [
                'pertanyaan_id' => 5,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Mencari pola tertentu',
                'nilai_cf' => 0.5
            ],
            [
                'pertanyaan_id' => 5,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Menggunakan contoh dan penerapan',
                'nilai_cf' => 0.5
            ],
            [
                'pertanyaan_id' => 5,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Membaca buku, artikel dan diktat',
                'nilai_cf' => 0.1
            ],
            // Untuk pertanyaan 6
            [
                'pertanyaan_id' => 6,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Mempertimbangkan contoh dari setiap cara penghematan berdasarkan kondisi keuangan saya',
                'nilai_cf' => 0.5
            ],
            [
                'pertanyaan_id' => 6,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Membaca brosur tertulis yang menjelaskan cara-cara berhemat secara detail',
                'nilai_cf' => -0.3
            ],
            [
                'pertanyaan_id' => 6,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Memakai grafik yang menunjukkan variasi pilihan dan jangka waktu yang dibutuhkan',
                'nilai_cf' => -0.3
            ],
            [
                'pertanyaan_id' => 6,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Bicara dengan ahli keuangan mengenai cara-cara berhemat yang bisa ditempuh',
                'nilai_cf' => 0.4
            ],
            // Untuk pertanyaan 7
            [
                'pertanyaan_id' => 7,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Melihat orang lain bermain sebelum saya ikut mencoba',
                'nilai_cf' => 0.5
            ],
            [
                'pertanyaan_id' => 7,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Mendengar penjelasan orang serta bertanya padanya',
                'nilai_cf' => -0.3
            ],
            [
                'pertanyaan_id' => 7,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Memakai diagram yang menjelaskan tahap, langkah dan strategi permainannya',
                'nilai_cf' => -0.5
            ],
            [
                'pertanyaan_id' => 7,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Membaca petunjuk tertulis pada permainan itu',
                'nilai_cf' => 0.4
            ],
            // Untuk pertanyaan 8
            [
                'pertanyaan_id' => 8,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Memberikan bacaan mengenai masalah yang saya hadapi',
                'nilai_cf' => 0.5
            ],
            [
                'pertanyaan_id' => 8,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Memakai alat peraga jantung untuk menunjukkan masalah yang saya hadapi',
                'nilai_cf' => -0.5
            ],
            [
                'pertanyaan_id' => 8,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Menguraikan masalah yang saya hadapi',
                'nilai_cf' => 0.7
            ],
            [
                'pertanyaan_id' => 8,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Menunjukkan diagram mengenai masalah yang saya hadapi',
                'nilai_cf' => 0.5
            ],
            // Untuk pertanyaan 9
            [
                'pertanyaan_id' => 9,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Membaca intruksi tertulis pada petunjuknya',
                'nilai_cf' => 0.7
            ],
            [
                'pertanyaan_id' => 9,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Bicara dengan orang yang paham tentang program itu',
                'nilai_cf' => 0.4
            ],
            [
                'pertanyaan_id' => 9,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Langsung mencoba dan belajar dari kesalahan',
                'nilai_cf' => 0.5
            ],
            [
                'pertanyaan_id' => 9,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Mengikuti diagram pada buku petunjuknya',
                'nilai_cf' => 0.5
            ],
            // Untuk pertanyaan 10
            [
                'pertanyaan_id' => 10,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Video cara melakukan atau membuat sesuatu',
                'nilai_cf' => 0.6
            ],
            [
                'pertanyaan_id' => 10,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Desain dan fitur visual yang menarik',
                'nilai_cf' => -0.2
            ],
            [
                'pertanyaan_id' => 10,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Uraian tertulis, daftar dan penjelasan yang menarik',
                'nilai_cf' => 0
            ],
            [
                'pertanyaan_id' => 10,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Situs dengan suara/podcast, siaran internet maupun wawancara',
                'nilai_cf' => 0.4
            ],
            // Untuk pertanyaan 11
            [
                'pertanyaan_id' => 11,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Diagram yang berisi tahap-tahap proyek itu lengkap dengan bagan berisi manfaat dan biayanya',
                'nilai_cf' => 0.6
            ],
            [
                'pertanyaan_id' => 11,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Laporan tertulis yang menjelaskan bagian utama proyek tersebut',
                'nilai_cf' => 0.4
            ],
            [
                'pertanyaan_id' => 11,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Kesempatan berdiskusi mengenai proyek tersebut',
                'nilai_cf' => -0.5
            ],
            [
                'pertanyaan_id' => 11,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Contoh-contoh proyek serupa yang sudah berhasil',
                'nilai_cf' => 0.6
            ],
            // Untuk pertanyaan 12
            [
                'pertanyaan_id' => 12,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Bertanya dan berdiskusi mengenai kamera dan fiturnya',
                'nilai_cf' => -0.4
            ],
            [
                'pertanyaan_id' => 12,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Membaca instruksi tertulis mengenai cara pemakaian kamera itu',
                'nilai_cf' => 0.5
            ],
            [
                'pertanyaan_id' => 12,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Melihat diagram yang menunjukkan komponen kamera itu',
                'nilai_cf' => -0.4
            ],
            [
                'pertanyaan_id' => 12,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Melihat contoh hasil yang baik dan yang jelek dari kamera itu',
                'nilai_cf' => 0.5
            ],
            // Untuk pertanyaan 13
            [
                'pertanyaan_id' => 13,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Peragaan, model peraga, atau kesempatan mencoba langsung',
                'nilai_cf' => 0.6
            ],
            [
                'pertanyaan_id' => 13,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Kesempatan tanya jawab, diskusi kelompok atau pembicara tamu',
                'nilai_cf' => 0.3
            ],
            [
                'pertanyaan_id' => 13,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Cetakan diktat, buku atau bacaan lain',
                'nilai_cf' => -0.3
            ],
            [
                'pertanyaan_id' => 13,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Diagram, bagan, peta atau grafik',
                'nilai_cf' => -0.5
            ],
            // Untuk pertanyaan 14
            [
                'pertanyaan_id' => 14,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Umpan balik yang berisi contoh-contoh dari yang saya kerjakan',
                'nilai_cf' => 0.6
            ],
            [
                'pertanyaan_id' => 14,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Umpan balik berupa penjelasan tertulis mengenai hasil pekerjaan saya',
                'nilai_cf' => 0
            ],
            [
                'pertanyaan_id' => 14,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Umpan balik yang disampaikan langsung kepada saya',
                'nilai_cf' => -0.4
            ],
            [
                'pertanyaan_id' => 14,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Umpan balik dalam bentuk grafik mengenai hasil pekerjaan saya',
                'nilai_cf' => -0.4
            ],
            // Untuk pertanyaan 15
            [
                'pertanyaan_id' => 15,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Melihat video rumah atau apartemen itu',
                'nilai_cf' => 0.6
            ],
            [
                'pertanyaan_id' => 15,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Berdiskusi dengan pemiliknya',
                'nilai_cf' => 0.4
            ],
            [
                'pertanyaan_id' => 15,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Keterangan tertulis mengenai kamar-kamar dan fiturnya',
                'nilai_cf' => 0.5
            ],
            [
                'pertanyaan_id' => 15,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Denah ruangan dan peta area sekitarnya',
                'nilai_cf' => -0.4
            ],
            // Untuk pertanyaan 16
            [
                'pertanyaan_id' => 16,
                'category_id' => $categories->where('name', 'Visual')->first()->id,
                'teks' => 'Mengikuti diagram instruksi yang dilampirkan',
                'nilai_cf' => -0.4
            ],
            [
                'pertanyaan_id' => 16,
                'category_id' => $categories->where('name', 'Auditory')->first()->id,
                'teks' => 'Mendengar saran dari orang yang pernah merakitnya',
                'nilai_cf' => 0.3
            ],
            [
                'pertanyaan_id' => 16,
                'category_id' => $categories->where('name', 'Read/Write')->first()->id,
                'teks' => 'Membaca penjelasan tertulis yang dilampirkan',
                'nilai_cf' => 0.4
            ],
            [
                'pertanyaan_id' => 16,
                'category_id' => $categories->where('name', 'Kinesthetic')->first()->id,
                'teks' => 'Menonton video orang merakit meja yang serupa',
                'nilai_cf' => 0.7
            ],


            // Tambahkan pilihan jawaban untuk pertanyaan lainnya di sini
        ];

        foreach ($jawabans as $jawaban) {
            Jawaban::create($jawaban);
        }
    }
}
