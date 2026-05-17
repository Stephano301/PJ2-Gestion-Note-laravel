<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtudiantSeeder extends Seeder
{
    public function run(): void
    {
        // Insertion de 5 étudiants de test
        $etudiants = [
            [
                'nom'            => 'Diop',
                'prenom'         => 'Amadou',
                'email'          => 'amadou.diop@email.com',
                'telephone'      => '77 123 45 67',
                'date_naissance' => '2000-03-15',
                'adresse'        => 'Dakar, Sénégal',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nom'            => 'Ndiaye',
                'prenom'         => 'Fatou',
                'email'          => 'fatou.ndiaye@email.com',
                'telephone'      => '78 234 56 78',
                'date_naissance' => '2001-07-22',
                'adresse'        => 'Thiès, Sénégal',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nom'            => 'Sarr',
                'prenom'         => 'Cheikh',
                'email'          => 'cheikh.sarr@email.com',
                'telephone'      => '76 345 67 89',
                'date_naissance' => '1999-11-08',
                'adresse'        => 'Saint-Louis, Sénégal',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nom'            => 'Ba',
                'prenom'         => 'Awa',
                'email'          => 'awa.ba@email.com',
                'telephone'      => '77 456 78 90',
                'date_naissance' => '2002-01-30',
                'adresse'        => 'Ziguinchor, Sénégal',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'nom'            => 'Fall',
                'prenom'         => 'Mamadou',
                'email'          => 'mamadou.fall@email.com',
                'telephone'      => '78 567 89 01',
                'date_naissance' => '2000-09-12',
                'adresse'        => 'Kaolack, Sénégal',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        DB::table('etudiants')->insert($etudiants);

        // Insertion de notes pour chaque étudiant
        $matieres = [
            ['matiere' => 'Mathématiques', 'coefficient' => 3],
            ['matiere' => 'Physique',       'coefficient' => 2],
            ['matiere' => 'Chimie',         'coefficient' => 2],
            ['matiere' => 'Français',       'coefficient' => 2],
            ['matiere' => 'Anglais',        'coefficient' => 1],
        ];

        $notesData = [
            1 => [16.5, 14.0, 13.0, 15.0, 12.5],
            2 => [12.0, 11.5, 13.5, 14.0, 10.0],
            3 => [18.0, 17.5, 16.0, 15.5, 19.0],
            4 => [9.5,  8.0,  10.0, 11.0, 7.5 ],
            5 => [14.0, 13.5, 12.0, 15.0, 13.0],
        ];

        foreach ($notesData as $etudiantId => $notes) {
            foreach ($matieres as $index => $matiere) {
                DB::table('notes')->insert([
                    'etudiant_id' => $etudiantId,
                    'matiere'     => $matiere['matiere'],
                    'note'        => $notes[$index],
                    'coefficient' => $matiere['coefficient'],
                    'date_note'   => now()->subDays(rand(1, 30)),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }
    }
}