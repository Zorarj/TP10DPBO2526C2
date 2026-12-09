<?php
session_start();

require_once __DIR__ . '/config/database.php';
foreach (['Models', 'ViewModels'] as $dir) {
    require_once __DIR__ . "/$dir/" . ($dir === 'Models' ? 'BaseModel' : 'BaseViewModel') . '.php';
    foreach (glob(__DIR__ . "/$dir/*.php") as $file) {
        require_once $file;
    }
}

$routes = [
    'home'       => HomeViewModel::class,
    'kategori'   => KategoriViewModel::class,
    'buku'       => BukuViewModel::class,
    'anggota'    => AnggotaViewModel::class,
    'peminjaman' => PeminjamanViewModel::class,
];

$page   = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$id     = (int) ($_GET['id'] ?? 0);

if (!isset($routes[$page])) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

try {
    $vm = new $routes[$page]();

    if ($page === 'home') {
        $vm->index();
    } elseif ($action === 'create') {
        $vm->form();
    } elseif ($action === 'edit') {
        $vm->form($id);
    } elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $vm->save();
    } elseif ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $vm->delete((int) ($_POST['id'] ?? 0));
    } else {
        $vm->index();
    }
} catch (PDOException $e) {
    http_response_code(500);
    exit('Kesalahan database: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
