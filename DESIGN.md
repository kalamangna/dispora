---
name: "Dispora Sinjai (Sinjai Athletic Identity)"
description: "Sistem desain portal publik dan panel admin Dinas Pemuda dan Olahraga Kabupaten Sinjai berbasis Deep Navy, Sports Orange, Sinjai Green, dan emas medali."
colors:
  navy: "#101F3C"
  navy-container: "#1C3158"
  navy-muted: "#B8C7E0"
  accent: "#F05A28"
  accent-dark: "#C94215"
  accent-soft: "#FFE5DB"
  accent-ink: "#7A2306"
  sinjai-green: "#1D7659"
  sinjai-green-soft: "#E1F2EC"
  sinjai-green-ink: "#0E4432"
  gold: "#E7AE3E"
  gold-soft: "#FDF3DC"
  gold-ink: "#664809"
  danger: "#BA1A1A"
  danger-soft: "#FFDAD6"
  danger-ink: "#93000A"
  surface: "#F4F6F9"
  surface-low: "#ECEFF4"
  surface-mid: "#E2E7EE"
  surface-high: "#D8DFE8"
  white: "#FFFFFF"
  ink: "#172033"
  ink-muted: "#475569"
  outline: "#CBD5E1"
  outline-strong: "#64748B"
typography:
  display:
    fontFamily: "Crimson Pro, Georgia, serif"
    fontSize: "54px"
    fontWeight: 700
    lineHeight: 1.08
    letterSpacing: "-0.025em"
  headline-lg:
    fontFamily: "Crimson Pro, Georgia, serif"
    fontSize: "36px"
    fontWeight: 700
    lineHeight: 1.15
    letterSpacing: "-0.01em"
  headline-md:
    fontFamily: "Crimson Pro, Georgia, serif"
    fontSize: "24px"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "0em"
  title-md:
    fontFamily: "Lato, system-ui, -apple-system, sans-serif"
    fontSize: "18px"
    fontWeight: 700
    lineHeight: 1.35
    letterSpacing: "0em"
  body-lg:
    fontFamily: "Lato, system-ui, -apple-system, sans-serif"
    fontSize: "18px"
    fontWeight: 400
    lineHeight: 1.55
    letterSpacing: "0em"
  body-md:
    fontFamily: "Lato, system-ui, -apple-system, sans-serif"
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.55
    letterSpacing: "0em"
  body-sm:
    fontFamily: "Lato, system-ui, -apple-system, sans-serif"
    fontSize: "13px"
    fontWeight: 400
    lineHeight: 1.45
    letterSpacing: "0em"
  label-lg:
    fontFamily: "Lato, system-ui, -apple-system, sans-serif"
    fontSize: "14px"
    fontWeight: 700
    lineHeight: 1.4
    letterSpacing: "0em"
  label-md:
    fontFamily: "Source Code Pro, ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "12px"
    fontWeight: 600
    lineHeight: 1.33
    letterSpacing: "0.04em"
  label-sm:
    fontFamily: "Source Code Pro, ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "11px"
    fontWeight: 600
    lineHeight: 1.3
    letterSpacing: "0.05em"
rounded:
  sm: "2px"
  default: "4px"
  md: "6px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  page-sm: "20px"
  page-lg: "48px"
  section-sm: "40px"
  section-lg: "72px"
