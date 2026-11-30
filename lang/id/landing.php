<?php

declare(strict_types=1);

return [
    'meta_title' => 'Belajar PostgreSQL Langsung di Browser',

    // Navigation
    'nav_features' => 'Workbench',
    'nav_compare' => 'Perbandingan',
    'nav_try' => 'Coba Pelajaran 1',

    // Hero
    'hero_title' => 'Belajar SQL langsung di browser.',
    'hero_subtitle' => 'Jalankan kueri PostgreSQL, dinilai dari hasilnya, dan pecahkan kasus detektif. Tanpa instalasi.',
    'cta_primary' => 'Mulai belajar',
    'cta_guest_try' => 'Coba Pelajaran 1, tanpa daftar',
    'cta_dashboard' => 'Buka dasbor',
    'scroll_cue' => 'Gulir untuk jelajahi',

    // Section 01: Interactive Workbench
    'features_title' => 'Tulis kueri, periksa tabelnya, cek hasilnya.',
    'feat_1_title' => 'PostgreSQL di browser',
    'feat_1_body' => 'Berjalan di mesin WebAssembly PGlite terisolasi di perangkatmu. Atur ulang dataset dengan satu klik.',
    'feat_1_tag' => 'PGlite 17',
    'feat_2_title' => 'Dinilai dari tabel hasil',
    'feat_2_body' => 'Setiap solusi SQL yang valid tetap lolos karena penilai membandingkan tabel hasil, bukan teks kueri.',
    'feat_2_tag' => 'Result diff',
    'feat_3_title' => 'Kasus dan streak harian',
    'feat_3_body' => 'Bangun kalender latihan 28 hari, kumpulkan lencana, dan pecahkan kasus SQL Detective multi-bab.',
    'feat_3_tag' => 'Kasus #01',

    'demo_run' => 'Jalankan',
    'demo_replay' => 'Ulangi',
    'demo_tab_sandbox' => 'Sandbox',
    'demo_tab_grader' => 'Penilai',
    'demo_tab_case' => 'Detektif',
    'demo_meta_sandbox' => '2 baris',
    'demo_meta_grader' => '2 baris',
    'demo_meta_case' => '1 cocok',
    'demo_match_sandbox' => 'Hasil cocok · +50 XP',
    'demo_match_grader' => 'Kueri alternatif diterima · +50 XP',
    'demo_match_case' => 'Petunjuk #02 terverifikasi · +150 XP',

    // Section 02: Comparison
    'compare_title' => 'Praktik lebih efektif daripada menonton video.',
    'cmp_col_aspect' => 'Alur',
    'cmp_col_alone' => 'Video dan buku teks',
    'cmp_col_kk' => 'KyuelKuest',
    'cmp_1_a' => 'Kueri pertama',
    'cmp_1_b' => '30–60 menit untuk instal server dan atur password',
    'cmp_1_c' => 'Di bawah 2 detik langsung di browser tanpa instalasi',
    'cmp_1_artifact' => 'psql_wasm siap dalam 1,8 dtk',
    'cmp_2_a' => 'Pesan error',
    'cmp_2_b' => 'Error database mentah tanpa arahan',
    'cmp_2_c' => 'Error PostgreSQL asli beserta petunjuk dalam bahasa sederhana',
    'cmp_2_artifact' => 'kolom "ciyt" -> coba "city"',
    'cmp_3_a' => 'Penilaian',
    'cmp_3_b' => 'Cek manual atau pencocokan teks persis',
    'cmp_3_c' => 'Membandingkan tabel hasil dan menerima solusi valid lain',
    'cmp_3_artifact' => '2 kueri -> 1 hasil identik',
    'cmp_4_a' => 'Momentum',
    'cmp_4_b' => 'Latihan kering yang mudah ditinggalkan',
    'cmp_4_c' => 'Materi 7 bagian, kasus detektif, XP, dan streak',
    'cmp_4_artifact' => 'Streak 7h · +150 XP',

    // Section 03: Learning Path
    'path_title' => 'Lima level, dari tabel hingga data science.',
    'path_subtitle' => 'Melangkah bertahap dari kunci dan filter menuju join multi-tabel, agregasi, dan analitik window.',
    'level_live' => 'Tersedia',
    'level_soon' => 'Segera hadir',
    'path_cta' => 'Lihat perjalanan lengkap',
    'path_sample_label' => 'Contoh kueri',
    'path_topics_label' => 'Topik inti',

    // Section 04: Launchpad
    'start_title' => 'Jalankan kueri pertamamu dalam 60 detik.',
    'card_lesson1_tag' => 'Pratinjau gratis · Pelajaran 1',
    'card_lesson1_title' => 'Apa itu data dan mengapa basis data ada',
    'card_lesson1_body' => 'Baca materi 7 bagian, ubah kueri PostgreSQL langsung, uji dengan auto-grader, dan selesaikan kuis tanpa akun.',
    'card_lesson1_cta' => 'Buka Pelajaran 1',
    'card_case1_tag' => 'SQL Detective · Kasus #01',
    'card_case1_title' => 'Dana kopi kampus yang hilang',
    'card_case1_body' => 'Cocokkan pemegang kartu akses, log ruangan, dan buku kas klub dalam 4 bab investigasi.',
    'card_case1_cta' => 'Mainkan Kasus #1',
    'case_clue_1' => 'keycards',
    'case_clue_2' => 'room_logs',
    'case_clue_3' => 'club_ledger',

    // Footer
    'footer_headline' => 'Siap menjalankan kueri pada tabel nyata?',
    'footer_cta' => 'Mulai belajar',
    'footer_summary' => 'Kurikulum PostgreSQL interaktif, sandbox di browser, dan misteri SQL Detective.',
    'footer_col_learn' => 'Belajar',
    'footer_col_workspace' => 'Ruang Kerja',
    'footer_col_runtime' => 'Mesin',
    'footer_engine_pg' => 'PostgreSQL 17 (PGlite WASM)',
    'footer_engine_dialects' => 'Catatan dialek: MySQL · SQLite · SQL Server',
    'footer_engine_isolation' => 'Eksekusi: Terisolasi di tiap tab browser',
    'footer_back_top' => 'Kembali ke atas',
    'footer_note' => 'Dibangun dengan Laravel, Livewire, dan PGlite (PostgreSQL di WebAssembly).',
];
