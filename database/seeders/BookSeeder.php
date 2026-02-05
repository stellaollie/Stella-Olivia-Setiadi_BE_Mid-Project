<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::insert([
            [
                'category_id' => 1,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'publisher' => 'Prentice Hall',
                'publication_year' => 2008,
                'stock' => 5,
                'cover_image' => null,
                'description' => 'Buku tentang writing code yang bersih.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1,
                'title' => 'Laravel Up & Running',
                'author' => 'Matt Stauffer',
                'isbn' => '9781491936085',
                'publisher' => 'OReilly',
                'publication_year' => 2019,
                'stock' => 3,
                'cover_image' => null,
                'description' => 'Belajar Laravel dari dasar sampai praktik.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
