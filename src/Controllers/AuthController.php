<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Siswa;
use mysqli;

class AuthController
{
    private mysqli $db;
    private User $user;
    private Siswa $siswa;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
        $this->user = new User($db);
        $this->siswa = new Siswa($db);
    }

    private function alamatAplikasi(): string
    {
        $scriptDir = str_replace(
            '\\',
            '/',
            dirname($_SERVER['SCRIPT_NAME'] ?? '')
        );

        return ($scriptDir === '/' || $scriptDir === '.')
            ? ''
            : rtrim($scriptDir, '/');
    }

    private function redirect(string $halaman): void
    {
        $bagian = explode('&', $halaman, 2);

        $namaHalaman = $bagian[0];
        $parameter = isset($bagian[1])
            ? '&' . $bagian[1]
            : '';

        $url = $this->alamatAplikasi()
            . '/index.php?halaman='
            . urlencode($namaHalaman)
            . $parameter;

        header('Location: ' . $url);
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | MENAMPILKAN HALAMAN MELALUI LAYOUT UTAMA
    |--------------------------------------------------------------------------
    */

    private function tampilkanLayout(
        string $konten,
        string $judul,
        string $deskripsi = ''
    ): void {
        $kontenHalaman = BASE_PATH . $konten;
        $judulHalaman = $judul;
        $deskripsiHalaman = $deskripsi;

        require BASE_PATH . '/views/component/user/layout.php';
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT SESSION BARU
    |--------------------------------------------------------------------------
    */

    private function buatSession(array $data): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $tokenCSRF = $_SESSION['csrf_token'] ?? '';

        session_regenerate_id(true);

        $_SESSION = [];

        if (
            is_string($tokenCSRF) &&
            $tokenCSRF !== ''
        ) {
            $_SESSION['csrf_token'] = $tokenCSRF;
        } else {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $_SESSION['login'] = true;
        $_SESSION['iduser'] = (int) $data['iduser'];
        $_SESSION['namauser'] = $data['nama'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['nama_lengkap'] = $data['nama'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = strtolower(trim($data['role']));
        $_SESSION['foto'] = $data['foto'] ?? null;

        unset($_SESSION['idsiswa'], $_SESSION['namasiswa']);
    }

    /*
    |--------------------------------------------------------------------------
    | MEMPERBARUI SESSION
    |--------------------------------------------------------------------------
    */

    private function perbaruiSession(array $data): void
    {
        $_SESSION['iduser'] = (int) $data['iduser'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['namauser'] = $data['nama'];
        $_SESSION['nama_lengkap'] = $data['nama'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = strtolower(trim($data['role']));
        $_SESSION['foto'] = $data['foto'] ?? null;
    }

    /*
    |--------------------------------------------------------------------------
    | PROFIL ADMIN
    |--------------------------------------------------------------------------
    */

    public function profiladmin(): void
    {
        $iduser = (int) ($_SESSION['iduser'] ?? 0);
        $dataUser = $this->user->getById($iduser);

        if (
            !$dataUser ||
            strtolower(trim($dataUser['role'] ?? '')) !== 'admin'
        ) {
            http_response_code(404);
            exit('Data profil administrator tidak ditemukan.');
        }

        $dataProfil = $dataUser;

        $this->tampilkanLayout(
            '/views/Profil/admin.php',
            'Profil Admin',
            'Informasi akun administrator IzinLink.'
        );
    }

    public function editprofiladmin(): void
    {
        $iduser = (int) ($_SESSION['iduser'] ?? 0);
        $dataUser = $this->user->getById($iduser);

        if (
            !$dataUser ||
            strtolower(trim($dataUser['role'] ?? '')) !== 'admin'
        ) {
            http_response_code(404);
            exit('Data profil administrator tidak ditemukan.');
        }

        $pesan = $_GET['pesan'] ?? '';
        $dataProfil = $dataUser;

        $this->tampilkanLayout(
            '/views/Profil/edit.php',
            'Edit Profil Admin',
            'Ubah informasi akun administrator IzinLink.'
        );
    }

    public function updateprofiladmin(): void
    {
        $this->prosesUpdateProfil('admin');
    }

    /*
    |--------------------------------------------------------------------------
    | PROFIL GURU
    |--------------------------------------------------------------------------
    */

    public function profilguru(): void
    {
        $iduser = (int) ($_SESSION['iduser'] ?? 0);
        $dataUser = $this->user->getById($iduser);

        if (
            !$dataUser ||
            strtolower(trim($dataUser['role'] ?? '')) !== 'guru'
        ) {
            http_response_code(404);
            exit('Data profil guru tidak ditemukan.');
        }

        $dataProfil = $dataUser;

        $this->tampilkanLayout(
            '/views/Profil/guru.php',
            'Profil Guru',
            'Informasi akun guru IzinLink.'
        );
    }

    public function editprofilguru(): void
    {
        $iduser = (int) ($_SESSION['iduser'] ?? 0);
        $dataUser = $this->user->getById($iduser);

        if (
            !$dataUser ||
            strtolower(trim($dataUser['role'] ?? '')) !== 'guru'
        ) {
            http_response_code(404);
            exit('Data profil guru tidak ditemukan.');
        }

        $pesan = $_GET['pesan'] ?? '';
        $dataProfil = $dataUser;

        $this->tampilkanLayout(
            '/views/Profil/edit.php',
            'Edit Profil Guru',
            'Ubah informasi akun guru IzinLink.'
        );
    }

    public function updateprofilguru(): void
    {
        $this->prosesUpdateProfil('guru');
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES UPDATE PROFIL ADMIN DAN GURU
    |--------------------------------------------------------------------------
    */

    private function prosesUpdateProfil(string $role): void
    {
        $role = strtolower(trim($role));

        if (!in_array($role, ['admin', 'guru'], true)) {
            http_response_code(403);
            exit('Akses tidak diizinkan.');
        }

        $halamanEdit = 'editprofil' . $role;
        $halamanProfil = 'profil' . $role;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($halamanEdit);
        }

        $iduser = (int) ($_SESSION['iduser'] ?? 0);
        $dataUser = $this->user->getById($iduser);

        if (
            !$dataUser ||
            strtolower(trim($dataUser['role'] ?? '')) !== $role
        ) {
            http_response_code(404);
            exit('Data profil tidak ditemukan.');
        }

        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $username === '') {
            $this->redirect($halamanEdit . '&pesan=kosong');
        }

        if ($password !== '' && strlen($password) < 6) {
            $this->redirect($halamanEdit . '&pesan=password');
        }

        $usernameLama = $this->user->getByUsername($username);

        if (
            $usernameLama &&
            (int) $usernameLama['iduser'] !== $iduser
        ) {
            $this->redirect($halamanEdit . '&pesan=username');
        }

        $foto = $dataUser['foto'] ?? '';
        $fileFotoBaru = null;
        $lokasiFolder = BASE_PATH . '/assets/images/user/';

        if (
            isset($_FILES['foto']) &&
            $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $upload = $_FILES['foto'];

            if ($upload['error'] !== UPLOAD_ERR_OK) {
                $this->redirect($halamanEdit . '&pesan=uploadgagal');
            }

            if ($upload['size'] > 2 * 1024 * 1024) {
                $this->redirect($halamanEdit . '&pesan=ukurangambar');
            }

            if (!is_uploaded_file($upload['tmp_name'])) {
                $this->redirect($halamanEdit . '&pesan=uploadgagal');
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($upload['tmp_name']);

            $daftarTipe = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($daftarTipe[$mime])) {
                $this->redirect($halamanEdit . '&pesan=formatgambar');
            }

            if (
                !is_dir($lokasiFolder) &&
                !mkdir($lokasiFolder, 0755, true)
            ) {
                $this->redirect($halamanEdit . '&pesan=uploadgagal');
            }

            $namaFile = $role . '_' . $iduser . '_'
                . bin2hex(random_bytes(8))
                . '.' . $daftarTipe[$mime];

            $tujuanFile = $lokasiFolder . $namaFile;

            if (!move_uploaded_file($upload['tmp_name'], $tujuanFile)) {
                $this->redirect($halamanEdit . '&pesan=uploadgagal');
            }

            $fileFotoBaru = $tujuanFile;
            $foto = 'assets/images/user/' . $namaFile;
        }

        $berhasil = $this->user->update($iduser, [
            'nama' => $nama,
            'username' => $username,
            'role' => $dataUser['role'],
            'nohp' => $nohp,
            'alamat' => $alamat,
            'foto' => $foto
        ]);

        if (!$berhasil) {
            if ($fileFotoBaru && is_file($fileFotoBaru)) {
                unlink($fileFotoBaru);
            }

            $this->redirect($halamanEdit . '&pesan=gagal');
        }

        if ($password !== '') {
            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            if (!$this->user->updatePassword($iduser, $passwordHash)) {
                $this->redirect($halamanEdit . '&pesan=gagal');
            }
        }

        $dataUserTerbaru = $this->user->getById($iduser);

        if ($dataUserTerbaru) {
            $this->perbaruiSession($dataUserTerbaru);
        }

        $this->redirect($halamanProfil . '&pesan=berhasil');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN SATU PINTU
    |--------------------------------------------------------------------------
    */

    public function loginuser(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $pesan = $_GET['pesan'] ?? '';
            require BASE_PATH . '/views/Auth/loginuser.php';
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $this->redirect('loginuser&pesan=kosong');
        }

        $data = $this->user->cekLogin($username, $password);

        if (!$data) {
            $this->redirect('loginuser&pesan=gagal');
        }

        $role = strtolower(trim($data['role'] ?? ''));

        if ($role === 'admin') {
            $this->buatSession($data);
            $this->redirect('dashboardadmin');
        }

        if ($role === 'guru') {
            $this->buatSession($data);
            $this->redirect('dashboardguru');
        }

        if ($role === 'siswa') {
            $dataSiswa = $this->siswa->getByUserId(
                (int) $data['iduser']
            );

            if (!$dataSiswa) {
                $this->redirect('loginuser&pesan=belumterdaftar');
            }

            $this->buatSession($data);

            $_SESSION['idsiswa'] = (int) $dataSiswa['idsiswa'];
            $_SESSION['namasiswa'] = $dataSiswa['nama'] ?? $data['nama'];

            $this->redirect('dashboardsiswa');
        }

        $this->redirect('loginuser&pesan=role');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN ADMIN
    |--------------------------------------------------------------------------
    */

    public function loginadmin(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $pesan = $_GET['pesan'] ?? '';
            require BASE_PATH . '/views/Auth/loginadmin.php';
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $this->redirect('loginadmin&pesan=kosong');
        }

        $data = $this->user->cekLogin($username, $password);

        if (
            !$data ||
            strtolower(trim($data['role'] ?? '')) !== 'admin'
        ) {
            $this->redirect('loginadmin&pesan=gagal');
        }

        $this->buatSession($data);
        $this->redirect('dashboardadmin');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN SISWA
    |--------------------------------------------------------------------------
    */

    public function loginsiswa(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $pesan = $_GET['pesan'] ?? '';
            require BASE_PATH . '/views/Auth/loginsiswa.php';
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $this->redirect('loginsiswa&pesan=kosong');
        }

        $data = $this->user->cekLogin($username, $password);

        if (
            !$data ||
            strtolower(trim($data['role'] ?? '')) !== 'siswa'
        ) {
            $this->redirect('loginsiswa&pesan=gagal');
        }

        $dataSiswa = $this->siswa->getByUserId(
            (int) $data['iduser']
        );

        if (!$dataSiswa) {
            $this->redirect('loginsiswa&pesan=belumterdaftar');
        }

        $this->buatSession($data);

        $_SESSION['idsiswa'] = (int) $dataSiswa['idsiswa'];
        $_SESSION['namasiswa'] = $dataSiswa['nama'] ?? $data['nama'];

        $this->redirect('dashboardsiswa');
    }

    /*
    |--------------------------------------------------------------------------
    | PENDAFTARAN SISWA
    |--------------------------------------------------------------------------
    */

    public function registerpeserta(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $tokenCSRF = csrfToken();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $pesan = $_GET['pesan'] ?? '';
            $daftarKelas = [];

            try {
                $result = $this->db->query(
                    "SELECT idkelas, namakelas
                     FROM kelas
                     ORDER BY namakelas ASC"
                );

                while ($row = $result->fetch_assoc()) {
                    $daftarKelas[] = $row;
                }
            } catch (\Throwable $e) {
                error_log(
                    'IzinLink daftar kelas: ' . $e->getMessage()
                );
            }

            require BASE_PATH . '/views/Auth/registerpeserta.php';
            return;
        }

        $tokenForm = $_POST['csrf_token'] ?? '';

        if (
            !is_string($tokenForm) ||
            $tokenForm === '' ||
            !hash_equals($tokenCSRF, $tokenForm)
        ) {
            $this->redirect('registerpeserta&pesan=csrf');
        }

        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $nohp = trim($_POST['nohp'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $idkelas = (int) ($_POST['idkelas'] ?? 0);

        if (
            $nama === '' ||
            $username === '' ||
            $password === '' ||
            $idkelas <= 0
        ) {
            $this->redirect('registerpeserta&pesan=kosong');
        }

        if (strlen($nama) > 50) {
            $this->redirect('registerpeserta&pesan=nama');
        }

        if (strlen($username) > 20) {
            $this->redirect('registerpeserta&pesan=usernamepanjang');
        }

        if (strlen($password) < 6) {
            $this->redirect('registerpeserta&pesan=password');
        }

        if (strlen($nohp) > 14) {
            $this->redirect('registerpeserta&pesan=nohppanjang');
        }

        if (strlen($alamat) > 50) {
            $this->redirect('registerpeserta&pesan=alamatpanjang');
        }

        if ($this->user->getByUsername($username)) {
            $this->redirect('registerpeserta&pesan=username');
        }

        $stmtKelas = $this->db->prepare(
            "SELECT idkelas FROM kelas WHERE idkelas = ? LIMIT 1"
        );

        if (!$stmtKelas) {
            error_log('IzinLink: ' . $this->db->error);
            $this->redirect('registerpeserta&pesan=gagal');
        }

        $stmtKelas->bind_param('i', $idkelas);
        $stmtKelas->execute();

        $hasilKelas = $stmtKelas->get_result();
        $kelasAda = $hasilKelas->num_rows > 0;

        $stmtKelas->close();

        if (!$kelasAda) {
            $this->redirect('registerpeserta&pesan=kelas');
        }

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        if ($passwordHash === false) {
            $this->redirect('registerpeserta&pesan=gagal');
        }

        try {
            $this->db->begin_transaction();

            $sqlUser = "INSERT INTO user
                        (nama, username, password, role, nohp, alamat)
                        VALUES (?, ?, ?, 'siswa', ?, ?)";

            $stmtUser = $this->db->prepare($sqlUser);

            if (!$stmtUser) {
                throw new \RuntimeException($this->db->error);
            }

            $stmtUser->bind_param(
                'sssss',
                $nama,
                $username,
                $passwordHash,
                $nohp,
                $alamat
            );

            if (!$stmtUser->execute()) {
                $pesanError = $stmtUser->error;
                $stmtUser->close();

                throw new \RuntimeException($pesanError);
            }

            $iduser = (int) $this->db->insert_id;
            $stmtUser->close();

            if ($iduser <= 0) {
                throw new \RuntimeException(
                    'ID pengguna tidak berhasil dibuat.'
                );
            }

            $berhasilSiswa = $this->siswa->create([
                'iduser' => $iduser,
                'idkelas' => $idkelas
            ]);

            if (!$berhasilSiswa) {
                throw new \RuntimeException(
                    'Penyimpanan data siswa gagal.'
                );
            }

            $this->db->commit();

            $this->redirect('loginsiswa&pesan=daftarberhasil');

        } catch (\Throwable $e) {
            $this->db->rollback();

            error_log(
                'IzinLink pendaftaran siswa: ' . $e->getMessage()
            );

            $this->redirect('registerpeserta&pesan=gagal');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        // Hapus seluruh data session.
        $_SESSION = [];

        // Hapus cookie session dari browser.
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax'
                ]
            );
        }

        // Hancurkan session.
        session_destroy();

        // Kembali ke halaman utama.
        $url = $this->alamatAplikasi()
            . '/index.php?halaman=home';

        header('Location: ' . $url);
        exit;
    }
}
