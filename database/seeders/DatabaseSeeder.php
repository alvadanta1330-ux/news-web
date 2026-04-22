<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\News;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user admin
        $user = User::firstOrCreate(
            ['email' => 'admin@newsweb.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        // Buat kategori
        $categories = ['Teknologi', 'Politik', 'Olahraga', 'Hiburan', 'Kesehatan'];
        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }

        // Buat berita contoh
        $cat = Category::first();
        News::firstOrCreate(
            ['slug' => 'berita-pertama-123'],
            [
                'title'        => 'Berita Pertama',
                'content'      => 'Ini adalah konten berita pertama yang lengkap.',
                'excerpt'      => 'Ringkasan berita pertama.',
                'category_id'  => $cat->id,
                'author_id'    => $user->id,
                'status'       => 'published',
                'published_at' => now(),
            ]
        );
    }
}
