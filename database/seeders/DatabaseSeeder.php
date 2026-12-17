<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Agenda;
use App\Models\Article;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin & Editor Sesuai Ketentuan Lomba
        $admin = User::updateOrCreate(
            ['username' => 'admin26'],
            [
                'name' => 'Administrator Redaksi BM3',
                'email' => 'admin@bm3newsroom.sch.id',
                'password' => Hash::make('26admin'),
                'role' => 'admin',
                'bio' => 'Pemimpin Redaksi dan Administrator Utama Portal Berita SMK Bina Mandiri Multimedia.',
                'is_featured' => true,
            ]
        );

        $editor = User::updateOrCreate(
            ['username' => '26editor'],
            [
                'name' => 'Raka Pratama',
                'email' => 'editor@bm3newsroom.sch.id',
                'password' => Hash::make('editor26'),
                'role' => 'editor',
                'bio' => 'Jurnalis Muda & Editor Rubrik Prestasi serta Kegiatan Siswa SMK Bina Mandiri Multimedia.',
                'is_featured' => true,
            ]
        );

        $editor2 = User::updateOrCreate(
            ['username' => 'nadia.redaksi'],
            [
                'name' => 'Nadia Putri',
                'email' => 'nadia@bm3newsroom.sch.id',
                'password' => Hash::make('editor26'),
                'role' => 'editor',
                'bio' => 'Editor Rubrik Akademik, Teknologi Multimedia, dan Liputan Khusus.',
                'is_featured' => true,
            ]
        );

        // 2. Pengaturan Website & Tautan Media Sosial
        $settings = [
            ['key' => 'site_name', 'value' => 'BM3 Newsroom', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Portal Berita & Informasi Resmi SMK Bina Mandiri Multimedia', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'Sumber berita terkini, prestasi siswa, liputan kegiatan, dan agenda resmi SMK Bina Mandiri Multimedia.', 'group' => 'general'],
            ['key' => 'school_address', 'value' => 'Jl. Raya Cileungsi - Jonggol KM. 1, Cileungsi, Kab. Bogor, Jawa Barat', 'group' => 'general'],
            ['key' => 'twitter_url', 'value' => 'https://twitter.com', 'group' => 'social'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com', 'group' => 'social'],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'group' => $item['group']]
            );
        }

        // 3. Kategori Berita Sekolah
        $categoriesData = [
            ['name' => 'Pembaruan Berita', 'description' => 'Pembaruan informasi terkini seputar lingkungan SMK Bina Mandiri Multimedia.'],
            ['name' => 'Agenda Sekolah', 'description' => 'Liputan agenda mendatang, lomba, pameran karya siswa, dan ekstrakurikuler.'],
            ['name' => 'Prestasi', 'description' => 'Capaian kejuaraan akademik, LKS, dan kompetisi non-akademik siswa BM3.'],
            ['name' => 'Kegiatan Sekolah', 'description' => 'Liputan acara internal, ekstrakurikuler, dan perayaan hari besar sekolah.'],
            ['name' => 'Akademik & Vokasi', 'description' => 'Informasi kurikulum, uji kompetensi keahlian (UKK), dan kerja sama industri.'],
            ['name' => 'Pengumuman', 'description' => 'Edaran resmi sekolah untuk peserta didik, guru, dan orang tua wali.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
        }

        // Tetapkan 1 kategori khusus untuk setiap editor terpilih
        $admin->update(['category_id' => $categories['Prestasi']->id]);
        $editor->update(['category_id' => $categories['Akademik & Vokasi']->id]);
        $editor2->update(['category_id' => $categories['Kegiatan Sekolah']->id]);

        // 4. Contoh Berita Publikasi & Draf
        $articlesData = [
            [
                'user_id' => $admin->id,
                'category_id' => $categories['Prestasi']->id,
                'title' => 'Tim Web Technologies SMK Bina Mandiri Multimedia Siap Berlaga di LKS Tingkat Provinsi',
                'excerpt' => 'Setelah melalui seleksi ketat dan pembinaan intensif selama tiga bulan, delegasi jurusan Rekayasa Perangkat Lunak dan Multimedia siap mewakili sekolah.',
                'content' => '<p><strong>CILEUNGSI</strong> — SMK Bina Mandiri Multimedia kembali mengirimkan talenta terbaiknya dalam ajang Lomba Kompetensi Siswa (LKS) bidang Web Technologies tahun ini.</p><p>Persiapan dilakukan secara komprehensif melalui simulasi proyek nyata berbasis sistem manajemen konten (CMS), keamanan aplikasi web, serta standar aksesibilitas modern. Kepala Program Keahlian menyampaikan bahwa fokus utama pembinaan bukan sekadar kecepatan, melainkan arsitektur kode yang bersih dan terstruktur.</p><p>Dukungan penuh dari dewan guru serta fasilitas laboratorium multimedia menjadi modal kuat bagi tim untuk meraih hasil terbaik.</p>',
                'status' => 'published',
                'is_featured' => true,
                'views' => 245,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $editor->id,
                'category_id' => $categories['Akademik & Vokasi']->id,
                'title' => 'Workshop Produksi Konten Digital & Sinematografi Bersama Praktisi Industri Kreatif',
                'excerpt' => 'Siswa kelas XI jurusan Multimedia mendapatkan pembekalan langsung mengenai alur kerja produksi video komersial dan manajemen ruang redaksi modern.',
                'content' => '<p><strong>BM3 NEWSROOM</strong> — Sebanyak 120 siswa kompetensi keahlian Multimedia mengikuti lokakarya intensif bertajuk <em>Modern Digital Storytelling</em> di Aula Utama SMK Bina Mandiri Multimedia.</p><p>Dalam sesi praktik, peserta dilatih menyusun naskah berita visual, teknik pencahayaan studio, hingga penyuntingan cepat untuk kebutuhan publikasi portal berita sekolah.</p>',
                'status' => 'published',
                'is_featured' => true,
                'views' => 182,
                'published_at' => now()->subDay(),
            ],
            [
                'user_id' => $editor2->id,
                'category_id' => $categories['Kegiatan Sekolah']->id,
                'title' => 'Pekan Literasi Digital BM3: Membangun Budaya Jurnalisme Warga di Lingkungan Sekolah',
                'excerpt' => 'Ekstrakurikuler Jurnalistik meluncurkan program kontributor kelas untuk memperkaya liputan kegiatan siswa di portal BM3 Newsroom.',
                'content' => '<p>Kegiatan Pekan Literasi Digital resmi dibuka pada Senin pagi bertepatan dengan upacara bendera. Program ini mengajak perwakilan setiap kelas untuk aktif melaporkan kegiatan positif dan inovasi karya siswa.</p><p>Setiap tulisan yang masuk akan melalui proses penyuntingan oleh tim editor BM3 Newsroom sebelum diterbitkan secara resmi.</p>',
                'status' => 'published',
                'is_featured' => false,
                'views' => 97,
                'published_at' => now()->subHours(6),
            ],
            [
                'user_id' => $editor->id,
                'category_id' => $categories['Pengumuman']->id,
                'title' => 'Draf Jadwal Pelaksanaan Uji Kompetensi Keahlian (UKK) Semester Genap',
                'excerpt' => 'Catatan awal koordinasi jadwal ruang laboratorium untuk pelaksanaan UKK seluruh konsentrasi keahlian.',
                'content' => '<p>Dokumen ini masih dalam tahap verifikasi bersama Wakil Kepala Sekolah Bidang Kurikulum sebelum dipublikasikan secara resmi.</p>',
                'status' => 'draft',
                'is_featured' => false,
                'views' => 0,
                'published_at' => null,
            ],
        ];

        foreach ($articlesData as $art) {
            Article::updateOrCreate(
                ['slug' => Str::slug($art['title'])],
                $art
            );
        }

        // 5. Contoh Agenda Sekolah
        $agendasData = [
            [
                'title' => 'Uji Kompetensi Keahlian (UKK) Kompetensi Multimedia & RPL',
                'description' => 'Pelaksanaan ujian praktik kejuruan bersama penguji eksternal dari dunia usaha dan dunia industri (DUDI).',
                'event_date' => now()->addDays(7)->toDateString(),
                'start_time' => '07:30:00',
                'end_time' => '15:00:00',
                'location' => 'Lab Komputer 1 & Studio Multimedia BM3',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Pameran Karya Desain Grafis & Fotografi Siswa Kelas XI',
                'description' => 'Pameran terbuka hasil proyek akhir semester mata pelajaran Desain Publikasi dan Fotografi.',
                'event_date' => now()->addDays(14)->toDateString(),
                'start_time' => '08:00:00',
                'end_time' => '14:00:00',
                'location' => 'Aula Utama SMK Bina Mandiri Multimedia',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Rapat Koordinasi Tim Redaksi BM3 Newsroom',
                'description' => 'Evaluasi bulanan liputan berita sekolah dan perencanaan rubrik edisi semester baru.',
                'event_date' => now()->subDays(3)->toDateString(),
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'location' => 'Ruang Redaksi & Perpustakaan Digital',
                'status' => 'completed',
            ],
        ];

        foreach ($agendasData as $agenda) {
            Agenda::updateOrCreate(
                ['slug' => Str::slug($agenda['title'])],
                $agenda
            );
        }

        // 6. Log Aktivitas Awal
        ActivityLog::firstOrCreate(
            ['description' => 'Inisialisasi sistem portal berita BM3 Newsroom oleh Administrator'],
            [
                'user_id' => $admin->id,
                'action' => 'system_init',
            ]
        );
    }
}
