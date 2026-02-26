<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Visual',
                'slug' => 'visual',
                'deskripsi' => 'Lebih suka belajar dengan melihat gambar, diagram, atau video'
            ],
            [
                'name' => 'Auditory',
                'slug' => 'auditory',
                'deskripsi' => 'Lebih suka belajar dengan mendengarkan penjelasan atau diskusi'
            ],
            [
                'name' => 'Read/Write',
                'slug' => 'readwrite',
                'deskripsi' => 'Lebih suka belajar dengan membaca dan menulis'
            ],
            [
                'name' => 'Kinesthetic',
                'slug' => 'kinesthetic',
                'deskripsi' => 'Lebih suka belajar dengan praktek atau pengalaman langsung'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
