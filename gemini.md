# Dokumen Blueprint: Tugas Besar Komputasi Awan 2026 (LAMP Stack)

## 1. Arsitektur Server (Infrastruktur)
Kelompok harus menyiapkan minimal **3 Instance (Virtual Machine)** dan **1 Load Balancer**.

| Nama Instance | Fungsi Utama | Sistem Operasi | Aplikasi Terinstal | IP Internal (Contoh) |
| :--- | :--- | :--- | :--- | :--- |
| **DB-Server** | Pusat Basis Data | Ubuntu 22.04 | MySQL Server | `10.0.0.5` |
| **Web-Server-1** | Aplikasi Web (Jalur 1) | Ubuntu 22.04 | Apache2, PHP | `10.0.0.10` |
| **Web-Server-2** | Aplikasi Web (Jalur 2) | Ubuntu 22.04 | Apache2, PHP | `10.0.0.11` |
| **Load Balancer** | Pembagi Trafik | Bebas | Layanan Bawaan Cloud | *Public IP* |

---

## 2. Konfigurasi Database Server (DB-Server)

### Langkah Instalasi:
1. Akses `DB-Server` melalui SSH.
2. Jalankan perintah: `sudo apt update && sudo apt install mysql-server -y`
3. Edit konfigurasi MySQL agar bisa diakses dari Web Server:
   * Buka *file*: `sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf`
   * Ubah baris `bind-address = 127.0.0.1` menjadi `bind-address = 0.0.0.0`
4. *Restart* layanan MySQL: `sudo systemctl restart mysql`

### Skema Basis Data (Eksekusi di dalam MySQL):
```sql
CREATE DATABASE tugas_cloud;
USE tugas_cloud;

-- Tabel untuk Login
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);
INSERT INTO users (username, password) VALUES ('admin', 'admin123');

-- Tabel untuk Data Kelompok
CREATE TABLE kelompok (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    nim VARCHAR(20),
    jobdesk VARCHAR(50),
    foto_url VARCHAR(255)
);

INSERT INTO kelompok (nama, nim, jobdesk, foto_url) VALUES 
('Nama Anggota 1', 'NIM1', 'Cloud Engineer', 'link_foto1.jpg'),
('Nama Anggota 2', 'NIM2', 'Web Developer', 'link_foto2.jpg'),
('Nama Anggota 3', 'NIM3', 'Database Admin', 'link_foto3.jpg'),
('Nama Anggota 4', 'NIM4', 'QA & System', 'link_foto4.jpg'),
('Nama Anggota 5', 'NIM5', 'Project Manager', 'link_foto5.jpg');

-- Buat user agar Web Server bisa mengakses Database ini
CREATE USER 'webuser'@'%' IDENTIFIED BY 'passwordrahasia';
GRANT ALL PRIVILEGES ON tugas_cloud.* TO 'webuser'@'%';
FLUSH PRIVILEGES;