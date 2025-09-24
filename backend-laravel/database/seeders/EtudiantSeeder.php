<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Etudiant;  // ✅ Import du modèle Etudiant

class EtudiantSeeder extends Seeder
{
    public function run(): void
    {
        $etudiants = [
            [
                'nom' => 'Berrada', 'prenom' => 'Youssef', 'cne' => 'CNE10001', 'cin' => 'X123456',
                'date_naissance' => '2000-05-14', 'filiere' => 'Informatique', 'niveaux' => 'Master 1',
                'email' => 'youssef.berrada@example.com',
                'image' => 'https://randomuser.me/api/portraits/men/1.jpg',
                'releve' => 'https://example.com/releves/CNE10001.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Amrani', 'prenom' => 'Salma', 'cne' => 'CNE10002', 'cin' => 'X123457',
                'date_naissance' => '2001-02-22', 'filiere' => 'Mathématiques', 'niveaux' => 'Licence 3',
                'email' => 'salma.elamrani@example.com',
                'image' => 'https://randomuser.me/api/portraits/women/2.jpg',
                'releve' => 'https://example.com/releves/CNE10002.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Haddad', 'prenom' => 'Omar', 'cne' => 'CNE10003', 'cin' => 'X123458',
                'date_naissance' => '1999-09-30', 'filiere' => 'Physique', 'niveaux' => 'Master 2',
                'email' => 'omar.haddad@example.com',
                'image' => 'https://randomuser.me/api/portraits/men/3.jpg',
                'releve' => 'https://example.com/releves/CNE10003.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Zahraoui', 'prenom' => 'Aya', 'cne' => 'CNE10004', 'cin' => 'X123459',
                'date_naissance' => '2002-06-11', 'filiere' => 'Biologie', 'niveaux' => 'Licence 2',
                'email' => 'aya.zahraoui@example.com',
                'image' => 'https://randomuser.me/api/portraits/women/4.jpg',
                'releve' => 'https://example.com/releves/CNE10004.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Idrissi', 'prenom' => 'Hamza', 'cne' => 'CNE10005', 'cin' => 'X123460',
                'date_naissance' => '2000-12-05', 'filiere' => 'Chimie', 'niveaux' => 'Master 1',
                'email' => 'hamza.elidrissi@example.com',
                'image' => 'https://randomuser.me/api/portraits/men/5.jpg',
                'releve' => 'https://example.com/releves/CNE10005.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Slaoui', 'prenom' => 'Fatima', 'cne' => 'CNE10006', 'cin' => 'Y123461',
                'date_naissance' => '2001-09-17', 'filiere' => 'Génie Civil', 'niveaux' => 'Licence 3',
                'email' => 'fatima.slaoui@example.com',
                'image' => 'https://randomuser.me/api/portraits/women/6.jpg',
                'releve' => 'https://example.com/releves/CNE10006.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Tazi', 'prenom' => 'Mehdi', 'cne' => 'CNE10007', 'cin' => 'Z123462',
                'date_naissance' => '1999-03-25', 'filiere' => 'Informatique', 'niveaux' => 'Master 2',
                'email' => 'mehdi.tazi@example.com',
                'image' => 'https://randomuser.me/api/portraits/men/7.jpg',
                'releve' => 'https://example.com/releves/CNE10007.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Benali', 'prenom' => 'Nadia', 'cne' => 'CNE10008', 'cin' => 'A123463',
                'date_naissance' => '2002-11-08', 'filiere' => 'Mathématiques', 'niveaux' => 'Licence 1',
                'email' => 'nadia.benali@example.com',
                'image' => 'https://randomuser.me/api/portraits/women/8.jpg',
                'releve' => 'https://example.com/releves/CNE10008.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Ouazzani', 'prenom' => 'Adam', 'cne' => 'CNE10009', 'cin' => 'B123464',
                'date_naissance' => '2000-06-19', 'filiere' => 'Physique', 'niveaux' => 'Master 1',
                'email' => 'adam.ouazzani@example.com',
                'image' => 'https://randomuser.me/api/portraits/men/9.jpg',
                'releve' => 'https://example.com/releves/CNE10009.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Alaoui', 'prenom' => 'Chaimae', 'cne' => 'CNE10010', 'cin' => 'C123465',
                'date_naissance' => '2001-04-01', 'filiere' => 'Biologie', 'niveaux' => 'Licence 2',
                'email' => 'chaimae.alaoui@example.com',
                'image' => 'https://randomuser.me/api/portraits/women/10.jpg',
                'releve' => 'https://example.com/releves/CNE10010.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Saidi', 'prenom' => 'Amine', 'cne' => 'CNE10011', 'cin' => 'EE23456',
                'date_naissance' => '1999-12-01', 'filiere' => 'Informatique', 'niveaux' => 'Licence 2',
                'email' => 'amine.saidi@example.com', 'image' => 'https://randomuser.me/api/portraits/men/11.jpg',
                'releve' => 'https://example.com/releves/CNE10011.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Bennis', 'prenom' => 'Samira', 'cne' => 'CNE10012', 'cin' => 'FF98765',
                'date_naissance' => '2000-04-17', 'filiere' => 'Mathématiques', 'niveaux' => 'Licence 1',
                'email' => 'samira.bennis@example.com', 'image' => 'https://randomuser.me/api/portraits/women/12.jpg',
                'releve' => 'https://example.com/releves/CNE10012.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Zerouali', 'prenom' => 'Hicham', 'cne' => 'CNE10013', 'cin' => 'GG11223',
                'date_naissance' => '1998-07-21', 'filiere' => 'Physique', 'niveaux' => 'Master 1',
                'email' => 'hicham.zerouali@example.com', 'image' => 'https://randomuser.me/api/portraits/men/13.jpg',
                'releve' => 'https://example.com/releves/CNE10013.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Slaoui', 'prenom' => 'Ilham', 'cne' => 'CNE10014', 'cin' => 'HH44556',
                'date_naissance' => '2001-09-09', 'filiere' => 'Biologie', 'niveaux' => 'Licence 3',
                'email' => 'ilham.slaoui@example.com', 'image' => 'https://randomuser.me/api/portraits/women/14.jpg',
                'releve' => 'https://example.com/releves/CNE10014.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Malki', 'prenom' => 'Rachid', 'cne' => 'CNE10015', 'cin' => 'II77889',
                'date_naissance' => '1997-03-03', 'filiere' => 'Génie Civil', 'niveaux' => 'Master 2',
                'email' => 'rachid.malki@example.com', 'image' => 'https://randomuser.me/api/portraits/men/15.jpg',
                'releve' => 'https://example.com/releves/CNE10015.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Toumi', 'prenom' => 'Nadia', 'cne' => 'CNE10016', 'cin' => 'JJ99001',
                'date_naissance' => '1999-01-20', 'filiere' => 'Chimie', 'niveaux' => 'Licence 2',
                'email' => 'nadia.toumi@example.com', 'image' => 'https://randomuser.me/api/portraits/women/16.jpg',
                'releve' => 'https://example.com/releves/CNE10016.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Lahrichi', 'prenom' => 'Oussama', 'cne' => 'CNE10017', 'cin' => 'KK22334',
                'date_naissance' => '1998-05-05', 'filiere' => 'Informatique', 'niveaux' => 'Licence 3',
                'email' => 'oussama.lahrichi@example.com', 'image' => 'https://randomuser.me/api/portraits/men/17.jpg',
                'releve' => 'https://example.com/releves/CNE10017.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Hamidi', 'prenom' => 'Fatima', 'cne' => 'CNE10018', 'cin' => 'LL55667',
                'date_naissance' => '2000-08-28', 'filiere' => 'Mathématiques', 'niveaux' => 'Licence 1',
                'email' => 'fatima.hamidi@example.com', 'image' => 'https://randomuser.me/api/portraits/women/18.jpg',
                'releve' => 'https://example.com/releves/CNE10018.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Boukili', 'prenom' => 'Yassine', 'cne' => 'CNE10019', 'cin' => 'MM88990',
                'date_naissance' => '1997-11-30', 'filiere' => 'Physique', 'niveaux' => 'Master 1',
                'email' => 'yassine.boukili@example.com', 'image' => 'https://randomuser.me/api/portraits/men/19.jpg',
                'releve' => 'https://example.com/releves/CNE10019.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Rami', 'prenom' => 'Khadija', 'cne' => 'CNE10020', 'cin' => 'NN11223',
                'date_naissance' => '2001-02-18', 'filiere' => 'Biologie', 'niveaux' => 'Licence 2',
                'email' => 'khadija.rami@example.com', 'image' => 'https://randomuser.me/api/portraits/women/20.jpg',
                'releve' => 'https://example.com/releves/CNE10020.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Hajji', 'prenom' => 'Sanaa', 'cne' => 'CNE10021', 'cin' => 'EE12345',
                'date_naissance' => '2002-01-15', 'filiere' => 'Informatique', 'niveaux' => 'Licence 2',
                'email' => 'sanaa.hajji@example.com', 'image' => 'https://randomuser.me/api/portraits/women/11.jpg',
                'releve' => 'https://example.com/releves/CNE10021.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Zerouali', 'prenom' => 'Adil', 'cne' => 'CNE10022', 'cin' => 'EE12346',
                'date_naissance' => '2001-04-19', 'filiere' => 'Mathématiques', 'niveaux' => 'Master 1',
                'email' => 'adil.zerouali@example.com', 'image' => 'https://randomuser.me/api/portraits/men/12.jpg',
                'releve' => 'https://example.com/releves/CNE10022.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Belkadi', 'prenom' => 'Imane', 'cne' => 'CNE10023', 'cin' => 'EE12347',
                'date_naissance' => '2000-12-03', 'filiere' => 'Physique', 'niveaux' => 'Licence 3',
                'email' => 'imane.belkadi@example.com', 'image' => 'https://randomuser.me/api/portraits/women/13.jpg',
                'releve' => 'https://example.com/releves/CNE10023.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Mouline', 'prenom' => 'Hassan', 'cne' => 'CNE10024', 'cin' => 'EE12348',
                'date_naissance' => '1999-08-11', 'filiere' => 'Biologie', 'niveaux' => 'Master 2',
                'email' => 'hassan.mouline@example.com', 'image' => 'https://randomuser.me/api/portraits/men/14.jpg',
                'releve' => 'https://example.com/releves/CNE10024.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Ouazzani', 'prenom' => 'Khadija', 'cne' => 'CNE10025', 'cin' => 'EE12349',
                'date_naissance' => '2003-02-09', 'filiere' => 'Chimie', 'niveaux' => 'Licence 1',
                'email' => 'khadija.ouazzani@example.com', 'image' => 'https://randomuser.me/api/portraits/women/15.jpg',
                'releve' => 'https://example.com/releves/CNE10025.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Lahlou', 'prenom' => 'Omar', 'cne' => 'CNE10026', 'cin' => 'EE12350',
                'date_naissance' => '2002-06-23', 'filiere' => 'Génie Civil', 'niveaux' => 'Licence 3',
                'email' => 'omar.lahlou@example.com', 'image' => 'https://randomuser.me/api/portraits/men/16.jpg',
                'releve' => 'https://example.com/releves/CNE10026.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Karim', 'prenom' => 'Samira', 'cne' => 'CNE10027', 'cin' => 'EE12351',
                'date_naissance' => '2001-10-05', 'filiere' => 'Sciences de la Terre', 'niveaux' => 'Master 1',
                'email' => 'samira.karim@example.com', 'image' => 'https://randomuser.me/api/portraits/women/17.jpg',
                'releve' => 'https://example.com/releves/CNE10027.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Slaoui', 'prenom' => 'Reda', 'cne' => 'CNE10028', 'cin' => 'EE12352',
                'date_naissance' => '2000-07-21', 'filiere' => 'Informatique', 'niveaux' => 'Licence 2',
                'email' => 'reda.slaoui@example.com', 'image' => 'https://randomuser.me/api/portraits/men/18.jpg',
                'releve' => 'https://example.com/releves/CNE10028.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Jebli', 'prenom' => 'Nawal', 'cne' => 'CNE10029', 'cin' => 'EE12353',
                'date_naissance' => '1999-11-30', 'filiere' => 'Mathématiques', 'niveaux' => 'Master 2',
                'email' => 'nawal.jebli@example.com', 'image' => 'https://randomuser.me/api/portraits/women/19.jpg',
                'releve' => 'https://example.com/releves/CNE10029.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Bourkia', 'prenom' => 'Yassine', 'cne' => 'CNE10030', 'cin' => 'EE12354',
                'date_naissance' => '2003-03-27', 'filiere' => 'Physique', 'niveaux' => 'Licence 1',
                'email' => 'yassine.bourkia@example.com', 'image' => 'https://randomuser.me/api/portraits/men/20.jpg',
                'releve' => 'https://example.com/releves/CNE10030.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Zahir', 'prenom' => 'Amine', 'cne' => 'CNE10031', 'cin' => 'EE765432',
                'date_naissance' => '1999-08-17', 'filiere' => 'Informatique', 'niveaux' => 'Master 1',
                'email' => 'amine.zahir@example.com', 'image' => 'https://randomuser.me/api/portraits/men/21.jpg',
                'releve' => 'https://example.com/releves/CNE10031.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Jabri', 'prenom' => 'Lina', 'cne' => 'CNE10032', 'cin' => 'FF123789',
                'date_naissance' => '2001-02-11', 'filiere' => 'Mathématiques', 'niveaux' => 'Licence 2',
                'email' => 'lina.jabri@example.com', 'image' => 'https://randomuser.me/api/portraits/women/22.jpg',
                'releve' => 'https://example.com/releves/CNE10032.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Mansouri', 'prenom' => 'Youssef', 'cne' => 'CNE10033', 'cin' => 'FF654321',
                'date_naissance' => '1998-05-03', 'filiere' => 'Physique', 'niveaux' => 'Master 2',
                'email' => 'youssef.mansouri@example.com', 'image' => 'https://randomuser.me/api/portraits/men/23.jpg',
                'releve' => 'https://example.com/releves/CNE10033.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Haddad', 'prenom' => 'Salma', 'cne' => 'CNE10034', 'cin' => 'GG112233',
                'date_naissance' => '2000-12-25', 'filiere' => 'Chimie', 'niveaux' => 'Licence 3',
                'email' => 'salma.haddad@example.com', 'image' => 'https://randomuser.me/api/portraits/women/24.jpg',
                'releve' => 'https://example.com/releves/CNE10034.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Karim', 'prenom' => 'Nabil', 'cne' => 'CNE10035', 'cin' => 'GG445566',
                'date_naissance' => '1997-03-30', 'filiere' => 'Informatique', 'niveaux' => 'Doctorat',
                'email' => 'nabil.karim@example.com', 'image' => 'https://randomuser.me/api/portraits/men/25.jpg',
                'releve' => 'https://example.com/releves/CNE10035.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Fassi', 'prenom' => 'Hiba', 'cne' => 'CNE10036', 'cin' => 'HH987654',
                'date_naissance' => '2002-06-20', 'filiere' => 'Biologie', 'niveaux' => 'Licence 1',
                'email' => 'hiba.elfassi@example.com', 'image' => 'https://randomuser.me/api/portraits/women/26.jpg',
                'releve' => 'https://example.com/releves/CNE10036.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Saidi', 'prenom' => 'Omar', 'cne' => 'CNE10037', 'cin' => 'HH112244',
                'date_naissance' => '1999-11-10', 'filiere' => 'Mathématiques', 'niveaux' => 'Master 1',
                'email' => 'omar.saidi@example.com', 'image' => 'https://randomuser.me/api/portraits/men/27.jpg',
                'releve' => 'https://example.com/releves/CNE10037.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Amrani', 'prenom' => 'Sara', 'cne' => 'CNE10038', 'cin' => 'II334455',
                'date_naissance' => '2001-09-15', 'filiere' => 'Physique', 'niveaux' => 'Licence 2',
                'email' => 'sara.amrani@example.com', 'image' => 'https://randomuser.me/api/portraits/women/28.jpg',
                'releve' => 'https://example.com/releves/CNE10038.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Najib', 'prenom' => 'Khalid', 'cne' => 'CNE10039', 'cin' => 'II998877',
                'date_naissance' => '1998-02-08', 'filiere' => 'Chimie', 'niveaux' => 'Master 2',
                'email' => 'khalid.najib@example.com', 'image' => 'https://randomuser.me/api/portraits/men/29.jpg',
                'releve' => 'https://example.com/releves/CNE10039.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Slaoui', 'prenom' => 'Meryem', 'cne' => 'CNE10040', 'cin' => 'JJ112299',
                'date_naissance' => '2000-07-04', 'filiere' => 'Informatique', 'niveaux' => 'Licence 3',
                'email' => 'meryem.slaoui@example.com', 'image' => 'https://randomuser.me/api/portraits/women/30.jpg',
                'releve' => 'https://example.com/releves/CNE10040.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Boulifa', 'prenom' => 'Anas', 'cne' => 'CNE10041', 'cin' => 'KK334455',
                'date_naissance' => '2002-09-21', 'filiere' => 'Génie Civil', 'niveaux' => 'Licence 1',
                'email' => 'anas.boulifa@example.com', 'image' => 'https://randomuser.me/api/portraits/men/31.jpg',
                'releve' => 'https://example.com/releves/CNE10041.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Sahli', 'prenom' => 'Amira', 'cne' => 'CNE10042', 'cin' => 'LL667788',
                'date_naissance' => '2001-01-08', 'filiere' => 'Sciences de la Terre', 'niveaux' => 'Master 1',
                'email' => 'amira.sahli@example.com', 'image' => 'https://randomuser.me/api/portraits/women/32.jpg',
                'releve' => 'https://example.com/releves/CNE10042.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Filali', 'prenom' => 'Rayan', 'cne' => 'CNE10043', 'cin' => 'MM990011',
                'date_naissance' => '1999-05-12', 'filiere' => 'Informatique', 'niveaux' => 'Licence 2',
                'email' => 'rayan.filali@example.com', 'image' => 'https://randomuser.me/api/portraits/men/33.jpg',
                'releve' => 'https://example.com/releves/CNE10043.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Khatibi', 'prenom' => 'Hind', 'cne' => 'CNE10044', 'cin' => 'NN223344',
                'date_naissance' => '2000-10-29', 'filiere' => 'Mathématiques', 'niveaux' => 'Licence 3',
                'email' => 'hind.khatibi@example.com', 'image' => 'https://randomuser.me/api/portraits/women/34.jpg',
                'releve' => 'https://example.com/releves/CNE10044.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Zidane', 'prenom' => 'Fouad', 'cne' => 'CNE10045', 'cin' => 'OO556677',
                'date_naissance' => '1998-03-07', 'filiere' => 'Physique', 'niveaux' => 'Master 1',
                'email' => 'fouad.zidane@example.com', 'image' => 'https://randomuser.me/api/portraits/men/35.jpg',
                'releve' => 'https://example.com/releves/CNE10045.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Daoudi', 'prenom' => 'Nour', 'cne' => 'CNE10046', 'cin' => 'PP889900',
                'date_naissance' => '2003-07-16', 'filiere' => 'Biologie', 'niveaux' => 'Licence 1',
                'email' => 'nour.daoudi@example.com', 'image' => 'https://randomuser.me/api/portraits/women/36.jpg',
                'releve' => 'https://example.com/releves/CNE10046.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Bouchra', 'prenom' => 'Kacemi', 'cne' => 'CNE10047', 'cin' => 'QQ112233',
                'date_naissance' => '2000-09-02', 'filiere' => 'Chimie', 'niveaux' => 'Licence 2',
                'email' => 'bouchra.kacemi@example.com', 'image' => 'https://randomuser.me/api/portraits/women/37.jpg',
                'releve' => 'https://example.com/releves/CNE10047.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Majid', 'prenom' => 'Taleb', 'cne' => 'CNE10048', 'cin' => 'RR445566',
                'date_naissance' => '1997-12-19', 'filiere' => 'Informatique', 'niveaux' => 'Master 2',
                'email' => 'majid.taleb@example.com', 'image' => 'https://randomuser.me/api/portraits/men/38.jpg',
                'releve' => 'https://example.com/releves/CNE10048.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'El Kadi', 'prenom' => 'Sonia', 'cne' => 'CNE10049', 'cin' => 'SS778899',
                'date_naissance' => '2001-04-28', 'filiere' => 'Mathématiques', 'niveaux' => 'Licence 1',
                'email' => 'sonia.elkadi@example.com', 'image' => 'https://randomuser.me/api/portraits/women/39.jpg',
                'releve' => 'https://example.com/releves/CNE10049.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'nom' => 'Belhaj', 'prenom' => 'Karim', 'cne' => 'CNE10050', 'cin' => 'TT112233',
                'date_naissance' => '1999-06-03', 'filiere' => 'Physique', 'niveaux' => 'Master 1',
                'email' => 'karim.belhaj@example.com', 'image' => 'https://randomuser.me/api/portraits/men/40.jpg',
                'releve' => 'https://example.com/releves/CNE10050.pdf',
                'created_at' => now(), 'updated_at' => now()
            ],
        ];


        foreach ($etudiants as $etudiantData) {
            // Créer un utilisateur
            $user = User::create([
                'name' => $etudiantData['prenom'].' '.$etudiantData['nom'],
                'email' => $etudiantData['email'],
                'password' => Hash::make('password123'), // mot de passe par défaut
                'role' => 'etudiant',
            ]);

            // Créer un étudiant lié à l'utilisateur
            Etudiant::create([
                'user_id' => $user->id,
                'nom' => $etudiantData['nom'],
                'prenom' => $etudiantData['prenom'],
                'cne' => $etudiantData['cne'],
                'cin' => $etudiantData['cin'],
                'date_naissance' => $etudiantData['date_naissance'],
                'filiere' => $etudiantData['filiere'],
                'niveaux' => $etudiantData['niveaux'],
                'email' => $etudiantData['email'],
                'image' => $etudiantData['image'],
                'releve' => $etudiantData['releve'],
            ]);
        }
    }
}
