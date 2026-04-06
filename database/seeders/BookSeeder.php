<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'judul' => 'Aku anak Soleh',
                'penulis' => 'F. Scott Fitzgerald',
                'genre' => 'Classic',
                'color' => 'from-blue-400 to-indigo-600',
                'stok' => 5,
                'penerbit' => 'Scribner',
                'tahun_terbit' => 1925,
                'jumlah_halaman' => 180,
                'deskripsi' => 'Novel ikon Amerika ini mengisahkan Jay Gatsby yang misterius dan obsesinya terhadap Daisy Buchanan di era Jazz tahun 1920-an. Karya Fitzgerald mengeksplorasi tema kekayaan, kelas sosial, dan impian Amerika yang megah namun rapuh. Diceritakan melalui sudut pandang Nick Carraway, novel ini menggambarkan kehidupan mewah dan kemerosotan moral di Long Island.',
            ],
            [
                'judul' => 'To Kill a Mockingbird',
                'penulis' => 'Harper Lee',
                'genre' => 'Fiction',
                'color' => 'from-emerald-400 to-teal-600',
                'stok' => 4,
                'penerbit' => 'J. B. Lippincott & Co.',
                'tahun_terbit' => 1960,
                'jumlah_halaman' => 281,
                'deskripsi' => 'Novel klasik pemenang Pulitzer ini berkisah tentang Atticus Finch, seorang pengacara di Alabama yang membela seorang pria kulit hitam yang dituduh memperkosa seorang wanita kulit putih. Diceritakan melalui mata Scout Finch yang masih anak-anak, buku ini mengeksplorasi ketidakadilan rasial, kehilangan innocence, dan keberanian moral di Amerika Selatan masa 1930-an.',
            ],
            [
                'judul' => '1984',
                'penulis' => 'George Orwell',
                'genre' => 'Dystopia',
                'color' => 'from-slate-500 to-gray-700',
                'stok' => 6,
                'penerbit' => 'Secker & Warburg',
                'tahun_terbit' => 1949,
                'jumlah_halaman' => 328,
                'deskripsi' => 'Sebuah masterpiece dystopia yang menggambarkan masyarakat totaliter di bawah pengawasan ketat penguasa yang disebut "Big Brother". Winston Smith, pegawai Kementerian Kebenaran, secara diam-diam memberontak melawan sistem yang memalsukan sejarah dan mengendalikan pikiran. Novel ini memperkenalkan konsep "doublethink", "Newspeak", dan "thoughtcrime" yang hingga kini masih relevan.',
            ],
            [
                'judul' => 'Pride and Prejudice',
                'penulis' => 'Jane Austen',
                'genre' => 'Romance',
                'color' => 'from-rose-400 to-pink-600',
                'stok' => 3,
                'penerbit' => 'T. Egerton',
                'tahun_terbit' => 1813,
                'jumlah_halaman' => 432,
                'deskripsi' => 'Kisah cinta yang tak lekang waktu antara Elizabeth Bennet yang cerdas dan Mr. Darcy yang angkuh. Jane Austen dengan tajam dan penuh humor mengkritisi norma sosial Inggris abad ke-19, termasuk tekanan pernikahan bagi perempuan dari keluarga menengah. Novel ini merupakan karya terbaik Austen yang menggabungkan romansa, satire sosial, dan karakter yang kaya dimensi.',
            ],
            [
                'judul' => 'The Alchemist',
                'penulis' => 'Paulo Coelho',
                'genre' => 'Adventure',
                'color' => 'from-amber-400 to-orange-500',
                'stok' => 7,
                'penerbit' => 'HarperOne',
                'tahun_terbit' => 1988,
                'jumlah_halaman' => 197,
                'deskripsi' => 'Novel inspirasional karya Paulo Coelho tentang perjalanan seorang gembala muda bernama Santiago yang meninggalkan Spanyol menuju Mesir untuk menemukan harta karun. Di sepanjang perjalanan, ia belajar tentang "Legenda Pribadi" dan mendengarkan hatinya. Novel ini diterjemahkan ke lebih dari 80 bahasa dan menjadi salah satu buku terlaris sepanjang masa.',
            ],
            [
                'judul' => 'Harry Potter & Sorcerer Stone',
                'penulis' => 'J.K. Rowling',
                'genre' => 'Fantasy',
                'color' => 'from-purple-400 to-violet-600',
                'stok' => 5,
                'penerbit' => 'Bloomsbury',
                'tahun_terbit' => 1997,
                'jumlah_halaman' => 309,
                'deskripsi' => 'Buku pertama dari seri Harry Potter yang fenomenal. Kisah dimulai saat Harry Potter, anak yatim piatu yang tinggal bersama paman dan bibinya, mengetahui bahwa dirinya adalah seorang penyihir. Ia kemudian masuk ke Sekolah Sihir Hogwarts dan menemukan persahabatan, petualangan, serta misteri tentang masa lalu dan musuh terbesarnya, Lord Voldemort.',
            ],
            [
                'judul' => 'The Catcher in the Rye',
                'penulis' => 'J.D. Salinger',
                'genre' => 'Literary',
                'color' => 'from-cyan-400 to-sky-600',
                'stok' => 4,
                'penerbit' => 'Little, Brown and Company',
                'tahun_terbit' => 1951,
                'jumlah_halaman' => 277,
                'deskripsi' => 'Novel bildungsroman yang ikonik tentang Holden Caulfield, remaja 16 tahun yang diekspulsi dari sekolahnya dan mengembara di New York City. Diceritakan dalam gaya naratif yang khas dan jujur, Holden berjuang dengan keaslian, kesepian, dan transisi menuju kedewasaan. Novel ini telah menjadi simbol pemberontakan dan pencarian jati diri bagi generasi muda.',
            ],
            [
                'judul' => 'Brave New World',
                'penulis' => 'Aldous Huxley',
                'genre' => 'Sci-Fi',
                'color' => 'from-lime-400 to-green-600',
                'stok' => 6,
                'penerbit' => 'Chatto & Windus',
                'tahun_terbit' => 1932,
                'jumlah_halaman' => 311,
                'deskripsi' => 'Novel fiksi ilmiah yang menggambarkan masyarakat di masa depan yang tampak sempurna namun kehilangan kemanusiaannya. Dalam "Dunia Baru" karya Huxley, manusia diproduksi secara massal, dikondisikan sejak lahir, dan dikendalikan melalui obat kebahagiaan bernama Soma. Bernard Marx, salah satu warga Dunia Baru, mulai mempertanyakan sistem ini ketika bertemu dengan "Manusia Liar" dari reservasi.',
            ],
        ];

        foreach ($books as $book) {
            DB::table('books')->insert(array_merge($book, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