components:
  button-primary:
    backgroundColor: "{colors.navy}"
    textColor: "{colors.white}"
    rounded: "{rounded.default}"
    padding: "10px 20px"
    height: "44px"
  button-primary-hover:
    backgroundColor: "{colors.navy-container}"
    textColor: "{colors.white}"
  button-accent:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.navy}"
    rounded: "{rounded.default}"
    padding: "10px 20px"
    height: "44px"
  button-accent-hover:
    backgroundColor: "{colors.accent-dark}"
    textColor: "{colors.white}"
  button-secondary:
    backgroundColor: "{colors.white}"
    textColor: "{colors.navy}"
    rounded: "{rounded.default}"
    padding: "10px 20px"
    height: "44px"
  button-secondary-hover:
    backgroundColor: "{colors.surface-mid}"
    textColor: "{colors.navy}"
  badge-navy:
    backgroundColor: "{colors.navy}"
    textColor: "{colors.white}"
    rounded: "{rounded.sm}"
    padding: "2px 8px"
  badge-accent:
    backgroundColor: "{colors.accent-soft}"
    textColor: "{colors.accent-ink}"
    rounded: "{rounded.sm}"
    padding: "2px 8px"
  badge-success:
    backgroundColor: "{colors.sinjai-green-soft}"
    textColor: "{colors.sinjai-green-ink}"
    rounded: "{rounded.sm}"
    padding: "2px 8px"
  badge-warning:
    backgroundColor: "{colors.gold-soft}"
    textColor: "{colors.gold-ink}"
    rounded: "{rounded.sm}"
    padding: "2px 8px"
  badge-danger:
    backgroundColor: "{colors.danger-soft}"
    textColor: "{colors.danger-ink}"
    rounded: "{rounded.sm}"
    padding: "2px 8px"
  badge-info:
    backgroundColor: "{colors.surface-mid}"
    textColor: "{colors.navy}"
    rounded: "{rounded.sm}"
    padding: "2px 8px"
  badge-neutral:
    backgroundColor: "{colors.surface-low}"
    textColor: "{colors.ink-muted}"
    rounded: "{rounded.sm}"
    padding: "2px 8px"
  card-default:
    backgroundColor: "{colors.white}"
    textColor: "{colors.ink}"
    rounded: "{rounded.md}"
    padding: "20px"
  card-tinted:
    backgroundColor: "{colors.surface-low}"
    textColor: "{colors.ink}"
    rounded: "{rounded.md}"
    padding: "16px"
  input-field:
    backgroundColor: "{colors.white}"
    textColor: "{colors.ink}"
    rounded: "{rounded.default}"
    padding: "0px 12px"
    height: "44px"
---

# Design System: Dispora Sinjai (Sinjai Athletic Identity)

## Overview
**Creative North Star: "Sinjai Athletic Identity"**

Portal Dinas Pemuda dan Olahraga Kabupaten Sinjai memakai Deep Navy sebagai struktur utama, Sports Orange untuk aksi utama dan garis penanda aktif, Sinjai Green untuk modul kepemudaan dan NPCI, serta emas untuk capaian medali. Tata letak ini memprioritaskan keterbacaan angka statistik, direktori personil, rekap medali, dan retribusi PAD.

Semua angka memakai `tabular-nums`, lencana status memakai pasangan warna lembut (`*-soft` dan `*-ink`), dan pemisah bagian memakai permukaan datar serta garis 1px sampai 2px. Sistem ini tidak memakai *glassmorphism*, bayangan jatuh, gradien dekoratif, atau sudut membulat besar.

**Key Characteristics:**
- Resmi, terbaca, dan berorientasi data dengan `tabular-nums`.
- Permukaan datar dengan garis batas 1px–2px tanpa bayangan jatuh.
- Sudut 2px–6px yang seragam lintas tombol, kartu, input, dan lencana.
- Tinggi minimum 44px pada tombol dan kontrol formulir.

## Colors
Palet menggabungkan dominasi biru tua resmi dengan tiga aksen fungsional yang dibedakan berdasarkan peran data dan konteks layanan.

### Primary
- **Deep Navy** (`#101F3C`): Warna institusional utama untuk latar hero, header halaman direktori, footer, tombol primer, judul utama, dan garis pembatas tabel.
- **Navy Container** (`#1C3158`): Bidang sekunder di dalam area gelap (bingkai foto hero, hover tombol primer, dasar emblem footer).
- **Navy Muted** (`#B8C7E0`): Teks deskripsi, breadcrumb tidak aktif, dan tautan footer di atas latar Deep Navy.

### Secondary
- **Sports Orange** (`#F05A28`): Aksen energi olahraga untuk tombol CTA utama hero, garis pembatas bawah hero/header/footer, garis aktif navigasi, dan sorotan metrik.
- **Accent Dark** (`#C94215`): Warna hover tombol aksen serta seri perunggu pada grafik prestasi.
- **Accent Soft** (`#FFE5DB`) & **Accent Ink** (`#7A2306`): Pasangan latar dan teks *toned-down* untuk lencana kategori turnamen, keolahragaan, dan penanda aksi oranye.

