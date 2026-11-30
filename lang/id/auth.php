<?php

declare(strict_types=1);

return [
    // Laravel standard authentication messages
    'failed' => 'Email atau kata sandi tidak cocok dengan data kami.',
    'password' => 'Kata sandi yang dimasukkan salah.',
    'throttle' => 'Terlalu banyak percobaan masuk. Coba lagi dalam :seconds detik.',

    // Shared layout & navigation
    'back_home' => 'Kembali ke beranda',
    'try_lesson_guest' => 'Coba Pelajaran 1 tanpa daftar',
    'switch_locale_label' => 'Ganti bahasa',

    // Visual stage & image placeholder
    'stage_engine' => 'PostgreSQL 17 · sandbox di browser',
    'placeholder_heading' => 'Slot gambar',
    'placeholder_path' => 'public/images/auth/auth-visual.png',
    'placeholder_spec' => 'Gambar 4:3 (1600 × 1200 px) · opsional varian -light / -dark',

    // Form fields & shared actions
    'name_label' => 'Nama',
    'name_placeholder' => 'Nama lengkap',
    'email_label' => 'Email',
    'email_placeholder' => 'kamu@contoh.com',
    'password_label' => 'Kata sandi',
    'new_password_label' => 'Kata sandi baru',
    'confirm_password_label' => 'Ulangi kata sandi',
    'password_placeholder' => 'Masukkan kata sandi',
    'password_hint' => 'Minimal 8 karakter.',
    'show_password' => 'Tampilkan kata sandi',
    'hide_password' => 'Sembunyikan kata sandi',
    'remember_me' => 'Tetap masuk di perangkat ini',

    // Passkeys
    'passkey_button' => 'Masuk dengan passkey',
    'passkey_loading' => 'Memeriksa passkey...',
    'passkey_confirm_button' => 'Konfirmasi dengan passkey',
    'passkey_confirm_loading' => 'Mengonfirmasi...',
    'or_email' => 'atau gunakan email',
    'or_password' => 'atau gunakan kata sandi',

    // Login
    'login_title' => 'Masuk',
    'login_description' => 'Lanjutkan pelajaran PostgreSQL dan kasus SQL Detective.',
    'login_submit' => 'Masuk',
    'forgot_link' => 'Lupa kata sandi?',
    'no_account' => 'Belum punya akun?',
    'signup_link' => 'Buat akun',

    // Register
    'register_title' => 'Buat akun',
    'register_description' => 'Simpan progres kueri, streak, dan catatan kasus detektif.',
    'register_submit' => 'Buat akun',
    'has_account' => 'Sudah punya akun?',
    'login_link' => 'Masuk',

    // Forgot password
    'forgot_title' => 'Atur ulang kata sandi',
    'forgot_description' => 'Masukkan emailmu dan kami akan mengirim tautan atur ulang.',
    'forgot_submit' => 'Kirim tautan',
    'return_login_prefix' => 'Sudah ingat?',
    'return_login_link' => 'Kembali ke halaman masuk',

    // Reset password
    'reset_title' => 'Buat kata sandi baru',
    'reset_submit' => 'Simpan kata sandi',

    // Confirm password
    'confirm_title' => 'Konfirmasi kata sandi',
    'confirm_description' => 'Pastikan ini benar dirimu sebelum membuka pengaturan keamanan.',
    'confirm_submit' => 'Konfirmasi',

    // Two-factor challenge
    'two_factor_title' => 'Kode dua faktor',
    'two_factor_description' => 'Masukkan 6 digit kode dari aplikasi autentikator.',
    'recovery_title' => 'Kode pemulihan',
    'recovery_description' => 'Masukkan salah satu kode pemulihan cadanganmu.',
    'otp_label' => 'Kode autentikasi 6 digit',
    'otp_digit_label' => 'Digit :number',
    'recovery_label' => 'Kode pemulihan',
    'recovery_placeholder' => 'xxxxx-xxxxx',
    'two_factor_submit' => 'Lanjutkan',
    'use_recovery' => 'Gunakan kode pemulihan',
    'use_otp' => 'Gunakan kode autentikator',

    // Email verification
    'verify_title' => 'Verifikasi email',
    'verify_description' => 'Buka tautan yang kami kirim ke kotak masukmu untuk mengaktifkan akun.',
    'verify_resent' => 'Tautan verifikasi baru telah dikirim.',
    'verify_resend' => 'Kirim ulang tautan',
    'logout_button' => 'Keluar',
];
