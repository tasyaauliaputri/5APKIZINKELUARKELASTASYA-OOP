
<?php

ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| KONFIGURASI APLIKASI
|--------------------------------------------------------------------------
*/

if (!defined('BASE_PATH')) {
    define('BASE_PATH', __DIR__);
}

$folderProyek = str_replace(
    '\\',
    '/',
    dirname($_SERVER['SCRIPT_NAME'] ?? '')
);

$folderProyek = rtrim($folderProyek, '/');

if ($folderProyek === '.' || $folderProyek === '/') {
    $folderProyek = '';
}

if (!defined('BASE_URL')) {
    define('BASE_URL', $folderProyek);
}

/*
|--------------------------------------------------------------------------
| COMPOSER AUTOLOAD
|--------------------------------------------------------------------------
*/

$autoload = BASE_PATH . '/vendor/autoload.php';

if (!is_file($autoload)) {
    http_response_code(500);
    exit(
        'File Composer autoload tidak ditemukan. ' .
        'Jalankan composer dump-autoload dari folder proyek.'
    );
}

require_once $autoload;

/*
|--------------------------------------------------------------------------
| KONEKSI DATABASE
|--------------------------------------------------------------------------
*/

$koneksiFile = BASE_PATH . '/koneksi.php';

if (!is_file($koneksiFile)) {
    http_response_code(500);
    exit('File koneksi.php tidak ditemukan.');
}

require_once $koneksiFile;

if (!class_exists('Koneksi')) {
    http_response_code(500);
    exit('Class Koneksi tidak ditemukan di koneksi.php.');
}

$koneksiDB = new Koneksi();
$db = $koneksiDB->getKoneksi();

if (!$db instanceof mysqli) {
    http_response_code(500);
    exit('Koneksi database gagal.');
}

/*
|--------------------------------------------------------------------------
| FUNGSI CSRF
|--------------------------------------------------------------------------
*/

if (!function_exists('csrfToken')) {
    function csrfToken(): string
    {
        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($_SESSION['csrf_token']) ||
            $_SESSION['csrf_token'] === ''
        ) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('validasiCSRF')) {
    function validasiCSRF(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return;
        }

        $tokenSession = csrfToken();
        $tokenForm = $_POST['csrf_token'] ?? '';

        if (
            !is_string($tokenForm) ||
            $tokenForm === '' ||
            !hash_equals($tokenSession, $tokenForm)
        ) {
            http_response_code(403);

            exit(
                'Permintaan tidak valid. ' .
                'Silakan muat ulang halaman.'
            );
        }
    }
}

/*
|--------------------------------------------------------------------------
| MEMASTIKAN TOKEN TERSEDIA
|--------------------------------------------------------------------------
*/

csrfToken();

/*
|--------------------------------------------------------------------------
| DATA SESSION DAN HAK AKSES
|--------------------------------------------------------------------------
*/

$nilaiLogin = $_SESSION['login'] ?? false;

$login = in_array(
    $nilaiLogin,
    [true, 1, '1', 'true', 'yes'],
    true
);

$roleSession = strtolower(
    trim((string) (
        $_SESSION['role']
        ?? $_SESSION['level']
        ?? $_SESSION['hak_akses']
        ?? $_SESSION['tipe_user']
        ?? ''
    ))
);

/*
|--------------------------------------------------------------------------
| NORMALISASI ROLE
|--------------------------------------------------------------------------
*/

$daftarAliasRole = [
    'admin' => 'admin',
    'administrator' => 'admin',
    'guru' => 'guru',
    'guru piket' => 'guru',
    'siswa' => 'siswa',
    'murid' => 'siswa'
];

$role = $daftarAliasRole[$roleSession] ?? $roleSession;

$iduser = (int) ($_SESSION['iduser'] ?? 0);

$roleAktif = $login ? $role : 'tamu';

/*
|--------------------------------------------------------------------------
| DAFTAR ROUTING
|--------------------------------------------------------------------------
*/

