<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slider;
use App\Models\Event;
use App\Models\Book;
use App\Models\PopularBook;

class HomeSeeder extends Seeder
{
    public function run()
    {
        // Sliders
        $sliders = [
            ['title'=>'Mulai Membaca',
             'description'=>'Temukan Novel Dan Komik Seru.',
             'image_url'=>'https://static0.gamerantimages.com/wordpress/wp-content/uploads/2024/01/best-historical-romance-manhwas.jpg'],
            ['title'=>'Jadi Penulis',
             'description'=>'Bagikan Cerita Kamu Kepada Dunia!.', 
             'image_url'=>'https://nettoon.one/wp-content/uploads/2024/05/The-Enigmatic-Allure-Why-Columbina-is-Genshin-Impacts-Most-Anticipated-Harbinger-4.jpg'],
            ['title'=>'Lihat Event',
             'description'=>'Ikuti Event Dan Dapatkan Hadiah Menarik.',
              'image_url'=>'https://i.pinimg.com/736x/a2/31/99/a2319978df73f52194cab48233656acc.jpg'],
        ];
        foreach($sliders as $slider){
            Slider::create($slider);
        }

        // --- Events ---
        $events = [
            ['title'=>'Peluncuran Webcomic Terbaru','image_url'=>'https://static1.srcdn.com/wordpress/wp-content/uploads/2024/01/best-revenge-manhwa-featuring-roxana-and-characters-from-priscilla-s-marriage-proposal-and.jpg?q=70&fit=contain&w=1200&h=628&dpr=1','description'=>'Acara peluncuran webcomic terbaru yang penuh kejutan dan visual memukau. Temui kreator di balik kisah menarik ini dan dapatkan sneak peek eksklusif!'],
            ['title'=>'Kreasikan imajinasi mu','image_url'=>'https://www.clipstudio.net/wp-content/uploads/2019/12/0071_000_en-us-475x237.jpg','description'=>'Workshop seru untuk menuangkan ide dan imajinasi kamu lewat gambar digital. Dipandu oleh ilustrator profesional dengan teknik dan tips menarik.'],
            ['title'=>'Workshop Komik & Webtoon','image_url'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTNnu42Ft8QkFpOx1jbmXNbAIAHPGtXYEav8g&s','description'=>'Pelatihan pembuatan komik dan webtoon mulai dari ide, naskah, hingga visual storytelling. Cocok untuk pemula maupun kreator berpengalaman.'],
            ['title'=>'Meet and Greet Penulis','image_url'=>'https://static.republika.co.id/uploads/images/inpicture_slide/penulis-darwis-tere-liye-memberikan-motivasi-bagi-generasi-muda-_170618202212-845.jpg','description'=>'Kesempatan langka untuk bertemu langsung dengan penulis terkenal! Dapatkan tanda tangan, foto, dan dengarkan kisah inspiratif dari perjalanan menulis mereka.'],
        ];
        foreach($events as $event){
            Event::create($event);
        }

        // --- Books ---
        $books = [
            [
                "title" => "Whispers of the Autumn Rain",
                "author" => "Elena Rowe",
                "synopsis" => "Kisah tentang seorang gadis yang menemukan makna kehidupan di sebuah desa saat hujan musim gugur yang terus turun membasahi kesepiannya.",
                "image_url" => "https://m.media-amazon.com/images/I/81YWKSYXfcL._UF1000,1000_QL80_.jpg"
            ],
            [
                "title" => "Letters to the Forgotten",
                "author" => "Nathaniel Grey",
                "synopsis" => "Sepuluh surat misterius membawa seorang pemuda dalam perjalanan mencari kebenaran tentang keluarganya yang telah lama hilang.",
                "image_url" => "https://m.media-amazon.com/images/I/91WzibqOMxL._UF1000,1000_QL80_.jpg"
            ],
            [
                "title" => "The Secret Library",
                "author" => "Isabelle Crane",
                "synopsis" => "Seorang pustakawan muda menemukan pintu tersembunyi menuju dunia lain melalui sebuah rak tua di perpustakaan tempat ia bekerja.",
                "image_url" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1693388069i/195830850.jpg"
            ],
            [
                "title" => "Echoes of the Silent Hills",
                "author" => "Michael Rivers",
                "synopsis" => "Sekelompok sahabat kembali ke kota masa kecil mereka hanya untuk menemukan rahasia kelam yang selama ini tersembunyi di balik bukit sunyi.",
                "image_url" => "https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1578054075i/50260404.jpg"
            ],
            [
                "title" => "A Garden of Lost Dreams",
                "author" => "Sophia Mendez",
                "synopsis" => "Di tengah kebun tua, seorang wanita menemukan diary lama yang mengubah pandangannya tentang cinta dan pengampunan.",
                "image_url" => "https://m.media-amazon.com/images/I/81je4tH1zZL.jpg"
            ],
            [
                "title" => "Beyond the Midnight Sky",
                "author" => "Liam Hart",
                "synopsis" => "Petualangan seorang astronot muda yang terjebak dalam misi luar angkasa misterius dan menemukan pesan dari masa depan.",
                "image_url" => "https://m.media-amazon.com/images/I/91jzksxpoKL._UF1000,1000_QL80_.jpg"
            ],
        ];
        foreach($books as $book){
            Book::create($book);
        }

        // --- Popular Books ---
        $popularBooks = [
            [
                "title"=>"The Way to Protect the Female Lead’s Older Brother",
                "author"=>"Kin",
                "description"=>"Roxana harus bertahan hidup dalam keluarga pembunuh sambil melindungi Cassis, kakak tokoh utama wanita.",
                "image_url"=>"https://ih1.redbubble.net/image.5222232486.6835/flat,750x,075,f-pad,750x1000,f8f8f8.jpg"
            ],
            [
                "title"=>"Who Made Me a Princess",
                "author"=>"Plutus, Spoon",
                "description"=>"Anthanasia terlahir kembali sebagai putri yang akan dieksekusi, berjuang untuk mengubah takdir tragisnya.",
                "image_url"=>"https://m.media-amazon.com/images/I/91JPNTRGxXL.jpg"
            ],
            [
                "title"=>"The Remarried Empress",
                "author"=>"Alphatart, Sumpul",
                "description"=>"Kisah Navier, sang permaisuri yang memilih untuk bercerai dan menikah lagi untuk mempertahankan harga dirinya.",
                "image_url"=>"https://m.media-amazon.com/images/I/91igT5SUjUL.jpg"
            ],
            [
                "title"=>"Your Throne",
                "author"=>"SAM",
                "description"=>"Persaingan dua wanita kuat dalam politik kerajaan, saling bersaing untuk mempertahankan kekuatan.",
                "image_url"=>"https://cdn.mangaupdates.com/image/i490038.jpg"
            ],
            [
                "title"=>"Death Is The Only Ending for The Villainess",
                "author"=>"Gwon Gyeoeul",
                "description"=>"Terjebak dalam dunia game otome sebagai penjahat yang ditakdirkan mati, Penelope berusaha bertahan hidup.",
                "image_url"=>"https://www.anime-planet.com/images/manga/covers/death-is-the-only-ending-for-the-villainess-49306.jpg?t=1588298843"
            ],
            [
                "title"=>"The Villainess is a Marionette",
                "author"=>"Han Yi Rim",
                "description"=>"Kaisar wanita yang bangkit kembali untuk merebut kekuasaan dan membalas dendam pada mereka yang menghancurkannya.",
                "image_url"=>"https://m.media-amazon.com/images/I/91sW194GKUL._UF1000,1000_QL80_.jpg"
            ],
            [
                "title"=>"Revenge girl",
                "author"=>"Lee yone",
                "description"=>"Gadis yang kembali untuk balas dendam setelah dikhianati, membawa luka lama dan amarah yang membara.",
                "image_url"=>"https://n26.mbxma.org/thumb/W600/ampi/958/95813232cd3ca650d3ffb89e13293bceb20f5694_1836_2633_620702.jpeg"
            ],
            [
                "title"=>"Muse on fame",
                "author"=>"Ryu Hyang",
                "description"=>"Yumyeong adalah seorang aktris rookie yang gigih mengejar ketenaran meski penuh rintangan dan intrik industri hiburan. Dengan keteguhan dan aktingnya yang tulus, Yumyeong berjuang meraih tempat di dunia hiburan yang penuh persaingan.",
                "image_url"=>"https://comicthumb-phinf.pstatic.net/20240118_126/pocket_1705553049129qB0fl_JPEG/%B9%C2%C1%EE%BF%C2%C0%AF%B8%ED_%C6%F7%BD%BA%C5%CD%BD%E6%B3%D7%C0%CF1_%BF%F8%BA%BB.jpg"
            ],
            [
                "title"=>"A Stepmother’s Märchen",
                "author"=>"ORKA",
                "description"=>"Shuri berusaha menjadi ibu tiri yang baik untuk anak-anak yang membencinya dalam perjuangan istana.",
                "image_url"=>"https://i.gr-assets.com/images/S/compressed.photo.goodreads.com/hostedimages/1719966557i/35688930._SY540_.jpg"
            ],
            [
                "title"=>"The Villainess Turns the Hourglass",
                "author"=>"SANSOBEE",
                "description"=>"Arias kembali ke masa lalu setelah mati dan menggunakan jam pasir untuk membalas dendam pada mereka yang mengkhianatinya.",
                "image_url"=>"https://store.crunchyroll.com/on/demandware.static/-/Sites-crunchyroll-master-catalog/default/dw4456cf87/images/9798400903403_the-villainess-turns-the-hourglass-manhwa-volume-8_1.jpg"
            ],
            [
                "title"=>"The Reason Why Raeliana Ended Up at the Duke’s Mansion",
                "author"=>"Milcha",
                "description"=>"Raeliana reinkarnasi dalam novel dan bekerja sama dengan Duke untuk bertahan hidup.",
                "image_url"=>"https://external-preview.redd.it/1VZCkZwXPom2xd6Rj5dLnYSyEd7EH2VQB2t6HVVHkgE.jpg?auto=webp&s=6a758b4777cf3ef8a96910cf4a945c9e2e2042d0"
            ],
            [
                "title"=>"I’ll Be The Matriarch In This Life",
                "author"=>"Kim Roah",
                "description"=>"Florentia kembali ke masa lalu untuk menjadi kepala keluarga Lombardi setelah kematiannya yang tragis.",
                "image_url"=>"https://i.redd.it/71jwp6xa1usa1.jpg"
            ],
        ];
        foreach($popularBooks as $book){
            PopularBook::create($book);
        }
    }
}
