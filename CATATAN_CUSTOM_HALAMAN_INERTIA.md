# Catatan Custom Halaman - Laravel + Inertia React

Dokumen ini menjelaskan file di `resources/` yang biasanya kamu custom saat membuat halaman baru.

## 1. Peta File `resources/` yang Perlu Kamu Tahu

### `resources/views/app.blade.php`
- Fungsi: HTML shell utama (root document) untuk semua halaman Inertia.
- Isi penting:
  - `@vite(...)` untuk load CSS/JS.
  - `<x-inertia::head>` untuk title/meta dari React (`<Head />`).
  - `<x-inertia::app />` sebagai mount point aplikasi.
- Kapan di-custom:
  - Ubah favicon, meta global, class `<body>`, tracking script, dsb.
- Catatan:
  - Jangan ubah struktur inti `<x-inertia::head>` dan `<x-inertia::app />` kalau tidak ada kebutuhan khusus.

### `resources/js/app.tsx`
- Fungsi: entrypoint React + konfigurasi global Inertia (`createInertiaApp`).
- Isi penting:
  - Format title global.
  - Progress bar saat pindah halaman.
- Kapan di-custom:
  - Ubah pola title (`Page - AppName`), warna progress, global setup tambahan.

### `resources/css/app.css`
- Fungsi: global style + konfigurasi Tailwind v4 (`@import`, `@source`, `@theme`).
- Kapan di-custom:
  - Menambah token theme global (font, warna, spacing), utility global, style reset tambahan.

### `resources/js/pages/*.tsx`
- Fungsi: komponen halaman Inertia (setiap route merender file page ini).
- Contoh sekarang:
  - `resources/js/pages/welcome.tsx` untuk route `'/'`.
- Kapan di-custom:
  - Ini file paling utama untuk membangun UI halaman.
  - Gunakan `<Head title="..."/>` per halaman.

### `resources/js/types/*.ts`
- Fungsi: type TypeScript bersama (props, auth user, dll).
- Kapan di-custom:
  - Saat butuh typing props halaman agar rapi dan aman.

### `resources/js/routes/*.ts` dan `resources/js/actions/*`
- Fungsi: helper route/action dari Wayfinder (auto-generated).
- Kapan di-custom:
  - Umumnya **tidak diedit manual**.
  - Akan ikut ter-update dari definisi route/backend.

## 2. Alur Membuat Halaman Baru (Praktis)

> Walau fokus kamu di `resources`, tetap ada 1 langkah di backend: definisikan route di `routes/web.php`.

1. Buat route Inertia di `routes/web.php`.
2. Buat file page di `resources/js/pages`.
3. Isi komponen halaman dan `<Head />`.
4. (Opsional) Tambah style global di `resources/css/app.css` jika butuh.
5. Jalankan dev/build untuk cek hasil.

## 3. Contoh End-to-End: Tambah Halaman `About`

### Langkah 1 - Route
Tambahkan di `routes/web.php`:

```php
Route::inertia('/about', 'about')->name('about');
```

`'about'` akan mencari file: `resources/js/pages/about.tsx`

### Langkah 2 - Buat Page
Buat file `resources/js/pages/about.tsx`:

```tsx
import { Head } from '@inertiajs/react';

export default function About() {
    return (
        <>
            <Head title="About" />
            <main className="mx-auto max-w-4xl px-6 py-10">
                <h1 className="text-3xl font-semibold">About Page</h1>
                <p className="mt-4 text-gray-600">
                    Halaman ini dibuat dengan Laravel + Inertia React.
                </p>
            </main>
        </>
    );
}
```

### Langkah 3 - Jalankan Aplikasi
- Dev mode: `npm run dev`
- Build production: `npm run build`

Jika perubahan UI tidak terlihat, pastikan dev server aktif atau build sudah dijalankan ulang.

## 4. Checklist Saat Custom Halaman

- Nama komponen route di backend harus cocok dengan path file di `resources/js/pages`.
- Selalu pasang `<Head title="..."/>` di tiap halaman.
- Hindari edit manual file auto-generated (`resources/js/routes/*`, `resources/js/actions/*`) kecuali memang tahu dampaknya.
- Simpan shared type di `resources/js/types` supaya props halaman konsisten.
- Untuk style global, taruh di `resources/css/app.css`; untuk style spesifik halaman, taruh langsung di komponen page.

## 5. Rekomendasi Struktur saat Project Mulai Besar

- Tambahkan folder `resources/js/pages/<fitur>/` per domain fitur.
- Pisahkan komponen reusable ke folder terpisah (misalnya `resources/js/components`) bila sudah mulai banyak dipakai lintas halaman.
- Pertahankan `app.blade.php` tetap tipis sebagai shell global.
