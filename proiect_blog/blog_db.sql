-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 11, 2026 at 08:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blog_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_name`, `comment_text`, `created_at`) VALUES
(2, 3, 'denis', 'misto', '2026-01-11 19:24:52');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `image`, `created_at`) VALUES
(1, 'De la un ghemotoc tremurând la un motor de tors', 'Știți sentimentul acela când faci ceva mic, dar care se simte uriaș? Așa m-am simțit când am luat aceste mici ghemotoace de pe stradă și le-am adus la căldură. E fascinant cât de repede se transformă un pui speriat într-un mic \'motor de tors\' imediat ce primește puțină atenție și o burtică plină.\r\n\r\nPostarea de azi este despre fericirea care vine în doze mici, cu urechi ascuțite și botișoare umede. Vă invit să faceți cunoștință cu noii mei prieteni!', '1768156977_image_2026-01-11_204256821.png', '2026-01-11 18:42:57'),
(2, 'Este 2026: Mai merită să înveți Web Development nativ sau ne mutăm toți pe platforme No-Code?', 'Salutare tuturor!\r\n\r\nSuntem în 2026 și, dacă arunci o privire pe feed-ul tău de social media, probabil vezi reclame la tool-uri AI care promit să-ți facă un site întreg dintr-un singur prompt sau platforme No-Code atât de avansate încât par desprinse din filmele SF. În acest context, apare întrebarea firească pe care mulți dintre noi (mai ales cei aflați la început de drum) ne-o punem: Mai are rost să ne batem capul cu HTML, CSS sau JavaScript?\r\n\r\n„Codul a murit, trăiască No-Code!” – Sau nu?\r\nExistă o tabără care spune că să scrii cod manual astăzi e ca și cum ai încerca să construiești o mașină de la zero când ai deja una de lux în garaj. Platformele No-Code au devenit incredibil de puternice. Poți lansa un magazin online sau o aplicație de gestiune în câteva ore, fără să știi ce este acela un div sau un endpoint.\r\n\r\nPentru un antreprenor care vrea să testeze o idee rapid, No-Code este o binecuvântare. Dar... există un „dar” mare.\r\n\r\nDe ce cred că Web Dev-ul nativ rămâne „superputerea” supremă\r\nDeși tool-urile automate sunt uimitoare, iată de ce consider că baza tehnică rămâne esențială:\r\n\r\nLibertate totală vs. „Cușca aurită”: Cu No-Code, ești limitat de ce a decis dezvoltatorul platformei că poți face. Când știi cod, singura limită este imaginația ta (și poate numărul de cafele băute).\r\n\r\nPerformanță și Optimizare: AI-ul generează cod care „funcționează”, dar un developer bun scrie cod care este eficient, rapid și ușor de întreținut. În 2026, viteza de încărcare contează mai mult ca niciodată.\r\n\r\nCine repară AI-ul când se strică? Atunci când o platformă No-Code dă o eroare bizară sau un tool de AI generează un bug complex, tot de un om care înțelege arhitectura din spate este nevoie.\r\n\r\nConcluzia mea (The Hot Take)\r\nNu cred că trebuie să alegem o singură tabără. Viitorul aparține „Developerului Hibrid”. Cel care folosește AI și No-Code pentru a lucra de 10 ori mai rapid, dar care știe exact ce se întâmplă sub capotă atunci când lucrurile devin serioase.\r\n\r\nVoi ce credeți? V-ați baza afacerea sau portofoliul exclusiv pe o platformă unde nu aveți acces la codul sursă, sau preferați siguranța pe care v-o dă limbajul nativ?', '1768158285_image_2026-01-11_210444074.png', '2026-01-11 19:04:45'),
(3, 'Dark Mode vs. Light Mode: Bătălia supremă a ochilor noștri (și a preferințelor personale)', 'Salutare tuturor!\r\n\r\nAstăzi vorbim despre o dilemă care a împărțit lumea tech în două tabere ireconciliabile: Dark Mode sau Light Mode? Deși telefoanele și sistemele noastre de operare ne oferă ambele variante, pentru mine alegerea a fost clară de mult timp.\r\n\r\nDacă mă întrebați pe mine, sunt un Dark Mode enthusiast convins. De la editorul de cod și până la cea mai banală aplicație de notițe, totul în ecosistemul meu digital este setat pe negru sau gri închis. Dar de ce există această „bătălie” și ce îi face pe oameni să rămână fideli albului orbitor?\r\n\r\nTabăra Light Mode: Nostalgia foii de hârtie\r\nCei care preferă Light Mode merg pe ideea de claritate. Text negru pe fundal alb – exact ca o carte sau un ziar. Este setarea ideală dacă lucrezi afară, în plin soare, sau dacă ai o cameră extrem de luminoasă. Deși oferă un contrast maxim, pentru mulți dintre noi, după câteva ore, ecranul începe să se simtă ca o lanternă îndreptată direct în ochi.\r\n\r\nDe ce „Dark Mode” este, pentru mine, singura opțiune corectă\r\nCa cineva care petrece ore în șir în fața ecranelor (fie că scriu cod, navighez pe net sau mă uit la clipuri tech), Dark Mode nu este doar o preferință estetică, ci un stil de viață. Iată de ce sunt în această tabără:\r\n\r\nConfort vizual total: Nimic nu se compară cu liniștea pe care o simt ochii mei când trec de la un site alb strident la o interfață întunecată. Oboseala oculară este mult redusă, mai ales în sesiunile de lucru de seară.\r\n\r\nFocus pe ce contează: Într-o interfață Dark Mode, culorile codului (syntax highlighting) sau imaginile ies mult mai bine în evidență. Fundalul dispare în plan secund, lăsând conținutul să strălucească.\r\n\r\nEconomie de baterie (și de energie proprie): Pe ecranele OLED, pixelii negri sunt pur și simplu stinși. Asta înseamnă extra minute de baterie pentru laptop sau telefon și, simbolic, mai puțină „energie” irosită pe strălucire inutilă.\r\n\r\nEstetica modernă: Să fim sinceri, totul arată mult mai „pro” și mai elegant pe negru. Are acel vibe de cyberpunk și eficiență pe care Light Mode pur și simplu nu îl poate replica.\r\n\r\nVerdictul: Odată ce treci la Dark, nu te mai întorci\r\nDeși înțeleg utilitatea Light Mode-ului în anumite condiții specifice de lumină, pentru un entuziast ca mine, negrul este baza. Este modul în care tehnologia devine mai puțin invazivă și mai prietenoasă cu sănătatea noastră vizuală.\r\n\r\nDacă încă folosești Light Mode la 11 noaptea... ochii tăi probabil vor să-ți spună ceva! Te încurajez să faci trecerea măcar pentru o zi. S-ar putea să descoperi că nu te mai poți întoarce niciodată înapoi.\r\n\r\nVoi din ce tabără faceți parte? Sunteți aliații mei în #DarkMode sau încă mai credeți în supremația #LightMode? Aștept comentariile voastre (preferabil citite pe un fundal întunecat)!', '1768158774_image_2026-01-11_211251440.png', '2026-01-11 19:12:54'),
(4, 'Obiectele tech din copilărie pe care mi-aș dori să le mai am și azi (și amintirile care vin cu ele)', 'Salutare tuturor, pasionați de tehnologie și de amintiri!\r\n\r\nAzi facem o mică pauză de la ultimele gadgeturi sclipitoare și de la dezbaterile despre AI, pentru a ne scufunda într-un subiect care, recunosc, mă face să zâmbesc (și să mă simt puțin bătrân): obiectele tech din copilărie pe care mi-aș dori să le mai am și azi.\r\n\r\nNu vorbim de iPhone-ul X, ci de acele piese de tehnologie care, la vremea lor, ne-au făcut să ne simțim la fel de cool precum Elon Musk azi. Erau simple, poate puțin stângace, dar fiecare dintre ele vine cu o poveste.\r\n\r\nHaideți să ne amintim împreună!\r\n1. Telefonul Nokia 3310 (sau un \"frate\" de-al său)\r\nAh, legendarul Nokia 3310! Nu era doar un telefon, era o fortăreață. Puteai să-l scapi pe jos de la etajul 3 și să-ți faci griji mai mult pentru gresie decât pentru el. Bateria ținea o săptămână, iar jocul Snake era entertainment-ul suprem în autobuz. Îmi amintesc cu drag de sunetele polifonice, de SMS-urile scrise cu T9 și de sentimentul că aveam un obiect indestructibil în buzunar. Odată am rămas fără baterie și, în disperare, am mai scos-o și am pus-o la loc și a mai mers 5 minute. Magie curată!\r\n\r\n2. CD Player-ul portabil (cu anti-skip de 40 de secunde!)\r\n\r\n\r\n\r\n\r\nCine își mai amintește cum ardeam CD-uri cu muzică de pe net sau de la prieteni? CD Player-ul ăla voluminos, care sărea la fiecare pas făcut mai hotărât, era definiția libertății muzicale. Eram dependent de funcția „anti-skip” de 40 de secunde, care te scotea din orice situație. Îmi plăcea să răsfoiesc map-ul cu CD-uri și să aleg coloana sonoră pentru fiecare zi. Acum, e totul pe Spotify, la un click distanță, dar parcă lipsește ritualul.\r\n\r\n3. Consola de jocuri fără internet (și cartușele suflate)\r\n\r\n\r\n\r\n\r\nCine a zis că n-aveam \"cloud gaming\"? Era cloud-ul de praf pe care-l suflam din cartușele de Nintendo/Sega! Ore întregi petrecute în fața televizorului cu tub, fără chat-uri vocale, fără \"lag\" (bine, doar dacă nu suflai bine în cartuș!). Era o lume mai simplă, unde scorul mare la Super Mario sau Contra te făcea regele clasei. Ah, și senzația aia când descopereai un cod de \"vieți infinite\" dintr-o revistă... neprețuit!\r\n\r\n4. Aparatul foto compact cu rând de dată pe poză', '1768159035_image_2026-01-11_211711168.png', '2026-01-11 19:17:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'denis', '$2y$10$QuiTQonkejquiUM9RoC39eAhLDDtdD9PJE9BlZ5rPX8lK57hwNism', 'user', '2026-01-11 17:55:17'),
(2, 'andrei', '$2y$10$xmGV/n5JsGEpLjzuOpkAQ.GTkGYBvj8GBBmpuGalAyotejPfdd24G', 'admin', '2026-01-11 17:56:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
