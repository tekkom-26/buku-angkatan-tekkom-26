<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Global Cohort Official Name
    |--------------------------------------------------------------------------
    |
    | Centralized cohort name stored in app_config ('cohort_name') with this
    | baseline default fallback. Admin can update this via Filament Panel.
    |
    */

    'cohort_name' => 'TEKNIK KOMPUTER 2026',

    /*
    |--------------------------------------------------------------------------
    | Landing Page Dynamic Content Defaults
    |--------------------------------------------------------------------------
    |
    | Baseline content for the public landing page (/), serving as the
    | fail-safe fallback if database records are empty or missing.
    |
    */

    'landing' => [
        'hero' => [
            'title' => 'ANGKATAN // TEKKOM 2026',
            'motto' => 'LOREM IPSUM DOLOR!!!',
            'narrative' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip.',
            'directory_url' => '/directory',
            'identity_url' => '/identity',
            'mascot_placeholder' => '/assets/Placeholder.png',
        ],
        'moments' => [
            [
                'categoryLabel' => 'Prestasi',
                'image' => '/assets/Placeholder.png',
                'title' => 'Inaugurasi & Pengukuhan Mahasiswa Baru Teknik Komputer 2026',
                'description' => 'Momentum awal kebersamaan seluruh anggota angkatan Teknik Komputer 2026 di lingkungan kampus Tembalang.',
                'meta' => '24 Okt 2026',
            ],
            [
                'categoryLabel' => 'Kegiatan Lab',
                'image' => '/assets/Placeholder.png',
                'title' => 'Eksplorasi Praktikum Sistem Digital & Arsitektur Perangkat Keras',
                'description' => 'Kolaborasi pemecahan masalah teknis dan perakitan modul praktikum bersama di laboratorium.',
                'meta' => '12 Nov 2026',
            ],
            [
                'categoryLabel' => 'Kebersamaan',
                'image' => '/assets/Placeholder.png',
                'title' => 'Malam Keakraban & Forum Solidaritas Keluarga Besar COMETS 2026',
                'description' => 'Menyatukan kebersamaan lintas kelas dalam ruang silaturahmi angkatan Teknik Komputer 2026.',
                'meta' => '05 Des 2026',
            ],
        ],
        'decoding' => [
            'wordmark' => 'TEKKOM 2026',
            'jargon' => 'SOLID LIKE A BEE, BE LIKE WE WANT TO BE, STRONG AND FREE!',
            'movement_one_heading' => 'Kebersamaan & Solidaritas Koloni',
            'movement_one_body' => 'Layaknya satu koloni lebah yang membangun sarang heksagonal dengan presisi, setiap mahasiswa Teknik Komputer 2026 saling terhubung dan menopang tanpa ada yang tertinggal.',
            'logo_placeholder' => '/assets/Placeholder.png',
        ],
        'directory_banner' => [
            'headline' => 'Temukan Rekan Satu Angkatan di Direktori Resmi',
            'description' => 'Akses profil lengkap mahasiswa Teknik Komputer 2026 berdasarkan kelas, domisili, dan minat eksplorasi melalui sistem direktori terverifikasi.',
            'cta_label' => 'Buka Direktori',
            'directory_url' => '/directory',
            'total_students' => '205',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Identity Page Dynamic Content Defaults
    |--------------------------------------------------------------------------
    |
    | Baseline content for the identity & philosophy page (/identity),
    | serving as the fail-safe fallback if database records are empty or missing.
    |
    */

    'identity' => [
        'header_banner' => [
            'title' => 'Identitas, Filosofi & Nilai Dasar',
            'subhead' => 'Dokumentasi komprehensif mengenai arsitektur visual, arah gerak strategis, empat pilar warna, serta pembedahan simbolisme lambang dan maskot resmi angkatan Teknik Komputer 2026.',
            'banner_placeholder' => '/assets/Placeholder.png',
        ],
        'vision_mission' => [
            'motto' => 'Integrity, Unbreakable, We Are Competent!!!',
            'vision_body' => 'Menjadi angkatan Teknik Komputer 2026 yang solid, berintegritas tinggi, dan unggul dalam kompetensi rekayasa perangkat keras maupun perangkat lunak, serta mampu memberikan kontribusi nyata bagi kemajuan teknologi dan masyarakat.',
            'missions' => [
                [
                    'number' => '01.',
                    'title' => 'Solidaritas & Inklusivitas Tanpa Sekat',
                    'description' => 'Membangun iklim kekeluargaan yang suportif lintas kelas A, B, C, dan D sehingga setiap anggota angkatan tumbuh bersama tanpa ada yang tertinggal.',
                ],
                [
                    'number' => '02.',
                    'title' => 'Akselerasi Kompetensi Akademik & Rekayasa',
                    'description' => 'Mendorong budaya kolaborasi riset, praktikum sistem komputer, dan pengembangan karya inovatif yang berdaya saing nasional maupun global.',
                ],
                [
                    'number' => '03.',
                    'title' => 'Integritas Karakter & Kontribusi Berkelanjutan',
                    'description' => 'Menjaga etika profesional, tanggung jawab sosial, serta meninggalkan jejak kontribusi positif di lingkungan Departemen Teknik Komputer FT Undip.',
                ],
            ],
        ],
        'color_pillars' => [
            'pillars' => [
                [
                    'index' => '01',
                    'name' => 'Charcoal',
                    'role' => 'Kebersamaan · 60% Kanvas Utama',
                    'hexLabel' => '#252525',
                    'philosophy' => 'Melambangkan nilai Kebersamaan: fondasi yang teduh, kokoh, dan menyatukan seluruh latar belakang anggota angkatan Teknik Komputer 2026 dalam satu ruang tumbuh bersama.',
                ],
                [
                    'index' => '02',
                    'name' => 'Tech Gold',
                    'role' => 'Potensi Diri · 30% Aksen Utama',
                    'hexLabel' => '#D4AF37',
                    'philosophy' => 'Melambangkan Potensi Diri dan kejayaan rekayasa: kilau konduktor emas pada sirkuit prosesor dan madu sarang lebah yang memancarkan inovasi serta daya cipta.',
                ],
                [
                    'index' => '03',
                    'name' => 'Blood Red',
                    'role' => 'Ketangguhan · 10% Aksi & Tekad',
                    'hexLabel' => '#690F1D',
                    'philosophy' => 'Melambangkan nilai Ketangguhan: bara keberanian, tekad baja yang pantang padam saat melewati masa-masa sulit, serta energi penggerak utama koloni COMETS 2026.',
                ],
            ],
            'chant_title' => 'Lagu & Yel-Yel Resmi COMETS 2026',
            'chant_description' => 'Tiga bait nyanyian kebersamaan dan ketangguhan yang merangkum suka duka, solidaritas, serta semangat juang mahasiswa Teknik Komputer 2026.',
            'chant_jargon' => 'COMETS! SOLID LIKE A BEE, BE LIKE WE WANT TO BE, COMETS! STRONG AND FREE!',
            'chant_stanzas' => [
                [
                    'number' => '01',
                    'title' => 'Bait 1 — Cerita Kebersamaan',
                    'accent' => 'gold',
                    'lines' => [
                        'Ada cerita tentang sebuah canda dan tawa',
                        'Suka dan duka kami bersama',
                        'Bangun ketangguhan, kerja sama dan menghargai',
                        'Jatuh lagi, bangkit lagi!',
                        'Tertawa yang keras kawanku sayang',
                        'Kumpul lagi, asik lagi!',
                    ],
                ],
                [
                    'number' => '02',
                    'title' => 'Bait 2 — Solidaritas & Kolaborasi',
                    'accent' => 'red',
                    'lines' => [
                        'Inilah kami Comets',
                        'Solid, solid bersama,',
                        'Kalau solid pasti bisa!',
                        'Hey Comets!',
                        'Saling menghargai!',
                        'Bekerja sama, kami selalu terlibat!',
                    ],
                ],
                [
                    'number' => '03',
                    'title' => 'Bait 3 — Bangkit & Buktikan',
                    'accent' => 'red',
                    'lines' => [
                        'Inilah kami Comets!',
                        'Tetap bertahan, ha ha ha!',
                        'Bangkit berjuang!',
                        'Akan kami buktikan!',
                    ],
                ],
            ],
        ],
        'logo_symbolism' => [
            'eyebrow' => 'Anatomi Lambang',
            'title' => 'Bedah Simbolisme',
            'subtitle' => '5 Elemen Lambang COMETS',
            'description' => 'Setiap lapisan geometri pada lambang COMETS 2026 dirancang dengan presisi untuk memadukan solidaritas koloni lebah, ketangguhan melewati masa terang dan gelap, serta identitas keilmuan Teknik Komputer.',
            'slides' => [
                [
                    'number' => '01',
                    'eyebrow' => 'Kesetaraan & Perlindungan',
                    'title' => 'Lingkaran — Kesetaraan Tanpa Awal & Akhir',
                    'description' => 'Lingkaran utuh melambangkan kesetaraan seluruh anggota angkatan tanpa awal maupun akhir, sebuah ikatan pelindung di mana setiap mahasiswa saling menjaga satu sama lain.',
                    'detail' => 'Saling Melindungi',
                    'part' => 'Lingkaran',
                    'image' => '/assets/Placeholder.png',
                ],
                [
                    'number' => '02',
                    'eyebrow' => 'Solidaritas Koloni',
                    'title' => 'Lebah — Satu Koloni Membangun Sarang Kokoh',
                    'description' => 'Lebah merepresentasikan nilai inti Kebersamaan: satu koloni pekerja keras yang bersinergi secara harmonis untuk membangun sarang dan masa depan yang kokoh.',
                    'detail' => 'Kebersamaan Koloni',
                    'part' => 'Lebah',
                    'image' => '/assets/Placeholder.png',
                ],
                [
                    'number' => '03',
                    'eyebrow' => 'Identitas Teknik Komputer',
                    'title' => 'Sayap Bersirkuit — Rekayasa & Daya Juang',
                    'description' => 'Rentang sayap berjalur sirkuit terpadu melambangkan identitas keilmuan Teknik Komputer (perangkat keras & perangkat lunak) sekaligus daya juang untuk terus melaju tinggi.',
                    'detail' => 'Hardware & Software',
                    'part' => 'Sayap Bersirkuit',
                    'image' => '/assets/Placeholder.png',
                ],
                [
                    'number' => '04',
                    'eyebrow' => 'Ketangguhan',
                    'title' => 'Belang & Sengat — Terang, Gelap & Daya Tahan',
                    'description' => 'Perpaduan belang hitam-emas dan sengat tajam melambangkan masa terang maupun gelap yang dilewati bersama dengan penuh keberanian dan daya tahan.',
                    'detail' => 'Ketangguhan Bersama',
                    'part' => 'Belang & Sengat',
                    'image' => '/assets/Placeholder.png',
                ],
                [
                    'number' => '05',
                    'eyebrow' => 'Angkatan 2026',
                    'title' => '26 Segi Enam — 26 Simpul Rumah Bersama',
                    'description' => 'Konstruksi 26 sel heksagonal menjadi penanda angkatan 2026, di mana setiap simpul mahasiswa saling terhubung membentuk satu rumah besar Teknik Komputer Undip.',
                    'detail' => '26 Simpul Hexagon',
                    'part' => '26 Segi Enam',
                    'image' => '/assets/Placeholder.png',
                ],
            ],
        ],
        'mascot' => [
            'eyebrow' => 'Karakter Maskot',
            'title' => 'Bedah Karakter',
            'subtitle' => '& Anatomi Maskot Bee-ner',
            'description' => 'Setiap detail anatomi pada maskot lebah biner Bee-ner dirancang untuk memancarkan kecerdasan komputasi, potensi diri yang menyala, kekuatan memikul tanggung jawab bersama, dan kepekaan sosial koloni COMETS 2026.',
            'slides' => [
                [
                    'number' => '01',
                    'eyebrow' => 'Logika Komputasi',
                    'title' => 'Strip Hitam-Emas — Logika Biner 0 & 1',
                    'description' => 'Belang tubuh berwarna hitam Charcoal dan Tech Gold merepresentasikan bilangan biner (0 dan 1) sebagai fondasi logika komputasi Teknik Komputer sekaligus ketangguhan melewati suka dan duka.',
                    'detail' => 'Biner 0 & 1',
                    'part' => 'Strip Hitam-Emas',
                    'image' => '/assets/Placeholder.png',
                ],
                [
                    'number' => '02',
                    'eyebrow' => 'Potensi Diri',
                    'title' => 'Mata Hexagon — Potensi yang Menyala',
                    'description' => 'Mata berbentuk segi enam (hexagon) yang bersinar keemasan melambangkan fokus, ketajaman visi rekayasa, serta potensi setiap mahasiswa COMETS 2026 yang selalu menyala.',
                    'detail' => 'Visi Hexagon',
                    'part' => 'Mata Hexagon',
                    'image' => '/assets/Placeholder.png',
                ],
                [
                    'number' => '03',
                    'eyebrow' => 'Tanggung Jawab Bersama',
                    'title' => 'Ring Bahu — Kuat Memikul Beban Bersama',
                    'description' => 'Konstruksi ring pelindung di kedua bahu Bee-ner melambangkan kekuatan fisik maupun mental untuk saling menopang dan memikul tanggung jawab besar secara kolektif.',
                    'detail' => 'Kekuatan Kolektif',
                    'part' => 'Ring Bahu',
                    'image' => '/assets/Placeholder.png',
                ],
                [
                    'number' => '04',
                    'eyebrow' => 'Empati & Konektivitas',
                    'title' => 'Antena — Peka & Peduli Sesama',
                    'description' => 'Sepasang antena pemancar di kepala Bee-ner berfungsi sebagai sensor kepekaan sosial: selalu tanggap, peduli, dan terhubung dengan kondisi rekan satu angkatan.',
                    'detail' => 'Peka & Peduli',
                    'part' => 'Antena',
                    'image' => '/assets/Placeholder.png',
                ],
                [
                    'number' => '05',
                    'eyebrow' => 'Semangat Inklusif',
                    'title' => 'Senyum Ramah — Inklusivitas Koloni',
                    'description' => 'Ekspresi senyum hangat Bee-ner menyeimbangkan ketegasan teknologi keras dengan keramahan keluarga besar Teknik Komputer 2026 yang terbuka bagi siapa saja.',
                    'detail' => 'Koloni Inklusif',
                    'part' => 'Senyum Ramah',
                    'image' => '/assets/Placeholder.png',
                ],
            ],
        ],
    ],

];