$routes = [

    // HALAMAN TAMU

    'home' => [
        'controller' => 'LandingController',
        'method' => 'home',
        'akses' => ['tamu', 'admin', 'guru', 'siswa']
    ],

    'tentang' => [
        'controller' => 'LandingController',
        'method' => 'tentang',
        'akses' => ['tamu', 'admin', 'guru', 'siswa']
    ],

    'kontak' => [
        'controller' => 'LandingController',
        'method' => 'kontak',
        'akses' => ['tamu', 'admin', 'guru', 'siswa']
    ],

    'daftarisi' => [
        'controller' => 'LandingController',
        'method' => 'daftarisi',
        'akses' => ['tamu', 'admin', 'guru', 'siswa']
    ],

    // AUTENTIKASI

    'loginuser' => [
        'controller' => 'AuthController',
        'method' => 'loginuser',
        'akses' => ['tamu', 'admin', 'guru', 'siswa']
    ],

    'loginadmin' => [
        'controller' => 'AuthController',
        'method' => 'loginadmin',
        'akses' => ['tamu', 'admin', 'guru', 'siswa']
    ],

    'loginsiswa' => [
        'controller' => 'AuthController',
        'method' => 'loginsiswa',
        'akses' => ['tamu', 'admin', 'guru', 'siswa']
    ],

    'registerpeserta' => [
        'controller' => 'AuthController',
        'method' => 'registerpeserta',
        'akses' => ['tamu']
    ],

    'logout' => [
        'controller' => 'AuthController',
        'method' => 'logout',
        'akses' => ['admin', 'guru', 'siswa']
    ],

    // DASHBOARD

    'dashboardadmin' => [
        'controller' => 'DashboardController',
        'method' => 'dashboardadmin',
        'akses' => ['admin']
    ],

    'dashboardguru' => [
        'controller' => 'DashboardController',
        'method' => 'dashboardguru',
        'akses' => ['guru']
    ],

    'dashboardsiswa' => [
        'controller' => 'DashboardController',
        'method' => 'dashboardsiswa',
        'akses' => ['siswa']
    ],

    // DATA PENGGUNA

    'user' => [
        'controller' => 'UserController',
        'method' => 'index',
        'akses' => ['admin', 'guru']
    ],

    'tambahuser' => [
        'controller' => 'UserController',
        'method' => 'create',
        'akses' => ['admin', 'guru']
    ],

    'simpanuser' => [
        'controller' => 'UserController',
        'method' => 'store',
        'akses' => ['admin', 'guru']
    ],

    'edituser' => [
        'controller' => 'UserController',
        'method' => 'edit',
        'akses' => ['admin', 'guru']
    ],

    'updateuser' => [
        'controller' => 'UserController',
        'method' => 'update',
        'akses' => ['admin', 'guru']
    ],

    'hapususer' => [
        'controller' => 'UserController',
        'method' => 'delete',
        'akses' => ['admin', 'guru']
    ],

    'lihatuser' => [
        'controller' => 'UserController',
        'method' => 'show',
        'akses' => ['admin', 'guru']
    ],

    // DATA SISWA

    'siswa' => [
        'controller' => 'SiswaController',
        'method' => 'index',
        'akses' => ['admin', 'guru']
    ],

    'tambahsiswa' => [
        'controller' => 'SiswaController',
        'method' => 'create',
        'akses' => ['admin', 'guru']
    ],

    'simpansiswa' => [
        'controller' => 'SiswaController',
        'method' => 'store',
        'akses' => ['admin', 'guru']
    ],

    'editsiswa' => [
        'controller' => 'SiswaController',
        'method' => 'edit',
        'akses' => ['admin', 'guru']
    ],

    'updatesiswa' => [
        'controller' => 'SiswaController',
        'method' => 'update',
        'akses' => ['admin', 'guru']
    ],

    'hapussiswa' => [
        'controller' => 'SiswaController',
        'method' => 'delete',
        'akses' => ['admin', 'guru']
    ],

    'lihatsiswa' => [
        'controller' => 'SiswaController',
        'method' => 'show',
        'akses' => ['admin', 'guru']
    ],

    // DATA KELAS

    'kelas' => [
        'controller' => 'KelasController',
        'method' => 'index',
        'akses' => ['admin', 'guru']
    ],

    'tambahkelas' => [
        'controller' => 'KelasController',
        'method' => 'create',
        'akses' => ['admin', 'guru']
    ],

    'simpankelas' => [
        'controller' => 'KelasController',
        'method' => 'store',
        'akses' => ['admin', 'guru']
    ],

    'editkelas' => [
        'controller' => 'KelasController',
        'method' => 'edit',
        'akses' => ['admin', 'guru']
    ],

    'updatekelas' => [
        'controller' => 'KelasController',
        'method' => 'update',
        'akses' => ['admin', 'guru']
    ],

    'hapuskelas' => [
        'controller' => 'KelasController',
        'method' => 'delete',
        'akses' => ['admin', 'guru']
    ],

    'lihatkelas' => [
        'controller' => 'KelasController',
        'method' => 'show',
        'akses' => ['admin', 'guru']
    ],

    // PENGAJUAN IZIN

    'pengajuan' => [
        'controller' => 'PengajuanController',
        'method' => 'index',
        'akses' => ['admin', 'guru']
    ],

    'tambahpengajuan' => [
        'controller' => 'PengajuanController',
        'method' => 'create',
        'akses' => ['siswa']
    ],

    'simpanpengajuan' => [
        'controller' => 'PengajuanController',
        'method' => 'store',
        'akses' => ['siswa']
    ],

    'editpengajuan' => [
        'controller' => 'PengajuanController',
        'method' => 'edit',
        'akses' => ['siswa']
    ],

    'updatepengajuan' => [
        'controller' => 'PengajuanController',
        'method' => 'update',
        'akses' => ['siswa']
    ],

    'lihatpengajuan' => [
        'controller' => 'PengajuanController',
        'method' => 'show',
        'akses' => ['admin', 'guru']
    ],

    'setujui' => [
        'controller' => 'PengajuanController',
        'method' => 'setujui',
        'akses' => ['admin', 'guru']
    ],

    'tolak' => [
        'controller' => 'PengajuanController',
        'method' => 'tolak',
        'akses' => ['admin', 'guru']
    ],

    'riwayatpengajuan' => [
        'controller' => 'PengajuanController',
        'method' => 'riwayat',
        'akses' => ['siswa']
    ],

    // PROFIL ADMIN

    'profiladmin' => [
        'controller' => 'AuthController',
        'method' => 'profiladmin',
        'akses' => ['admin']
    ],

    'editprofiladmin' => [
        'controller' => 'AuthController',
        'method' => 'editprofiladmin',
        'akses' => ['admin']
    ],

    'updateprofiladmin' => [
        'controller' => 'AuthController',
        'method' => 'updateprofiladmin',
        'akses' => ['admin']
    ],

    // PROFIL GURU

    'profilguru' => [
        'controller' => 'AuthController',
        'method' => 'profilguru',
        'akses' => ['guru']
    ],

    'editprofilguru' => [
        'controller' => 'AuthController',
        'method' => 'editprofilguru',
        'akses' => ['guru']
    ],

    'updateprofilguru' => [
        'controller' => 'AuthController',
        'method' => 'updateprofilguru',
        'akses' => ['guru']
    ],

    // PROFIL SISWA

    'profilsiswa' => [
        'controller' => 'SiswaController',
        'method' => 'profilsiswa',
        'akses' => ['siswa']
    ],

    'editprofilsiswa' => [
        'controller' => 'SiswaController',
        'method' => 'editprofilsiswa',
        'akses' => ['siswa']
    ],

    'updateprofilsiswa' => [
        'controller' => 'SiswaController',
        'method' => 'updateprofilsiswa',
        'akses' => ['siswa']
    ],

    // LAPORAN

    'laporanharian' => [
        'controller' => 'LaporanController',
        'method' => 'harian',
        'akses' => ['admin', 'guru']
    ],

    'laporanbulanan' => [
        'controller' => 'LaporanController',
        'method' => 'bulanan',
        'akses' => ['admin', 'guru']
    ],

    'laporantahunan' => [
        'controller' => 'LaporanController',
        'method' => 'tahunan',
        'akses' => ['admin', 'guru']
    ],
];

