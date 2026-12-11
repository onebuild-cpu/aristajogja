-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 08, 2026 at 11:19 AM
-- Server version: 8.0.46-cll-lve
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `homiefo2_gudangpc`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `website_url`, `description`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'ASUS', 'asus', '/uploads/brands/brand_1796119547_e51f99ec.webp', 'https://www.asus.com/id/store/', '<p>ASUS (ASUSTeK Computer Inc.) adalah perusahaan teknologi multinasional asal Distrik Beitou, Taipei, Taiwan yang berdiri sejak tahun 1989. Dikenal luas di pasar global maupun Indonesia sebagai produsen papan induk (motherboard) nomor satu di dunia, ASUS juga menghadirkan ekosistem perangkat keras lengkap mulai dari laptop konsumer Zenbook dan Vivobook, lini gaming Republic of Gamers (ROG) dan TUF Gaming, kartu grafis (VGA), monitor profesional ProArt, perangkat jaringan router, hingga smartphone Zenfone dan ROG Phone.</p><p><br></p><p>Daftar Isi (Table of Contents)</p><p>1. Profil dan Sejarah Perjalanan ASUS</p><p>2. Filosofi Nama, Inovasi Teknologi, dan Reputasi Global</p><p>3. Kategori dan Lini Produk Utama yang Ditawarkan ASUS</p><p>4. Kehadiran Ekosistem dan Layanan Purna Jual ASUS di Indonesia</p><p>5. Panduan Membandingkan Harga Produk ASUS di Gudang PC</p><p>6. Pertanyaan yang Sering Diajukan (FAQ) Seputar Produk ASUS</p><p><br></p><p>1. Profil dan Sejarah Perjalanan ASUS</p><p>Perjalanan ASUS dimulai pada 2 April 1989 di Taipei, Taiwan, ketika empat insinyur perangkat keras mantan karyawan Acer—yakni T.H. Tung, Ted Hsu, Wayne Hsieh, dan M.T. Liao—memutuskan untuk mendirikan perusahaan desain dan manufaktur papan induk komputer secara mandiri. Pada masa awal berdirinya, industri komputer pribadi global masih didominasi oleh raksasa teknologi asal Amerika Serikat dan Jepang, sementara produsen asal Taiwan umumnya hanya berperan sebagai subkontraktor perakitan komponen standar.</p><p>Titik balik pertama yang melambungkan nama ASUS di panggung teknologi internasional terjadi pada akhir tahun 1989 melalui pengembangan papan induk berbasis prosesor Intel 486. Kala itu, Intel merilis prosesor 486 terbaru mereka dan lebih dulu mengirimkan sampel rekayasa kepada perusahaan-perusahaan komputer besar seperti IBM sebelum memberikannya kepada produsen di Taiwan. Keempat pendiri ASUS tidak menunggu sampel resmi tersebut tiba; mereka menganalisis dokumen teknis prosesor 486 secara mendalam dan merancang prototipe motherboard mereka sendiri dari nol.</p><p>Ketika para insinyur ASUS membawa prototipe motherboard tersebut ke kantor pusat Intel di Taiwan untuk diuji, papan induk milik IBM justru mengalami kendala teknis saat pengujian berlangsung. Sebaliknya, motherboard buatan ASUS berjalan stabil tanpa hambatan. Peristiwa bersejarah ini membangun kepercayaan strategis yang sangat erat antara Intel dan ASUS, sehingga pada generasi prosesor berikutnya ASUS selalu mendapatkan akses lebih awal terhadap arsitektur chip terbaru Intel.</p><p>Memasuki dekade 1990-an dan 2000-an, ASUS tumbuh pesat dari sekadar produsen motherboard OEM menjadi merek perangkat keras global yang diperhitungkan. Pada tahun 1997, ASUS meluncurkan seri notebook pertamanya (ASUS P6300) yang bahkan terpilih untuk menemani misi luar angkasa di stasiun ruang angkasa Mir selama lebih dari 600 hari tanpa mengalami kegagalan sistem. Keberhasilan tersebut membuktikan standar ketahanan rekayasa perangkat keras ASUS di lingkungan ekstrem. Pada tahun 2006, ASUS kembali mencetak terobosan besar dengan memperkenalkan sub-merek Republic of Gamers (ROG) yang didedikasikan khusus bagi kalangan antusias performa tinggi dan komunitas esports.</p><p>Seiring berkembangnya skala bisnis, pada tahun 2008 ASUS melakukan restrukturisasi perusahaan secara menyeluruh menjadi tiga entitas terpisah guna menjaga fokus inovasi: ASUSTeK Computer Inc. yang berfokus pada pengembangan produk bermerek sendiri, Pegatron untuk layanan manufaktur OEM PC dan periferal, serta Unihan Corporation untuk manufaktur non-PC. Langkah strategis ini membuat ASUS mampu memperluas portofolio produknya ke segmen ultrabook tipis, monitor kelas studio, perangkat jaringan Wi-Fi berkecepatan tinggi, hingga solusi komputasi bisnis dan server.</p><p><br></p><p>2. Filosofi Nama, Inovasi Teknologi, dan Reputasi Global</p><p>Nama ASUS diambil dari empat huruf terakhir kata Pegasus, kuda bersayap dalam mitologi Yunani yang melambangkan kebijaksanaan, kemurnian, dan pengetahuan. Para pendiri sengaja menghilangkan tiga huruf pertama agar nama perusahaan berada di urutan teratas dalam direktori alfabetis bisnis global, sekaligus mencerminkan tekad untuk mencapai standar tertinggi dalam setiap produk yang dirilis.</p><p>Dalam operasional sehari-hari, ASUS mengusung slogan \"In Search of Incredible\" (Mencari Hal yang Luar Biasa). Filosofi ini diterjemahkan melalui pendekatan Design Thinking yang menempatkan kebutuhan pengguna nyata sebagai pusat pengembangan rekayasa. Beberapa tonggak inovasi teknologi yang dipelopori ASUS meliputi:</p><p>- Revolusi Netbook dan Ultrabook: Pada tahun 2007, peluncuran ASUS Eee PC memicu tren komputer portabel ringkas dan terjangkau di seluruh dunia. Tradisi portabilitas ini kemudian berevolusi menjadi seri ASUS Zenbook yang memelopori penggunaan layar OLED berakurasi warna tinggi pada laptop tipis.</p><p>- Inovasi Dual-Screen dan Modularitas: ASUS secara konsisten memperkenalkan faktor bentuk baru seperti Zenbook Duo dengan dua layar sentuh penuh, ROG Zephyrus Duo dengan ScreenPad Plus, serta ROG Flow yang memadukan fleksibilitas tablet gaming dengan kartu grafis eksternal XG Mobile.</p><p>- Standar Ketahanan Militer (MIL-STD-810H): Hampir seluruh lini laptop modern ASUS—mulai dari seri TUF Gaming, Vivobook, hingga ExpertBook—melewati serangkaian pengujian ketahanan fisik terhadap guncangan, getaran, suhu ekstrem, dan kelembapan tinggi.</p><p>- Pendinginan Cerdas dan Komponen Kelas Atas: Di ranah komponen desktop, ASUS menghadirkan teknologi pendinginan cairan logam (liquid metal) pada laptop gaming, desain kipas Axial-tech pada kartu grafis, serta arsitektur VRM digital untuk stabilitas overclocking motherboard.</p><p>Berkat konsistensi pada riset dan pengembangan (R&amp;D), ASUS secara rutin meraih ribuan penghargaan desain dan rekayasa internasional setiap tahunnya, termasuk Red Dot Design Award, iF Design Award, Good Design Award, serta masuk dalam daftar perusahaan paling dikagumi di dunia versi majalah Fortune.</p><p><br></p><p>3. Kategori dan Lini Produk Utama yang Ditawarkan ASUS</p><p>Bagi pengguna di Indonesia, ASUS menawarkan jajaran perangkat yang sangat luas dan terbagi jelas berdasarkan segmen kebutuhan, mulai dari perakit PC mandiri, pekerja profesional, kreator konten, hingga atlet esports. Berikut adalah pemetaan kategori utama produk ASUS yang terindeks di Gudang PC:</p><p>A. Komponen PC (PC Components)</p><p>Sebagai fondasi utama bisnisnya, divisi komponen PC ASUS memiliki lini yang paling lengkap di pasaran:</p><p>- Motherboard: Terbagi dalam empat keluarga besar sesuai kebutuhan pengguna. Seri ROG (Maximus &amp; Crosshair) ditujukan untuk antusias ekstrem; ROG Strix menyasar gamer dengan estetika modern dan fitur lengkap; TUF Gaming mengutamakan durabilitas komponen kelas militer untuk penggunaan jangka panjang; sedangkan seri Prime dan ProArt dirancang untuk rakitan produktivitas harian serta workstation kreator konten.</p><p>- Kartu Grafis (VGA): ASUS memproduksi kartu grafis berbasis chipset NVIDIA GeForce dan AMD Radeon dalam varian ROG Matrix, ROG Strix, TUF Gaming, ProArt, dan ASUS Dual yang ringkas untuk casing berukuran kecil.</p><p>- Power Supply Unit (PSU), AIO Liquid Cooler, dan Casing: ASUS melengkapi ekosistem rakitan melalui PSU bersertifikasi 80 Plus Gold hingga Titanium (ROG Thor, ROG Loki, TUF Gaming), pendingin prosesor cair ROG Ryujin dan Ryuo, serta casing aliran udara tinggi seperti ASUS Prime AP201 dan seri ROG Hyperion.</p><p>B. Laptop dan Perangkat Komputasi Portabel</p><p>Di segmen laptop, ASUS membagi portofolionya secara spesifik agar mudah disesuaikan dengan anggaran dan beban kerja:</p><p>- ASUS Vivobook: Lini laptop serbaguna untuk pelajar, mahasiswa, dan pekerja kantoran modern dengan desain tipis, layar ASUS Lumina OLED, serta harga yang kompetitif.</p><p>- ASUS Zenbook: Seri laptop premium ultraportabel yang mengedepankan bobot ringan, material logam presisi, daya tahan baterai panjang, dan performa tinggi untuk mobilitas eksekutif.</p><p>- ASUS ProArt Studiobook &amp; ProArt P16/PX13: Workstation portabel yang dikalibrasi khusus untuk editor video, animator 3D, dan fotografer profesional dengan akurasi warna Pantone Validated.</p><p>- ROG &amp; TUF Gaming Laptop: Mencakup seri legendaris seperti ROG Zephyrus yang tipis dan bertenaga, ROG Strix SCAR untuk performa esports maksimal, serta ASUS TUF Gaming A15/F15 yang menjadi favorit gamer di Indonesia karena rasio performa terhadap harga yang sangat solid.</p><p>- ASUS Chromebook &amp; ExpertBook: Solusi komputasi berbasis cloud untuk sektor pendidikan serta laptop bisnis kelas enterprise dengan fitur keamanan tingkat lanjut.</p><p>C. Monitor dan Layar Profesional (Monitors and Displays)</p><p>ASUS merupakan salah satu pemimpin global di pasar monitor gaming dan profesional melalui tiga lini utama: ROG Swift &amp; ROG Strix yang menawarkan refresh rate ultra-tinggi (hingga 540Hz) serta panel OLED respons cepat; TUF Gaming Monitor untuk bermain game kompetitif dengan anggaran terjangkau; serta ASUS ProArt Display yang dikalibrasi dari pabrik (Delta E &lt; 2) untuk kebutuhan koreksi warna studio film dan desain grafis.</p><p>D. Desktop, Mini PC, dan All-in-One (AIO)</p><p>Untuk kebutuhan meja kerja ringkas maupun ruang keluarga, ASUS menghadirkan seri ASUS NUC (Next Unit of Computing) yang ringkas seukuran telapak tangan, PC desktop bisnis ExpertCenter, PC All-in-One seri Zen AiO dan M3402, hingga desktop gaming rakitan pabrik ROG G22CH.</p><p>E. Periferal Gaming dan Perangkat Jaringan (Peripherals &amp; Networking)</p><p>Ekosistem ASUS diperkuat oleh periferal seperti mouse nirkabel ultra-ringan ROG Harpe Ace, keyboard mekanikal kustom ROG Azoth, headset gaming Delta dan Cetra, serta konsol genggam PC ROG Ally. Di sektor jaringan, ASUS menyediakan router Wi-Fi 6 dan Wi-Fi 7 berkinerja tinggi seperti seri ZenWiFi Mesh, RT-AX, hingga router gaming ROG Rapture.</p><p>F. Smartphone (ROG Phone &amp; Zenfone)</p><p>Di ranah perangkat seluler, ASUS memfokuskan inovasinya pada dua identitas kuat: ROG Phone sebagai standar smartphone gaming dengan sistem pendingin aktif AeroActive Cooler dan tombol ultrasonik AirTrigger, serta Zenfone yang dikenal lewat performa flagship dalam bodi ringkas maupun kemampuan stabilisasi kamera gimbal.</p><p><br></p><p>4. Kehadiran Ekosistem dan Layanan Purna Jual ASUS di Indonesia</p><p>Di Indonesia, ASUS memiliki basis pengguna yang sangat besar dan salah satu jaringan distribusi serta layanan purna jual terluas di industri teknologi tanah air. Melalui kantor perwakilan resmi ASUS Indonesia dan jaringan distributor resmi seperti Astrindo, Datascript, Metrodata, maupun Synnex Metrodata Indonesia (SMI), produk-produk ASUS mudah ditemukan baik di pusat perbelanjaan komputer fisik maupun toko resmi di berbagai marketplace.</p><p>Salah satu keunggulan utama membeli produk ASUS bergaransi resmi di Indonesia adalah kejelasan perlindungan purna jualnya:</p><p>- Jaringan ASUS Service Center Luas: Pusat perbaikan resmi tersebar di puluhan kota besar dan kabupaten di seluruh Indonesia, memudahkan proses klaim garansi tanpa harus mengirim unit ke luar kota.</p><p>- ASUS VIP Perfect Warranty: Untuk berbagai lini laptop resmi, ASUS menyertakan perlindungan ekstra pada tahun pertama yang menanggung hingga 80% biaya suku cadang akibat kerusakan tidak disengaja oleh pengguna (seperti ketumpahan cairan atau terjatuh).</p><p>- Garansi Komponen Resmi 3 Tahun: Mayoritas motherboard, kartu grafis, dan monitor ASUS yang didistribusikan secara resmi di Indonesia dilindungi masa garansi hingga 3 tahun penuh dengan dukungan pengecekan nomor seri (serial number) secara daring.</p><p><br></p><p>5. Panduan Membandingkan Harga Produk ASUS di Gudang PC</p><p>Karena tingginya popularitas merek ASUS di Indonesia, satu tipe produk yang sama sering kali dijual oleh puluhan hingga ratusan toko di berbagai platform e-commerce seperti Tokopedia, Shopee, TikTok Shop, dan Lazada dengan selisih harga yang cukup signifikan. Perbedaan harga tersebut umumnya dipengaruhi oleh promo potongan platform, status keanggotaan toko, hingga perbedaan varian memori atau paket bundling.</p><p>Gudang PC hadir sebagai direktori pembanding harga independen untuk membantu Anda menemukan penawaran terbaik sebelum bertransaksi. Berikut tips memaksimalkan pencarian produk ASUS melalui Gudang PC:</p><p>1. Cocokkan Kode Model (Part Number): Pada laptop atau motherboard ASUS, satu huruf berbeda pada kode seri (misalnya antara seri B550M-A dan B550M-K, atau kode prosesor pada Vivobook) menandakan perbedaan spesifikasi slot maupun generasi komponen. Pastikan Anda mengecek nomor model lengkap yang tertera di halaman spesifikasi produk Gudang PC.</p><p>2. Bandingkan Harga Lintas Marketplace: Gunakan tabel perbandingan toko di setiap halaman produk Gudang PC untuk melihat perbandingan harga terkini antar penjual resmi dan rekanan tepercaya di Tokopedia, Shopee, dan TikTok Shop dalam satu layar.</p><p>3. Pastikan Status Garansi Resmi Indonesia: Selalu utamakan toko dengan reputasi terverifikasi (Official Store atau Power Merchant/Mall) untuk memastikan unit yang Anda beli dilindungi garansi resmi distributor Indonesia, bukan barang rekondisi atau garansi tidak resmi.</p><p><br></p><p>6. Pertanyaan yang Sering Diajukan (FAQ) Seputar Produk ASUS</p><p>Apakah semua produk ASUS di Gudang PC bergaransi resmi Indonesia?</p><p>Gudang PC mengindeks penawaran produk ASUS dari berbagai toko resmi (Official Store) dan penjual tepercaya di marketplace Indonesia. Sebelum melakukan checkout di marketplace tujuan, pastikan Anda membaca keterangan garansi resmi pada deskripsi toko masing-masing.</p><p>Apa perbedaan utama antara seri ASUS TUF Gaming dan ASUS ROG?</p><p>ASUS TUF Gaming dirancang untuk menawarkan durabilitas tangguh dengan standar ketahanan militer dan rasio harga-performa yang ekonomis bagi gamer arus utama. Sementara itu, ASUS ROG (Republic of Gamers) merupakan lini flagship yang membawa material premium, sistem pendingin paling canggih, fitur overclocking mendalam, serta spesifikasi tertinggi tanpa kompromi.</p><p>Bagaimana cara memeriksa keaslian garansi laptop atau komponen ASUS?</p><p>Anda dapat mengecek status dan masa berlaku garansi resmi ASUS secara mandiri dengan memasukkan Serial Number (nomor seri yang tertera pada stiker bodi perangkat atau kotak kemasan) melalui situs resmi pemeriksaan status garansi ASUS Indonesia.</p><p>Di marketplace mana saja harga produk ASUS dibandingkan oleh Gudang PC?</p><p>Gudang PC mengumpulkan dan memperbarui data harga produk ASUS dari berbagai marketplace utama di Indonesia, meliputi Tokopedia, Shopee, TikTok Shop, Lazada, serta toko komputer rekanan resmi.</p>', 'published', 1, 1, '2026-12-01 03:05:48', '2026-12-02 22:31:38'),
(2, 'Acer', 'acer', '/uploads/brands/brand_1796119572_b402d831.webp', 'https://www.acerid.com/', '<p dir=\"ltr\" data-path-to-node=\"0\">Acer (Acer Inc.) adalah perusahaan multinasional asal Taiwan yang memproduksi perangkat keras komputer dan elektronik. Didirikan pada tahun 1976 oleh Stan Shih dan Carolyn Yeh (awalnya bernama Multitech), perusahaan ini berkantor pusat di Kota Taipei Baru</p><p dir=\"ltr\" data-path-to-node=\"0\">Daftar Isi (Table of Contents)</p><p dir=\"ltr\" data-path-to-node=\"0\">Ringkasan Brand Acer di Indonesia</p><p dir=\"ltr\" data-path-to-node=\"0\">Sejarah dan Evolusi Acer: Dari Multitech Taiwan hingga Raksasa Teknologi Global</p><p dir=\"ltr\" data-path-to-node=\"0\">Awal Berdiri dan Terobosan Mikroprosesor (1976–1988)</p><p dir=\"ltr\" data-path-to-node=\"0\">Inovasi Konsep Smiling Curve dan Ekspansi Global (1990–2008)</p><p dir=\"ltr\" data-path-to-node=\"0\">Era Modern, Ekosistem Gaming, dan Komputasi AI (2015–Sekarang)</p><p dir=\"ltr\" data-path-to-node=\"0\">Kehadiran PT Acer Indonesia dan Fasilitas Manufaktur Lokal (AMI)</p><p dir=\"ltr\" data-path-to-node=\"0\">Panduan Lengkap Lini Produk Utama Acer di Pasaran Indonesia</p><p dir=\"ltr\" data-path-to-node=\"0\">Laptop Harian dan Pelajar: Acer Aspire Series</p><p dir=\"ltr\" data-path-to-node=\"0\">Laptop Tipis dan Produktivitas AI: Acer Swift Series</p><p dir=\"ltr\" data-path-to-node=\"0\">Laptop Gaming dan Kreator: Acer Nitro vs Acer Predator</p><p dir=\"ltr\" data-path-to-node=\"0\">Laptop dan Desktop Bisnis B2B: Acer TravelMate dan Veriton</p><p dir=\"ltr\" data-path-to-node=\"0\">Monitor Gaming dan Produktivitas: Nitro dan Predator Monitor</p><p dir=\"ltr\" data-path-to-node=\"0\">Tips Membeli Produk Acer di Marketplace Indonesia agar Tidak Salah Pilih</p><p dir=\"ltr\" data-path-to-node=\"0\">Eksplorasi Kategori dan Perbandingan Terkait di GudangPC</p><p dir=\"ltr\" data-path-to-node=\"0\">Pertanyaan yang Sering Diajukan (FAQ) seputar Produk Acer Indonesia</p><p dir=\"ltr\" data-path-to-node=\"0\"><br></p><p dir=\"ltr\" data-path-to-node=\"0\">Ringkasan Brand Acer di Indonesia</p><p dir=\"ltr\" data-path-to-node=\"0\">Acer adalah perusahaan teknologi informasi dan produsen perangkat keras multinasional asal Taiwan yang memproduksi laptop, desktop PC, monitor gaming, proyektor, server, hingga perangkat gaya hidup cerdas. Didirikan pada tahun 1976 dengan nama awal Multitech dan beroperasi secara resmi di tanah air sejak 1999 melalui PT Acer Indonesia, seluruh jajaran produk resminya kini tersedia untuk dibandingkan harganya secara langsung dari ratusan toko terpercaya di GudangPC.</p><p dir=\"ltr\" data-path-to-node=\"0\">Melalui halaman hub brand Acer di GudangPC ini, pembeli dapat menelusuri katalog lengkap mulai dari seri laptop pelajar Acer Aspire, ultrabook tipis bertenaga AI Acer Swift, laptop gaming Acer Nitro dan Predator, hingga lini monitor refresh rate tinggi dan perangkat korporasi TravelMate. Gunakan fitur pembanding harga GudangPC untuk menemukan penawaran termurah dengan jaminan Garansi Resmi Acer Indonesia tanpa perlu membuka puluhan tab marketplace secara manual.</p><p dir=\"ltr\" data-path-to-node=\"0\"><br></p><p dir=\"ltr\" data-path-to-node=\"0\">Sejarah dan Evolusi Acer: Dari Multitech Taiwan hingga Raksasa Teknologi Global</p><p dir=\"ltr\" data-path-to-node=\"0\">Memahami rekam jejak produsen perangkat keras sangat penting bagi pembeli untuk menilai kualitas rekayasa teknik, inovasi jangka panjang, serta keandalan layanan purnajual suatu merek. Acer memiliki perjalanan historis lebih dari empat dekade dalam membentuk standar industri komputer personal modern di tingkat global maupun di Indonesia.</p><p dir=\"ltr\" data-path-to-node=\"0\">Awal Berdiri dan Terobosan Mikroprosesor (1976–1988)</p><p dir=\"ltr\" data-path-to-node=\"0\">Perjalanan Acer dimulai pada tahun 1976 di Hsinchu, Taiwan, ketika Stan Shih, Carolyn Yeh, beserta lima rekan pendiri lainnya mendirikan perusahaan bernama Multitech dengan modal awal sekitar US$25.000. Pada fase perintisan tersebut, fokus utama bisnis perusahaan adalah distribusi komponen elektronik, jasa konsultasi mikroprosesor, serta penjualan perangkat edukasi pemrograman seperti Micro-Professor MPF-I yang sangat populer di kalangan pelajar dan insinyur teknik pada masanya.</p><p dir=\"ltr\" data-path-to-node=\"0\">Kemampuan riset dan pengembangan internal yang kuat membawa perusahaan mencetak tonggak sejarah penting pada tahun 1986 dengan merilis komputer personal (PC) berbasis arsitektur 32-bit lebih awal dibandingkan raksasa industri IBM. Pencapaian teknis ini membuktikan bahwa produsen asal Asia mampu memimpin inovasi arsitektur komputer, bukan sekadar menjadi perakit komponen. Setahun berselang pada 1987, nama perusahaan secara resmi diubah menjadi Acer—berasal dari akar kata Latin yang bermakna tajam, gesit, dan unggul—sebelum akhirnya melantai di bursa saham melalui penawaran umum perdana (IPO) pada April 1988.</p><p dir=\"ltr\" data-path-to-node=\"0\">Inovasi Konsep Smiling Curve dan Ekspansi Global (1990–2008)</p><p dir=\"ltr\" data-path-to-node=\"0\">Memasuki dekade 1990-an, Acer mempercepat transisi strategisnya dari pemasok komponen menjadi produsen sistem komputer utuh dengan meluncurkan lini komputer jinjing atau notebook pertamanya pada tahun 1990. Pada tahun 1992, pendiri Acer Stan Shih memperkenalkan teori manajemen rantai nilai yang kelak menjadi rujukan sekolah bisnis di seluruh dunia, yakni konsep Smiling Curve. Teori ini menjelaskan bahwa nilai tambah ekonomi tertinggi dalam industri teknologi informasi berada pada tahap riset dan pengembangan (R&amp;D) di sisi hulu, serta penguatan merek, pemasaran, dan layanan purnajual di sisi hilir, sementara proses perakitan manufaktur di bagian tengah memiliki margin paling tipis.</p><p dir=\"ltr\" data-path-to-node=\"0\">Pada tahun 1995, Acer memperkenalkan seri Aspire yang dirancang khusus sebagai komputer multimedia rumahan dengan pendekatan desain ergonomis yang lebih ramah pengguna awam dibandingkan PC kantoran berwarna abu-abu kaku pada era tersebut. Untuk mengeksekusi filosofi Smiling Curve secara murni dan menghindari benturan kepentingan dengan klien OEM, Acer melakukan langkah restrukturisasi korporasi besar pada tahun 2000 dengan memisahkan divisi manufaktur kontrak menjadi entitas independen bernama Wistron. Langkah ini membuat Acer dapat memusatkan seluruh sumber daya pada inovasi produk bermerek, lalu memperluas pangsa pasar PC global secara agresif melalui akuisisi merek komputer ternama seperti Gateway asal Amerika Serikat dan Packard Bell asal Eropa pada periode 2007 hingga 2008.</p><p dir=\"ltr\" data-path-to-node=\"0\">Era Modern, Ekosistem Gaming, dan Komputasi AI (2015–Sekarang)</p><p dir=\"ltr\" data-path-to-node=\"0\">Menghadapi pergeseran kebutuhan komputasi modern yang semakin terspesialisasi, Acer melakukan diversifikasi portofolio secara terukur. Pada tahun 2015, Acer meluncurkan sub-merek gaming performa tinggi bernama Predator yang segera dikenal luas berkat teknologi kipas pendingin berbahan logam super tipis AeroBlade 3D. Periode tahun 2016 hingga 2019 ditandai dengan hadirnya lini ultrabook berdesain ringkas dan elegan Acer Swift, serta lini workstation khusus kreator konten dan desainer profesional bersertifikasi akurasi warna tinggi bernama ConceptD.</p><p dir=\"ltr\" data-path-to-node=\"0\">Komitmen perusahaan terhadap gaya hidup sehat dan keberlanjutan lingkungan diwujudkan melalui peluncuran lini pemurni udara dan peralatan rumah tangga pintar Acerpure pada tahun 2020, serta seri laptop ramah lingkungan berbahan plastik daur ulang Post-Consumer Recycled (PCR) dalam keluarga produk Acer Vero pada tahun 2021. Memasuki era kecerdasan buatan generatif saat ini, Acer menjadi salah satu mitra produsen perangkat keras terdepan yang mengadopsi arsitektur Copilot+ PC dengan unit pemroses neural (NPU) khusus pada berbagai lini laptop terbarunya.</p><p dir=\"ltr\" data-path-to-node=\"0\">Kehadiran PT Acer Indonesia dan Fasilitas Manufaktur Lokal (AMI)</p><p dir=\"ltr\" data-path-to-node=\"0\">Di pasar domestik, Acer beroperasi secara resmi melalui PT Acer Indonesia sejak tahun 1999. Selama lebih dari seperempat abad, merek ini secara konsisten menempati posisi papan atas pangsa pasar komputer personal di Indonesia berkat jaringan distribusi yang menjangkau kota-kota metropolitan hingga wilayah kabupaten di seluruh nusantara.</p><p dir=\"ltr\" data-path-to-node=\"0\">Salah satu keunggulan kompetitif paling signifikan yang dimiliki Acer dibandingkan banyak merek teknologi luar negeri lainnya adalah keberadaan fasilitas perakitan lokal bernama Acer Manufacturing Indonesia (AMI) yang didirikan pada tahun 2012 di kawasan industri Jawa Barat. Pabrik modern ini merakit berbagai perangkat komputasi secara lokal untuk memenuhi regulasi Tingkat Komponen Dalam Negeri (TKDN), melayani kebutuhan program digitalisasi sektor pendidikan seperti Chromebook dan laptop pelajar, memenuhi pengadaan korporasi swasta, hingga mendukung infrastruktur teknologi instansi pemerintahan melalui portal e-Katalog nasional.</p><p dir=\"ltr\" data-path-to-node=\"0\">Dari sisi dukungan purnajual, pembeli produk resmi Acer di Indonesia dilindungi oleh jaringan Acer Customer Service Center (ACSC) yang tersebar di lebih dari 100 titik lokasi di berbagai provinsi. Selain layanan perbaikan standar, Acer juga menyediakan program perlindungan tambahan seperti Acer Priority Care yang mencakup jaminan perbaikan akibat kerusakan tidak disengaja atau Accidental Damage Protection (seperti layar pecah akibat terjatuh atau tumpahan cairan), memberikan rasa aman ekstra bagi pelajar maupun pekerja lapangan.</p><p dir=\"ltr\" data-path-to-node=\"0\">Panduan Lengkap Lini Produk Utama Acer di Pasaran Indonesia</p><p dir=\"ltr\" data-path-to-node=\"0\">Banyaknya varian perangkat yang dirilis setiap tahun sering kali membuat calon pembeli bingung membedakan posisi setiap seri. Sebelum membandingkan penawaran harga antar toko di GudangPC, pahami pembagian lima lini utama produk Acer yang beredar resmi di pasar Indonesia berikut ini.</p><p dir=\"ltr\" data-path-to-node=\"0\">Laptop Harian dan Pelajar: Acer Aspire Series</p><p dir=\"ltr\" data-path-to-node=\"0\">Seri Acer Aspire merupakan tulang punggung penjualan laptop konsumen di Indonesia karena menawarkan keseimbangan terbaik antara harga terjangkau, spesifikasi kekinian, dan keandalan penggunaan harian. Untuk anggaran mulai dari Rp 5 jutaan hingga Rp 8 jutaan, varian Acer Aspire Lite dan Aspire 3 hadir dengan pilihan prosesor Intel Core i3/i5 atau AMD Ryzen 3/5 yang sudah sangat memadai untuk mengetik dokumen, mengolah spreadsheet besar, mengikuti kelas daring, serta menikmati hiburan multimedia.</p><p dir=\"ltr\" data-path-to-node=\"0\">Sementara itu, pada rentang harga Rp 8 jutaan hingga Rp 12,5 jutaan, varian Acer Aspire 5 dan Acer Aspire Vero menawarkan peningkatan kualitas sasis yang lebih kokoh, dukungan memori DDR5 atau LPDDR5 berkecepatan tinggi, slot ekspansi penyimpanan SSD NVMe tambahan, serta kelengkapan port modern termasuk Thunderbolt 4 pada model berbasis platform Intel. Seri ini sangat ideal bagi mahasiswa dan pekerja kantoran yang membutuhkan laptop serbaguna untuk jangka pemakaian tiga hingga lima tahun ke depan.</p><p dir=\"ltr\" data-path-to-node=\"0\">Laptop Tipis dan Produktivitas AI: Acer Swift Series</p><p dir=\"ltr\" data-path-to-node=\"0\">Bagi profesional mobile, eksekutif, konsultan, maupun kreator konten ringan yang sering bekerja berpindah tempat, seri Acer Swift Go dan Swift Edge dirancang dengan prioritas utama pada portabilitas ekstrem. Menggunakan material sasis paduan aluminium-magnesium berkualitas tinggi, bobot laptop seri Swift umumnya berada di kisaran 1,1 kg hingga 1,3 kg dengan ketebalan bodi di bawah 15 milimeter.</p><p dir=\"ltr\" data-path-to-node=\"0\">Pada kisaran harga Rp 11 jutaan hingga Rp 24 jutaan, generasi terbaru Acer Swift telah ditenagai prosesor Intel Core Ultra dan AMD Ryzen AI yang dilengkapi Neural Processing Unit (NPU) terdedikasi untuk menjalankan fitur kecerdasan buatan secara lokal dengan konsumsi daya baterai yang jauh lebih hemat. Keunggulan lain seri ini terletak pada penggunaan panel layar OLED beresolusi hingga 2.8K atau 3.2K dengan cakupan warna 100% DCI-P3, menjadikannya pilihan sangat menarik bagi fotografer dan desainer grafis yang menuntut akurasi warna presisi.</p><p dir=\"ltr\" data-path-to-node=\"0\">Laptop Gaming dan Kreator: Acer Nitro vs Acer Predator</p><p dir=\"ltr\" data-path-to-node=\"0\">Acer membagi ekosistem gaming mereka ke dalam dua tingkatan yang sangat jelas agar konsumen dapat menyesuaikan anggaran dengan target performa grafis dan kualitas pendinginan yang diinginkan:</p><p dir=\"ltr\" data-path-to-node=\"0\">Pertama adalah Acer Nitro Series (mencakup model populer seperti Nitro V 15, Nitro V 16, dan Nitro 16) yang berada di rentang harga Rp 10,5 jutaan hingga Rp 22 jutaan. Generasi terbaru Acer Nitro mengusung bahasa desain bodi yang jauh lebih bersih, kalem, dan minimalis sehingga tetap pantas dibawa ke ruang kuliah maupun ruang rapat kantor. Dari sisi dapur pacu, seri ini menawarkan rasio performa-per-rupiah terbaik di kelasnya berkat kombinasi prosesor Intel Core H-Series atau AMD Ryzen 7000/8000 Series dengan kartu grafis diskrit NVIDIA GeForce RTX 3050, RTX 4050, hingga RTX 4060, layar IPS 144Hz hingga 165Hz, serta kemudahan upgrade dua slot RAM SODIMM dan dua slot SSD M.2 NVMe.</p><p dir=\"ltr\" data-path-to-node=\"0\">Kedua adalah Acer Predator Series (mencakup lini Predator Helios Neo, Predator Helios 16 dan 18, serta Predator Triton) yang dibanderol mulai dari Rp 23 jutaan hingga di atas Rp 65 jutaan. Seri Predator ditujukan bagi gamer esports kompetitif, antusias perangkat keras, serta animator 3D yang membutuhkan suplai daya kartu grafis (TGP) maksimal tanpa batasan termal. Acer membekali lini flagship ini dengan pasta termal liquid metal pada prosesor, sistem kipas logam tipis AeroBlade 3D generasi terbaru, layar berteknologi Mini-LED dengan refresh rate hingga 240Hz atau 250Hz, serta perangkat lunak kontrol performa PredatorSense yang memungkinkan pengaturan profil kipas dan overclocking secara presisi.</p><p dir=\"ltr\" data-path-to-node=\"0\">Laptop dan Desktop Bisnis B2B: Acer TravelMate dan Veriton</p><p dir=\"ltr\" data-path-to-node=\"0\">Untuk segmen usaha kecil menengah (UKM), korporasi besar, perbankan, serta instansi pemerintahan, Acer menghadirkan lini laptop bisnis TravelMate dan komputer meja Veriton pada rentang harga Rp 8,5 jutaan hingga Rp 25 jutaan. Berbeda dengan laptop konsumen biasa, perangkat TravelMate diuji menggunakan standar ketahanan militer AS MIL-STD 810H terhadap guncangan, getaran, kelembapan, dan suhu ekstrem, serta dilengkapi keyboard tahan tumpahan air.</p><p dir=\"ltr\" data-path-to-node=\"0\">Dari aspek keamanan data perusahaan, seri TravelMate dan desktop Veriton (yang tersedia dalam faktor bentuk Tower, Small Form Factor, maupun All-in-One) dilengkapi chip kriptografi perangkat keras TPM 2.0, pemindai sidik jari, penutup kamera privasi fisik, serta dukungan pengelolaan perangkat jarak jauh tingkat perusahaan. Banyak model dalam lini ini juga telah mengantongi sertifikat TKDN resmi dari Kementerian Perindustrian.</p><p dir=\"ltr\" data-path-to-node=\"0\">Monitor Gaming dan Produktivitas: Nitro dan Predator Monitor</p><p dir=\"ltr\" data-path-to-node=\"0\">Selain memimpin pasar laptop, Acer merupakan salah satu produsen monitor komputer dengan variasi produk terlengkap di Indonesia. Bagi perakit PC (PC builders) maupun pengguna laptop yang membutuhkan layar eksternal berkualitas dengan harga ekonomis antara Rp 1,3 jutaan hingga Rp 3,5 jutaan, seri monitor Acer Nitro VG0 dan Nitro XV0 menjadi favorit pasar karena sudah menawarkan panel IPS dengan refresh rate 100Hz hingga 180Hz, waktu respons cepat 0,5ms hingga 1ms, serta dukungan teknologi sinkronisasi adaptif AMD FreeSync.</p><p dir=\"ltr\" data-path-to-node=\"0\">Sementara untuk kebutuhan esports profesional dan workstation penyuntingan warna kelas atas pada rentang harga Rp 4 jutaan hingga Rp 18 jutaan, jajaran monitor Predator XB dan Predator X Series menghadirkan opsi resolusi QHD hingga 4K UHD, panel OLED dengan kontras tak terbatas, refresh rate hingga 360Hz, serta kalibrasi warna pabrik Delta E di bawah 1.</p><p dir=\"ltr\" data-path-to-node=\"0\">Tips Membeli Produk Acer di Marketplace Indonesia agar Tidak Salah Pilih</p><p dir=\"ltr\" data-path-to-node=\"0\">Banyaknya variasi kode model spesifik (SKU) pada katalog Acer sering kali membuat pembeli keliru saat membandingkan harga antar toko di Tokopedia, Shopee, Blibli, maupun toko komputer fisik. Sebelum melakukan pembayaran, terapkan empat langkah pengecekan berikut ini:</p><p dir=\"ltr\" data-path-to-node=\"0\">Verifikasi Status Garansi Resmi PT Acer Indonesia</p><p dir=\"ltr\" data-path-to-node=\"0\">Pastikan halaman deskripsi produk mencantumkan keterangan Garansi Resmi Acer Indonesia (umumnya mencakup garansi servis dan suku cadang selama 2 tahun atau 3 tahun tergantung seri) yang disertai stiker hologram resmi pada kemasan dus. Hindari membeli unit bergaransi distributor tidak resmi apabila selisih harganya hanya beberapa ratus ribu rupiah, sebab unit non-resmi tidak mendapatkan cakupan perbaikan gratis di jaringan Acer Customer Service Center Indonesia.</p><p dir=\"ltr\" data-path-to-node=\"0\">Pastikan Kelengkapan Bundling Lisensi Software Bawaan</p><p dir=\"ltr\" data-path-to-node=\"0\">Hampir seluruh laptop konsumen yang didistribusikan secara resmi oleh PT Acer Indonesia sudah menyertakan lisensi sistem operasi Windows 11 Home original serta paket aplikasi produktivitas Microsoft Office Home &amp; Student permanen (aktif seumur hidup) di dalam paket penjualannya. Periksa kembali rincian kelengkapan pada deskripsi toko untuk memastikan penjual tidak menjual terpisah lisensi perangkat lunak bawaan pabrik tersebut.</p><p dir=\"ltr\" data-path-to-node=\"0\">Cocokkan Kode Model atau SKU Lengkap (Contoh: ANV15-51-542G)</p><p dir=\"ltr\" data-path-to-node=\"0\">Dua unit laptop dengan nama seri pemasaran yang terdengar identik sering kali memiliki perbedaan spesifikasi krusial pada kapasitas memori RAM bawaan, cakupan gamut warna layar (misalnya panel standar 45% NTSC dibandingkan panel akurat 100% sRGB), atau kapasitas baterai. Selalu periksa kode SKU lengkap hingga karakter terakhir sebelum membandingkan harga antar penjual.</p><p dir=\"ltr\" data-path-to-node=\"0\">Bandingkan Harga Lintas Toko Resmi Melalui GudangPC</p><p dir=\"ltr\" data-path-to-node=\"0\">Harga untuk produk Acer dengan kode SKU yang sama persis dapat memiliki selisih antara Rp 300.000 hingga lebih dari Rp 1.200.000 antar official store dan merchant terverifikasi tergantung alokasi promo platform atau program diskon kartu bank. Gunakan halaman katalog Acer di GudangPC untuk memantau perbandingan harga secara transparan dalam satu tampilan sebelum berpindah ke toko tujuan untuk menyelesaikan transaksi.</p><p dir=\"ltr\" data-path-to-node=\"0\">Eksplorasi Kategori dan Perbandingan Terkait di GudangPC</p><p dir=\"ltr\" data-path-to-node=\"0\">Apabila Anda masih mempertimbangkan alternatif merek lain atau sedang menyusun daftar belanja komponen PC dan periferal pendukung, telusuri direktori kategori serta halaman brand terkait di GudangPC untuk mendapatkan perbandingan spesifikasi dan harga pasar yang objektif:</p><p dir=\"ltr\" data-path-to-node=\"0\">Bandingkan spesifikasi dan rentang harga produk Acer secara langsung dengan merek kompetitor utama di halaman Brand ASUS Indonesia, Brand Lenovo Indonesia, dan Brand HP Indonesia.</p><p dir=\"ltr\" data-path-to-node=\"0\">Temukan pilihan perangkat komputasi portabel sesuai anggaran belanja Anda melalui direktori kategori Laptop &amp; Notebook Terbaru atau kategori khusus Laptop Gaming Terbaik.</p><p dir=\"ltr\" data-path-to-node=\"0\">Lengkapi kebutuhan meja kerja dan rig PC rakitan Anda melalui katalog Monitor Komputer &amp; Gaming serta kategori Komponen PC Lengkap di GudangPC.</p><p dir=\"ltr\" data-path-to-node=\"0\"><br></p><p dir=\"ltr\" data-path-to-node=\"0\">Pertanyaan yang Sering Diajukan (FAQ) seputar Produk Acer Indonesia</p><p dir=\"ltr\" data-path-to-node=\"0\">Apakah seluruh produk Acer yang dijual di marketplace Indonesia bergaransi resmi?</p><p dir=\"ltr\" data-path-to-node=\"0\">Tidak semuanya, sehingga pembeli perlu cermat memeriksa keterangan penjual. Produk yang didistribusikan melalui jalur resmi PT Acer Indonesia dilindungi oleh Garansi Resmi Acer Indonesia dengan dukungan layanan di lebih dari 100 titik Acer Customer Service Center. Namun, beberapa importir umum juga memasarkan unit garansi distributor internasional yang tidak ditanggung oleh pusat servis resmi lokal.</p><p dir=\"ltr\" data-path-to-node=\"0\">Apa perbedaan utama antara laptop gaming Acer Nitro dan Acer Predator?</p><p dir=\"ltr\" data-path-to-node=\"0\">Acer Nitro (seperti seri Nitro V 15) dirancang sebagai laptop gaming kelas pemula hingga menengah di rentang harga Rp 10 jutaan hingga Rp 20 jutaan dengan fokus pada efisiensi harga, bobot yang relatif ringan, dan desain minimalis. Sebaliknya, Acer Predator (seperti seri Helios dan Triton) merupakan lini flagship berharga di atas Rp 23 jutaan yang menawarkan material bodi logam penuh, pendingin liquid metal dengan kipas AeroBlade 3D, daya GPU (TGP) maksimal, serta kualitas layar berakurasi warna dan refresh rate lebih tinggi.</p><p dir=\"ltr\" data-path-to-node=\"0\">Di mana lokasi pabrik perakitan laptop Acer di Indonesia?</p><p dir=\"ltr\" data-path-to-node=\"0\">Acer mengoperasikan fasilitas perakitan lokal bernama Acer Manufacturing Indonesia (AMI) yang berlokasi di kawasan industri di Jawa Barat. Fasilitas ini memproduksi berbagai perangkat teknologi seperti laptop, Chromebook, komputer desktop, dan server untuk memenuhi standar Tingkat Komponen Dalam Negeri (TKDN) bagi sektor pendidikan, perusahaan swasta, dan instansi pemerintahan.</p><p dir=\"ltr\" data-path-to-node=\"0\">Bagaimana cara menemukan harga laptop atau monitor Acer paling murah secara aman?</p><p dir=\"ltr\" data-path-to-node=\"0\">Gunakan fitur pembanding harga di GudangPC untuk melihat daftar harga terbaru dari berbagai toko resmi dan merchant terpercaya di Tokopedia, Shopee, dan Blibli secara berdampingan. Pastikan Anda mencocokkan kode model (SKU) yang identik agar memperoleh harga terendah tanpa mengorbankan spesifikasi panel layar, kapasitas SSD, maupun kelengkapan bonus tas dan lisensi Microsoft Office resmi.</p>', 'published', 1, 1, '2026-12-01 03:06:12', '2026-12-03 21:44:52');
INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `website_url`, `description`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(3, 'Lenovo', 'lenovo', '/uploads/brands/brand_1796119607_70f045ea.webp', 'https://www.lenovo.com/id/id', '<p>Lenovo adalah perusahaan teknologi multinasional asal Tiongkok yang memproduksi laptop, PC desktop, tablet, server, hingga perangkat pintar. Didirikan pada tahun 1984 dengan nama Legend sebelum berganti menjadi Lenovo pada 2003, perusahaan ini dikenal sebagai salah satu produsen PC terbesar di dunia.<br></p><p>Daftar Isi (Table of Contents)</p><p>Ringkasan Brand Lenovo di Indonesia</p><p>Sejarah dan Evolusi Lenovo: Dari Legend Beijing hingga Pemimpin Pasar PC Global</p><p>Awal Berdiri dan Inovasi Pemrosesan Bahasa Mandarin (1984–1994)</p><p>Ekspansi Global dan Akuisisi Bersejarah IBM ThinkPad (2003–2005)</p><p>Diversifikasi Ekosistem Gaming, Mobile, dan Komputasi AI (2014–2026)</p><p>Kehadiran PT Lenovo Indonesia dan Keunggulan Layanan Purnajual Lokal</p><p>Panduan Lengkap Lini Produk Utama Lenovo di Pasaran Indonesia</p><p>Laptop Harian, Pelajar, dan Mahasiswa: Lenovo IdeaPad Series</p><p>Laptop Tipis 2-in-1 dan Kreator: Lenovo Yoga Series</p><p>Laptop Gaming Entry-Mid dan Flagship: Lenovo LOQ vs Lenovo Legion</p><p>Laptop Bisnis dan Korporasi: Lenovo ThinkPad vs Lenovo ThinkBook</p><p>Desktop PC, Workstation, dan Monitor: ThinkCentre, ThinkStation, dan ThinkVision</p><p>Tips Membeli Produk Lenovo di Marketplace Indonesia agar Tidak Salah Pilih</p><p>Eksplorasi Kategori dan Perbandingan Terkait di GudangPC</p><p>Pertanyaan yang Sering Diajukan (FAQ) seputar Produk Lenovo Indonesia</p><p><br></p><p>Ringkasan Brand Lenovo di Indonesia</p><p>Lenovo (Lenovo Group Limited) adalah perusahaan teknologi multinasional yang secara konsisten menempati peringkat pertama sebagai produsen komputer personal (PC) terbesar di dunia berdasarkan volume pengiriman global. Berdiri sejak tahun 1984 dengan nama awal Legend dan beroperasi secara resmi di Indonesia melalui PT Lenovo Indonesia, seluruh jajaran laptop, desktop PC, workstation, hingga monitor resminya kini dapat dibandingkan harganya secara langsung dari ratusan toko terpercaya di GudangPC.</p><p>Melalui halaman hub resmi Lenovo di GudangPC ini, pembeli dapat menelusuri katalog lengkap mulai dari laptop kuliah Lenovo IdeaPad, ultrabook fleksibel Lenovo Yoga, laptop gaming Lenovo LOQ dan Legion, hingga lini laptop bisnis ikonik Lenovo ThinkPad dan ThinkBook. Gunakan fitur pembanding harga GudangPC untuk menemukan penawaran termurah dengan jaminan Garansi Resmi Lenovo Indonesia tanpa perlu membuka puluhan tab marketplace secara manual.</p><p>Sejarah dan Evolusi Lenovo: Dari Legend Beijing hingga Pemimpin Pasar PC Global</p><p>Memahami rekam jejak rekayasa teknik sebuah merek perangkat keras membantu calon pembeli menilai kualitas konstruksi, keandalan jangka panjang, serta kematangan dukungan purnajualnya. Lenovo memiliki perjalanan lebih dari empat dekade yang penuh dengan terobosan strategis dalam industri komputasi global.</p><p>Awal Berdiri dan Inovasi Pemrosesan Bahasa Mandarin (1984–1994)</p><p>Perjalanan Lenovo dimulai pada November 1984 di Beijing, Tiongkok, ketika insinyur Liu Chuanzhi bersama sepuluh rekan peneliti dari Akademi Ilmu Pengetahuan Tiongkok mendirikan perusahaan bernama Legend Holdings dengan modal awal sekitar 200.000 Renminbi. Pada masa awal operasinya, perusahaan kecil yang bermarkas di sebuah pos jaga seluas 20 meter persegi ini berfokus pada distribusi perangkat televisi, jam tangan digital, serta melakukan pemeriksaan mutu komputer impor.</p><p>Terobosan teknologi pertama yang melambungkan nama perusahaan terjadi pada akhir dekade 1980-an ketika Legend berhasil mengembangkan kartu sirkuit khusus bernama Legend Chinese Character Card. Inovasi perangkat keras ini memungkinkan sistem operasi komputer berbahasa Inggris untuk menerjemahkan, menampilkan, dan mengolah karakter huruf Mandarin secara mulus. Keberhasilan produk tersebut membuat Legend berkembang pesat, mulai memproduksi komputer personal bermerek sendiri pada tahun 1990, dan resmi mencatatkan saham perdana (IPO) di Bursa Efek Hong Kong pada tahun 1994.</p><p>Ekspansi Global dan Akuisisi Bersejarah IBM ThinkPad (2003–2005)</p><p>Menjelang awal abad ke-21, Legend telah mendominasi pasar komputer domestik di Tiongkok. Namun, ketika manajemen berencana berekspansi ke pasar internasional, mereka menyadari bahwa nama merek Legend telah banyak didaftarkan oleh perusahaan lain di berbagai negara Barat. Oleh karena itu, pada tahun 2003 perusahaan memperkenalkan identitas merek global baru bernama Lenovo—gabungan dari suku kata \"Le\" yang diambil dari nama lama Legend dan kata Latin \"novo\" yang bermakna baru atau inovasi.</p><p>Langkah paling bersejarah yang mengubah peta industri teknologi dunia terjadi pada tahun 2005. Lenovo secara resmi mengakuisisi divisi komputer personal milik raksasa teknologi Amerika Serikat, IBM, dengan nilai transaksi mencapai 1,75 miliar dolar AS. Melalui akuisisi monumental tersebut, Lenovo memperoleh hak penuh atas lini laptop bisnis legendaris ThinkPad, jaringan distribusi global, pusat riset di Yamato (Jepang) dan Raleigh (Amerika Serikat), serta tim insinyur papan atas. Keputusan berani ini langsung melesatkan posisi Lenovo dari pemain regional Asia menjadi produsen PC terbesar ketiga di dunia dalam sekejap, sebelum akhirnya merebut posisi nomor satu global pada tahun 2013.</p><p>Diversifikasi Ekosistem Gaming, Mobile, dan Komputasi AI (2014–2026)</p><p>Setelah memantapkan dominasi di segmen PC komersial dan konsumen, Lenovo memperluas portofolio bisnisnya ke sektor infrastruktur pusat data dan perangkat bergerak. Pada tahun 2014, Lenovo mengakuisisi bisnis server x86 milik IBM sekaligus merampungkan pembelian merek ponsel pionir asal Amerika Serikat, Motorola Mobility, dari Google.</p><p>Di ranah komputer konsumen, Lenovo melakukan pembaruan besar dengan memperkenalkan lini laptop konvertibel berengsel 360 derajat Lenovo Yoga pada tahun 2012, meluncurkan sub-merek gaming performa tinggi Lenovo Legion pada tahun 2017, serta menghadirkan lini gaming terjangkau Lenovo LOQ pada tahun 2023. Memasuki tahun 2026 di era komputasi kecerdasan buatan (AI), Lenovo menjadi salah satu pelopor integrasi arsitektur AI PC dan Copilot+ PC yang memadukan chip pemroses neural khusus (Lenovo LA AI Core Chip dan NPU generasi terbaru) untuk mengoptimalkan performa termal, efisiensi baterai, serta pemrosesan AI lokal pada lini ThinkPad, Yoga, maupun Legion.</p><p>Kehadiran PT Lenovo Indonesia dan Keunggulan Layanan Purnajual Lokal</p><p>Di pasar tanah air, PT Lenovo Indonesia beroperasi sebagai salah satu pemain utama dengan pangsa pasar yang sangat kuat di segmen laptop konsumen, gaming, maupun pengadaan korporasi dan instansi pemerintah. Jaringan distribusi produk Lenovo menjangkau seluruh kota besar hingga daerah tingkat dua melalui toko ritel resmi Lenovo Exclusive Store, mitra distribusi nasional, serta official store di berbagai platform e-commerce terkemuka.</p><p>Keunggulan utama yang membuat pembeli di Indonesia sangat mempercayai merek Lenovo adalah paket perlindungan purnajual yang komprehensif dan transparan. Sebagian besar laptop konsumen resmi Lenovo Indonesia (meliputi seri IdeaPad, Yoga, LOQ, dan Legion) telah menyertakan dua layanan perlindungan unggulan langsung dari pabrik tanpa biaya tambahan:</p><p>Lenovo Premium Care / Legion Ultimate Support</p><p>Layanan dukungan teknis prioritas yang memberikan akses langsung ke teknisi ahli Lenovo melalui telepon, chat, maupun layanan kunjungan teknisi langsung ke lokasi pengguna (Onsite Service) selama masa garansi 2 hingga 3 tahun.</p><p>Lenovo Accidental Damage Protection (ADP)</p><p>Perlindungan garansi tambahan yang menanggung biaya perbaikan akibat kerusakan fisik tidak disengaja di luar cacat produksi pabrik, seperti layar retak karena laptop terjatuh, papan ketik rusak akibat ketumpahan kopi atau air, maupun kerusakan komponen akibat lonjakan arus listrik mendadak. Fasilitas ADP ini memberikan ketenangan pikiran yang jauh lebih tinggi dibandingkan garansi standar merek lain.</p><p>Panduan Lengkap Lini Produk Utama Lenovo di Pasaran Indonesia</p><p>Lenovo memiliki segmentasi produk yang sangat rapi sehingga setiap pengguna dapat menemukan perangkat yang tepat sasaran. Sebelum membandingkan harga antar toko di GudangPC, kenali karakter dan rentang harga lima lini utama produk Lenovo yang beredar resmi di Indonesia berikut ini.</p><p>Laptop Harian, Pelajar, dan Mahasiswa: Lenovo IdeaPad Series</p><p>Seri Lenovo IdeaPad dirancang sebagai laptop serbaguna untuk kebutuhan belajar, bekerja di kantor, serta hiburan multimedia sehari-hari. Lini ini terbagi menjadi beberapa tingkatan agar sesuai dengan anggaran pembeli di Indonesia:</p><p>Lenovo IdeaPad Slim 1 dan IdeaPad Slim 3 (Kisaran Harga Rp 5.000.000 – Rp 9.500.000): Merupakan pilihan paling populer di kalangan pelajar dan mahasiswa karena menawarkan bodi ringkas, bobot ringan sekitar 1,4 hingga 1,6 kg, serta pilihan prosesor Intel Core i3/i5 atau AMD Ryzen 3/5/7 yang responsif untuk mengolah dokumen, browsing puluhan tab, hingga rapat daring.</p><p>Lenovo IdeaPad Slim 5 dan IdeaPad Pro 5 (Kisaran Harga Rp 10.000.000 – Rp 17.500.000): Menawarkan peningkatan kualitas material menggunakan sasis logam aluminium yang kokoh, layar beresolusi tinggi (hingga 2.5K atau 2.8K OLED dengan cakupan warna 100% sRGB/DCI-P3), serta kapasitas baterai besar dengan fitur pengisian cepat Rapid Charge. Varian IdeaPad Pro 5 bahkan sering dibekali GPU diskrit NVIDIA GeForce RTX sehingga sanggup menangani penyuntingan video 4K dan desain grafis menengah.</p><p>Laptop Tipis 2-in-1 dan Kreator: Lenovo Yoga Series</p><p>Bagi profesional mobile, eksekutif, desainer ilustrasi, dan kreator konten yang mengutamakan fleksibilitas serta estetika premium, seri Lenovo Yoga (meliputi Yoga Slim, Yoga 7i, Yoga 9i, dan Yoga Pro) berada di rentang harga Rp 13.500.000 hingga Rp 32.000.000.</p><p>Varian konvertibel seperti Lenovo Yoga 7 2-in-1 dilengkapi engsel 360 derajat yang memungkinkan perangkat diubah dari mode laptop standar menjadi mode tenda, mode presentasi, maupun mode tablet lengkap dengan dukungan pena digital Lenovo Digital Pen yang disertakan dalam paket penjualan. Sementara itu, lini Yoga Slim dan Yoga Pro menawarkan bodi super tipis berstandar Intel Evo Edition atau platform AMD Ryzen AI dengan kualitas audio empat speaker bersertifikasi Dolby Atmos dan layar sentuh PureSight OLED yang sangat memanjakan mata.</p><p>Laptop Gaming Entry-Mid dan Flagship: Lenovo LOQ vs Lenovo Legion</p><p>Di segmen laptop gaming Indonesia, Lenovo membagi portofolionya menjadi dua kasta utama yang sangat mendominasi pasar:</p><p>Pertama adalah Lenovo LOQ Series (meliputi seri LOQ 15 dan LOQ Essential) yang dibanderol mulai dari Rp 11.000.000 hingga Rp 19.500.000. Menggantikan posisi seri IdeaPad Gaming sebelumnya, Lenovo LOQ membawa DNA desain dan sistem pendingin dari seri Legion ke kelas harga yang jauh lebih terjangkau. Laptop ini menggunakan sasis polikarbonat kokoh bersertifikasi ketahanan militer MIL-STD 810H, tata letak port pembuangan panas di sisi belakang agar tangan pengguna mouse tetap nyaman, pilihan GPU NVIDIA GeForce RTX 3050, RTX 4050, hingga RTX 4060/5060, serta layar 144Hz dengan akurasi warna 100% sRGB pada mayoritas varian resminya di Indonesia.</p><p>Kedua adalah Lenovo Legion Series (mencakup Legion Slim 5, Legion 5i, Legion Pro 5i, Legion Pro 7i, hingga Legion 9i) yang dipasarkan pada kisaran harga Rp 20.000.000 hingga di atas Rp 65.000.000. Seri Legion merupakan standar emas bagi gamer kompetitif, streamer, dan kreator 3D berkat konstruksi sasis aluminium kelas atas, teknologi pendingin Legion Coldfront dengan ruang uap (vapor chamber) atau liquid metal, serta suplai daya kartu grafis (TGP) penuh yang dikendalikan secara cerdas oleh Lenovo AI Engine+. Layar Lenovo PureSight Gaming pada seri Legion juga menawarkan refresh rate 165Hz hingga 240Hz dengan kalibrasi warna pabrik X-Rite Pantone yang akurat untuk pekerjaan kreatif profesional.</p><p>Laptop Bisnis dan Korporasi: Lenovo ThinkPad vs Lenovo ThinkBook</p><p>Untuk kebutuhan produktivitas kerja profesional, Lenovo menawarkan dua jalur produk bisnis dengan karakter berbeda:</p><p>Lenovo ThinkPad Series (Seri E, L, T, X1 Carbon, dan P Workstation) di rentang harga Rp 11.000.000 hingga Rp 45.000.000+: Merupakan standar industri bagi kalangan korporasi multinasional, perbankan, pengembang perangkat lunak, dan instansi pemerintahan. ThinkPad terkenal dengan keandalan keyboard ergonomis tahan tumpahan cairan yang dilengkapi tombol navigasi merah ikonik TrackPoint, pengujian ketahanan ekstrem 12 metode standar militer MIL-STD 810H, sasis berbahan serat karbon atau magnesium ringan pada seri X1 Carbon, serta ekosistem keamanan perangkat keras ThinkShield.</p><p>Lenovo ThinkBook Series (ThinkBook 14 dan ThinkBook 16) di rentang harga Rp 8.500.000 hingga Rp 18.000.000: Dirancang khusus untuk pelaku usaha kecil menengah (UKM), perusahaan rintisan (startup), dan pekerja hibrida modern. ThinkBook memadukan fitur keamanan dan ketahanan kelas bisnis dengan tampilan eksterior aluminium dual-tone bergaya modern serta rasio harga-spesifikasi yang sangat kompetitif.</p><p>Desktop PC, Workstation, dan Monitor: ThinkCentre, ThinkStation, dan ThinkVision</p><p>Selain memimpin pasar laptop, Lenovo menyediakan solusi komputer meja lengkap untuk kebutuhan kantor maupun rig gaming:</p><p>Lenovo IdeaCentre dan Legion Tower: Desktop siap pakai untuk kebutuhan keluarga, kantor rumahan, serta PC gaming pre-built berperforma tinggi.</p><p>Lenovo ThinkCentre dan ThinkStation: Komputer meja komersial (dalam ukuran Tower, Small Form Factor, hingga Tiny PC seukuran buku) dan workstation bersertifikasi ISV untuk rendering arsitektur, simulasi teknik, serta komputasi kecerdasan buatan.</p><p>Monitor Lenovo ThinkVision, L-Series, dan Legion Monitor: Tersedia mulai dari Rp 1.200.000 hingga Rp 15.000.000, mencakup monitor kerja ergonomis dengan port USB-C docking hingga monitor gaming melengkung (curved) dan panel IPS/OLED berkecepatan tinggi 180Hz–240Hz.</p><p>Tips Membeli Produk Lenovo di Marketplace Indonesia agar Tidak Salah Pilih</p><p>Banyaknya kode konfigurasi pada katalog laptop dan monitor Lenovo sering kali membuat pembeli bingung saat membandingkan harga di Tokopedia, Shopee, Blibli, maupun toko komputer offline. Perhatikan lima hal krusial berikut sebelum menyelesaikan transaksi:</p><ul><li>Periksa Kode MTM (Machine Type Model) Secara Teliti</li><li>Setiap unit Lenovo memiliki kode MTM spesifik sepanjang 10 karakter (contoh: 83DV00A1ID). Dua huruf terakhir pada produk resmi Indonesia hampir selalu berakhiran kode negara \"ID\". Kode MTM ini menentukan kapasitas RAM bawaan, jenis panel layar, kapasitas baterai, hingga kelengkapan backlit keyboard. Pastikan Anda membandingkan harga antar toko menggunakan kode MTM yang identik agar perbandingan harga benar-benar adil.</li><li>Pastikan Status Garansi Resmi PT Lenovo Indonesia dan ADP</li><li>Selalu verifikasi bahwa produk dilindungi oleh Garansi Resmi Lenovo Indonesia dan bukan garansi distributor atau barang refurbish impor luar negeri. Anda dapat meminta nomor seri (Serial Number) unit kepada penjual setelah barang diterima untuk mengecek langsung masa aktif garansi serta status Accidental Damage Protection (ADP) melalui situs resmi Lenovo Support Indonesia.</li><li>Cek Kelengkapan Paket Penjualan Bawaan Pabrik</li><li>Mayoritas laptop konsumen resmi Lenovo di Indonesia sudah dibekali sistem operasi Windows 11 Home original dan lisensi permanen Microsoft Office Home &amp; Student (atau Office Home 2024) yang tertanam secara digital di dalam perangkat, serta tas laptop bawaan resmi (Lenovo Backpack atau Toploader) di dalam dus segel. Hindari penjual yang mencoba menjual terpisah lisensi Windows, Office, atau tas bawaan standar tersebut.</li><li>Perhatikan Opsi Upgrade RAM (Soldered vs Slot SODIMM)</li><li>Pada seri laptop tipis seperti IdeaPad Slim 5 atau Yoga Slim, memori RAM umumnya terpasang permanen (soldered/onboard) demi menjaga ketipisan bodi, sehingga disarankan langsung memilih varian berkapasitas minimal 16GB atau 32GB sejak awal pembelian. Sebaliknya, pada lini gaming seperti Lenovo LOQ dan Legion, tersedia dua slot RAM SODIMM yang dapat di-upgrade sendiri di kemudian hari.</li><li>Bandingkan Harga Lintas Toko Resmi Melalui GudangPC</li><li>Selisih harga untuk satu tipe laptop Lenovo dengan kode MTM yang sama persis bisa mencapai Rp 400.000 hingga Rp 1.500.000 antar official store dan merchant terverifikasi di berbagai marketplace. Manfaatkan fitur perbandingan harga GudangPC untuk memantau penawaran terendah secara langsung sebelum melakukan checkout di toko pilihan Anda.</li></ul><p>Eksplorasi Kategori dan Perbandingan Terkait di GudangPC</p><p>Masih menimbang pilihan perangkat dari produsen lain atau sedang merencanakan pembelian komponen rakitan dan periferal meja kerja? Telusuri kategori serta halaman brand terkait di GudangPC berikut ini:</p><p>Bandingkan spesifikasi dan rentang harga laptop Lenovo secara langsung dengan merek pesaing utama di halaman Brand ASUS Indonesia, Brand Acer Indonesia, dan Brand HP Indonesia.</p><p>Temukan rekomendasi laptop terbaik sesuai anggaran belanja Anda pada direktori kategori Laptop &amp; Notebook Terbaru atau kategori khusus Laptop Gaming Terbaik.</p><p>Lengkapi setup meja kerja dan kebutuhan layar tambahan Anda melalui katalog Monitor Komputer &amp; Gaming serta kategori Komponen PC Lengkap di GudangPC.</p><p><br></p><p>Pertanyaan yang Sering Diajukan (FAQ) seputar Produk Lenovo Indonesia</p><p>Apa perbedaan utama antara laptop gaming Lenovo LOQ dan Lenovo Legion?</p><p>Lenovo LOQ diposisikan sebagai laptop gaming kelas pemula hingga menengah dengan kisaran harga Rp 11 jutaan hingga Rp 19 jutaan yang mengutamakan rasio performa-per-harga terbaik dengan sasis polikarbonat kokoh. Sementara itu, Lenovo Legion (meliputi seri Slim, Pro, 7i, dan 9i) merupakan lini flagship berharga Rp 20 jutaan hingga di atas Rp 65 jutaan yang menawarkan bodi aluminium premium, sistem pendingin Legion Coldfront tingkat lanjut, daya GPU (TGP) maksimal, serta layar berakurasi warna tinggi 100% DCI-P3.</p><p>Apa itu layanan Lenovo Accidental Damage Protection (ADP) di Indonesia?</p><p>Lenovo Accidental Damage Protection (ADP) adalah perlindungan garansi resmi tambahan yang menanggung perbaikan kerusakan fisik tidak disengaja di luar cacat pabrik, seperti layar pecah akibat terjatuh, papan ketik rusak akibat tumpahan cairan, atau kerusakan komponen karena lonjakan listrik. Sebagian besar laptop konsumen resmi Lenovo Indonesia (IdeaPad, Yoga, LOQ, dan Legion) sudah menyertakan perlindungan ADP ini secara gratis selama 2 hingga 3 tahun.</p><p>Mana yang lebih tepat untuk kerja kantoran: Lenovo ThinkPad atau Lenovo ThinkBook?</p><p>Lenovo ThinkPad lebih tepat untuk kebutuhan korporasi besar, eksekutif, dan instansi pemerintahan yang memprioritaskan ketahanan fisik berstandar militer MIL-STD 810H, keyboard ikonik dengan TrackPoint, serta fitur keamanan tingkat enterprise ThinkShield. Di sisi lain, Lenovo ThinkBook sangat ideal bagi pelaku UMKM, perusahaan rintisan (startup), dan pekerja kreatif muda karena menawarkan desain aluminium modern yang lebih ramping dengan harga lebih terjangkau.</p><p>Bagaimana cara cek harga produk Lenovo resmi paling murah secara aman di Indonesia?</p><p>Gunakan halaman katalog brand Lenovo di GudangPC untuk membandingkan harga terkini dari ratusan toko resmi dan merchant terverifikasi di Tokopedia, Shopee, dan Blibli dalam satu layar. Pastikan Anda mencocokkan kode MTM/SKU yang sama persis dan memeriksa keterangan Garansi Resmi Lenovo Indonesia agar mendapatkan penawaran termurah dengan layanan purnajual terjamin.</p>', 'published', 1, 1, '2026-12-01 03:06:48', '2026-12-04 03:09:31'),
(4, 'HP', 'hp-hewlett-packard', '/uploads/brands/brand_1796119728_c923a370.webp', '', '', 'published', 1, 1, '2026-12-01 03:08:49', '2026-12-01 03:37:13'),
(5, 'Dell', 'dell', '/uploads/brands/brand_1796119756_8bb593e4.webp', '', '', 'published', 1, NULL, '2026-12-01 03:09:16', '2026-12-01 03:09:16'),
(6, 'GIGABYTE', 'gigabyte', '/uploads/brands/brand_1796119874_01220e5e.webp', '', '', 'published', 1, 1, '2026-12-01 03:11:14', '2026-12-01 03:37:00'),
(7, 'Xiaomi', 'xiaomi', '/uploads/brands/brand_1796119908_b06ac8ab.webp', '', '', 'published', 1, NULL, '2026-12-01 03:11:48', '2026-12-01 03:11:48'),
(8, 'Vivo', 'vivo', '/uploads/brands/brand_1796119941_0d8552b8.webp', '', '', 'published', 1, NULL, '2026-12-01 03:12:22', '2026-12-01 03:12:22'),
(9, 'Sony', 'sony', '/uploads/brands/brand_1796119969_d365fd77.webp', '', '', 'published', 1, NULL, '2026-12-01 03:12:49', '2026-12-01 03:12:49'),
(10, 'Microsoft', 'microsoft', '/uploads/brands/brand_1796120751_1771108d.webp', '', '', 'published', 1, 1, '2026-12-01 03:13:10', '2026-12-01 03:25:51'),
(11, 'LG', 'lg', '/uploads/brands/brand_1796120011_66989a05.webp', '', '', 'published', 1, NULL, '2026-12-01 03:13:31', '2026-12-01 03:13:31'),
(12, 'Samsung', 'samsung', '/uploads/brands/brand_1796120090_791a7167.webp', '', '', 'published', 1, NULL, '2026-12-01 03:14:50', '2026-12-01 03:14:50'),
(13, 'Apple', 'apple', '/uploads/brands/brand_1796120103_682d3efe.webp', '', '', 'published', 1, NULL, '2026-12-01 03:15:04', '2026-12-01 03:15:04'),
(14, 'Anker', 'anker', '/uploads/brands/brand_1796120149_0ee2d10b.webp', '', '', 'published', 1, NULL, '2026-12-01 03:15:50', '2026-12-01 03:15:50'),
(15, 'Logitech', 'logitech', '/uploads/brands/brand_1796120171_fbcce62b.webp', '', '', 'published', 1, NULL, '2026-12-01 03:16:11', '2026-12-01 03:16:11'),
(16, 'Adata', 'adata', '/uploads/brands/brand_1796120199_4e5e8121.webp', '', '', 'published', 1, NULL, '2026-12-01 03:16:39', '2026-12-01 03:16:39'),
(17, 'Kingston', 'kingston', '/uploads/brands/brand_1796120251_1767e876.webp', '', '', 'published', 1, NULL, '2026-12-01 03:17:31', '2026-12-01 03:17:31'),
(18, 'TP Link', 'tp-link', '/uploads/brands/brand_1796120275_29d9b133.webp', '', '', 'published', 1, NULL, '2026-12-01 03:17:55', '2026-12-01 03:17:55'),
(19, 'Epson', 'epson', '/uploads/brands/brand_1796120302_d187392c.webp', '', '', 'published', 1, NULL, '2026-12-01 03:18:22', '2026-12-01 03:18:22'),
(20, 'Bardi', 'bardi', '/uploads/brands/brand_1796120399_04ab72cf.webp', '', '', 'published', 1, NULL, '2026-12-01 03:19:59', '2026-12-01 03:19:59'),
(21, 'Intel', 'intel', '/uploads/brands/brand_1796120645_905f5981.webp', '', '', 'published', 1, NULL, '2026-12-01 03:24:05', '2026-12-01 03:24:05'),
(22, 'AMD', 'amd', '/uploads/brands/brand_1796120662_e955b057.webp', '', '', 'published', 1, NULL, '2026-12-01 03:24:25', '2026-12-01 03:24:25'),
(23, 'MSI', 'msi', '/uploads/brands/brand_1796120678_d631d71f.webp', '', '', 'published', 1, NULL, '2026-12-01 03:24:39', '2026-12-01 03:24:39'),
(24, 'NVIDIA', 'nvidia', '/uploads/brands/brand_1796120693_af2738b7.webp', '', '', 'published', 1, 1, '2026-12-01 03:24:53', '2026-12-01 03:37:44');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `parent_id` int DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_order` int DEFAULT '0',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `sort_order`, `status`, `created_at`, `updated_at`, `image`, `image_alt`) VALUES
(1, NULL, 'Laptops And Tablets', 'laptops-tablets', '', 0, 'published', '2026-12-01 01:54:57', '2026-12-01 02:28:49', '/uploads/categories/category_1796117329_cb3a6c0f.webp', 'Laptops And Tablets Gudang PC'),
(2, NULL, 'PC Components', 'pc-components', '', 0, 'published', '2026-12-01 01:57:58', '2026-12-01 02:36:13', '/uploads/categories/category_1796117773_eded35ad.webp', 'PC Components Gudang PC'),
(3, NULL, 'Desktop And Complete Systems', 'desktop-and-complete-systems', '', 0, 'published', '2026-12-01 01:58:14', '2026-12-01 02:27:04', '/uploads/categories/category_1796117224_d4526685.webp', 'Desktop And Complete Systems'),
(4, NULL, 'Mobile Phones', 'mobile-phones', '', 0, 'published', '2026-12-01 01:59:28', '2026-12-01 02:29:35', '/uploads/categories/category_1796117375_bf0035f6.webp', 'Mobile Phones Gudang PC'),
(5, NULL, 'Wearables', 'wearables', '', 0, 'published', '2026-12-01 01:59:44', '2026-12-01 02:38:36', '/uploads/categories/category_1796117916_da7f6ac5.webp', 'Wearables Gudang PC'),
(6, NULL, 'Audio', 'audio', '', 0, 'published', '2026-12-01 01:59:58', '2026-12-01 02:26:04', '/uploads/categories/category_1796117164_3b4b9088.webp', 'Audio Gudang PC'),
(7, NULL, 'Peripherals', 'peripherals', '', 0, 'published', '2026-12-01 02:00:21', '2026-12-01 02:36:55', '/uploads/categories/category_1796117815_0f9c8986.webp', 'Peripherals Gudang PC'),
(8, NULL, 'Monitors And Displays', 'monitors-and-displays', '', 0, 'published', '2026-12-01 02:00:37', '2026-12-01 02:29:55', '/uploads/categories/category_1796117395_f7551eda.webp', 'Monitors And Displays Gudang PC'),
(9, NULL, 'Gaming', 'gaming', '', 0, 'published', '2026-12-01 02:00:52', '2026-12-01 02:27:22', '/uploads/categories/category_1796117242_b7ad2b9e.webp', 'Gaming Gudang PC'),
(10, NULL, 'Storage And Memory Cards', 'storage-and-memory-cards', '', 0, 'published', '2026-12-01 02:01:07', '2026-12-01 02:36:35', '/uploads/categories/category_1796117795_c79a267f.webp', 'Storage And Memory Cards Gudang PC'),
(11, NULL, 'Networking', 'networking', '', 0, 'published', '2026-12-01 02:01:19', '2026-12-01 02:35:44', '/uploads/categories/category_1796117744_2189a28d.webp', 'Networking Gudang PC'),
(12, NULL, 'Printers And Office', 'printers-and-office', '', 0, 'published', '2026-12-01 02:01:41', '2026-12-01 02:38:10', '/uploads/categories/category_1796117890_1f3745c1.webp', 'Printers And Office Gudang PC'),
(13, NULL, 'Power And Accessories', 'power-and-accessories', '', 0, 'published', '2026-12-01 02:01:56', '2026-12-01 02:37:50', '/uploads/categories/category_1796117870_36c738f9.webp', 'Power And Accessories Gudang PC'),
(14, NULL, 'Cameras And Smart Devices', 'cameras-and-smart-devices', '', 0, 'published', '2026-12-01 02:02:12', '2026-12-01 02:26:48', '/uploads/categories/category_1796117208_eeb76a62.webp', 'Cameras And Smart Devices Gudang PC');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `verification_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marketing_consent` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `email`, `username`, `password`, `status`, `verification_token`, `avatar`, `created_at`, `updated_at`, `whatsapp`, `marketing_consent`) VALUES
(2, 'mprasetio@gmail.com', NULL, '$argon2id$v=19$m=65536,t=4,p=1$b2xSUDJEN0ZCanJXc3YzUQ$EtYF8dKsoTmiYI2ryGvhsVcDPFwMl5+Arm8Ahc/vddM', 'active', NULL, NULL, '2026-12-07 20:09:07', '2026-12-07 20:09:07', '', 0),
(3, 'ibizz.id@gmail.com', NULL, '$argon2id$v=19$m=65536,t=4,p=1$bXZ3dHVYSEZucjJ4RUFJVg$S6l92t5vQ+Uk0WtWriwvvVeTChaGJCIGlMwHWdj0DBI', 'active', NULL, NULL, '2026-12-07 20:12:44', '2026-12-07 20:12:44', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `member_interests`
--

CREATE TABLE `member_interests` (
  `id` int UNSIGNED NOT NULL,
  `member_id` int NOT NULL,
  `category_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `action_type` enum('signup','view','wishlist','click') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `store_id` int NOT NULL,
  `price_idr` bigint UNSIGNED NOT NULL,
  `price_max` bigint UNSIGNED DEFAULT NULL,
  `affiliate_url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `source_url` text COLLATE utf8mb4_unicode_ci,
  `seller_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `in_stock` tinyint(1) DEFAULT '1',
  `last_checked_at` datetime DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `seller_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seller_rating` decimal(3,2) DEFAULT NULL,
  `vendor_id` int DEFAULT NULL,
  `product_rating` decimal(3,2) DEFAULT NULL,
  `sold_count` int DEFAULT NULL,
  `external_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offer_clicks`
