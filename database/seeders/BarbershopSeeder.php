<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Barber;

class BarbershopSeeder extends Seeder
{
    public function run(): void
    {
        Service::insert([
            ['name' => 'Haircut', 'duration' => 30, 'price' => 35000.00, 'description' => 'Potong rambut klasik maupun modern, disesuaikan dengan bentuk wajah dan gaya Anda.'],
            ['name' => 'Hair Coloring', 'duration' => 90, 'price' => 150000.00, 'description' => 'Pewarnaan rambut profesional dengan pilihan warna sesuai keinginan Anda.'],
            ['name' => 'Shaving', 'duration' => 30, 'price' => 30000.00, 'description' => 'Cukur bersih menggunakan pisau cukur tradisional dengan pijatan handuk hangat.'],
            ['name' => 'Beard Trim', 'duration' => 20, 'price' => 25000.00, 'description' => 'Perapian dan pembentukan jenggot serta kumis agar terlihat rapi dan proporsional.'],
            ['name' => 'Hair Wash & Tonic', 'duration' => 30, 'price' => 30000.00, 'description' => 'Cuci rambut dengan pijat relaksasi kepala dan tonic penguat akar rambut.'],
            ['name' => 'Kids Haircut', 'duration' => 30, 'price' => 30000.00, 'description' => 'Potong rambut khusus anak-anak dengan suasana yang nyaman dan ramah.'],
        ]);

        Barber::insert([
            ['name' => 'James "The Blade" Harrison', 'bio' => 'With 15 years of experience, James specializes in classic cuts and straight razor shaves.'],
            ['name' => 'David Chen', 'bio' => 'David is a master of modern fades and textured styles.'],
            ['name' => 'Elias Russo', 'bio' => 'Elias brings old-world Italian barbering techniques to every chair he services.'],
        ]);
    }
}
