<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@kitabxana.az')->first() ?? new User();
        $admin->forceFill([
            'name' => 'Admin',
            'email' => 'admin@kitabxana.az',
            'password' => Hash::make('admin12345'),
            'is_admin' => true,
        ])->save();

        // [başlıq, müəllif, janr, il, səhifə, fon rəngi, yazı rəngi, populyar?, təsvir]
        $books = [
            ['Kimyager', 'Paulo Coelho', 'Fantastika', 1988, 208, '#c8541f', '#fff1d6', true, 'Çoban Santyaqo xəzinə axtarışında səhradan keçir və öz taleyinin əslində nə olduğunu öyrənir.'],
            ['Gecəyarısı Kitabxanası', 'Matt Haig', 'Fantastika', 2020, 304, '#14213d', '#f2c14e', true, 'Nora həyat ilə ölüm arasındakı kitabxanada hər kitabın başqa bir həyatı saxladığını kəşf edir.'],
            ['Cinayət və Cəza', 'Fyodor Dostoyevski', 'Klassik', 1866, 576, '#2b1b17', '#d9b26f', true, 'Yoxsul tələbə Raskolnikov cinayət törədir və vicdanının ağırlığı altında əzilir.'],
            ['Qardaşlar Karamazov', 'Fyodor Dostoyevski', 'Klassik', 1880, 824, '#3d2c2e', '#e8c9a0', false, 'Bir ailənin üç qardaşı inam, şübhə və günah haqqında böyük sualları açır.'],
            ['Yeraltından Qeydlər', 'Fyodor Dostoyevski', 'Fəlsəfə', 1864, 180, '#1d2a2a', '#c9d6c3', false, 'Cəmiyyətdən təcrid olunmuş bir adamın acı və dürüst daxili monoloqu.'],
            ['Ağ Gecələr', 'Fyodor Dostoyevski', 'Romantik', 1848, 96, '#e8e1d0', '#2d3a4a', false, 'Peterburq gecələrində bir xəyalpərəstin qısa və kövrək sevgi hekayəsi.'],
            ['Dorian Qreyin Portreti', 'Oscar Wilde', 'Klassik', 1890, 254, '#4a1c2b', '#e6c27a', true, 'Dorian yaşlanmır, amma hər günahı onun portretində iz buraxır.'],
            ['Balaca Şahzadə', 'Antoine de Saint-Exupéry', 'Uşaq', 1943, 96, '#2f5d8a', '#fdf0c0', true, 'Başqa planetdən gələn balaca oğlan pilota sevgi və dostluq haqqında danışır.'],
            ['1984', 'George Orwell', 'Distopiya', 1949, 328, '#6b1f1f', '#f1e6d0', true, 'Hər addımı izlənən bir dünyada Uinston həqiqəti axtarmağa cəhd edir.'],
            ['Fahrenheit 451', 'Ray Bradbury', 'Distopiya', 1953, 249, '#a63a12', '#ffe9b0', false, 'Kitabların yandırıldığı gələcəkdə bir yanğınsöndürən oxumağa başlayır.'],
            ['Sofinin Dünyası', 'Jostein Gaarder', 'Fəlsəfə', 1991, 480, '#2e4a3a', '#f0dfae', false, 'Gənc qız məktublar vasitəsilə fəlsəfə tarixini addım-addım öyrənir.'],
            ['Qoca və Dəniz', 'Ernest Hemingway', 'Roman', 1952, 127, '#1f5a73', '#f6efdc', false, 'Yaşlı balıqçı nəhəng balıqla dörd günlük mübarizə aparır.'],
            ['Yüz İllik Tənhalıq', 'Gabriel García Márquez', 'Roman', 1967, 417, '#3f6b3a', '#f7e7b4', false, 'Buendia ailəsinin yeddi nəslinin sehrli, qəribə və kədərli tarixi.'],
            ['Atomik Vərdişlər', 'James Clear', 'Şəxsi inkişaf', 2018, 320, '#e9d9b3', '#5a3b1a', false, 'Kiçik gündəlik dəyişikliklərin böyük nəticələrə necə çevrildiyini izah edir.'],
            ['Çərpələng Uçuran', 'Xalid Hüseyni', 'Roman', 2003, null, '#d9a441', '#1f3a73', true, 'Kabilli iki uşaqlıq dostunun dostluğu, xəyanəti və illər sonra bağışlanma axtarışı.'],
            ['Min Möhtəşəm Günəş', 'Xalid Hüseyni', 'Roman', 2007, null, '#c8541f', '#fff1d6', true, 'Əfqanıstanda iki qadının çətin illərdə qurduğu dostluq və dözümlülük hekayəsi.'],
            ['Ağ Qala', 'Orhan Pamuk', 'Tarixi roman', 1985, 160, '#27405a', '#ead7a4', false, 'Türk alim ilə İtalyan qul arasında kimlik və oxşarlıq haqqında hekayə.'],
        ];

        $covers = [
            'Kimyager' => 'kimyager.png',
            'Gecəyarısı Kitabxanası' => 'geceyarisi-kitabxanasi.png',
            'Cinayət və Cəza' => 'cinayet-ve-ceza.png',
            'Atomik Vərdişlər' => 'atomik-verdisler.png',
            '1984' => '1984.png',
            'Balaca Şahzadə' => 'balaca-sahzade.png',
            'Çərpələng Uçuran' => 'cerpeleng-ucuran.png',
            'Min Möhtəşəm Günəş' => 'min-mohtesem-gunes.png',
        ];

        Book::where('title', 'Kiçik Şahzadə')->delete();

        foreach ($books as $b) {
            $attrs = [
                'author' => $b[1], 'genre' => $b[2], 'year' => $b[3], 'pages' => $b[4],
                'cover_color' => $b[5], 'text_color' => $b[6], 'is_featured' => $b[7],
                'description' => $b[8],
            ];
            if (isset($covers[$b[0]])) {
                $attrs['cover_image'] = '/images/covers/' . $covers[$b[0]];
            }
            Book::updateOrCreate(['title' => $b[0]], $attrs);
        }
    }
}
