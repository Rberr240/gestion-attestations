<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EnseignantSeeder extends Seeder
{
    public function run(): void
    {
        $enseignants = [
            [

                'nom' => 'Alaoui', 'prenom' => 'Ahmed', 'cin' => 'CD12345', 'doti' => 'E1001',
                'grade' => 'Professeur Habilité', 'departement' => 'Informatique',
                'image' => 'https://randomuser.me/api/portraits/men/1.jpg',
                'gmail' => 'ahmed.alaoui@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Benslimane', 'prenom' => 'Fatima', 'cin' => 'CD23456', 'doti' => 'E1002',
                'grade' => 'Professeur Assistant', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/women/2.jpg',
                'gmail' => 'fatima.benslimane@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Zerouali', 'prenom' => 'Omar', 'cin' => 'CD34567', 'doti' => 'E1003',
                'grade' => 'Maître de Conférences', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/men/3.jpg',
                'gmail' => 'omar.zerouali@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Guessous', 'prenom' => 'Nadia', 'cin' => 'CD45678', 'doti' => 'E1004',
                'grade' => 'Professeur', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/women/4.jpg',
                'gmail' => 'nadia.guessous@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Fassi', 'prenom' => 'Youssef', 'cin' => 'CD56789', 'doti' => 'E1005',
                'grade' => 'Professeur Habilité', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/men/5.jpg',
                'gmail' => 'youssef.elfassi@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Tazi', 'prenom' => 'Sara', 'cin' => 'CD67890', 'doti' => 'E1006',
                'grade' => 'Professeur Assistant', 'departement' => 'Informatique',
                'image' => 'https://randomuser.me/api/portraits/women/6.jpg',
                'gmail' => 'sara.tazi@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Lahlou', 'prenom' => 'Karim', 'cin' => 'CD78901', 'doti' => 'E1007',
                'grade' => 'Maître de Conférences', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/men/7.jpg',
                'gmail' => 'karim.lahlou@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Kettani', 'prenom' => 'Mouna', 'cin' => 'CD89012', 'doti' => 'E1008',
                'grade' => 'Professeur', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/women/8.jpg',
                'gmail' => 'mouna.kettani@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Benjelloun', 'prenom' => 'Hassan', 'cin' => 'CD90123', 'doti' => 'E1009',
                'grade' => 'Professeur Habilité', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/men/9.jpg',
                'gmail' => 'hassan.benjelloun@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Sefrioui', 'prenom' => 'Imane', 'cin' => 'CD01234', 'doti' => 'E1010',
                'grade' => 'Professeur Assistant', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/women/10.jpg',
                'gmail' => 'imane.sefrioui@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Rachidi', 'prenom' => 'Anas', 'cin' => 'CD11223', 'doti' => 'E1011',
                'grade' => 'Maître de Conférences', 'departement' => 'Génie Industriel',
                'image' => 'https://randomuser.me/api/portraits/men/11.jpg',
                'gmail' => 'anas.rachidi@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Dahmani', 'prenom' => 'Samira', 'cin' => 'CD22334', 'doti' => 'E1012',
                'grade' => 'Professeur', 'departement' => 'Informatique',
                'image' => 'https://randomuser.me/api/portraits/women/12.jpg',
                'gmail' => 'samira.dahmani@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Filali', 'prenom' => 'Mohamed', 'cin' => 'CD33445', 'doti' => 'E1013',
                'grade' => 'Professeur Habilité', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/men/13.jpg',
                'gmail' => 'mohamed.filali@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Chraibi', 'prenom' => 'Ghita', 'cin' => 'CD44556', 'doti' => 'E1014',
                'grade' => 'Professeur Assistant', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/women/14.jpg',
                'gmail' => 'ghita.chraibi@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Bousfiha', 'prenom' => 'Amine', 'cin' => 'CD55667', 'doti' => 'E1015',
                'grade' => 'Maître de Conférences', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/men/15.jpg',
                'gmail' => 'amine.bousfiha@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Benkirane', 'prenom' => 'Leila', 'cin' => 'CD66778', 'doti' => 'E1016',
                'grade' => 'Professeur', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/women/16.jpg',
                'gmail' => 'leila.benkirane@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Mkinsi', 'prenom' => 'Driss', 'cin' => 'CD77889', 'doti' => 'E1017',
                'grade' => 'Professeur Habilité', 'departement' => 'Géologie',
                'image' => 'https://randomuser.me/api/portraits/men/17.jpg',
                'gmail' => 'driss.elmknsi@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Ziani', 'prenom' => 'Wafaa', 'cin' => 'CD88990', 'doti' => 'E1018',
                'grade' => 'Professeur Assistant', 'departement' => 'Informatique',
                'image' => 'https://randomuser.me/api/portraits/women/18.jpg',
                'gmail' => 'wafaa.ziani@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Berrada', 'prenom' => 'Faouzi', 'cin' => 'CD99001', 'doti' => 'E1019',
                'grade' => 'Maître de Conférences', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/men/19.jpg',
                'gmail' => 'faouzi.berrada@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Jaafar', 'prenom' => 'Houda', 'cin' => 'CD00112', 'doti' => 'E1020',
                'grade' => 'Professeur', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/women/20.jpg',
                'gmail' => 'houda.jaafar@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Harraki', 'prenom' => 'Said', 'cin' => 'CD12121', 'doti' => 'E1021',
                'grade' => 'Professeur Habilité', 'departement' => 'Sciences Sociales',
                'image' => 'https://randomuser.me/api/portraits/men/21.jpg',
                'gmail' => 'said.harraki@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Baiz', 'prenom' => 'Sofia', 'cin' => 'CD23232', 'doti' => 'E1022',
                'grade' => 'Professeur Assistant', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/women/22.jpg',
                'gmail' => 'sofia.baiz@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Moumen', 'prenom' => 'Zakaria', 'cin' => 'CD34343', 'doti' => 'E1023',
                'grade' => 'Maître de Conférences', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/men/23.jpg',
                'gmail' => 'zakaria.moumen@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Kadiri', 'prenom' => 'Khadija', 'cin' => 'CD45454', 'doti' => 'E1024',
                'grade' => 'Professeur', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/women/24.jpg',
                'gmail' => 'khadija.kadiri@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Majidi', 'prenom' => 'Tarik', 'cin' => 'CD56565', 'doti' => 'E1025',
                'grade' => 'Professeur Habilité', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/men/25.jpg',
                'gmail' => 'tarik.majidi@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Naciri', 'prenom' => 'Samir', 'cin' => 'CD67676', 'doti' => 'E1026',
                'grade' => 'Professeur Assistant', 'departement' => 'Informatique',
                'image' => 'https://randomuser.me/api/portraits/men/26.jpg',
                'gmail' => 'samir.naciri@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Amalou', 'prenom' => 'Zineb', 'cin' => 'CD78787', 'doti' => 'E1027',
                'grade' => 'Maître de Conférences', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/women/27.jpg',
                'gmail' => 'zineb.amalou@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Cherkaoui', 'prenom' => 'Adil', 'cin' => 'CD89898', 'doti' => 'E1028',
                'grade' => 'Professeur', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/men/28.jpg',
                'gmail' => 'adil.cherkaoui@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Boukhari', 'prenom' => 'Mariam', 'cin' => 'CD90909', 'doti' => 'E1029',
                'grade' => 'Professeur Habilité', 'departement' => 'Sciences Sociales',
                'image' => 'https://randomuser.me/api/portraits/women/29.jpg',
                'gmail' => 'mariam.boukhari@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Kadiri', 'prenom' => 'Othman', 'cin' => 'CD01010', 'doti' => 'E1030',
                'grade' => 'Professeur Assistant', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/men/30.jpg',
                'gmail' => 'othman.elkadiri@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Benhmida', 'prenom' => 'Latifa', 'cin' => 'CD12012', 'doti' => 'E1031',
                'grade' => 'Maître de Conférences', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/women/31.jpg',
                'gmail' => 'latifa.benhmida@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Touzani', 'prenom' => 'Ahmed', 'cin' => 'CD23023', 'doti' => 'E1032',
                'grade' => 'Professeur', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/men/32.jpg',
                'gmail' => 'ahmed.touzani@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Zouhri', 'prenom' => 'Hanaa', 'cin' => 'CD34034', 'doti' => 'E1033',
                'grade' => 'Professeur Habilité', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/women/33.jpg',
                'gmail' => 'hanaa.zouhri@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Abassi', 'prenom' => 'Hamza', 'cin' => 'CD45045', 'doti' => 'E1034',
                'grade' => 'Professeur Assistant', 'departement' => 'Informatique',
                'image' => 'https://randomuser.me/api/portraits/men/34.jpg',
                'gmail' => 'hamza.abassi@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Ouahabi', 'prenom' => 'Fadoua', 'cin' => 'CD56056', 'doti' => 'E1035',
                'grade' => 'Maître de Conférences', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/women/35.jpg',
                'gmail' => 'fadoua.ouahabi@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Mekouar', 'prenom' => 'Khalid', 'cin' => 'CD67067', 'doti' => 'E1036',
                'grade' => 'Professeur', 'departement' => 'Sciences Sociales',
                'image' => 'https://randomuser.me/api/portraits/men/36.jpg',
                'gmail' => 'khalid.mekouar@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Benchakroun', 'prenom' => 'Malika', 'cin' => 'CD78078', 'doti' => 'E1037',
                'grade' => 'Professeur Habilité', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/women/37.jpg',
                'gmail' => 'malika.benchakroun@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Youssfi', 'prenom' => 'Nabil', 'cin' => 'CD89089', 'doti' => 'E1038',
                'grade' => 'Professeur Assistant', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/men/38.jpg',
                'gmail' => 'nabil.elyoussfi@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Khattabi', 'prenom' => 'Soukaina', 'cin' => 'CD90090', 'doti' => 'E1039',
                'grade' => 'Maître de Conférences', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/women/39.jpg',
                'gmail' => 'soukaina.elkhattabi@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Ouazzani Touhami', 'prenom' => 'Hicham', 'cin' => 'CD01011', 'doti' => 'E1040',
                'grade' => 'Professeur', 'departement' => 'Informatique',
                'image' => 'https://randomuser.me/api/portraits/men/40.jpg',
                'gmail' => 'hicham.ouazzanitouhami@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Mounib', 'prenom' => 'Zahra', 'cin' => 'CD12122', 'doti' => 'E1041',
                'grade' => 'Professeur Habilité', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/women/41.jpg',
                'gmail' => 'zahra.mounib@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Boulifa', 'prenom' => 'Said', 'cin' => 'CD23233', 'doti' => 'E1042',
                'grade' => 'Professeur Assistant', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/men/42.jpg',
                'gmail' => 'said.boulifa@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Hamdani', 'prenom' => 'Assia', 'cin' => 'CD34344', 'doti' => 'E1043',
                'grade' => 'Maître de Conférences', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/women/43.jpg',
                'gmail' => 'assia.hamdani@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Guennoun', 'prenom' => 'Anis', 'cin' => 'CD45455', 'doti' => 'E1044',
                'grade' => 'Professeur', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/men/44.jpg',
                'gmail' => 'anis.guennoun@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Benali', 'prenom' => 'Fouad', 'cin' => 'CD56566', 'doti' => 'E1045',
                'grade' => 'Professeur Habilité', 'departement' => 'Informatique',
                'image' => 'https://randomuser.me/api/portraits/men/45.jpg',
                'gmail' => 'fouad.benali@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Mouradi', 'prenom' => 'Sanae', 'cin' => 'CD67677', 'doti' => 'E1046',
                'grade' => 'Professeur Assistant', 'departement' => 'Mathématiques',
                'image' => 'https://randomuser.me/api/portraits/women/46.jpg',
                'gmail' => 'sanae.mouradi@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Boukhris', 'prenom' => 'Jamal', 'cin' => 'CD78788', 'doti' => 'E1047',
                'grade' => 'Maître de Conférences', 'departement' => 'Sciences Sociales',
                'image' => 'https://randomuser.me/api/portraits/men/47.jpg',
                'gmail' => 'jamal.boukhris@outlook.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Farah', 'prenom' => 'Nour', 'cin' => 'CD89899', 'doti' => 'E1048',
                'grade' => 'Professeur', 'departement' => 'Physique',
                'image' => 'https://randomuser.me/api/portraits/women/48.jpg',
                'gmail' => 'nour.farah@gmail.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Kabbaj', 'prenom' => 'Zakaria', 'cin' => 'CD90901', 'doti' => 'E1049',
                'grade' => 'Professeur Habilité', 'departement' => 'Biologie',
                'image' => 'https://randomuser.me/api/portraits/men/49.jpg',
                'gmail' => 'zakaria.elkabbaj@yahoo.com',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Khatib', 'prenom' => 'Imane', 'cin' => 'CD01012', 'doti' => 'E1050',
                'grade' => 'Professeur Assistant', 'departement' => 'Chimie',
                'image' => 'https://randomuser.me/api/portraits/women/50.jpg',
                'gmail' => 'imane.elkhatib@outlook.com',
                'created_at' => now(), 'updated_at' => now()
             ],
            // Ajouter les autres enseignants ici...
        ];

        foreach ($enseignants as $enseignant) {
    // 1️⃣ Créer l'utilisateur
    $userId = DB::table('users')->insertGetId([
        'name' => $enseignant['prenom'] . ' ' . $enseignant['nom'],
        'email' => $enseignant['gmail'],
        'password' => Hash::make('password123'), // mot de passe par défaut
        'role' => 'enseignant',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // 2️⃣ Créer l'enseignant en liant user_id
    DB::table('enseignants')->insert([
        'nom' => $enseignant['nom'],
        'prenom' => $enseignant['prenom'],
        'cin' => $enseignant['cin'],
        'doti' => $enseignant['doti'],
        'grade' => $enseignant['grade'],
        'departement' => $enseignant['departement'],
        'image' => $enseignant['image'],
        'user_id' => $userId, // <-- obligatoire
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

        }
    }