### Tertiary
- **Sinjai Green** (`#1D7659`), **Sinjai Green Soft** (`#E1F2EC`), & **Sinjai Green Ink** (`#0E4432`): Identitas lokal Kabupaten Sinjai untuk modul kepemudaan (OKP), cabang NPCI, indikator lisensi berstatus *Berlaku*, dan informasi PAD terverifikasi.
- **Achievement Gold** (`#E7AE3E`), **Gold Soft** (`#FDF3DC`), & **Gold Ink** (`#664809`): Dikhususkan bagi capaian medali emas, banner peringatan non-kritis (seperti status API), dan lencana status *Kedaluwarsa*.
- **Danger** (`#BA1A1A`), **Danger Soft** (`#FFDAD6`), & **Danger Ink** (`#93000A`): Token status error dan kondisi kritis bila dibutuhkan antarmuka.

### Neutral
- **Surface** (`#F4F6F9`): Latar belakang utama halaman.
- **Surface Low** (`#ECEFF4`): Latar lembut untuk kartu bertinta, blok program sekunder, dan isi lencana netral.
- **Surface Mid** (`#E2E7EE`): Bidang kontras sedang untuk lencana informasi, catatan perbedaan hitungan atlet, dan hover tombol sekunder.
- **Surface High** (`#D8DFE8`): Tingkatan permukaan tambahan untuk elemen netral berprioritas rendah.
- **White** (`#FFFFFF`): Latar kartu utama, header sticky, kolom input, dan kontainer grafik.
- **Ink** (`#172033`): Warna teks utama pada permukaan terang.
- **Ink Muted** (`#475569`): Teks sekunder, label kolom, dan keterangan metadata.
- **Outline** (`#CBD5E1`) & **Outline Strong** (`#64748B`): Garis batas kartu, pemisah tabel, input, dan garis bawah navigasi hover.

### Named Rules
**The Disciplined Accent Rule.** Gunakan Deep Navy sebagai jangkar dominan; Sports Orange hanya untuk aksi utama dan garis struktural; Sinjai Green khusus kepemudaan, NPCI, dan status aktif; Achievement Gold tidak pernah dipakai sebagai latar bidang luas.
**The Toned-Down Status Rule.** Lencana status selalu memasangkan latar lembut (`*-soft`) dengan teks gelap berkontras tinggi (`*-ink`), kecuali lencana penanda di atas hero gelap yang memakai blok solid.

## Typography
**Display / Headline Fonts:** `Crimson Pro, Georgia, serif` untuk judul halaman dan angka KPI besar.
**Body Font:** `Lato, system-ui, -apple-system, sans-serif` untuk paragraf, kartu direktori, dan istilah pemerintahan berbahasa Indonesia.
**Label-Mono Font:** `Source Code Pro, ui-monospace, SFMono-Regular, Menlo, monospace` untuk angka statistik, label kategori huruf kapital, dan sumbu grafik.

### Hierarchy
- **Display** (`700`, `54px` desktop / `36px`–`48px` mobile-tablet, `line-height 1.08`, `letter-spacing -0.025em`): Judul utama hero Beranda.
- **Headline LG** (`700`, `36px`–`48px`, `line-height 1.15`, `letter-spacing -0.01em`): Judul halaman direktori dan angka KPI pada kartu statistik.
- **Headline MD** (`700`, `24px`–`30px`, `line-height 1.2`): Judul seksi dan kepala kartu grafik.
- **Title MD** (`700`, `18px`, `line-height 1.35`): Judul kartu cabang olahraga, atlet, pelatih/wasit, dan fasilitas.
- **Body LG** (`400`, `18px`, `line-height 1.55`): Paragraf pembuka hero dan header halaman.
- **Body MD** (`400`, `15px`, `line-height 1.55`): Salinan utama kartu dan deskripsi program.
- **Body SM** (`400`, `13px`, `line-height 1.45`): Sublabel, alamat lokasi, metadata atlet, dan keterangan lisensi.
- **Label LG** (`700`, `14px`, `line-height 1.4`): Teks tombol, tautan navigasi, dan aksi utama.
- **Label MD** (`600`, `12px`, `line-height 1.33`, `letter-spacing 0.04em`, uppercase): Lencana, label input formulir, breadcrumb, dan kepala tabel.
- **Label SM** (`600`, `11px`, `line-height 1.3`, `letter-spacing 0.05em`, uppercase): Label sub-metrik kartu, subjudul brand header, dan label sumbu grafik.

