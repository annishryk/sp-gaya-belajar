<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'name' => 'Annisa Haryoko',
            'username' => 'annisah',
            'email' => 'annisaharyoko@gmail.com',
            'password' => bcrypt('admin123'),
            'is_admin' => 1
        ]);

        Post::factory(20)->create();

        $this->call([
            CategorySeeder::class,
            PertanyaanSeeder::class,
            PilihanJawabanSeeder::class,
        ]);

        // Post::create([
        //     'title' => 'Judul Pertama',
        //     'slug' => 'judul-pertama',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam temporibus cupiditate maiores commodi doloribus cumque, dolor earum, explicabo quasi accusamus hic! Neque fuga aut maiores tempore reiciendis est quasi inventore ex, praesentium quae voluptates optio iste doloribus quisquam eaque obcaecati? Dolorum magni doloremque excepturi accusamus facere rem asperiores, quibusdam facilis?',
        //     'category_id' => 1,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Kedua',
        //     'slug' => 'judul-kedua',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam temporibus cupiditate maiores commodi doloribus cumque, dolor earum, explicabo quasi accusamus hic! Neque fuga aut maiores tempore reiciendis est quasi inventore ex, praesentium quae voluptates optio iste doloribus quisquam eaque obcaecati? Dolorum magni doloremque excepturi accusamus facere rem asperiores, quibusdam facilis?',
        //     'category_id' => 1,
        //     'user_id' => 2
        // ]);

        // Post::create([
        //     'title' => 'Judul Ketiga',
        //     'slug' => 'judul-ketiga',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam temporibus cupiditate maiores commodi doloribus cumque, dolor earum, explicabo quasi accusamus hic! Neque fuga aut maiores tempore reiciendis est quasi inventore ex, praesentium quae voluptates optio iste doloribus quisquam eaque obcaecati? Dolorum magni doloremque excepturi accusamus facere rem asperiores, quibusdam facilis?',
        //     'category_id' => 2,
        //     'user_id' => 1
        // ]);

        // Post::create([
        //     'title' => 'Judul Keempat',
        //     'slug' => 'judul-keempat',
        //     'excerpt' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.',
        //     'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam temporibus cupiditate maiores commodi doloribus cumque, dolor earum, explicabo quasi accusamus hic! Neque fuga aut maiores tempore reiciendis est quasi inventore ex, praesentium quae voluptates optio iste doloribus quisquam eaque obcaecati? Dolorum magni doloremque excepturi accusamus facere rem asperiores, quibusdam facilis?',
        //     'category_id' => 2,
        //     'user_id' => 2
        // ]);
    }
}
