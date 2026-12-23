<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Post;
use App\Models\Resource;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $superAdmin = User::create([
            'name' => 'Administrator MGMP',
            'email' => 'admin@tikka-moker.org',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'school_name' => 'SMKN 1 Mojokerto',
            'nip' => '198501012010011001',
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $pengurus = User::create([
            'name' => 'Budi Santoso, S.Kom., M.Pd.',
            'email' => 'pengurus@tikka-moker.org',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'school_name' => 'SMKN 1 Pungging',
            'nip' => '198705122011011002',
            'role' => 'pengurus',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Dr. H. Hendra Wijaya, M.Pd.',
            'email' => 'pembina@tikka-moker.org',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'school_name' => 'Cabang Dinas Pendidikan Kab. Mojokerto',
            'nip' => '197204101998031001',
            'role' => 'pembina',
            'status' => 'active',
        ]);

        $anggotaAktif = User::create([
            'name' => 'Siti Rahmawati, S.Kom.',
            'email' => 'anggota@tikka-moker.org',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'school_name' => 'SMKN 1 Sooko',
            'nip' => '199003152019032005',
            'role' => 'anggota',
            'status' => 'active',
        ]);

        $anggotaPending1 = User::create([
            'name' => 'Ahmad Fauzi, S.Pd.',
            'email' => 'fauzi.pending@tikka-moker.org',
            'password' => Hash::make('password'),
            'school_name' => 'SMKN 1 Jetis',
            'nip' => '199208202022211003',
            'role' => 'anggota',
            'status' => 'pending',
        ]);

        $anggotaPending2 = User::create([
            'name' => 'Dewi Lestari, S.Kom.',
            'email' => 'dewi.pending@tikka-moker.org',
            'password' => Hash::make('password'),
            'school_name' => 'SMKS Raden Patah Mojosari',
            'nip' => null,
            'role' => 'anggota',
            'status' => 'pending',
        ]);

        $posts = [
            [
                'user_id' => $superAdmin->id,
                'type' => 'berita',
                'title' => 'Workshop Penyusunan Modul Ajar KKA Berbasis Proyek',
                'content' => 'MGMP Informatika & KKA SMK Kabupaten Mojokerto telah menyelenggarakan workshop penyusunan Modul Ajar Koding dan Kecerdasan Artifisial (KKA) berbasis proyek untuk seluruh guru Informatika SMK se-Kabupaten Mojokerto. Kegiatan ini membahas penyelarasan capaian pembelajaran, asesmen autentik, dan pemanfaatan perangkat ajar kolaboratif.',
                'thumbnail' => null,
                'is_published' => true,
            ],
            [
                'user_id' => $pengurus->id,
                'type' => 'pengumuman',
                'title' => 'Jadwal Rapat Koordinasi Pengurus & Anggota Semester Genap',
                'content' => 'Diberitahukan kepada seluruh pengurus dan anggota MGMP Informatika & KKA SMK Kabupaten Mojokerto bahwa rapat koordinasi semester genap akan dilaksanakan secara luring di SMKN 1 Mojokerto. Agenda meliputi evaluasi program kerja, kurasi Bank Modul, dan persiapan kisi-kisi penilaian akhir.',
                'thumbnail' => null,
                'is_published' => true,
            ],
            [
                'user_id' => $pengurus->id,
                'type' => 'berita',
                'title' => 'Kolaborasi Praktik Baik Pembelajaran Berpikir Komputasional',
                'content' => 'Sebanyak 35 guru dari berbagai SMK negeri dan swasta di Kabupaten Mojokerto berbagi praktik baik penerapan berpikir komputasional di kelas X. Materi presentasi dan lembar kerja peserta didik dapat diakses melalui Bank Modul setelah diverifikasi oleh pengurus.',
                'thumbnail' => null,
                'is_published' => true,
            ],
            [
                'user_id' => $superAdmin->id,
                'type' => 'pengumuman',
                'title' => 'Pembukaan Pengajuan Kontribusi Bank Modul Tahun Ajaran 2026/2027',
                'content' => 'Anggota aktif dapat mulai mengirimkan tautan Google Drive perangkat ajar Informatika, modul KKA, kisi-kisi soal, serta media praktikum laboratorium. Setiap kontribusi akan ditinjau pengurus sebelum tampil secara publik.',
                'thumbnail' => null,
                'is_published' => true,
            ],
        ];

        foreach ($posts as $post) {
            Post::create([
                ...$post,
                'slug' => Str::slug($post['title']),
            ]);
        }

        $resources = [
            [
                'user_id' => $pengurus->id,
                'category' => 'informatika',
                'title' => 'Modul Ajar Informatika Kelas X - Berpikir Komputasional',
                'description' => 'Perangkat ajar lengkap meliputi ATP, modul ajar, LKPD, dan rubrik penilaian materi Berpikir Komputasional.',
                'gdrive_url' => 'https://drive.google.com/drive/folders/example-informatika-bk',
                'status' => 'approved',
            ],
            [
                'user_id' => $superAdmin->id,
                'category' => 'kka',
                'title' => 'Panduan Praktikum Dasar Pemrograman Python & AI Sederhana',
                'description' => 'Modul Koding dan Kecerdasan Artifisial (KKA) dengan latihan notebook Google Colab untuk siswa SMK.',
                'gdrive_url' => 'https://drive.google.com/drive/folders/example-kka-python-ai',
                'status' => 'approved',
            ],
            [
                'user_id' => $anggotaAktif->id,
                'category' => 'kisi_kisi',
                'title' => 'Kisi-Kisi & Kartu Soal SAS Informatika Semester Ganjil',
                'description' => 'Kumpulan kisi-kisi berbasis literasi dan numerasi untuk Sumatif Akhir Semester mata pelajaran Informatika.',
                'gdrive_url' => 'https://drive.google.com/drive/folders/example-kisi-kisi-sas',
                'status' => 'approved',
            ],
            [
                'user_id' => $anggotaAktif->id,
                'category' => 'media_lab',
                'title' => 'Panduan Konfigurasi Lab Komputer & Jaringan Dasar',
                'description' => 'Dokumentasi SOP laboratorium komputer, topologi jaringan lokal, dan checklist perawatan perangkat.',
                'gdrive_url' => 'https://drive.google.com/drive/folders/example-media-lab-jaringan',
                'status' => 'pending',
            ],
        ];

        foreach ($resources as $resource) {
            Resource::create($resource);
        }

        $settings = [
            'site_name' => 'MGMP Informatika & KKA SMK Kabupaten Mojokerto',
            'site_tagline' => 'Wadah Kolaborasi, Inovasi, dan Berbagi Perangkat Ajar Guru Informatika & KKA',
            'contact_email' => 'sekretariat@tikka-moker.org',
            'secretariat_address' => 'SMKN 1 Mojokerto, Jl. Kedungsari, Magersari, Kota/Kabupaten Mojokerto, Jawa Timur',
        ];

        foreach ($settings as $key => $value) {
            Setting::create([
                'key' => $key,
                'value' => $value,
            ]);
        }

        ActivityLog::create([
            'user_id' => $superAdmin->id,
            'action' => 'Inisialisasi data awal sistem MGMP Informatika & KKA SMK Kabupaten Mojokerto.',
            'created_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $pengurus->id,
            'action' => 'Menambahkan pengumuman jadwal rapat koordinasi semester genap.',
            'created_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $anggotaPending1->id,
            'action' => 'Mendaftar sebagai anggota baru (menunggu verifikasi).',
            'created_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $anggotaPending2->id,
            'action' => 'Mendaftar sebagai anggota baru (menunggu verifikasi).',
            'created_at' => now(),
        ]);
    }
}