### Named Rules
**The Tabular Data Rule.** Seluruh angka statistik, jumlah atlet, perolehan medali, tarif resmi, nilai PAD, dan jumlah transaksi wajib memakai `tabular-nums` dan font monospace agar kolom mudah dibandingkan.

## Layout
Tata letak memakai kontainer terpusat maksimal `1280px` (`max-w-7xl`) dengan padding horizontal adaptif: `20px` pada layar ponsel, `32px` pada breakpoint `sm` (`640px`), dan `48px` pada `lg` (`1024px`).

- **Header Sticky:** Tinggi `64px` di ponsel (`h-16`) dan `72px` di `sm+` (`h-18`) berbatas bawah `1px` Outline (`#CBD5E1`) dengan lambang resmi Kabupaten Sinjai (`public/images/logo.png`) di kiri, 7 menu utama horizontal (`Beranda`, dropdown `Olahraga`, `Kepemudaan`, `Sarana`, `Berita`, `Profil`, `Dokumen`) bertinggi minimum `44px` mulai `lg` (`1024px`), dan tombol drawer menu di bawah `lg`. Dropdown `Olahraga` mengelompokkan `Cabang Olahraga`, `Direktori Atlet`, `Prestasi Olahraga`, dan `Pembinaan & TC`. Tidak ada tombol CTA eksternal ke SI-MOMPO karena SI-MOMPO merupakan aplikasi internal.
- **Grid Beranda & Direktori:** Menggunakan CSS Grid 12 kolom untuk hero (`7/5`), grafik pasangan (`6/6` atau `7/5`), filter form responsif (`12` kolom), serta grid kartu 1–4 kolom (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-3/4`).
- **Jarak Bagian:** Antara seksi utama memakai padding vertikal `40px`–`72px` dengan jarak kartu `16px`–`24px`.

## Elevation & Depth
Sistem ini menerapkan **flat tonal layering** tanpa bayangan jatuh. Kedalaman visual dibentuk oleh perbedaan permukaan (`#F4F6F9` → `#ECEFF4` → `#FFFFFF`), garis batas tipis `1px` (`#CBD5E1`), dan garis atas penegas `2px` pada kartu statistik serta kartu layanan.

### Shadow Vocabulary
- **No shadows:** Tidak ada `box-shadow` dekoratif maupun `backdrop-filter` pada kartu, tombol, modal drawer, atau header.

### Named Rules
**The Structural Rule.** Pisahkan kelompok informasi menggunakan warna permukaan bertingkat dan garis 1px–2px, bukan bayangan kabur atau efek kaca.

## Shapes
Bahasa bentuk mengikuti sudut terpotong rapi yang seragam di seluruh antarmuka:
- **Lencana & sudut kecil (`2px`):** Dipakai pada `<x-badge>`, tombol tab aktif, dan ujung batang grafik Chart.js.
- **Standar kontrol (`4px`):** Dipakai pada tombol, kolom input/select, avatar inisial, dan lencana ikon.
- **Kartu & kontainer (`6px`):** Dipakai pada kartu utama, kartu statistik, dan bingkai gambar.
- **Garis aksen:** Hero, footer, dan header panel admin diakhiri garis bawah solid `4px` Sports Orange; header publik memakai garis tipis `1px` Outline agar tidak bertumpuk dengan garis aksen hero; kartu varian `top-rule` memakai garis atas `2px` sesuai kategori.

## Components
Seluruh komponen Blade berada di `resources/views/components/` dan hanya bertugas merender tampilan dari props.

- **Buttons (`<x-button>`):** Aksi utama dan navigasi CTA. Tinggi minimum `44px`, padding `10px 20px`, sudut `4px`, teks `Lato 700 14px`. Varian: `primary` (Deep Navy → hover `#1C3158`), `accent` (Sports Orange/teks Navy → hover `#C94215`/teks putih), `secondary` (Putih/border `#CBD5E1` → hover `#E2E7EE`), `outline-light` (transparan di atas hero gelap). Status disabled menurunkan opasitas ke `60%`. Fokus memakai outline `2px solid #101F3C` dengan offset `2px`.
- **Badges (`<x-badge>`):** Penanda status, induk organisasi, dan kategori. Sudut `2px`, padding `2px 8px`, teks `Source Code Pro 600 12px` huruf kapital. Varian terstandar: `navy`, `accent`, `accent-solid`, `success`, `warning`, `danger`, `info`, dan `neutral`.
- **Cards (`<x-card>`):** Wadah konten dengan sudut `6px` dan border `1px solid #CBD5E1`. Varian: `default` (putih), `tinted` (`#ECEFF4`), dan `top-rule` (putih dengan garis atas `2px` berwarna `navy`, `accent`, `green`, atau `gold`).
- **Stat Card (`<x-stat-card>`):** Kartu KPI berbasis `top-rule` dengan label monospace uppercase, nilai besar `Crimson Pro 700` + `tabular-nums`, dan sublabel opsional.
- **Inputs & Filter Forms:** Kolom `<input>` dan `<select>` bertinggi `44px`, sudut `4px`, latar putih, border `1px solid #CBD5E1` yang berubah ke Deep Navy saat fokus. Setiap kolom memiliki `<label for>` eksplisit di atasnya.
- **Navigation & Mobile Drawer:** Tautan desktop memakai garis bawah `2px` Sports Orange untuk halaman aktif. Di bawah `1024px` (`lg`), menu berpindah ke drawer kanan berlapis overlay `#101F3C/60` yang dapat ditutup lewat tombol tutup, klik backdrop, atau tombol `Escape`, serta mengembalikan fokus ke tombol pemicu.
- **Page Header (`<x-page-header>`):** Pembuka halaman direktori berlatar Deep Navy dengan breadcrumb, badge kategori `accent-solid`, judul `Crimson Pro`, deskripsi `Navy Muted`, dan garis bawah `4px` Sports Orange.
- **Empty State (`<x-empty-state>`):** Kotak putih berbingkai untuk kondisi data kosong atau gangguan koneksi API, lengkap dengan ikon `48px`, judul, dan panduan singkat.
- **Pagination (`<x-pagination>`):** Baris navigasi halaman berbatas atas `1px` yang mempertahankan query filter aktif dengan tombol `Sebelumnya`/`Berikutnya` bertinggi `44px`.

## Do's and Don'ts
### Do:
- **Do** gunakan warna Deep Navy (`#101F3C`) sebagai struktur utama dan Sports Orange (`#F05A28`) hanya untuk CTA utama atau garis penanda aktif.
- **Do** terapkan `tabular-nums` dengan `Source Code Pro` untuk seluruh statistik, nilai PAD, tarif, dan kolom angka tabel.
- **Do** pertahankan target sentuh minimum `44px` (`min-h-11`) pada tombol aksi utama, tombol ikon menu, kontrol filter, dan pagination.
- **Do** pasang pasangan `*-soft` dan `*-ink` dari varian terstandar (`success`, `warning`, `danger`, `accent`, `info`, `neutral`) untuk lencana status.
- **Do** sertakan `aria-label` pada tombol ikon, `aria-expanded`/`aria-controls` pada pemicu drawer, dan `rel="noopener noreferrer"` pada seluruh tautan eksternal tab baru.
- **Do** hormati `prefers-reduced-motion` dengan mematikan transisi dan scroll halus bila diminta perangkat pengguna.

### Don't:
- **Don't** menambahkan `box-shadow` berat, efek *glassmorphism* (`backdrop-blur`), atau gradien dekoratif pada kartu dan navigasi.
- **Don't** menggunakan sudut membulat besar (`rounded-2xl`, `rounded-3xl`, atau pil penuh) pada kartu dan tombol.
- **Don't** memakai Achievement Gold (`#E7AE3E`) sebagai latar bidang besar atau mencampur warna di luar varian status baku.
- **Don't** menghilangkan garis fokus terlihat (`:focus-visible`) tanpa pengganti yang kontras.
- **Don't** menampilkan kredensial, nomor lisensi, NIK, TTL, atau kontak pribadi pada antarmuka publik.
