# DESIGN.md - Panduan Visual EMS DAGANG

## 1. Konsep & Filosofi Desain
Desain mengusung bahasa visual **Modern Executive** untuk dashboard operasional dan pengelolaan dagang. Biru navy menjadi struktur dan warna utama; aksen oranye menandai tindakan penting dan mengikat tampilan dengan identitas EMS DAGANG. Gradien biru hanya dipakai pada navigasi dan banner agar hierarki tetap jelas.

**Design Read:** dashboard ERP untuk administrator dan staf, dalam gaya B2B modern biru-navy dengan aksen oranye, ENERGY 2 / RHYTHM 2 / MOTION 1.

## 2. Palet Warna (Color Palette)
- **Primary Blue:** `#0754B8` - Navigasi aktif, tautan, dan aksi utama.
- **Dark Navy:** `#082F68` - Sidebar, banner, dan heading dengan kontras tinggi.
- **Deep Blue:** `#063A83` - Lapisan gradien dan interaksi aktif.
- **Bright Blue:** `#1684E8` - Penekanan visual pada grafik dan ikon.
- **Orange Accent:** `#F7941D` - Aksen tindakan dan penanda fokus, dipasangkan dengan teks navy untuk kontras.
- **Deep Orange:** `#A84300` - Varian teks dan fokus pada permukaan terang agar tetap terbaca.
- **Success / Status Aman:** `#16A34A` - Indikator stok aman dan transaksi sukses.
- **Warning / Perhatian:** `#F59E0B` - Peringatan stok menipis.
- **Danger / Error:** `#DC2626` - Stok habis dan pesan kesalahan.
- **Background Utama:** `#F3F6FC` - Latar halaman yang netral agar konten data tetap mudah dibaca.
- **Card Background:** `#FFFFFF` (White) dengan efek bayangan tipis (`shadow-sm` atau `shadow-md`).

## 3. Tipografi (Typography)
- **Font Family:** `Instrument Sans, system-ui, sans-serif`, memakai stack aplikasi saat ini agar teks tabel dan angka tetap jelas tanpa permintaan font eksternal.
- **Heading 1:** `text-2xl font-bold text-slate-800 tracking-tight`
- **Body Text:** `text-sm font-normal text-slate-600`
- **Table Text:** `text-xs md:text-sm text-slate-700`

## 4. Jarak, Bentuk, & Komponen (Spacing & Layout)
- **Border Radius:** `rounded-xl` untuk kartu dan panel, `rounded-lg` untuk tombol dan input, agar hierarki dapat dibaca tanpa membuat semua elemen tampak seperti kapsul.
- **Spacing:** Skala Tailwind yang konsisten, dengan ruang lebih lega pada ringkasan dan grafik, serta jarak rapat untuk tabel operasional.
- **Navigasi:** Sidebar responsif di perangkat desktop, dan *bottom navigation / collapsible drawer* yang elegan di perangkat seluler (Mobile-first design).
- **Tabel Data:** Tabel interaktif dengan garis pembatas tipis (`divide-y divide-slate-200`), efek *hover* halus pada baris (`hover:bg-slate-50`), serta pagination yang rapi.

## 5. Motion dan Komposisi
- **ENERGY 2:** Kontras navy-biru memberi fokus, sementara latar konten tetap tenang untuk pemakaian operasional.
- **RHYTHM 2:** Ringkasan, grafik, stok, dan tabel memakai komposisi berbeda sesuai jenis data, tetap terikat oleh jarak dan radius yang konsisten.
- **MOTION 1:** Hanya transisi singkat untuk hover dan drawer navigasi, supaya antarmuka terasa responsif tanpa mengganggu pekerjaan.
- Navigasi server-rendered menampilkan garis status statis saat tautan atau formulir memulai permintaan, tanpa membuat angka progres yang tidak terukur.
- Dashboard staf hanya menampilkan data milik staf yang masuk; tren gabungan tetap pada dashboard administrator agar cakupan data tidak berubah.
