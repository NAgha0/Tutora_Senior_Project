<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->delete();

        mt_srand(490);

        $majorIdsByName = Major::query()->pluck('id', 'name')->all();

        $majorMap = [
            'ARCHITECTURE' => 'Bachelor of Architecture',
            'INTERIOR DESIGN' => 'Bachelor of Arts in Interior Design',
            'FASHION DESIGN' => 'Bachelor of Arts in Fashion Design',
            'ADV & MKT' => 'Bachelor of Arts in Advertising and Marketing',
            'CA-RADIO/TV' => 'Bachelor of Arts in Radio and TV',
            'COMPUTER SC' => 'Bachelor of Science in Computer Science',
            'CS-INFO TECH' => 'Bachelor of Science in Information Technology',
            'BC-MGT INFO SYS' => 'Bachelor of Science in Management Information Systems',
            'BIOLOGY' => 'Bachelor of Science in Biology',
            'PHYSICS' => 'Bachelor of Science in Physics',
            'BS-BIOCHEMISTRY' => 'Bachelor of Science in Biochemistry',
            'COMP COM ENG' => 'Bachelor of Engineering in Computer and Communication Engineering',
            'ELECTRICAL ENG' => 'Bachelor of Engineering in Electrical Engineering',
            'MECHANICAL ENG' => 'Bachelor of Engineering in Mechanical Engineering',
            'CIVIL ENG' => 'Bachelor of Engineering in Civil Engineering',
            'CHEMICAL ENG' => 'Bachelor of Engineering in Chemical Engineering',
            'PETROLEUM ENG' => 'Bachelor of Engineering in Petroleum Engineering',
            'BBA-MANAGEMENT' => 'BBA in Management',
            'BBA-IBM' => 'BBA in International Business Management',
            'BBA-FIN ENG' => 'BBA in Financial Engineering',
            'BBA-MARKETING' => 'BBA in Marketing',
            'BBA-ACCOUNTING' => 'BBA in Accounting',
            'BBA-BANK & FIN' => 'BBA in Banking and Finance',
            'MED LAB TECH' => 'Bachelor of Science in Medical Laboratory Technology',
            'NTR & DIETETICS' => 'Bachelor of Science in Nutrition and Dietetics',
        ];

        $chairs = [
            ['20190000', 'Christine', 'S', 'Samra', 'cssamra', 0, 'cssamra@ndu.edu.lb', null],
            ['20190001', 'Rina', 'S', 'Shebaby', 'rshebaby', 0, 'rshebaby@ndu.edu.lb', null],
            ['20190002', 'Dolcy', 'A', 'Lawoun', 'dalawoun', 0, 'dalawoun@ndu.edu.lb', null],
            ['20190003', 'Sandra', 'S', 'Khalil', 'skhalil', 0, 'skhalil@ndu.edu.lb', null],
            ['20190004', 'Sandra', 'F', 'Khalil', 'sfkhalil', 0, 'sfkhalil@ndu.edu.lb', null],
            ['20190005', 'Yara', 'A', 'Harb', 'yharb', 0, 'yharb@ndu.edu.lb', null],
            ['20190006', 'Maroun', 'N', 'Azouri', 'mazouri', 0, 'mazouri@ndu.edu.lb', null],
            ['20190007', 'Talal', 'A', 'Salem', 'tsalem', 0, 'tsalem@ndu.edu.lb', null],
            ['20190008', 'Elias', 'M', 'Nassar', 'enassar', 0, 'enassar@ndu.edu.lb', null],
            ['20190009', 'Charbel', 'A', 'Bou Mosleh', 'cboumosleh', 0, 'cboumosleh@ndu.edu.lb', null],
            ['20190010', 'Maya', 'N', 'El Hajj', 'melhajj', 0, 'melhajj@ndu.edu.lb', null],
            ['20190011', 'Joseph', 'F', 'Hosni', 'jhosni', 0, 'jhosni@ndu.edu.lb', null],
            ['20190012', 'Joseph', 'F', 'Tannous', 'jtannous', 0, 'jtannous@ndu.edu.lb', null],
            ['20190013', 'Pamela', 'N', 'Azouri', 'pazouri', 0, 'pazouri@ndu.edu.lb', null],
            ['20190014', 'Marie Line', 'L', 'Karam', 'mkaram', 0, 'marieline.karam@ndu.edu.lb', null],
            ['20190015', 'Nehme', 'M', 'Al Khawly', 'nkhawly', 0, 'nehme.alkhawly@ndu.edu.lb', null],
            ['20190016', 'Pierre', 'Antoine', 'Akiki', 'pakiki', 0, 'pakiki@ndu.edu.lb', null],
            ['20190017', 'Mariette', 'L', 'Maroun', 'mmaroun', 0, 'mmaroun@ndu.edu.lb', null],
            ['20190018', 'Nancy', 'A', 'Rahbany', 'nrahbany', 0, 'nrahbany@ndu.edu.lb', null],
            ['20190019', 'Rita', 'N', 'Maalouf', 'rmaalouf', 0, 'rita.maalouf@ndu.edu.lb', null],
            ['20190020', 'Maya', 'N', 'Abou Jaoude', 'maboujaoude', 0, 'maboujaoude@ndu.edu.lb', null],
        ];

        $students = [
            [2025, 'Ibrahim', 'Habib', 'Abishak', 'COMPUTER SC'],
            [2024, 'Tina', 'Jean', 'Achkar', 'BIOLOGY'],
            [2021, 'Adnan', 'Chady', 'Ahmad', 'BC-MGT INFO SYS'],
            [2022, 'Joseph', 'Abdallah', 'Akkary', 'CS-INFO TECH'],
            [2023, 'Assaad', 'Nehme', 'Al Badwi Nehme', 'COMPUTER SC'],
            [2023, 'Fouad', 'Sam', 'Al Chidiac', 'COMPUTER SC'],
            [2022, 'Dany', 'Georges', 'Al Darzi', 'CS-INFO TECH'],
            [2022, 'Mohamad', 'Abdallah', 'Al Masri', 'CS-INFO TECH'],
            [2022, 'Peter', 'Micheal', 'Al Merey', 'PHYSICS'],
            [2022, 'Mari', 'Adnan', 'Alhaddad', 'BC-MGT INFO SYS'],
            [2022, 'Saba', 'Georges', 'Arab', 'COMPUTER SC'],
            [2023, 'Johnny', 'Andre', 'Assaf', 'COMPUTER SC'],
            [2022, 'Roben', 'Tony', 'Assaf', 'CS-INFO TECH'],
            [2023, 'Ricardo', 'Georges', 'Ayoub', 'COMPUTER SC'],
            [2023, 'Elio', 'Rabih', 'Barakat', 'COMPUTER SC'],
            [2025, 'Bassil', 'Elia', 'Bayrouthy', 'CS-INFO TECH'],
            [2021, 'Miguel Anhal', 'Antoine', 'Botros', 'COMPUTER SC'],
            [2022, 'Zyvania', 'Paul', 'Bou Najem', 'COMPUTER SC'],
            [2025, 'Roberto', 'Antoine', 'Bou Nehme', 'BS-BIOCHEMISTRY'],
            [2024, 'Elie', 'Georges', 'Boutros', 'CS-INFO TECH'],
            [2024, 'Fadi', 'Victor', 'Chagoury', 'COMPUTER SC'],
            [2023, 'Patrik', 'Pierre', 'Chahine', 'COMPUTER SC'],
            [2023, 'Nina', 'Elias', 'Chalhoub', 'COMPUTER SC'],
            [2023, 'Marcel', 'Sarkis', 'Chidiac', 'COMPUTER SC'],
            [2023, 'Rebecca', 'Charbel', 'Chidiac', 'BIOLOGY'],
            [2022, 'Youssef', 'Badoul', 'Dahdah', 'COMPUTER SC'],
            [2023, 'Ghida', 'Bachar', 'Dannawi', 'BC-MGT INFO SYS'],
            [2025, 'Bassam', 'Dany', 'Dib', 'COMPUTER SC'],
            [2025, 'Mana', 'Jihad', 'Dina', 'BS-BIOCHEMISTRY'],
            [2025, 'Fadi', 'Anwar', 'El Abid', 'COMPUTER SC'],
            [2022, 'Pedro', 'Nohra', 'El Chalhouli', 'CS-INFO TECH'],
            [2022, 'Georges', 'Nabil', 'El Sous', 'COMPUTER SC'],
            [2023, 'Fabienne', 'Fady', 'Elias', 'COMPUTER SC'],
            [2025, 'Elie', 'Youssef', 'Faddoul', 'PHYSICS'],
            [2023, 'Joe', 'Hanna', 'Faddoul', 'COMPUTER SC'],
            [2023, 'Fouad', 'Georges', 'Faddoul', 'COMPUTER SC'],
            [2023, 'Gaelle', 'Ramy', 'Fakhry', 'COMPUTER SC'],
            [2024, 'Rosemary', 'Rizk', 'Frangieh', 'COMPUTER SC'],
            [2023, 'Luigi', 'Michel', 'Freiher', 'COMPUTER SC'],
            [2025, 'Ahmad', 'Youssef', 'Gharib', 'CS-INFO TECH'],
            [2025, 'Albert', 'Salim', 'Habib', 'COMPUTER SC'],
            [2025, 'Elie', 'Adel', 'Habib', 'COMPUTER SC'],
            [2023, 'Roua', 'Omar', 'Hajj', 'BC-MGT INFO SYS'],
            [2024, 'Hassan', 'Ali', 'Hammoud', 'BC-MGT INFO SYS'],
            [2025, 'Roy', 'Gaby', 'Haye', 'COMPUTER SC'],
            [2025, 'Josiane', 'Joseph', 'Hbayter', 'BIOLOGY'],
            [2023, 'Michel', 'Joseph', 'Hbayter', 'CS-INFO TECH'],
            [2024, 'Charbel', 'Simon', 'Horkos', 'COMPUTER SC'],
            [2024, 'Mariane', 'Elias', 'Issa', 'BC-MGT INFO SYS'],
            [2023, 'Antonio', 'Assaad', 'Jabbour', 'CS-INFO TECH'],
            [2025, 'Eddy', 'Carlos', 'Jabbour', 'COMPUTER SC'],
            [2023, 'Mahdi', 'Zafer', 'Samrout', 'COMPUTER SC'],
            [2023, 'Christopher', 'Elias', 'Sassine', 'CS-INFO TECH'],
            [2025, 'Caroline', 'Taj', 'Sleiman', 'BS-BIOCHEMISTRY'],
            [2022, 'Jean Paul', 'Georges', 'Tabet', 'COMPUTER SC'],
            [2024, 'Mathieu', 'Elias', 'Takla', 'COMPUTER SC'],
            [2023, 'Anthony', 'Elias', 'Tanos', 'COMPUTER SC'],
            [2024, 'Charbel', 'Raymond', 'Tawk', 'PHYSICS'],
            [2025, 'Christopher', 'Youssef', 'Touma', 'COMPUTER SC'],
            [2024, 'Fadi', 'Tony', 'Touma', 'COMPUTER SC'],
            [2024, 'Tatiana', 'Samir', 'Touma', 'COMPUTER SC'],
            [2022, 'Jad', 'Walid', 'Zakhem', 'COMPUTER SC'],
            [2022, 'Joseph', 'Barbar', 'Zaouk', 'COMPUTER SC'],
            [2025, 'Bushra', 'Ahmad', 'Zohbi', 'COMPUTER SC'],
            [2025, 'Christopher', 'Jackson', 'Hallal', 'MECHANICAL ENG'],
            [2021, 'Abdelnasser', 'Machhour', 'Hamad', 'ELECTRICAL ENG'],
            [2023, 'Joe', 'Shamoun', 'Hanna', 'MECHANICAL ENG'],
            [2024, 'Ali', 'Zein Al Abidin', 'Hassan', 'COMP COM ENG'],
            [2023, 'Sleiman', 'Ghassan', 'Haykal', 'COMP COM ENG'],
            [2024, 'Fares', 'Charbel', 'Hazouri', 'COMP COM ENG'],
            [2024, 'Camil', 'Robert', 'Hedwan', 'COMP COM ENG'],
            [2022, 'Jhonny', 'Joseph', 'Hrayki', 'MECHANICAL ENG'],
            [2023, 'Elie', 'Ghassan', 'Inaty', 'MECHANICAL ENG'],
            [2021, 'Christian', 'Charbel', 'Jarrouj', 'COMP COM ENG'],
            [2021, 'Elie', 'Charbel', 'Jarrouj', 'ELECTRICAL ENG'],
            [2024, 'George', 'Elias', 'Kanaan', 'ELECTRICAL ENG'],
            [2023, 'Joelle', 'Bassel', 'Kheir', 'COMP COM ENG'],
            [2021, 'Mira', 'Youchaa', 'Khodr', 'COMP COM ENG'],
            [2020, 'Tala', 'Nicolas', 'Khoury', 'COMP COM ENG'],
            [2022, 'Saliba', 'Georges', 'Louis', 'COMP COM ENG'],
            [2025, 'Aya Sophia', 'Elias', 'Mansour', 'CHEMICAL ENG'],
            [2024, 'Charbel', 'Dany', 'Maroun', 'MECHANICAL ENG'],
            [2021, 'Georges', 'Mtanios', 'Maroun', 'CIVIL ENG'],
            [2023, 'Joseph', 'Antoine', 'Mekary', 'COMP COM ENG'],
            [2025, 'Yorgo', 'Michel', 'Mikhael', 'ELECTRICAL ENG'],
            [2024, 'Ralph', 'Samir', 'Moussa', 'MECHANICAL ENG'],
            [2024, 'Rayan', 'Samir', 'Moussa', 'MECHANICAL ENG'],
            [2023, 'Katia', 'Michael', 'Moussa Jabbour', 'COMP COM ENG'],
            [2022, 'Maya Aghapy', 'Jamal', 'Moussi', 'COMP COM ENG'],
            [2025, 'Pedro', 'Ramez', 'Msay', 'COMP COM ENG'],
            [2024, 'Joy', 'Fadi', 'Nasr', 'ELECTRICAL ENG'],
            [2025, 'Charbel', 'Elias', 'Nehme', 'CIVIL ENG'],
            [2022, 'Georges', 'Bassam', 'Obeid', 'MECHANICAL ENG'],
            [2021, 'Mona', 'Abdelrahim', 'Orabi', 'COMP COM ENG'],
            [2023, 'Reina', 'Ahmad', 'Rifi', 'COMP COM ENG'],
            [2025, 'Elias', 'Ghassan', 'Rizk', 'ELECTRICAL ENG'],
            [2021, 'Joseph', 'Georges', 'Rizk', 'ELECTRICAL ENG'],
            [2023, 'Tony', 'Hanna', 'Roumanos', 'MECHANICAL ENG'],
            [2024, 'Charly', 'Roustom', 'Roustom', 'COMP COM ENG'],
            [2022, 'Elio', 'Miled', 'Roustom', 'COMP COM ENG'],
            [2022, 'Badwi', 'Maroun', 'Saad', 'MECHANICAL ENG'],
            [2021, 'Joe', 'Gerges', 'Saad', 'CIVIL ENG'],
            [2024, 'Tala', 'Jean', 'Saad', 'COMP COM ENG'],
            [2025, 'Nassim', 'Raymond', 'Saba', 'MECHANICAL ENG'],
            [2024, 'Anthony Joe', 'Tony', 'Sahyoun', 'ELECTRICAL ENG'],
            [2021, 'Tony', 'Joseph', 'Sahyoun', 'COMP COM ENG'],
            [2025, 'Elie', 'Youssef', 'Said Francis', 'MECHANICAL ENG'],
            [2024, 'Raymond', 'Gerges', 'Sakr', 'COMP COM ENG'],
            [2025, 'Christian', 'Charbel', 'Saliba', 'CIVIL ENG'],
            [2024, 'Jonathan', 'Bakhos', 'Saliba', 'COMP COM ENG'],
            [2023, 'Pamela', 'Sarkis', 'Saliba', 'COMP COM ENG'],
            [2025, 'Sarkis', 'Mtanios', 'Saliba', 'CIVIL ENG'],
            [2023, 'Mira', 'Georges', 'Salim', 'ELECTRICAL ENG'],
            [2023, 'Omar', 'Bilal', 'Sidawi', 'MECHANICAL ENG'],
            [2023, 'Benito', 'Mario', 'Sleiman', 'COMP COM ENG'],
            [2025, 'Costantinos', 'Elie', 'Takla', 'CIVIL ENG'],
            [2025, 'Steven', 'Victor', 'Tannous', 'CIVIL ENG'],
            [2020, 'Mabelle', 'Maroun', 'Tauk', 'MECHANICAL ENG'],
            [2022, 'Maria', 'Joseph', 'Tawk', 'MECHANICAL ENG'],
            [2020, 'Wassim', 'Lahoud', 'Tawk', 'COMP COM ENG'],
            [2022, 'Serge', 'Michel', 'Tlaij', 'MECHANICAL ENG'],
            [2020, 'Lara', 'Adiel', 'Yassin', 'PETROLEUM ENG'],
            [2025, 'Walid', 'Michel', 'Younes', 'MECHANICAL ENG'],
            [2025, 'Anna Christina', 'Hanna', 'Youssef', 'ELECTRICAL ENG'],
            [2020, 'Serge', 'Nizar', 'Zoghby', 'ELECTRICAL ENG'],
            [2025, 'Nadine', 'Mohamad', 'Abdallah', 'CA-RADIO/TV'],
            [2023, 'Daniele', 'Chady', 'Ahmad', 'ADV & MKT'],
            [2025, 'Gaelle', 'Charbel', 'Al Halel', 'ADV & MKT'],
            [2021, 'Charbel', 'Tony', 'Al Khoury', 'CA-RADIO/TV'],
            [2024, 'Perla', 'Salim', 'Al Khoury', 'ADV & MKT'],
            [2022, 'Charbel', 'Miguel', 'Al Makdisi', 'ADV & MKT'],
            [2022, 'Jana', 'Armand', 'Alameddine', 'ADV & MKT'],
            [2023, 'Louna', 'Bassam', 'Alameddine', 'ADV & MKT'],
            [2025, 'Yasmine', 'Hamze', 'Alu', 'CA-RADIO/TV'],
            [2023, 'Roy', 'Rony', 'Ayoub', 'ADV & MKT'],
            [2023, 'Lamita', 'Antoine', 'Azar', 'ADV & MKT'],
            [2024, 'Abdallah', 'Roger', 'Baftaros', 'ADV & MKT'],
            [2023, 'Maria', 'Elias', 'Batkoum', 'ADV & MKT'],
            [2023, 'Rita', 'Tony', 'Bou Haydar', 'ADV & MKT'],
            [2023, 'Carole', 'Nicolas', 'Bou Nicolas', 'ADV & MKT'],
            [2023, 'Emile', 'Elias', 'Bou Tannous', 'ADV & MKT'],
            [2024, 'Miled', 'Joseph', 'Bouty', 'ADV & MKT'],
            [2022, 'Myriam', 'Pierre', 'Chahla', 'ADV & MKT'],
            [2025, 'Clarissa', 'Sarkis', 'Chalita', 'ADV & MKT'],
            [2023, 'Christelle', 'Claude', 'Challouhi', 'ADV & MKT'],
            [2023, 'Tina', 'Jack', 'Chalouhi', 'CA-RADIO/TV'],
            [2023, 'Michel', 'Antoun', 'Chaouhy', 'ADV & MKT'],
            [2024, 'Hanna', 'Elie', 'Licha', 'BBA-MANAGEMENT'],
            [2020, 'Anthony', 'Andre', 'Makary', 'BBA-MANAGEMENT'],
            [2020, 'Miled', 'Mtanios', 'Maroun', 'BBA-IBM'],
            [2023, 'Salwa', 'Mtanios', 'Maroun', 'BBA-IBM'],
            [2023, 'Lina', 'Ahmad', 'Mayna', 'BBA-MANAGEMENT'],
            [2024, 'Maria', 'Antonio', 'Mekary', 'BBA-ACCOUNTING'],
            [2024, 'Toni', 'Hanna', 'Merhi', 'BBA-MANAGEMENT'],
            [2025, 'Charbel', 'Andre', 'Mikael', 'BBA-MARKETING'],
            [2024, 'Raeka', 'Charles', 'Mrad', 'BBA-IBM'],
            [2022, 'Luciana Lee', 'Samir', 'Nahoum', 'BBA-MANAGEMENT'],
            [2025, 'Marc', 'Joseph', 'Nasrallah', 'BBA-IBM'],
            [2024, 'Yorgo', 'Constantine', 'Nassif Mattar', 'BBA-FIN ENG'],
            [2023, 'Baha', 'Nazih', 'Neouchy', 'BBA-MARKETING'],
            [2023, 'Jawna', 'Mohamed', 'Obeid', 'BBA-MANAGEMENT'],
            [2023, 'Chafika', 'Adnan', 'Othman', 'BBA-FIN ENG'],
            [2023, 'Dia', 'Chadi', 'Romanos', 'BBA-IBM'],
            [2024, 'Bachir', 'Antoine', 'Roumieh', 'BBA-BANK & FIN'],
            [2024, 'Nada', 'Antonios', 'Roustom', 'BBA-MANAGEMENT'],
            [2025, 'Abdallah', 'Jamil', 'Saad', 'BBA-FIN ENG'],
            [2024, 'Julyana', 'Mehsen', 'Saadeh', 'BBA-ACCOUNTING'],
            [2020, 'Gisele', 'Adonis', 'Saba Youssef', 'BBA-FIN ENG'],
            [2021, 'Charbel', 'Moussa', 'Salem', 'BBA-MARKETING'],
            [2023, 'Tracy', 'Ziad', 'Samarani', 'BBA-IBM'],
            [2023, 'Jason', 'Elia', 'Sammour', 'BBA-ACCOUNTING'],
            [2024, 'Joseph', 'Georges', 'Sammour', 'BBA-FIN ENG'],
            [2025, 'Miguel', 'George', 'Semaan', 'BBA-BANK & FIN'],
            [2025, 'Joya', 'Youssef', 'Shyte', 'BBA-FIN ENG'],
            [2023, 'Pamela', 'Elie', 'Smaily', 'BBA-MANAGEMENT'],
            [2024, 'Elie', 'Michel', 'Tannous', 'BBA-MANAGEMENT'],
            [2022, 'Sophia', 'Youssef', 'Tannous', 'BBA-IBM'],
            [2024, 'Erica', 'Chehwan', 'Tannoussaad', 'BBA-MANAGEMENT'],
            [2024, 'Celine', 'Maroun', 'Tawk', 'BBA-MARKETING'],
            [2025, 'Joya', 'Dani', 'Maroun', 'ARCHITECTURE'],
            [2024, 'Mohammed', 'Youssef', 'Marroun', 'INTERIOR DESIGN'],
            [2022, 'Joe', 'Georges', 'Mikhael', 'ARCHITECTURE'],
            [2022, 'Lynn', 'Georges', 'Milan', 'ARCHITECTURE'],
            [2021, 'Caline', 'Rami', 'Moawad', 'INTERIOR DESIGN'],
            [2023, 'Dina', 'Fadi', 'Mrad', 'ARCHITECTURE'],
            [2023, 'Marilyn', 'Antoun', 'Mrad', 'ARCHITECTURE'],
            [2024, 'Elie', 'Elias', 'Nakhoul', 'INTERIOR DESIGN'],
            [2025, 'Serena', 'Majed', 'Nassar', 'ARCHITECTURE'],
            [2022, 'Johny', 'Joseph', 'Nassif', 'INTERIOR DESIGN'],
            [2021, 'Rita', 'Fouad', 'Nehme', 'ARCHITECTURE'],
            [2023, 'Roy', 'Alain', 'Rizk', 'INTERIOR DESIGN'],
            [2024, 'Tony Junior', 'Tony', 'Saad', 'ARCHITECTURE'],
            [2021, 'Christina', 'Simon', 'Salloum', 'INTERIOR DESIGN'],
            [2022, 'Jack', 'Joseph', 'Salloum', 'ARCHITECTURE'],
            [2021, 'Sarkis', 'Ghassan', 'Sarkis', 'ARCHITECTURE'],
            [2025, 'Catherina', 'Tony', 'Sleiman', 'INTERIOR DESIGN'],
            [2022, 'Joya', 'Youssef', 'Tahech', 'ARCHITECTURE'],
            [2023, 'Charbel', 'Badoui', 'Yammine', 'FASHION DESIGN'],
            [2024, 'Elissa', 'Joseph', 'Yammine', 'INTERIOR DESIGN'],
            [2022, 'Stephanie', 'Rami', 'Zablith', 'INTERIOR DESIGN'],
            [2023, 'Esber', 'Joseph', 'Al Akkawi', 'MED LAB TECH'],
            [2023, 'Gracia', 'Maroun', 'Al Alam', 'NTR & DIETETICS'],
            [2022, 'Jessy', 'Joseph', 'Al-Taabach', 'MED LAB TECH'],
            [2023, 'Yousef', 'Johnny', 'Aoun', 'MED LAB TECH'],
            [2023, 'Katia', 'Zaher', 'Arabi', 'MED LAB TECH'],
            [2023, 'Reine', 'Mohamad', 'Assaad', 'MED LAB TECH'],
            [2022, 'Christine', 'Joseph', 'Chaar', 'MED LAB TECH'],
            [2025, 'Leonie', 'Eddy', 'Chaine', 'NTR & DIETETICS'],
            [2023, 'Mirna', 'Elias', 'Daboul', 'MED LAB TECH'],
            [2023, 'Aquilina', 'Badoui', 'Dahdah', 'NTR & DIETETICS'],
            [2023, 'Yasmina', 'Omar', 'Darwiche', 'MED LAB TECH'],
            [2024, 'Sandra', 'Fadi', 'Diab', 'MED LAB TECH'],
            [2022, 'Taleen', 'Rabih', 'El Cheikh', 'NTR & DIETETICS'],
            [2023, 'Rebecca', 'Bchara', 'El Cid', 'NTR & DIETETICS'],
            [2023, 'Rossa-Maria', 'Georges', 'Farres', 'NTR & DIETETICS'],
            [2023, 'Marilyn', 'Michel', 'Hannoush', 'MED LAB TECH'],
            [2023, 'Fatima', 'Abdul Rahman', 'Hasso', 'MED LAB TECH'],
            [2023, 'Lea', 'Joseph', 'Hbayter', 'MED LAB TECH'],
            [2023, 'Gaelle', 'Michel', 'Jabbour', 'NTR & DIETETICS'],
            [2025, 'Melanie', 'Naim', 'Kahleh', 'NTR & DIETETICS'],
            [2022, 'Fabienne', 'Fadi', 'Khoury', 'MED LAB TECH'],
            [2025, 'Adreana', 'Charbel', 'Laoun Succar', 'MED LAB TECH'],
            [2023, 'Christabelle', 'Charbel', 'Laoun Succar', 'NTR & DIETETICS'],
            [2025, 'Tara', 'Ahmad Bilal', 'Sabouneh', 'NTR & DIETETICS'],
            [2023, 'Joya', 'Joseph', 'Saleh', 'MED LAB TECH'],
            [2023, 'Serena', 'Tony', 'Zaatar', 'NTR & DIETETICS'],
        ];

        $usedNduNos = [];
        $usedHandles = [];

        foreach ($chairs as [$nduNo, $first, $father, $last, $username, $role, $email, $majorId]) {
            $plainPassword = $nduNo . '@ndu_';

            DB::table('users')->insert([
                'ndu_no' => $nduNo,
                'name' => $first,
                'father_name' => $father,
                'last_name' => $last,
                'username' => $username,
                'role' => (string) $role,
                'major_id' => $majorId,
                'email' => $email,
                'password' => Hash::make($plainPassword),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $usedNduNos[$nduNo] = true;
            $usedHandles[$username] = true;
        }

        foreach ($students as [$year, $first, $father, $last, $rawMajor]) {
            $majorName = $majorMap[$rawMajor] ?? null;
            $majorId = $majorName ? ($majorIdsByName[$majorName] ?? null) : null;

            $first = $this->formatName($first);
            $father = $this->formatName($father);
            $last = $this->formatName($last);

            $nduNo = $this->generateUniqueNduNo((int) $year, $usedNduNos);
            $username = $this->generateUniqueHandle($first, $father, $last, $usedHandles);
            $email = $username . '@ndu.edu.lb';

            $plainPassword = $nduNo . '@ndu_';

            DB::table('users')->insert([
                'ndu_no' => $nduNo,
                'name' => $first,
                'father_name' => $father,
                'last_name' => $last,
                'username' => $username,
                'role' => '1',
                'major_id' => $majorId,
                'email' => $email,
                'password' => Hash::make($plainPassword),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    protected function generateUniqueNduNo(int $year, array &$usedNduNos): string
    {
        do {
            $nduNo = (string) $year . str_pad((string) mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (isset($usedNduNos[$nduNo]));

        $usedNduNos[$nduNo] = true;

        return $nduNo;
    }

    protected function generateUniqueHandle(string $first, string $father, string $last, array &$usedHandles): string
    {
        $base = $this->normalizePart(substr($first, 0, 1) . substr($father, 0, 1) . $last);

        if ($base === '') {
            $base = 'student';
        }

        $handle = $base;
        $counter = 2;

        while (isset($usedHandles[$handle])) {
            $handle = $base . $counter;
            $counter++;
        }

        $usedHandles[$handle] = true;

        return $handle;
    }

    protected function normalizePart(string $value): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);

        if ($ascii === false) {
            $ascii = $value;
        }

        return preg_replace('/[^a-z0-9]/', '', strtolower($ascii)) ?? '';
    }

    protected function formatName(string $value): string
    {
        $value = trim(preg_replace('/\s+/', ' ', $value) ?? $value);

        return mb_convert_case(mb_strtolower($value, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }
}
