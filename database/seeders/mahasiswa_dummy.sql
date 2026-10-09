-- ============================================================
-- SQL DUMMY DATA MAHASISWA FSTI
-- Cocok untuk SQLite / MySQL / PostgreSQL / MariaDB
-- ============================================================

CREATE TABLE IF NOT EXISTS mahasiswas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    prodi VARCHAR(100) NOT NULL,
    angkatan VARCHAR(4) NOT NULL,
    jenis_kelamin VARCHAR(2) DEFAULT 'L',
    no_hp VARCHAR(20) NULL,
    alamat TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO mahasiswas (nim, nama, email, prodi, angkatan, jenis_kelamin, no_hp, alamat, created_at, updated_at) VALUES
('210605110001', 'Ahmad Fajar Prasetyo', 'ahmad.fajar@student.fsti.ac.id', 'Teknik Informatika', '2021', 'L', '081234567890', 'Jl. Merdeka No. 45, Bandung', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('210605110002', 'Siti Nur Aisyah', 'siti.aisyah@student.fsti.ac.id', 'Sistem Informasi', '2021', 'P', '081298765432', 'Jl. Diponegoro No. 12, Surabaya', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('210605110003', 'Muhammad Rizky Ramadhan', 'rizky.ramadhan@student.fsti.ac.id', 'Teknik Informatika', '2021', 'L', '081377889900', 'Jl. Setiabudhi No. 89, Bandung', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('210605110004', 'Dewi Anggraini', 'dewi.anggraini@student.fsti.ac.id', 'Sistem Informasi', '2021', 'P', '085611223344', 'Jl. Sukajadi No. 15, Bandung', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('220605110015', 'Rizky Dwi Pratama', 'rizky.dwi@student.fsti.ac.id', 'Rekayasa Perangkat Lunak', '2022', 'L', '085712348765', 'Jl. Dago Asri No. 8, Bandung', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('220605110022', 'Nabila Putri Zahra', 'nabila.putri@student.fsti.ac.id', 'Sains Data', '2022', 'P', '087812398711', 'Jl. Kaliurang KM 5, Yogyakarta', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('220605110025', 'Fikri Haikal', 'fikri.haikal@student.fsti.ac.id', 'Teknik Informatika', '2022', 'L', '081922334455', 'Jl. Gejayan No. 20, Sleman', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('220605110030', 'Alisha Khairunnisa', 'alisha.khair@student.fsti.ac.id', 'Teknologi Informasi', '2022', 'P', '082266778899', 'Jl. Riau No. 55, Pekanbaru', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('230605110034', 'Dimas Arya Pamungkas', 'dimas.arya@student.fsti.ac.id', 'Teknik Informatika', '2023', 'L', '082155667788', 'Jl. Sudirman No. 101, Jakarta Selatan', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('230605110045', 'Tiara Maharani', 'tiara.maharani@student.fsti.ac.id', 'Teknologi Informasi', '2023', 'P', '089611223344', 'Jl. Gajah Mada No. 17, Semarang', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('230605110050', 'Bayu Aditya Pratama', 'bayu.aditya@student.fsti.ac.id', 'Rekayasa Perangkat Lunak', '2023', 'L', '085877889911', 'Jl. Pahlawan No. 4, Bogor', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('230605110055', 'Putri Ayu Wandira', 'putri.ayu@student.fsti.ac.id', 'Sistem Informasi', '2023', 'P', '087744556677', 'Jl. Pemuda No. 78, Semarang', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('240605110008', 'Bagus Wicaksono', 'bagus.wicaksono@student.fsti.ac.id', 'Teknik Elektro', '2024', 'L', '083899887766', 'Jl. Malioboro No. 25, Yogyakarta', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('240605110019', 'Anisa Rahmawati', 'anisa.rahma@student.fsti.ac.id', 'Sains Data', '2024', 'P', '085233445566', 'Jl. Soekarno Hatta No. 88, Malang', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('240605110023', 'Farhan Maulana', 'farhan.maulana@student.fsti.ac.id', 'Teknik Informatika', '2024', 'L', '081266554433', 'Jl. Veteran No. 34, Malang', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('240605110031', 'Syifa Azzahra', 'syifa.azzahra@student.fsti.ac.id', 'Teknologi Informasi', '2024', 'P', '081399001122', 'Jl. Cihampelas No. 67, Bandung', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('240605110042', 'Yoga Pratama Nugraha', 'yoga.pratama@student.fsti.ac.id', 'Sistem Informasi', '2024', 'L', '085912345678', 'Jl. Ahmad Yani No. 120, Surabaya', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('240605110058', 'Clarissa Amanda', 'clarissa.amanda@student.fsti.ac.id', 'Sains Data', '2024', 'P', '089533221144', 'Jl. Basuki Rahmat No. 9, Surabaya', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('240605110065', 'Gilang Ramadhan', 'gilang.ramadhan@student.fsti.ac.id', 'Teknik Informatika', '2024', 'L', '087855667788', 'Jl. Gatot Subroto No. 50, Solo', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
('240605110072', 'Zahra Amelia', 'zahra.amelia@student.fsti.ac.id', 'Rekayasa Perangkat Lunak', '2024', 'P', '082344556677', 'Jl. Slamet Riyadi No. 12, Solo', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
