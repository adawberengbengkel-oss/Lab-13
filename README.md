# Lab Sheet Pertemuan 13: Prinsip SOLID dan Clean Code

- **Nama:** Rabiatul Adawiyah
- **NIM:** 24.24.032999
- **Kelas:** B (Online)
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Bahasa, Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Analisis Pelanggaran SOLID & Code Smell

| No | Masalah / Code Smell pada Kode Awal | Prinsip / Konsep Terkait | Perbaikan yang Dilakukan |
| :--- | :--- | :--- | :--- |
| 1 | `Kasir::bayar()` menggunakan percabangan `if / elseif` untuk mengecek `'pelajar'` dan `'member'`. Setiap jenis diskon baru mengharuskan pengubahan method `bayar()`. | **OCP (Open/Closed Principle)** | Membuat interface `Diskon` dan kelas terpisah (`DiskonPelajar`, `DiskonMember`, `TanpaDiskon`) sehingga jenis diskon baru dapat ditambah tanpa mengubah `Kasir`. |
| 2 | `Kasir::bayar()` bergantung langsung pada aturan perhitungan diskon spesifik di dalam tubuh method (`$total * 0.9`, `$total - 5000`). | **DIP (Dependency Inversion Principle)** | Mengubah signature menjadi `bayar(float $total, Diskon $diskon): float` agar `Kasir` bergantung pada abstraksi `Diskon` dan menerima dependensi lewat parameter/injection. |
| 3 | Logika kalkulasi diskon dan logika transaksi kasir bercampur dalam satu class `Kasir`. | **SRP (Single Responsibility Principle)** | Memisahkan tanggung jawab perhitungan diskon ke class diskon masing-masing, sedangkan `Kasir` hanya bertugas memproses pembayaran. |
| 4 | Parameter `string $jenis` menggunakan *magic string* (`'pelajar'`, `'member'`) yang rawan typo dan tidak tervalidasi saat kompilasi/tipe data. | **Clean Code / Type Safety** | Mengganti pendekatan string mentah dengan tipe objek bertipe `Diskon` yang jelas dan eksplisit. |
| 5 | Semua komponen berada dalam satu berkas/blok tanpa pemisahan struktur modular atau *autoloading* yang rapi. | **Clean Code / Modularitas** | Memisahkan setiap interface dan class ke berkas masing-masing berdasarkan peran (`Contracts`, `Discounts`, `Services`). |
