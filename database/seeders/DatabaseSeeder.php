<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Médecins (noms burkinabé + tes noms)
        $doctors = [
            ['first_name' => 'Andréa',   'last_name' => 'Segueda',   'specialization' => 'Cardiologie',   'fee' => 350, 'city' => 'Ouagadougou'],
            ['first_name' => 'Francia',  'last_name' => 'Mbina',     'specialization' => 'Pédiatrie',      'fee' => 250, 'city' => 'Bobo-Dioulasso'],
            ['first_name' => 'Issa',     'last_name' => 'Traoré',    'specialization' => 'Dermatologie',   'fee' => 300, 'city' => 'Koudougou'],
            ['first_name' => 'Awa',      'last_name' => 'Ouédraogo', 'specialization' => 'Gynécologie',    'fee' => 400, 'city' => 'Ouagadougou'],
            ['first_name' => 'Souleymane','last_name'=> 'Zongo',     'specialization' => 'Neurologie',     'fee' => 500, 'city' => 'Banfora'],
            ['first_name' => 'Fatou',    'last_name' => 'Kaboré',    'specialization' => 'Ophtalmologie',  'fee' => 280, 'city' => 'Ouahigouya'],
        ];

        foreach ($doctors as $d) {
            User::create([
                'first_name'       => $d['first_name'],
                'last_name'        => $d['last_name'],
                'email'            => strtolower($d['first_name']).'@mediconnect.com',
                'password'         => Hash::make('Doctor123!'),
                'role'             => 'doctor',
                'specialization'   => $d['specialization'],
                'consultation_fee' => $d['fee'],
                'biography'        => 'Médecin spécialiste avec plus de 10 ans d\'expérience dans le domaine de la '.$d['specialization'].'. Diplômé de la Faculté de Médecine.',
                'city'             => $d['city'],
                'average_rating'   => rand(35, 50) / 10,
                'total_reviews'    => rand(5, 50),
                'phone'            => '+226 7' . rand(1000000, 9999999),
            ]);
        }

        // Patients
        User::create([
            'first_name' => 'Abdoulaye',
            'last_name'  => 'Sawadogo',
            'email'      => 'patient1@mediconnect.com',
            'password'   => Hash::make('Patient123!'),
            'role'       => 'patient',
            'phone'      => '+226 70 12 34 56',
            'city'       => 'Ouagadougou',
        ]);

        User::create([
            'first_name' => 'Mariama',
            'last_name'  => 'Diallo',
            'email'      => 'patient2@mediconnect.com',
            'password'   => Hash::make('Patient123!'),
            'role'       => 'patient',
            'phone'      => '+226 71 23 45 67',
            'city'       => 'Bobo-Dioulasso',
        ]);
    }
}