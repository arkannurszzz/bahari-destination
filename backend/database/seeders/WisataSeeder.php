<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wisata;

class WisataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wisataData = [
            [
                'nama_wisata' => 'Raja Ampat Marine Paradise',
                'lokasi' => 'Papua Barat Daya',
                'kategori' => 'Diving',
                'deskripsi' => 'Surga bawah laut dengan 75% spesies karang dunia dan visibilitas hingga 30 meter.',
                'content' => '<h2>Keajaiban Bawah Laut Raja Ampat</h2>
<p>Raja Ampat bukan sekadar destinasi diving biasa - ini adalah <strong>pusat keanekaragaman hayati laut terbesar di planet Bumi</strong>. Terletak di ujung barat Papua, kepulauan ini terdiri dari lebih dari 1.500 pulau kecil yang tersebar di area seluas 40.000 km².</p>

<h3>Mengapa Raja Ampat Istimewa?</h3>
<p>Penelitian menunjukkan bahwa perairan Raja Ampat memiliki keanekaragaman hayati laut tertinggi di dunia. Berikut fakta menakjubkannya:</p>
<ul>
<li><strong>75% dari seluruh spesies karang dunia</strong> dapat ditemukan di sini</li>
<li>Lebih dari <strong>1.500 spesies ikan</strong> menghuni terumbu karangnya</li>
<li><strong>600 spesies karang keras</strong> membentuk taman bawah laut yang spektakuler</li>
<li>Visibilitas air mencapai <strong>20-30 meter</strong> hampir sepanjang tahun</li>
</ul>

<img src="https://picsum.photos/seed/rajaampat-dive/1400/800" class="editor-image" />

<h3>Spot Diving Terbaik</h3>
<p><em>Cape Kri</em> adalah salah satu dive site paling terkenal, memegang rekor dunia untuk jumlah spesies ikan yang terlihat dalam satu kali penyelaman - mencapai 374 spesies! <em>Blue Magic</em> menawarkan pengalaman drift dive yang mendebarkan dengan schooling barracuda dan trevally yang massive. Sementara <em>Manta Sandy</em> adalah cleaning station bagi manta ray raksasa dengan wingspan hingga 7 meter.</p>

<p>Untuk informasi lengkap tentang dive operators dan konservasi, kunjungi <a href="#">Raja Ampat Conservation</a>.</p>',
                'rating' => 4.9,
                'gambar_url' => 'https://picsum.photos/seed/rajaampat2025/1200/800'
            ],
            [
                'nama_wisata' => 'Warung Apung Laut Jimbaran',
                'lokasi' => 'Jimbaran, Bali',
                'kategori' => 'Restoran Seafood',
                'deskripsi' => 'Restoran seafood legendaris di tepi pantai dengan meja di atas pasir dan sunset spektakuler.',
                'content' => '<h2>Sensasi Makan Seafood di Tepi Pantai Jimbaran</h2>
<p>Bayangkan menikmati <strong>seafood segar hasil tangkapan pagi</strong> sambil kaki Anda menyentuh pasir putih yang lembut, angin laut sepoi-sepoi membelai wajah, dan matahari terbenam perlahan di ufuk barat. Inilah pengalaman unik yang ditawarkan Warung Apung Laut Jimbaran.</p>

<h3>Menu Signature</h3>
<p>Setiap pagi, nelayan lokal membawa hasil tangkapan segar langsung ke restoran. Anda bisa memilih sendiri ikan, lobster, atau kepiting yang masih hidup dari akuarium besar di pintu masuk:</p>
<ul>
<li><strong>Ikan Bakar Jimbaran</strong> - ikan kakap, kerapu, atau baronang yang dibumbui racikan rahasia dan dibakar dengan sempurna</li>
<li><strong>Lobster Segar</strong> - disajikan dengan saus mentega pedas atau sambal matah khas Bali</li>
<li><strong>Cumi Bakar Madu</strong> - tekstur kenyal dengan rasa manis gurih yang memukau</li>
<li><strong>Kepiting Saus Padang</strong> - kepiting jumbo dengan saus pedas yang menggugah selera</li>
</ul>

<img src="https://picsum.photos/seed/jimbaran-seafood/1400/800" class="editor-image" />

<h3>Suasana Romantis di Tepi Pantai</h3>
<p>Ketika senja tiba, ratusan <em>lampu-lampu kecil</em> mulai menyala di sepanjang pantai, menciptakan suasana yang sangat romantis. Suara ombak yang tenang dan musik tradisional Bali yang lembut menjadi latar sempurna untuk makan malam bersama orang tersayang.</p>

<p>Reservasi dan informasi lebih lanjut: <a href="#">Warung Apung Jimbaran</a></p>',
                'rating' => 4.8,
                'gambar_url' => 'https://picsum.photos/seed/jimbaranseafood/1200/800'
            ],
            [
                'nama_wisata' => 'Taman Nasional Bunaken',
                'lokasi' => 'Manado, Sulawesi Utara',
                'kategori' => 'Taman Laut',
                'deskripsi' => 'Taman laut dengan wall diving spektakuler, 390 spesies karang, dan visibilitas 25-40 meter.',
                'content' => '<h2>Tembok Karang Vertikal Bunaken</h2>
<p>Taman Nasional Bunaken adalah <strong>salah satu destinasi wall diving terbaik di dunia</strong>. Sejak ditetapkan sebagai taman nasional pada tahun 1991, kawasan seluas 890.65 km² ini telah menjadi ikon pariwisata bahari Indonesia dan surga bagi para penyelam dari seluruh dunia.</p>

<h3>Keunikan Wall Diving</h3>
<p>Yang membuat Bunaken istimewa adalah <em>tembok karang vertikal</em> yang menjulang dari permukaan hingga kedalaman lebih dari 1.000 meter. Pengalaman melayang di sepanjang dinding karang yang dipenuhi soft coral berwarna-warni dan ribuan ikan tropis adalah sesuatu yang tidak terlupakan.</p>

<img src="https://picsum.photos/seed/bunaken-wall/1400/800" class="editor-image" />

<h3>Keanekaragaman Hayati Luar Biasa</h3>
<ul>
<li><strong>390 spesies terumbu karang</strong> menciptakan ekosistem yang sangat kompleks</li>
<li>Lebih dari <strong>3.000 spesies ikan</strong> termasuk napoleon wrasse, barracuda, dan trevally</li>
<li><strong>Penyu sisik dan penyu hijau</strong> sering terlihat di berbagai dive site</li>
<li>Berbagai spesies <strong>hiu karang</strong> yang jinak dan tidak berbahaya</li>
</ul>

<h3>Spot Diving Populer</h3>
<p><strong>Lekuan I, II, dan III</strong> adalah trinity dive sites yang wajib dikunjungi. Setiap spot memiliki karakteristik unik dengan visibilitas mencapai 25-40 meter. <em>Mandolin Point</em> terkenal dengan schooling ikan yang masif, sementara <em>Fukui Point</em> menawarkan makro photography yang menakjubkan.</p>

<p>Info dive packages: <a href="#">Bunaken Dive Centers</a></p>',
                'rating' => 4.9,
                'gambar_url' => 'https://picsum.photos/seed/bunaken2025/1200/800'
            ],
            [
                'nama_wisata' => 'Gili Labak Island',
                'lokasi' => 'Sumenep, Madura, Jawa Timur',
                'kategori' => 'Pulau',
                'deskripsi' => 'Pulau kecil dengan pasir putih dan air tosca jernih, tanpa kendaraan bermotor atau wifi.',
                'content' => '<h2>Surga Tersembunyi di Ujung Madura</h2>
<p>Gili Labak adalah <strong>permata tersembunyi</strong> yang belum banyak terjamah wisatawan massal. Pulau kecil seluas hanya 5 hektar ini menawarkan pengalaman <em>digital detox</em> sempurna - tidak ada sinyal, tidak ada kendaraan bermotor, hanya suara ombak dan angin sepoi-sepoi.</p>

<h3>Kehidupan Sederhana Nelayan</h3>
<p>Hanya sekitar 30 keluarga nelayan yang tinggal di pulau ini, mempertahankan gaya hidup tradisional mereka. Anda bisa melihat mereka menjemur ikan asin, memperbaiki jaring, atau berangkat melaut dengan perahu kayu tradisional saat subuh.</p>

<img src="https://picsum.photos/seed/gililabak-beach/1400/800" class="editor-image" />

<h3>Aktivitas di Gili Labak</h3>
<ul>
<li><strong>Snorkeling</strong> di terumbu karang dangkal dengan ikan-ikan tropis berwarna-warni</li>
<li><strong>Island hopping</strong> keliling pulau dengan perahu nelayan tradisional</li>
<li><strong>Berenang</strong> di air laut tosca yang sangat jernih dan tenang</li>
<li><strong>Fotografi</strong> landscape dengan pasir putih dan air biru yang kontras sempurna</li>
<li><strong>Stargazing</strong> malam hari tanpa polusi cahaya</li>
</ul>

<h3>Tips Berkunjung</h3>
<p>Akses ke Gili Labak memerlukan perjalanan kapal selama 1 jam dari pelabuhan Kalianget. <em>Bawalah uang tunai yang cukup</em> karena tidak ada ATM di pulau. Untuk pengalaman terbaik, menginaplah semalam di homestay sederhana milik warga dan nikmati hasil laut segar yang baru ditangkap.</p>

<p>Panduan lengkap: <a href="#">Visit Gili Labak</a></p>',
                'rating' => 4.7,
                'gambar_url' => 'https://picsum.photos/seed/gililabak/1200/800'
            ],
            [
                'nama_wisata' => 'Cafe Tepi Laut Ombak Sunset',
                'lokasi' => 'Canggu, Bali',
                'kategori' => 'Cafe',
                'deskripsi' => 'Cafe bohemian di tepi pantai Canggu, favorit digital nomad dengan sunset view spektakuler.',
                'content' => '<h2>Surfers Paradise Meets Digital Nomad Hub</h2>
<p>Cafe Tepi Laut Ombak Sunset di Batu Bolong adalah <strong>jantung kultur Canggu</strong> - perpaduan sempurna antara laid-back surfer vibes dan productive remote work atmosphere. Dengan pemandangan langsung ke <em>beach break</em> yang terkenal, tempat ini menawarkan pengalaman unik bekerja sambil menikmati keindahan alam.</p>

<h3>Menu Healthy & Delicious</h3>
<p>Fokus pada makanan sehat tanpa mengorbankan rasa, menu di sini dirancang untuk memenuhi kebutuhan gaya hidup aktif para peselancar dan health enthusiast:</p>
<ul>
<li><strong>Acai Bowl</strong> - superfood dari Amazon dengan topping buah naga, granola, dan madu lokal</li>
<li><strong>Coconut Smoothie Bowl</strong> - kelapa muda segar dengan chia seeds dan pisang</li>
<li><strong>Avocado Toast</strong> - sourdough bread dengan alpukat Bali yang creamy</li>
<li><strong>Bali Single Origin Coffee</strong> - kopi specialty dari perkebunan Kintamani</li>
</ul>

<img src="https://picsum.photos/seed/canggu-cafe/1400/800" class="editor-image" />

<h3>Aktivitas & Events</h3>
<p>Lebih dari sekadar cafe, ini adalah <em>community space</em> yang hidup. Setiap <strong>Jumat malam</strong> ada live acoustic session dari musisi lokal. Setiap <strong>Minggu pagi</strong> diadakan free sunrise yoga di pantai untuk semua pengunjung cafe. WiFi kencang dan banyak power outlet membuat tempat ini sempurna untuk remote workers.</p>

<p>Lihat event calendar: <a href="#">Ombak Sunset Events</a></p>',
                'rating' => 4.6,
                'gambar_url' => 'https://picsum.photos/seed/canggu cafe/1200/800'
            ],
            [
                'nama_wisata' => 'Air Terjun Tumpak Sewu',
                'lokasi' => 'Lumajang, Jawa Timur',
                'kategori' => 'Wisata Alam',
                'deskripsi' => 'Air terjun megah 120 meter dengan ratusan aliran seperti tirai hujan dramatis.',
                'content' => '<h2>Niagara-nya Indonesia</h2>
<p>Air Terjun Tumpak Sewu, yang dalam bahasa Jawa berarti "seribu air terjun", adalah <strong>salah satu air terjun terindah di Indonesia</strong>. Dengan ketinggian mencapai 120 meter, air terjun ini menciptakan <em>tirai air yang terdiri dari ratusan aliran</em>, mengalir dari tebing curam yang diselimuti vegetasi hijau lebat.</p>

<h3>Petualangan Menuju Dasar Air Terjun</h3>
<p>Untuk mencapai dasar air terjun memerlukan stamina dan keberanian. Anda harus menuruni sekitar <strong>1.500 anak tangga</strong> yang terkadang licin dan curam, melewati jalur berbatu, dan bahkan menyeberangi sungai kecil. Namun, pemandangan yang menanti di bawah membuat setiap tetes keringat sangat berharga.</p>

<img src="https://picsum.photos/seed/tumpaksewu-view/1400/800" class="editor-image" />

<h3>Keajaiban di Balik Tirai Air</h3>
<p>Di dasar air terjun, Anda akan menemukan <em>goa alami yang tersembunyi di balik tirai air</em>. Masuk ke dalam goa dan rasakan sensasi dikelilingi oleh dinding air yang mengalir deras. Kolam alami di sekitar area ini sangat jernih dan sejuk, sempurna untuk berendam setelah perjalanan melelahkan.</p>

<h3>Tips Fotografi</h3>
<ul>
<li>Viewpoint utama di puncak menawarkan <strong>panorama penuh air terjun</strong></li>
<li><strong>Pagi hari</strong> (06:00-08:00) memberikan cahaya terbaik dengan kabut mistis</li>
<li>Gunakan <strong>shutter speed lambat</strong> untuk efek air yang halus seperti sutra</li>
<li>Drone photography menghasilkan perspective yang menakjubkan</li>
</ul>

<p>Persiapan perjalanan: <a href="#">Tumpak Sewu Guide</a></p>',
                'rating' => 4.8,
                'gambar_url' => 'https://picsum.photos/seed/tumpaksewu/1200/800'
            ],
            [
                'nama_wisata' => 'Pulau Komodo National Park',
                'lokasi' => 'Labuan Bajo, Nusa Tenggara Timur',
                'kategori' => 'Pulau',
                'deskripsi' => 'Situs UNESCO dengan komodo dragon, Pantai Pink, dan diving class dunia.',
                'content' => '<h2>Bertemu Naga Purba di Habitat Aslinya</h2>
<p>Taman Nasional Komodo adalah <strong>Situs Warisan Dunia UNESCO</strong> yang mencakup tiga pulau besar - Komodo, Rinca, dan Padar - plus 26 pulau kecil lainnya. Ini adalah satu-satunya tempat di Bumi di mana Anda bisa bertemu <em>komodo dragon</em> di habitat alaminya, reptil purba yang telah ada sejak jutaan tahun lalu.</p>

<h3>Komodo Dragon: Living Dinosaurs</h3>
<p>Komodo dragon adalah <strong>kadal terbesar di dunia</strong>, bisa mencapai panjang 3 meter dan berat 90 kg. Dengan air liur yang mengandung bakteri mematikan dan kemampuan berlari hingga 20 km/jam, mereka adalah predator puncak di ekosistem pulau. Trekking dengan panduan ranger bersertifikat memberikan kesempatan melihat mereka berburu, beristirahat di bawah pohon, atau bahkan sedang memangsa rusa.</p>

<img src="https://picsum.photos/seed/komodo-dragon/1400/800" class="editor-image" />

<h3>Keajaiban Laut & Darat</h3>
<ul>
<li><strong>Pantai Pink</strong> - satu dari 7 pantai berpasir merah muda di dunia, warna unik dari pecahan karang merah</li>
<li><strong>Manta Point</strong> - snorkeling bersama ratusan manta ray yang anggun</li>
<li><strong>Batu Bolong</strong> - dive site dengan strong current, schooling tuna, dan napoleon wrasse</li>
<li><strong>Pulau Padar</strong> - sunrise trekking ke puncak untuk view 3 teluk berwarna berbeda</li>
</ul>

<h3>Liveaboard Experience</h3>
<p>Cara terbaik menjelajahi Komodo adalah dengan <em>liveaboard</em> - kapal kayu tradisional Phinisi yang sudah dimodifikasi menjadi floating hotel mewah. Bangun tidur langsung diving, sunset di deck sambil BBQ seafood, dan tidur di bawah jutaan bintang.</p>

<p>Booking liveaboard: <a href="#">Komodo Liveaboard</a></p>',
                'rating' => 5.0,
                'gambar_url' => 'https://picsum.photos/seed/komodo2025/1200/800'
            ],
            [
                'nama_wisata' => 'Mercusuar Lengkuas Belitung',
                'lokasi' => 'Belitung, Kepulauan Bangka Belitung',
                'kategori' => 'Wisata Sejarah Maritim',
                'deskripsi' => 'Mercusuar bersejarah tahun 1882 dengan formasi batu granit raksasa di sekitarnya.',
                'content' => '<h2>Mercusuar Bersejarah di Pulau Granit</h2>
<p>Mercusuar Lengkuas adalah <strong>saksi bisu sejarah maritim Indonesia</strong> sejak era kolonial Belanda. Dibangun pada tahun 1882, mercusuar setinggi 50 meter ini masih aktif beroperasi hingga hari ini, memandu kapal-kapal yang melintas di Selat Gaspar.</p>

<h3>Naik ke Puncak Mercusuar</h3>
<p>Untuk mencapai puncak, Anda harus menaiki <strong>18 tingkat tangga spiral</strong> yang cukup curam di dalam menara yang sempit. Dinding-dinding mercusuar menunjukkan ketebalan yang luar biasa, bukti kokohnya konstruksi Belanda. Sesampainya di atas, pemandangan <em>360 derajat</em> yang menakjubkan menanti - laut biru jernih membentang tanpa batas, dengan formasi batu granit raksasa tersebar seperti permata di sepanjang pantai.</p>

<img src="https://picsum.photos/seed/lengkuas-lighthouse/1400/800" class="editor-image" />

<h3>Keunikan Pulau Lengkuas</h3>
<ul>
<li><strong>Formasi batu granit raksasa</strong> yang terbentuk jutaan tahun lalu</li>
<li><strong>Air laut super jernih</strong> dengan visibilitas tinggi untuk snorkeling</li>
<li><strong>Terumbu karang</strong> di sekitar pulau dengan ikan-ikan tropis berwarna-warni</li>
<li><strong>Pasir putih halus</strong> yang kontras dengan batu granit abu-abu</li>
</ul>

<h3>Tips Berkunjung</h3>
<p>Pulau Lengkuas adalah bagian dari <em>island hopping trip Belitung</em>. Waktu terbaik untuk foto adalah <strong>siang hari</strong> saat matahari tepat di atas, membuat warna air laut terlihat paling biru. Jangan lupa membawa underwater camera untuk snorkeling!</p>

<p>Paket island hopping: <a href="#">Belitung Island Tours</a></p>',
                'rating' => 4.7,
                'gambar_url' => 'https://picsum.photos/seed/lengkuas/1200/800'
            ],
            [
                'nama_wisata' => 'Danau Weekuri',
                'lokasi' => 'Sumba Barat Daya, Nusa Tenggara Timur',
                'kategori' => 'Wisata Alam',
                'deskripsi' => 'Laguna air asin tosca dengan terowongan batu alami yang terhubung ke laut.',
                'content' => '<h2>Laguna Ajaib di Tengah Savana Sumba</h2>
<p>Danau Weekuri adalah <strong>fenomena alam yang unik</strong> - sebuah laguna air asin berwarna tosca cerah yang terbentuk dari rembesan air laut melalui celah-celah batu karang. Dikelilingi tebing karang natural setinggi 5 meter dan latar belakang savana kering khas Sumba, tempat ini seperti <em>oasis di tengah gurun</em>.</p>

<h3>Keajaiban Geologis</h3>
<p>Yang membuat Danau Weekuri sangat istimewa adalah <strong>terowongan batu alami</strong> di bawah permukaan yang menghubungkan danau dengan laut lepas. Karena koneksi ini, air danau mengikuti ritme pasang surut laut. Saat air surut, Anda bisa melihat terowongan dan bahkan berenang melewatinya!</p>

<img src="https://picsum.photos/seed/weekuri-lagoon/1400/800" class="editor-image" />

<h3>Aktivitas Seru</h3>
<ul>
<li><strong>Berenang</strong> di air yang sangat jernih dengan dasar terlihat jelas</li>
<li><strong>Cliff jumping</strong> dari tebing karang setinggi 3-5 meter</li>
<li><strong>Snorkeling</strong> melihat ikan-ikan kecil dan karang di dasar danau</li>
<li><strong>Fotografi landscape</strong> dengan latar savana dan langit biru cerah</li>
</ul>

<h3>Pengalaman Autentik Sumba</h3>
<p>Weekuri masih sangat natural dan terpencil, jauh dari hiruk pikuk wisata komersial. <em>Tidak ada warung, tidak ada toko souvenir</em> - hanya keindahan alam murni. Perjalanan menuju danau melewati desa-desa tradisional Sumba dengan rumah adat berarsitektur unik dan hamparan savana luas yang mengingatkan pada <strong>Afrika</strong>.</p>

<p>Panduan wisata Sumba: <a href="#">Explore Sumba</a></p>',
                'rating' => 4.8,
                'gambar_url' => 'https://picsum.photos/seed/weekuri/1200/800'
            ],
            [
                'nama_wisata' => 'Kepulauan Wakatobi',
                'lokasi' => 'Wangi-wangi, Sulawesi Tenggara',
                'kategori' => 'Diving',
                'deskripsi' => 'Top 10 diving dunia dengan 750 spesies karang dan visibilitas hingga 80 meter.',
                'content' => '<h2>Pusat Segitiga Terumbu Karang Dunia</h2>
<p>Wakatobi - akronim dari <strong>Wangi-wangi, Kaledupa, Tomia, dan Binongko</strong> - adalah nama yang legendaris di kalangan penyelam dunia. Lonely Planet menempatkannya dalam <strong>10 destinasi diving terbaik di dunia</strong>, dan dengan alasan yang sangat jelas.</p>

<h3>Keanekaragaman Hayati Tertinggi</h3>
<p>Angka-angka ini menakjubkan: <strong>942 spesies ikan</strong> dan <strong>750 dari total 850 spesies terumbu karang dunia</strong> ada di sini. Wakatobi berada tepat di jantung Coral Triangle, area dengan keanekaragaman hayati laut tertinggi di planet Bumi.</p>

<img src="https://picsum.photos/seed/wakatobi-reef/1400/800" class="editor-image" />

<h3>Kondisi Diving Sempurna</h3>
<ul>
<li><strong>Visibilitas 40-80 meter</strong> - Anda bisa melihat dengan jelas sejauh mata memandang</li>
<li><strong>Suhu air 26-28°C</strong> stabil sepanjang tahun - nyaman tanpa wetsuit tebal</li>
<li><strong>Minimal current</strong> di banyak spot - cocok untuk semua level penyelam</li>
<li><strong>Dive sites belum terlalu ramai</strong> - pengalaman eksklusif dan damai</li>
</ul>

<h3>Spot Diving Unggulan</h3>
<p><strong>House Reef</strong> adalah surga wall diving dengan drop-off vertikal yang spektakuler. <em>Roma</em> terkenal untuk makro photography dengan berbagai nudibranch langka dan critters unik. <strong>Blade</strong> menawarkan adrenalin dengan schooling barracuda, trevally, dan tuna dalam jumlah masif.</p>

<h3>Suku Bajo: Sea Nomads</h3>
<p>Wakatobi juga rumah bagi <em>Suku Bajo</em>, sea nomads yang hidup di atas air dalam rumah-rumah panggung. Mereka memiliki kemampuan menahan napas luar biasa dan pengetahuan laut yang diwariskan turun temurun. Menginap di homestay Bajo memberikan <strong>pengalaman cultural immersion</strong> yang autentik.</p>

<p>Dive packages & resorts: <a href="#">Wakatobi Dive Resorts</a></p>',
                'rating' => 4.9,
                'gambar_url' => 'https://picsum.photos/seed/wakatobi2025/1200/800'
            ],
        ];

        foreach ($wisataData as $data) {
            Wisata::create($data);
        }
    }
}