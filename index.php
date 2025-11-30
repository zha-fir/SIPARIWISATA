<?php
session_start();

// -----------------------------
// Load koneksi database
// -----------------------------
require_once "config/database.php";

// -----------------------------
// Autoload controller dan model
// -----------------------------
spl_autoload_register(function ($class) {
    $controllerPath = "app/controllers/$class.php";
    $modelPath = "app/models/$class.php";

    if (file_exists($controllerPath)) {
        require_once $controllerPath;
    } elseif (file_exists($modelPath)) {
        require_once $modelPath;
    }
});

// -----------------------------
// Routing Default (Home)
// -----------------------------
$controller = $_GET['c'] ?? 'Home';
$method = $_GET['m'] ?? 'index';

// Nama class controller
$controllerName = $controller . "Controller";
$controllerFile = "app/controllers/{$controllerName}.php";

// -----------------------------
// Jalankan controller yang diminta
// -----------------------------
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $ctrl = new $controllerName();

    if (method_exists($ctrl, $method)) {
        $ctrl->$method();
    } else {
        echo "<h3>❌ Metode <b>$method</b> tidak ditemukan di <b>$controllerName</b>.</h3>";
    }
} else {
    echo "<h3>❌ Controller <b>$controllerName</b> tidak ditemukan.</h3>";
}
if ($controller === 'Admin' && empty($_GET['m'])) {
    header("Location: ?c=Admin&m=index");
    exit;
}

// Controller untuk Laporan
$controllerName = $controller . "Controller";
if (class_exists($controllerName)) {
    $ctrl = new $controllerName();
    if (method_exists($ctrl, $method)) {
        $ctrl->$method();
    } else {
        echo "Metode <b>$method</b> tidak ditemukan di $controllerName.";
    }
} else {
    echo "Controller <b>$controllerName</b> tidak ditemukan.";
}