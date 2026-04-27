<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'description' => 'Novel tentang sepuluh anak sekolah pada sebuah pulau terpencil yang berjuang melawan keterbatasan dan meraih mimpi mereka.',
                'cover_image' => '1.svg',
            ],
            [
                'title' => 'Bumi',
                'author' => 'Tere Liye',
                'description' => 'Petualangan menakjubkan seorang gadis bernama Raib yang menemukan dunia paralel penuh dengan misteri dan keajaiban.',
                'cover_image' => '2.svg',
            ],
            [
                'title' => 'Ayat-Ayat Cinta',
                'author' => 'Habiburrahman El Shirazy',
                'description' => 'Kisah romantis dan spiritual seorang mahasiswa Indonesia di Al-Azhar menghadapi tantangan hidup dan cinta sejati.',
                'cover_image' => '3.svg',
            ],
            [
                'title' => 'Pergi',
                'author' => 'Tere Liye',
                'description' => 'Sebuah triologi epik yang mengisahkan perjalanan panjang Alif mengejar impian dan menemukan makna hidup sejati.',
                'cover_image' => '4.svg',
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manela',
                'description' => 'Refleksi filosofis modern yang menggabungkan kebijaksanaan kuno dengan kehidupan kontemporer untuk menemukan kebahagiaan sejati.',
                'cover_image' => '5.svg',
            ],
            [
                'title' => 'Matahari',
                'author' => 'Tere Liye',
                'description' => 'Kisah membangun sebuah desa yang maju dari nol dengan kerja keras, kepercayaan, dan visi yang jelas.',
                'cover_image' => '6.svg',
            ],
            [
                'title' => 'Negeri Para Bedebah',
                'author' => 'Tere Liye',
                'description' => 'Satir tajam tentang kehidupan modern dan kritik sosial yang dikemas dalam narasi menghibur dan menyentuh.',
                'cover_image' => '7.svg',
            ],
            [
                'title' => 'Sang Pemimpi',
                'author' => 'Andrea Hirata',
                'description' => 'Lanjutan Laskar Pelangi yang mengisahkan perjalanan dua anak bangsa mengejar pendidikan di Perancis.',
                'cover_image' => '8.svg',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