/*
|--------------------------------------------------------------------------
| VALIDASI CSRF
|--------------------------------------------------------------------------
*/

validasiCSRF();

/*
|--------------------------------------------------------------------------
| MENENTUKAN HALAMAN
|--------------------------------------------------------------------------
*/

$halaman = strtolower(
    trim((string) ($_GET['halaman'] ?? 'home'))
);

if (!isset($routes[$halaman])) {
    http_response_code(404);

    exit(
        'Halaman tidak ditemukan: ' .
        htmlspecialchars($halaman, ENT_QUOTES, 'UTF-8')
    );
}

$route = $routes[$halaman];

/*
|--------------------------------------------------------------------------
| VALIDASI HAK AKSES
|--------------------------------------------------------------------------
*/

if (!in_array($roleAktif, $route['akses'], true)) {

    if (!$login) {
        header(
            'Location: ' .
            BASE_URL .
            '/index.php?halaman=loginuser'
        );

        exit;
    }

    http_response_code(403);

    exit('Maaf, kamu tidak memiliki akses ke halaman ini.');
}

/*
|--------------------------------------------------------------------------
| MEMANGGIL CONTROLLER
|--------------------------------------------------------------------------
*/

$namaController = 'App\\Controllers\\' . $route['controller'];
$methodController = $route['method'];

if (!class_exists($namaController)) {
    http_response_code(500);

    exit(
        'Controller belum tersedia: ' .
        htmlspecialchars($route['controller'], ENT_QUOTES, 'UTF-8')
    );
}

$controller = new $namaController($db);

if (!method_exists($controller, $methodController)) {
    http_response_code(500);

    exit(
        'Method belum tersedia: ' .
        htmlspecialchars($methodController, ENT_QUOTES, 'UTF-8')
    );
}

/*
|--------------------------------------------------------------------------
| JALANKAN METHOD CONTROLLER
|--------------------------------------------------------------------------
*/

$controller->$methodController();

/*
|--------------------------------------------------------------------------
| SELESAI
|--------------------------------------------------------------------------
*/

if (ob_get_level() > 0) {
    ob_end_flush();
}