--

CREATE TABLE `offer_clicks` (
  `id` int NOT NULL,
  `offer_id` int NOT NULL,
  `clicked_at` datetime NOT NULL,
  `ip_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `price_history`
--

CREATE TABLE `price_history` (
  `id` int NOT NULL,
  `offer_id` int NOT NULL,
  `price_idr` bigint UNSIGNED NOT NULL,
  `recorded_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `brand_id` int DEFAULT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `image_alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `search_tags` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rate_limits`
--

CREATE TABLE `rate_limits` (
  `id` int UNSIGNED NOT NULL,
  `bucket` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempt_count` int UNSIGNED NOT NULL DEFAULT '1',
  `window_start` int UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rate_limits`
--

INSERT INTO `rate_limits` (`id`, `bucket`, `action`, `attempt_count`, `window_start`, `created_at`, `updated_at`) VALUES
(7, 'a1012491e501f1c658db2f8cd1fb5e9f77f20f73c292c5a43b37d62c01d236df', 'ai_search', 1, 1796438965, '2026-12-03 16:48:33', '2026-12-05 09:49:25'),
(8, '4631a69deb41b3d6c1ceeef8b3a142433d0272dff93cc09be36e2e76c2cb851d', 'admin_write', 1, 1796292576, '2026-12-03 17:09:36', '2026-12-03 17:09:36');

-- --------------------------------------------------------

--
-- Table structure for table `search_cache`
--

CREATE TABLE `search_cache` (
  `id` int NOT NULL,
  `query_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `query_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ai_response_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `result_count` int DEFAULT '0',
  `is_indexed` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `search_cache`
--

INSERT INTO `search_cache` (`id`, `query_text`, `query_slug`, `ai_response_json`, `result_count`, `is_indexed`, `created_at`, `updated_at`) VALUES
(1, 'laptop', 'laptop', '{\"category_slug\":null,\"keywords\":[\"laptop\"],\"sort\":\"newest\",\"max_price\":null,\"min_price\":null}', 0, 1, '2026-12-03 03:09:03', '2026-12-07 21:00:25'),
(2, 'gamepad', 'gamepad', '{\"category_slug\":null,\"keywords\":[\"gamepad\"],\"sort\":\"newest\",\"max_price\":null,\"min_price\":null}', 0, 1, '2026-12-04 19:49:25', '2026-12-04 21:43:45');

-- --------------------------------------------------------

--
-- Table structure for table `search_landing_pages`
--

CREATE TABLE `search_landing_pages` (
  `id` int NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `query_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_promoted` tinyint(1) NOT NULL DEFAULT '0',
  `promoted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `search_landing_pages`
--

INSERT INTO `search_landing_pages` (`id`, `slug`, `query_text`, `title`, `meta_description`, `is_promoted`, `promoted_at`, `created_at`, `updated_at`) VALUES
(1, 'laptop', 'laptop', 'Harga Laptop Terbaru & Termurah - Gudang PC', 'Bandingkan harga laptop terbaru dan termurah dari berbagai marketplace di GudangPC.', 1, '2026-12-03 10:09:36', '2026-12-03 10:09:36', '2026-12-03 10:09:36');

-- --------------------------------------------------------

--
-- Table structure for table `seo_meta`
--

CREATE TABLE `seo_meta` (
  `id` int NOT NULL,
  `meta_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_id` int NOT NULL,
  `seo_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seo_description` text COLLATE utf8mb4_unicode_ci,
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `robots_tag` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'index, follow',
  `og_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_description` text COLLATE utf8mb4_unicode_ci,
  `schema_markup` text COLLATE utf8mb4_unicode_ci,
  `custom_head_tags` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `custom_body` text COLLATE utf8mb4_unicode_ci,
  `custom_footer` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seo_meta`
--

INSERT INTO `seo_meta` (`id`, `meta_type`, `meta_id`, `seo_title`, `seo_description`, `canonical_url`, `robots_tag`, `og_title`, `og_description`, `og_image`, `twitter_title`, `twitter_description`, `schema_markup`, `custom_head_tags`, `created_at`, `updated_at`, `custom_body`, `custom_footer`) VALUES
(22, 'category', 6, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:26:04', '2026-12-01 02:26:04', '', ''),
(23, 'category', 14, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:26:48', '2026-12-01 02:26:48', '', ''),
(24, 'category', 3, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:27:04', '2026-12-01 02:27:04', '', ''),
(25, 'category', 9, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:27:22', '2026-12-01 02:27:22', '', ''),
(26, 'category', 1, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:28:49', '2026-12-01 02:28:49', '', ''),
(27, 'category', 4, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:29:35', '2026-12-01 02:29:35', '', ''),
(28, 'category', 8, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:29:55', '2026-12-01 02:29:55', '', ''),
(29, 'category', 11, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:35:44', '2026-12-01 02:35:44', '', ''),
(30, 'category', 2, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:36:13', '2026-12-01 02:36:13', '', ''),
(31, 'category', 10, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:36:35', '2026-12-01 02:36:35', '', ''),
(32, 'category', 7, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:36:55', '2026-12-01 02:36:55', '', ''),
(33, 'category', 13, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:37:50', '2026-12-01 02:37:50', '', ''),
(34, 'category', 12, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:38:10', '2026-12-01 02:38:10', '', ''),
(35, 'category', 5, '', '', '', 'index, follow', NULL, 'Edit a product category', NULL, NULL, 'Edit a product category', '', '', '2026-12-01 02:38:36', '2026-12-01 02:38:36', '', ''),
(36, 'brand', 1, 'Harga Produk ASUS Terbaru & Resmi - Gudang PC', 'Cek daftar harga laptop, motherboard, VGA, dan monitor ASUS resmi dari Tokopedia, Shopee, dan TikTok di Gudang PC.', '', 'index, follow', NULL, 'Cek daftar harga laptop, motherboard, VGA, dan monitor ASUS resmi dari Tokopedia, Shopee, dan TikTok di Gudang PC.', NULL, NULL, 'Cek daftar harga laptop, motherboard, VGA, dan monitor ASUS resmi dari Tokopedia, Shopee, dan TikTok di Gudang PC.', '{\"@context\":\"https://schema.org\",\"@graph\":[{\"@type\":\"Brand\",\"@id\":\"https://gudangpc.com/brand/asus#brand\",\"name\":\"ASUS\",\"alternateName\":[\"ASUSTeK Computer Inc.\",\"ASUS Indonesia\",\"Republic of Gamers\",\"ROG\"],\"url\":\"https://gudangpc.com/brand/asus\",\"sameAs\":[\"https://www.asus.com/id/\",\"https://www.asus.com/id/store/\",\"https://en.wikipedia.org/wiki/Asus\"],\"description\":\"ASUS (ASUSTeK Computer Inc.) adalah perusahaan teknologi multinasional asal Taiwan yang memproduksi motherboard, laptop, kartu grafis, monitor, desktop, router jaringan, periferal gaming, dan smartphone.\"},{\"@type\":\"CollectionPage\",\"@id\":\"https://gudangpc.com/brand/asus#webpage\",\"url\":\"https://gudangpc.com/brand/asus\",\"name\":\"Harga Produk ASUS Terbaru \\u0026 Resmi - Gudang PC\",\"description\":\"Cek daftar harga laptop, motherboard, VGA, dan monitor ASUS resmi dari Tokopedia, Shopee, dan TikTok di Gudang PC.\",\"inLanguage\":\"id-ID\",\"about\":{\"@id\":\"https://gudangpc.com/brand/asus#brand\"},\"isPartOf\":{\"@type\":\"WebSite\",\"@id\":\"https://gudangpc.com/#website\",\"name\":\"Gudang PC\",\"url\":\"https://gudangpc.com/\"},\"breadcrumb\":{\"@id\":\"https://gudangpc.com/brand/asus#breadcrumb\"}},{\"@type\":\"BreadcrumbList\",\"@id\":\"https://gudangpc.com/brand/asus#breadcrumb\",\"itemListElement\":[{\"@type\":\"ListItem\",\"position\":1,\"name\":\"Beranda\",\"item\":\"https://gudangpc.com/\"},{\"@type\":\"ListItem\",\"position\":2,\"name\":\"Merek\",\"item\":\"https://gudangpc.com/brands\"},{\"@type\":\"ListItem\",\"position\":3,\"name\":\"ASUS\",\"item\":\"https://gudangpc.com/brand/asus\"}]}]}', '', '2026-12-01 03:05:48', '2026-12-02 22:31:38', '', ''),
(37, 'brand', 2, 'Harga Produk Acer Terbaru & Profil Resmi | GudangPC', 'Bandingkan harga laptop, monitor, dan PC Acer terbaru dari ratusan toko terpercaya di GudangPC. Cek spesifikasi lengkap, lini produk, dan garansi resmi.', '', 'index, follow', NULL, 'Bandingkan harga laptop, monitor, dan PC Acer terbaru dari ratusan toko terpercaya di GudangPC. Cek spesifikasi lengkap, lini produk, dan garansi resmi.', NULL, NULL, 'Bandingkan harga laptop, monitor, dan PC Acer terbaru dari ratusan toko terpercaya di GudangPC. Cek spesifikasi lengkap, lini produk, dan garansi resmi.', '{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@graph\": [\r\n    {\r\n      \"@type\": \"CollectionPage\",\r\n      \"@id\": \"https://gudangpc.com/brand/acer#webpage\",\r\n      \"url\": \"https://gudangpc.com/brand/acer\",\r\n      \"name\": \"Harga Produk Acer Terbaru & Profil Resmi | GudangPC\",\r\n      \"description\": \"Bandingkan harga laptop, monitor, dan PC Acer terbaru dari ratusan toko terpercaya di GudangPC. Cek spesifikasi lengkap, lini produk, dan garansi resmi.\",\r\n      \"inLanguage\": \"id-ID\",\r\n      \"isPartOf\": {\r\n        \"@type\": \"WebSite\",\r\n        \"@id\": \"https://gudangpc.com/#website\",\r\n        \"url\": \"https://gudangpc.com/\",\r\n        \"name\": \"GudangPC\"\r\n      },\r\n      \"about\": {\r\n        \"@id\": \"https://gudangpc.com/brand/acer#brand\"\r\n      }\r\n    },\r\n    {\r\n      \"@type\": \"Brand\",\r\n      \"@id\": \"https://gudangpc.com/brand/acer#brand\",\r\n      \"name\": \"Acer\",\r\n      \"alternateName\": [\"Acer Inc.\", \"PT Acer Indonesia\", \"Multitech\"],\r\n      \"url\": \"https://www.acer.com/id-id\",\r\n      \"foundingDate\": \"1976\",\r\n      \"founder\": [\r\n        {\r\n          \"@type\": \"Person\",\r\n          \"name\": \"Stan Shih\"\r\n        },\r\n        {\r\n          \"@type\": \"Person\",\r\n          \"name\": \"Carolyn Yeh\"\r\n        }\r\n      ],\r\n      \"description\": \"Perusahaan teknologi informasi dan produsen perangkat keras multinasional asal Taiwan yang memproduksi laptop, desktop PC, monitor, dan perangkat AI.\",\r\n      \"sameAs\": [\r\n        \"https://en.wikipedia.org/wiki/Acer_Inc.\",\r\n        \"https://www.acer.com/id-id\",\r\n        \"https://www.acerid.com/\"\r\n      ]\r\n    },\r\n    {\r\n      \"@type\": \"FAQPage\",\r\n      \"@id\": \"https://gudangpc.com/brand/acer#faq\",\r\n      \"mainEntity\": [\r\n        {\r\n          \"@type\": \"Question\",\r\n          \"name\": \"Apakah produk Acer yang dijual di Indonesia sudah bergaransi resmi?\",\r\n          \"acceptedAnswer\": {\r\n            \"@type\": \"Answer\",\r\n            \"text\": \"Ya, seluruh produk resmi yang didistribusikan melalui jaringan ritel dan mitra resmi PT Acer Indonesia dilindungi oleh Garansi Resmi Acer Indonesia dengan cakupan layanan di lebih dari 100 titik Acer Customer Service Center. Namun, pastikan Anda selalu memverifikasi keterangan garansi pada halaman penjual sebelum membeli, karena beberapa importir umum juga menjual unit garansi distributor.\"\r\n          }\r\n        },\r\n        {\r\n          \"@type\": \"Question\",\r\n          \"name\": \"Apa perbedaan utama antara laptop gaming Acer Nitro dan Acer Predator?\",\r\n          \"acceptedAnswer\": {\r\n            \"@type\": \"Answer\",\r\n            \"text\": \"Acer Nitro (seperti Nitro V 15) diposisikan sebagai laptop gaming kelas pemula hingga menengah dengan harga lebih terjangkau (Rp 10–20 jutaan), bodi lebih ringan, dan fokus pada efisiensi biaya. Sementara itu, Acer Predator (seperti Helios dan Triton) merupakan lini flagship dengan kualitas material logam premium, sistem pendingin liquid metal dan kipas AeroBlade 3D, suplai daya GPU (TGP) maksimal, serta layar berakurasi warna dan refresh rate lebih tinggi.\"\r\n          }\r\n        },\r\n        {\r\n          \"@type\": \"Question\",\r\n          \"name\": \"Di mana lokasi pabrik perakitan laptop Acer di Indonesia?\",\r\n          \"acceptedAnswer\": {\r\n            \"@type\": \"Answer\",\r\n            \"text\": \"Acer mengoperasikan fasilitas perakitan lokal bernama Acer Manufacturing Indonesia (AMI) yang berlokasi di kawasan industri di Jawa Barat (Bekasi/Cikarang). Pabrik ini memproduksi berbagai perangkat komputasi seperti laptop, Chromebook, desktop PC, dan server untuk memenuhi standar TKDN bagi sektor pendidikan, korporasi, dan instansi pemerintahan.\"\r\n          }\r\n        },\r\n        {\r\n          \"@type\": \"Question\",\r\n          \"name\": \"Bagaimana cara mendapatkan harga laptop atau monitor Acer paling murah secara aman?\",\r\n          \"acceptedAnswer\": {\r\n            \"@type\": \"Answer\",\r\n            \"text\": \"Gunakan fitur pembanding harga di GudangPC untuk melihat daftar harga terkini dari berbagai toko resmi dan merchant terpercaya di Tokopedia, Shopee, dan Blibli dalam satu layar. Pastikan Anda membandingkan kode model (SKU) yang identik agar mendapatkan harga terendah tanpa mengorbankan spesifikasi layar, kapasitas SSD, maupun kelengkapan bonus tas dan lisensi Office resmi.\"\r\n          }\r\n        }\r\n      ]\r\n    }\r\n  ]\r\n}', '', '2026-12-01 03:06:12', '2026-12-03 21:44:52', '', ''),
(38, 'brand', 3, 'Harga Laptop & PC Lenovo Terbaru 2027 | GudangPC', 'Bandingkan harga laptop, monitor, dan PC Lenovo terbaru dari ratusan toko terpercaya di GudangPC. Cek lini ThinkPad, Legion, LOQ, dan garansi resmi.', '', 'index, follow', NULL, 'Bandingkan harga laptop, monitor, dan PC Lenovo terbaru dari ratusan toko terpercaya di GudangPC. Cek lini ThinkPad, Legion, LOQ, dan garansi resmi.', NULL, NULL, 'Bandingkan harga laptop, monitor, dan PC Lenovo terbaru dari ratusan toko terpercaya di GudangPC. Cek lini ThinkPad, Legion, LOQ, dan garansi resmi.', '{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@graph\": [\r\n    {\r\n      \"@type\": \"CollectionPage\",\r\n      \"@id\": \"https://gudangpc.com/brand/lenovo#webpage\",\r\n      \"url\": \"https://gudangpc.com/brand/lenovo\",\r\n      \"name\": \"Harga Laptop & PC Lenovo Terbaru 2026 | GudangPC\",\r\n      \"description\": \"Bandingkan harga laptop, monitor, dan PC Lenovo terbaru dari ratusan toko terpercaya di GudangPC. Cek lini ThinkPad, Legion, LOQ, dan garansi resmi.\",\r\n      \"inLanguage\": \"id-ID\",\r\n      \"isPartOf\": {\r\n        \"@type\": \"WebSite\",\r\n        \"@id\": \"https://gudangpc.com/#website\",\r\n        \"url\": \"https://gudangpc.com/\",\r\n        \"name\": \"GudangPC\"\r\n      },\r\n      \"about\": {\r\n        \"@id\": \"https://gudangpc.com/brand/lenovo#brand\"\r\n      }\r\n    },\r\n    {\r\n      \"@type\": \"Brand\",\r\n      \"@id\": \"https://gudangpc.com/brand/lenovo#brand\",\r\n      \"name\": \"Lenovo\",\r\n      \"alternateName\": [\"Lenovo Group Limited\", \"PT Lenovo Indonesia\", \"Legend Holdings\"],\r\n      \"url\": \"https://www.lenovo.com/id/id/\",\r\n      \"foundingDate\": \"1984\",\r\n      \"founder\": {\r\n        \"@type\": \"Person\",\r\n        \"name\": \"Liu Chuanzhi\"\r\n      },\r\n      \"description\": \"Perusahaan teknologi multinasional yang memproduksi komputer personal, laptop bisnis ThinkPad, laptop gaming Legion dan LOQ, workstation, monitor, serta solusi pusat data.\",\r\n      \"sameAs\": [\r\n        \"https://id.wikipedia.org/wiki/Lenovo\",\r\n        \"https://www.lenovo.com/id/id/\"\r\n      ]\r\n    },\r\n    {\r\n      \"@type\": \"FAQPage\",\r\n      \"@id\": \"https://gudangpc.com/brand/lenovo#faq\",\r\n      \"mainEntity\": [\r\n        {\r\n          \"@type\": \"Question\",\r\n          \"name\": \"Apa perbedaan antara laptop gaming Lenovo LOQ dan Lenovo Legion?\",\r\n          \"acceptedAnswer\": {\r\n            \"@type\": \"Answer\",\r\n            \"text\": \"Lenovo LOQ diposisikan sebagai laptop gaming kelas entry-level hingga menengah (Rp 11–19 jutaan) dengan fokus pada rasio performa-per-harga terbaik menggunakan sasis polikarbonat kokoh. Sementara itu, Lenovo Legion (Slim, Pro, 7i, 9i) merupakan lini flagship (Rp 20–65 jutaan+) dengan material bodi aluminium premium, sistem pendingin Legion Coldfront tingkat lanjut, suplai daya GPU (TGP) maksimal, serta layar berakurasi warna tinggi 100% DCI-P3.\"\r\n          }\r\n        },\r\n        {\r\n          \"@type\": \"Question\",\r\n          \"name\": \"Apa itu layanan Lenovo Accidental Damage Protection (ADP) di Indonesia?\",\r\n          \"acceptedAnswer\": {\r\n            \"@type\": \"Answer\",\r\n            \"text\": \"Lenovo Accidental Damage Protection (ADP) adalah perlindungan garansi resmi tambahan yang menanggung kerusakan fisik tidak disengaja di luar cacat pabrik, seperti layar pecah akibat terjatuh, keyboard terkena tumpahan air, atau lonjakan arus listrik. Sebagian besar laptop konsumen resmi Lenovo Indonesia (IdeaPad, Yoga, LOQ, Legion) sudah menyertakan ADP gratis selama 2 hingga 3 tahun.\"\r\n          }\r\n        },\r\n        {\r\n          \"@type\": \"Question\",\r\n          \"name\": \"Mana yang lebih cocok untuk kerja kantoran: Lenovo ThinkPad atau ThinkBook?\",\r\n          \"acceptedAnswer\": {\r\n            \"@type\": \"Answer\",\r\n            \"text\": \"Lenovo ThinkPad cocok untuk kebutuhan korporasi, eksekutif, dan instansi yang memprioritaskan ketahanan ekstrem berstandar militer MIL-STD 810H, keyboard legendaris dengan TrackPoint, serta fitur keamanan tingkat enterprise. Sedangkan Lenovo ThinkBook lebih cocok bagi pelaku UMKM, startup, dan pekerja kreatif muda karena menawarkan desain aluminium modern yang lebih ramping dengan harga lebih terjangkau.\"\r\n          }\r\n        },\r\n        {\r\n          \"@type\": \"Question\",\r\n          \"name\": \"Bagaimana cara cek harga produk Lenovo resmi paling murah di Indonesia?\",\r\n          \"acceptedAnswer\": {\r\n            \"@type\": \"Answer\",\r\n            \"text\": \"Anda dapat menggunakan halaman brand Lenovo di GudangPC untuk membandingkan harga secara langsung dari berbagai toko resmi dan merchant terverifikasi di Tokopedia, Shopee, dan Blibli. Pastikan mencocokkan kode model (MTM/SKU) yang sama persis dan memeriksa keterangan Garansi Resmi Lenovo Indonesia sebelum bertransaksi.\"\r\n          }\r\n        }\r\n      ]\r\n    }\r\n  ]\r\n}', '', '2026-12-01 03:06:48', '2026-12-04 03:09:31', '', ''),
(39, 'brand', 4, '', '', '', 'index, follow', NULL, 'Edit a product brand', NULL, NULL, 'Edit a product brand', '', '', '2026-12-01 03:08:49', '2026-12-01 03:37:13', '', ''),
(40, 'brand', 5, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:09:16', '2026-12-01 03:09:16', '', ''),
(41, 'brand', 6, '', '', '', 'index, follow', NULL, 'Edit a product brand', NULL, NULL, 'Edit a product brand', '', '', '2026-12-01 03:11:14', '2026-12-01 03:37:00', '', ''),
(42, 'brand', 7, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:11:48', '2026-12-01 03:11:48', '', ''),
(43, 'brand', 8, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:12:22', '2026-12-01 03:12:22', '', ''),
(44, 'brand', 9, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:12:49', '2026-12-01 03:12:49', '', ''),
(45, 'brand', 10, '', '', '', 'index, follow', NULL, 'Edit a product brand', NULL, NULL, 'Edit a product brand', '', '', '2026-12-01 03:13:10', '2026-12-01 03:25:51', '', ''),
(46, 'brand', 11, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:13:31', '2026-12-01 03:13:31', '', ''),
(47, 'brand', 12, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:14:50', '2026-12-01 03:14:50', '', ''),
(48, 'brand', 13, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:15:04', '2026-12-01 03:15:04', '', ''),
(49, 'brand', 14, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:15:50', '2026-12-01 03:15:50', '', ''),
(50, 'brand', 15, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:16:11', '2026-12-01 03:16:11', '', ''),
(51, 'brand', 16, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:16:39', '2026-12-01 03:16:39', '', ''),
(52, 'brand', 17, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:17:31', '2026-12-01 03:17:31', '', ''),
(53, 'brand', 18, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:17:55', '2026-12-01 03:17:55', '', ''),
(54, 'brand', 19, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:18:22', '2026-12-01 03:18:22', '', ''),
(55, 'brand', 20, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:19:59', '2026-12-01 03:19:59', '', ''),
(56, 'brand', 21, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:24:05', '2026-12-01 03:24:05', '', ''),
(57, 'brand', 22, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:24:25', '2026-12-01 03:24:25', '', ''),
(58, 'brand', 23, '', '', '', 'index, follow', NULL, 'Create a new product brand', NULL, NULL, 'Create a new product brand', '', '', '2026-12-01 03:24:39', '2026-12-01 03:24:39', '', ''),
(59, 'brand', 24, '', '', '', 'index, follow', NULL, 'Edit a product brand', NULL, NULL, 'Edit a product brand', '', '', '2026-12-01 03:24:53', '2026-12-01 03:37:44', '', ''),
(60, 'search', 1, 'Harga Laptop Terbaru & Termurah - Gudang PC', 'Bandingkan harga laptop terbaru dan termurah dari berbagai marketplace di GudangPC.', NULL, 'index, follow', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-03 03:09:36', '2026-12-03 03:09:36', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int NOT NULL,
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(7, 'default_schema', '{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@graph\": [\r\n    {\r\n      \"@type\": \"Organization\",\r\n      \"@id\": \"https://gudangpc.com/#organization\",\r\n      \"name\": \"GudangPC\",\r\n      \"alternateName\": \"Gudang PC\",\r\n      \"url\": \"https://gudangpc.com/\",\r\n      \"logo\": {\r\n        \"@type\": \"ImageObject\",\r\n        \"url\": \"https://gudangpc.com/favicon.ico\"\r\n      },\r\n      \"description\": \"GudangPC adalah situs perbandingan harga komponen PC, laptop, monitor, dan gadget terlengkap di Indonesia dari berbagai marketplace terpercaya seperti Tokopedia, Shopee, TikTok Shop, dan Lazada.\",\r\n      \"areaServed\": {\r\n        \"@type\": \"Country\",\r\n        \"name\": \"Indonesia\"\r\n      },\r\n      \"knowsLanguage\": \"id-ID\",\r\n      \"contactPoint\": {\r\n        \"@type\": \"ContactPoint\",\r\n        \"contactType\": \"customer support\",\r\n        \"url\": \"https://gudangpc.com/contact\",\r\n        \"availableLanguage\": [\"Indonesian\", \"English\"]\r\n      }\r\n    },\r\n    {\r\n      \"@type\": \"WebSite\",\r\n      \"@id\": \"https://gudangpc.com/#website\",\r\n      \"url\": \"https://gudangpc.com/\",\r\n      \"name\": \"GudangPC\",\r\n      \"description\": \"Platform direktori dan perbandingan harga PC, komponen komputer, laptop, dan gadget di Indonesia.\",\r\n      \"publisher\": {\r\n        \"@id\": \"https://gudangpc.com/#organization\"\r\n      },\r\n      \"inLanguage\": \"id-ID\",\r\n      \"potentialAction\": {\r\n        \"@type\": \"SearchAction\",\r\n        \"target\": {\r\n          \"@type\": \"EntryPoint\",\r\n          \"urlTemplate\": \"https://gudangpc.com/search?q={search_term_string}\"\r\n        },\r\n        \"query-input\": \"required name=search_term_string\"\r\n      }\r\n    }\r\n  ]\r\n}', '2026-12-02 23:33:47', '2026-12-04 03:22:58'),
(8, 'default_custom_head', '<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({\'gtm.start\':\r\nnew Date().getTime(),event:\'gtm.js\'});var f=d.getElementsByTagName(s)[0],\r\nj=d.createElement(s),dl=l!=\'dataLayer\'?\'&l=\'+l:\'\';j.async=true;j.src=\r\n\'https://www.googletagmanager.com/gtm.js?id=\'+i+dl;f.parentNode.insertBefore(j,f);\r\n})(window,document,\'script\',\'dataLayer\',\'GTM-TZ4RT5C3\');</script>', '2026-12-02 23:33:47', '2026-12-04 03:22:58'),
(9, 'default_custom_body', '<noscript><iframe src=\"https://www.googletagmanager.com/ns.html?id=GTM-TZ4RT5C3\"\r\nheight=\"0\" width=\"0\" style=\"display:none;visibility:hidden\"></iframe></noscript>', '2026-12-02 23:33:47', '2026-12-04 03:22:58'),
(10, 'default_custom_footer', '', '2026-12-02 23:33:47', '2026-12-04 03:22:58'),
(11, 'default_og_desc', '', '2026-12-02 23:33:47', '2026-12-04 03:22:58'),
(12, 'default_twitter_desc', '', '2026-12-02 23:33:47', '2026-12-04 03:22:58');

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `affiliate_url_template` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `last_login_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone`, `username`, `password`, `role`, `avatar`, `created_at`, `updated_at`, `is_verified`, `last_login_at`) VALUES
(1, '+6281211532856', 'root', '$argon2id$v=19$m=65536,t=4,p=1$VkFoT3VuWjFlTmtGY2xWbA$AIRblvhZNMYXAZbJjh8uqHnV2m3+1cIQ1v9kxByOGUA', 'root', '/uploads/avatars/avatar_2_1794305045.jpg', '2026-11-09 18:14:28', '2026-12-07 19:09:04', 1, '2026-12-08 02:09:04');

-- --------------------------------------------------------

--
-- Table structure for table `user_social_accounts`
--

CREATE TABLE `user_social_accounts` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `provider` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_social_accounts`
--

INSERT INTO `user_social_accounts` (`id`, `user_id`, `provider`, `provider_id`, `created_at`, `updated_at`) VALUES
(1, 2, 'facebook', '3036143536738566', '2026-12-08 10:09:07', '2026-12-08 10:09:07'),
(2, 3, 'google', '114717395828280932443', '2026-12-08 10:12:44', '2026-12-08 10:12:44');

-- --------------------------------------------------------

--
-- Table structure for table `vendors`
--

CREATE TABLE `vendors` (
  `id` int NOT NULL,
  `store_id` int NOT NULL,
  `location_id` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` decimal(3,2) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `store_rating` decimal(3,2) DEFAULT NULL,
  `priority_rank` int NOT NULL DEFAULT '0',
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int NOT NULL,
  `member_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `member_interests`
--
ALTER TABLE `member_interests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_member_category` (`member_id`,`category_id`),
  ADD KEY `idx_category_created` (`category_id`,`created_at`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_vendor` (`product_id`,`vendor_id`),
  ADD UNIQUE KEY `offers_store_external` (`store_id`,`external_id`),
  ADD KEY `store_id` (`store_id`),
  ADD KEY `offers_ibfk_3` (`vendor_id`);

--
-- Indexes for table `offer_clicks`
--
ALTER TABLE `offer_clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `offer_id` (`offer_id`);

--
-- Indexes for table `price_history`
--
ALTER TABLE `price_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_price_history_offer_recorded` (`offer_id`,`recorded_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `rate_limits`
--
ALTER TABLE `rate_limits`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_bucket_action` (`bucket`,`action`),
  ADD KEY `idx_window` (`window_start`);

--
-- Indexes for table `search_cache`
--
ALTER TABLE `search_cache`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `query_text` (`query_text`),
  ADD UNIQUE KEY `query_slug` (`query_slug`);

--
-- Indexes for table `search_landing_pages`
--
ALTER TABLE `search_landing_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_slug` (`slug`),
  ADD KEY `idx_query_text` (`query_text`),
  ADD KEY `idx_promoted` (`is_promoted`);

--
-- Indexes for table `seo_meta`
--
ALTER TABLE `seo_meta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `meta_link` (`meta_type`,`meta_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_social_accounts`
--
ALTER TABLE `user_social_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_provider_provider_id` (`provider`,`provider_id`),
  ADD KEY `idx_social_user` (`user_id`);

--
-- Indexes for table `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `store_id` (`store_id`),
  ADD KEY `vendors_location_id` (`location_id`),
  ADD KEY `priority_rank` (`priority_rank`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_member_product` (`member_id`,`product_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `member_interests`
--
ALTER TABLE `member_interests`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offer_clicks`
--
ALTER TABLE `offer_clicks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `price_history`
--
ALTER TABLE `price_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rate_limits`
--
ALTER TABLE `rate_limits`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `search_cache`
--
ALTER TABLE `search_cache`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `search_landing_pages`
--
ALTER TABLE `search_landing_pages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `seo_meta`
--
ALTER TABLE `seo_meta`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_social_accounts`
--
ALTER TABLE `user_social_accounts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `member_interests`
--
ALTER TABLE `member_interests`
  ADD CONSTRAINT `member_interests_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `member_interests_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `offers_ibfk_2` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`),
  ADD CONSTRAINT `offers_ibfk_3` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `offer_clicks`
--
ALTER TABLE `offer_clicks`
  ADD CONSTRAINT `offer_clicks_ibfk_1` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `price_history`
--
ALTER TABLE `price_history`
  ADD CONSTRAINT `price_history_ibfk_1` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_social_accounts`
--
ALTER TABLE `user_social_accounts`
  ADD CONSTRAINT `fk_social_user` FOREIGN KEY (`user_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendors`
--
ALTER TABLE `vendors`
  ADD CONSTRAINT `vendors_ibfk_1` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`),
  ADD CONSTRAINT `vendors_location_fk` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
