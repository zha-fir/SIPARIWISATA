<?php
class AuthController {
    private $conn;

    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login() {
        require_once "app/views/auth/login.php";
    }

    public function doLogin() {
    if (session_status() == PHP_SESSION_NONE) session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $query = "SELECT * FROM pengguna WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['kata_sandi'])) {
            
            $_SESSION['pengguna_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['peran'] = $user['peran'];

            // 🔥 Jika sebelumnya user akan menulis ulasan di halaman detail
            if (isset($_SESSION['redirect_after_login'])) {
                $redirect = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
                header("Location: $redirect");
                exit;
            }

            // 🔥 Login normal
            if ($user['peran'] === 'admin') {
                header("Location: ?c=Admin&m=index");
            } else {
                header("Location: ?c=Home&m=index");
            }
            exit;

        } else {
            $error = "Email atau kata sandi salah!";
            require_once "app/views/auth/login.php";
        }
    }
}


    public function register() {
        require_once "app/views/auth/register.php";
    }

    public function doRegister() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $query = "INSERT INTO pengguna (nama, email, kata_sandi, peran, dibuat_pada)
                      VALUES (?, ?, ?, 'pengguna', NOW())";

            $stmt = $this->conn->prepare($query);

            if ($stmt->execute([$nama, $email, $password])) {
                header("Location: ?c=Auth&m=login&success=1");
                exit;
            } else {
                $error = "Gagal melakukan registrasi.";
                require_once "app/views/auth/register.php";
            }
        }
    }

    public function logout() {
        session_destroy();
        header("Location: ?c=Home&m=index");
        exit;
    }
}
?>