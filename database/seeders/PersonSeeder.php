<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Person;

class PersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $people = [
            ['name' => 'Alicia Darling', 'email' => 'alicia.beneke@yonder.co.za'],
            ['name' => 'Ayla Haley', 'email' => 'ayla.haley@yonder.co.za'],
            ['name' => 'Danel Van Wyk', 'email' => 'danel.vanwyk@yonder.co.za'],
            ['name' => 'Emmanual Matsenene', 'email' => 'emmanual.matsenene@yonder.co.za'],
            ['name' => 'Eunice Makeke', 'email' => 'eunice.makeke@yonder.co.za'],
            ['name' => 'Gerome Guilfoyle', 'email' => 'gerome.guilfoyle@yonder.co.za'],
            ['name' => 'Happy Ncube', 'email' => 'happy.ncube@yonder.co.za'],
            ['name' => 'Kaiyur Naidoo', 'email' => 'kaiyur.naidoo@yonder.co.za'],
            ['name' => 'Khanyiso Booi', 'email' => 'khanyiso.booi@yonder.co.za'],
            ['name' => 'Mahlatse Phokwane', 'email' => 'mahlatse.phokwane@yonder.co.za'],
            ['name' => 'Marijke Grobler-Menezes', 'email' => 'marijke.grobler@yonder.co.za'],
            ['name' => 'Melanie Taurer', 'email' => 'melanie.taurer@yonder.co.za'],
            ['name' => 'Nkosinathi Mafuleka', 'email' => 'nkosinathi.mafuleka@yonder.co.za'],
            ['name' => 'Simcar Mahlangu', 'email' => 'simcar.mahlangu@yonder.co.za'],
            ['name' => 'Tlhlolo Mothogoane', 'email' => 'tlhlolo.mothogoane@yonder.co.za'],
            
        ];

        foreach ($people as $person) {
            Person::create([
                'name' => $person['name'],
                'email' => $person['email'],
                'is_active' => true
            ]);
        }
    }
}
