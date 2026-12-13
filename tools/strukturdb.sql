
-- ==================================================
-- STRUKTUR DATABASE IZINLINK OOP
-- SMKN 1 KARANG BARU
-- ==================================================

CREATE DATABASE IF NOT EXISTS izinkeluarkelas_oop
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE izinkeluarkelas_oop;

-- ==================================================
-- 1. TABEL USER
-- ==================================================

CREATE TABLE IF NOT EXISTS user (
    iduser INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    username VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    nohp CHAR(14) NOT NULL,
    alamat VARCHAR(50) NOT NULL,
    foto VARCHAR(50) DEFAULT NULL,
    PRIMARY KEY (iduser)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================================================
-- 2. TABEL KELAS
-- ==================================================

CREATE TABLE IF NOT EXISTS kelas (
    idkelas INT(11) NOT NULL AUTO_INCREMENT,
    namakelas VARCHAR(30) NOT NULL,
    PRIMARY KEY (idkelas)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================================================
-- 3. TABEL SISWA
-- ==================================================

CREATE TABLE IF NOT EXISTS siswa (
    idsiswa INT(11) NOT NULL AUTO_INCREMENT,
    iduser INT(11) NOT NULL,
    idkelas INT(11) NOT NULL,
    PRIMARY KEY (idsiswa),

    CONSTRAINT fk_siswa_user
        FOREIGN KEY (iduser)
        REFERENCES user(iduser)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_siswa_kelas
        FOREIGN KEY (idkelas)
        REFERENCES kelas(idkelas)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================================================
-- 4. TABEL PENGAJUAN
-- ==================================================

CREATE TABLE IF NOT EXISTS pengajuan (
    idpengajuan INT(11) NOT NULL AUTO_INCREMENT,
    idsiswa INT(11) NOT NULL,
    idguru INT(11) NOT NULL,
    alasan VARCHAR(255) NOT NULL,
    tujuan VARCHAR(100) DEFAULT NULL,
    waktukeluar DATETIME NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
    PRIMARY KEY (idpengajuan),

    CONSTRAINT fk_pengajuan_siswa
        FOREIGN KEY (idsiswa)
        REFERENCES siswa(idsiswa)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_pengajuan_guru
        FOREIGN KEY (idguru)
        REFERENCES user(iduser)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==================================================
-- SELESAI MEMBUAT STRUKTUR DATABASE
-- ==================================================

-- Melihat seluruh tabel
SHOW TABLES;

-- Melihat struktur masing-masing tabel
DESCRIBE user;
DESCRIBE kelas;
DESCRIBE siswa;
DESCRIBE pengajuan;
