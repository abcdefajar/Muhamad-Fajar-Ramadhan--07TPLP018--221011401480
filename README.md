# Travello Booking

Travel Booking adalah aplikasi web berbasis PHP yang digunakan untuk pemesanan tiket travel secara online. Aplikasi ini menyediakan fitur pemesanan oleh pengguna serta panel admin untuk mengelola jadwal, booking, pembayaran, dan laporan.

## Fitur Utama

### User

* Registrasi & login pengguna
* Melihat jadwal travel
* Melakukan booking tiket
* Melihat riwayat booking
* Mencetak tiket travel
* Melihat informasi travel

### Admin

* Login admin
* Kelola jadwal travel (tambah, edit, hapus)
* Kelola data booking
* Kelola pembayaran
* Cetak laporan booking

## Screenshot Aplikasi

### Halaman Login
![Halaman Login](https://github.com/user-attachments/assets/3f0c03ab-d6b6-41dd-9e97-b57047394a8f)

### Halaman Dashboard User
![Halaman Awal](https://github.com/user-attachments/assets/5e5c2389-e475-465a-aa49-bc0935ae842a)

### Halaman Jadwal 
![Halaman Daftar Jadwal](https://github.com/user-attachments/assets/a2e4305e-f28f-4912-b8c1-676d7e43eebf)

### Halaman Booking Tiket dan Succes Booking
![Halaman Booking Tiket](https://github.com/user-attachments/assets/8855f6e6-6e1c-4017-8a7a-c62186f869f6)
![Halaman Succes Booking Tiket](https://github.com/user-attachments/assets/ace93957-d2db-4a85-b677-41588a5be4f9)

### Halaman Cetak Tiket
![Halaman Cetak Tiket](https://github.com/user-attachments/assets/3f08195a-4919-4bd0-9a12-1ce602560d38)

### Halaman Riwayat Pemesanan
![Halaman Riwayat Pemesanan](https://github.com/user-attachments/assets/2c2d9b10-cbe0-4aa6-917f-3aff439aa9b8)

### Halamat Informasi Tentang Travel
![Halaman Tentang Travello](https://github.com/user-attachments/assets/3459da77-7199-4772-ace4-8b22f56b87d5)


### Dashboard Admin
![Dashboard Admin](https://github.com/user-attachments/assets/18693709-5f88-4a78-9966-62428e586da3)

### Kelola Jadwal (Admin)
![Halaman Tambah Jadwal](https://github.com/user-attachments/assets/b7501e8e-c8b4-467d-8ee6-43c084298e6d)
![Halaman Edit Jadwal](https://github.com/user-attachments/assets/8f912bb6-831e-4a47-ab75-a3b15e90f848)

### Halaman Manajemen Pembayaran
![Halaman Manajemen Tiket](https://github.com/user-attachments/assets/3a894581-98ba-468a-874e-3bce5835cd89)

### Halaman Manajemen Tiket
![Halaman Daftar Pemesanan Tiket](https://github.com/user-attachments/assets/5d8b869d-f24a-4b2a-90f8-0e8f5fca7484)

### Halaman Laporan Pembelian Tiket
![Halaman Laporan](https://github.com/user-attachments/assets/f06ac48d-34b8-4a12-850c-60e38ae43b12)



## 🛠️ Teknologi yang Digunakan

* **Bahasa Pemrograman**: PHP
* **Frontend**: HTML, CSS
* **Backend**: PHP Native
* **Database**: MySQL
* **Server**: Apache (XAMPP/Laragon)

## 📂 Struktur Folder

```
TRAVEL-BOOKING/
│── admin/
│   ├── index.php
│   ├── add_schedule.php
│   ├── edit_schedule.php
│   ├── delete_schedule.php
│   ├── bookings.php
│   ├── delete_booking.php
│   ├── payments.php
│   ├── update_payment.php
│   └── cetak_laporan.php
│
│── assets/
│── includes/
│── uploads/
│
│── booking.php
│── booking_process.php
│── booking_success.php
│── print_tiket.php
│── riwayat.php
│── jadwal.php
│── tentang.php
│
│── index.php
│── login.php
│── logout.php
│── register.php
│
│── config.php
│── db_seed.php
│── travel_db.sql
```

## ⚙️ Cara Instalasi
1. Clone repository ini:
   ```bash
   git clone [https://github.com/username/travello.git](https://github.com/abcdefajar/Muhamad-Fajar-Ramadhan--07TPLP018--221011401480/tree/main)
````

2. Pindahkan folder ke direktori server lokal (`htdocs` atau `www`).
3. Import database `travello.sql` ke MySQL melalui phpMyAdmin.
4. Konfigurasikan koneksi database pada file `config.php`:

   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "travel_db";
   ```
5. Jalankan aplikasi melalui browser:

   ```
   http://localhost/travel-booking
   ```

## 👤 Akun Default Admin

* **Username**: fajarramadhan@gmail.com
* **Password**: fajar123

## ⚠️ Risiko & Catatan

* Pastikan server berjalan sebelum deploy
* Periksa kompatibilitas kode antar modul
* Lakukan sinkronisasi database secara berkal

## 📄 Lisensi

Proyek ini dibuat untuk keperluan pembelajaran dan pengembangan.

---

Dibuat oleh **Muhamad Fajar Ramadhan**


