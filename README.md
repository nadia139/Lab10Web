# 1. Halaman Utama - Data Mahasiswa
Judul: "Data Mahasiswa - Praktikum 10 - PHP OOP dengan Class Library"
Fitur: Tombol "+ Tambah Mahasiswa" - untuk menambah data baru
Tombol "Contoh Form Class" - menuju demonstrasi class Form
Tombol "Contoh Class Mobil" - menuju demonstrasi OOP dasar
Tabel Data menampilkan 3 mahasiswa dengan kolom: No, NIM, Nama, Alamat, dan Aksi (Edit)
Data yang tampil:
Ahmad Wijaya (NIM: 312210001)
Siti Nurhaliza (NIM: 312210002)
Budi Santoso (NIM: 312210003)


<img width="1428" height="622" alt="Screenshot 2025-12-25 212450" src="https://github.com/user-attachments/assets/4f182b95-7f63-466d-ab2e-ba11bdc14391" />




# 2. Form Tambah Data Mahasiswa 
Judul: "Tambah Data Mahasiswa - Menggunakan Class Form Library"
Form input dengan 3 field:
NIM: 312410258 (contoh input)
Nama: Nadia Aulina Safari
Alamat: Subang
Tombol: "Simpan Data" untuk submit form
Navigasi: "Kembali ke Daftar" untuk kembali ke halaman utama
Tampilan: Form sederhana dengan styling CSS yang clean



<img width="886" height="640" alt="Screenshot 2025-12-25 212537" src="https://github.com/user-attachments/assets/a8a143fd-87a0-46d2-8148-eb7b0d16b49b" />




# 3. Data Setelah Penambahan
Perubahan: Data ke-4 berhasil ditambahkan ke tabel
Data baru:
NIM: 312410258
Nama: Nadia Aulina Safari
Alamat: Subang
Struktur tabel tetap sama dengan tambahan baris baru
Tombol Edit tersedia untuk setiap baris data


<img width="1412" height="698" alt="Screenshot 2025-12-25 212548" src="https://github.com/user-attachments/assets/3da4681d-3ad4-498e-bb15-23241e7fe7cc" />




# 4. Contoh Implementasi Class Form
Judul: "Contoh Implementasi Class Form"
Subjudul: "Demonstrasi Class Library untuk Form"
Informasi box: Menjelaskan bahwa form dibuat menggunakan Class Form library
Contoh data yang sudah diisi:
Nim: 33345689
Nama: Nadia
Alamat: Bandung
Form input dengan 3 field kosong siap diisi
Tombol: "Input Form" untuk submit


<img width="1010" height="742" alt="Screenshot 2025-12-25 212639" src="https://github.com/user-attachments/assets/46d76cc6-6f55-4411-ae50-6694f70892c9" />




# 5. Contoh Implementasi Class Mobil
Judul: "Contoh Implementasi Class Mobil"
Subjudul: "Demonstrasi OOP dengan PHP"
Konten:
Mobil pertama:
Warna awal: Biru
Setelah ganti warna: Merah
Mobil kedua:
Warna: Hijau (setelah diganti)


<img width="1162" height="578" alt="Screenshot 2025-12-25 212736" src="https://github.com/user-attachments/assets/c9ba4719-16d4-4403-8a84-a4094b944a36" />



# Kode SQL

-- Membuat Tabel Mahasiswa
CREATE TABLE mahasiswa (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Data Sample (Opsional)
INSERT INTO mahasiswa (nim, nama, alamat) VALUES
('312210001', 'Ahmad Wijaya', 'Jl. Merdeka No. 123, Jakarta'),
('312210002', 'Siti Nurhaliza', 'Jl. Sudirman No. 45, Bandung'),
('312210003', 'Budi Santoso', 'Jl. Gatot Subroto No. 78, Surabaya');

