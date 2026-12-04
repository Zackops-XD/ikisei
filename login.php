<?php
require_once 'config.php';

$error = "";
$success = "";
$view = isset($_GET['view']) ? $_GET['view'] : 'login'; // login | register | reset | users

// CREATE: Register new user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Nama pengguna sudah terdaftar!";
        $view = 'register';
    } else {
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if (mysqli_query($conn, $query)) {
            $success = "Pendaftaran berhasil! Silakan masuk.";
            $view = 'login';
        } else {
            $error = "Gagal mendaftar: " . mysqli_error($conn);
            $view = 'register';
        }
    }
}

// READ: Login user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Nama pengguna atau kata sandi salah!";
        $view = 'login';
    }
}

// UPDATE: Reset password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'reset') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);

    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) === 0) {
        $error = "Nama pengguna tidak ditemukan!";
        $view = 'reset';
    } else {
        mysqli_query($conn, "UPDATE users SET password = '$new_password' WHERE username = '$username'");
        $success = "Kata sandi berhasil diperbarui! Silakan masuk.";
        $view = 'login';
    }
}

// DELETE: Remove user from database
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $delete_id");
    $success = "Akun berhasil dihapus dari database.";
    $view = 'users';
}

// Fetch all users when viewing database records
$allUsers = [];
if ($view === 'users') {
    $res = mysqli_query($conn, "SELECT id, username, created_at FROM users ORDER BY id ASC");
    while ($row = mysqli_fetch_assoc($res)) {
        $allUsers[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - IKISEI</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="login-page-body">
    <a href="index.php" class="back-arrow-btn" aria-label="Kembali ke Beranda">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
    </a>

    <main class="login-wrapper">
        <div class="login-container">
            <h1 class="login-headline">Halo, kami<br>merindukanmu!</h1>

            <?php if ($view === 'register'): ?>
                <h2 class="login-subheadline">Daftar Akun!</h2>
            <?php elseif ($view === 'reset'): ?>
                <h2 class="login-subheadline">Ubah Kata Sandi!</h2>
            <?php elseif ($view === 'users'): ?>
                <h2 class="login-subheadline">Data Pengguna (CRUD)</h2>
            <?php else: ?>
                <h2 class="login-subheadline">Ayo Masuk!</h2>
            <?php endif; ?>

            <div class="login-card">
                <?php if ($error): ?>
                    <div class="auth-alert error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="auth-alert success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <?php if ($view === 'login'): ?>
                    <!-- READ: LOGIN FORM -->
                    <form method="POST" action="login.php">
                        <input type="hidden" name="action" value="login">
                        <div class="input-box">
                            <span class="input-prefix">@</span>
                            <input type="text" name="username" placeholder="Nama Pengguna" required autocomplete="username">
                        </div>

                        <div class="input-box">
                            <span class="input-prefix">&#128274;</span>
                            <input type="password" id="passwordInput" name="password" placeholder="Kata Sandi" required autocomplete="current-password">
                            <button type="button" id="togglePasswordBtn" class="eye-toggle-btn" aria-label="Tampilkan Kata Sandi">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>

                        <button type="submit" class="login-submit-btn">Masuk</button>
                    </form>

                    <div class="login-links">
                        <a href="login.php?view=reset" class="teal-link bold">Lupa kata sandi?</a>
                        <p>Belum punya akun? Silahkan <a href="login.php?view=register" class="teal-link bold">daftar</a></p>
                        <p>Butuh bantuan? <span class="teal-link bold">Hubungi Kami</span></p>
                        <p><a href="login.php?view=users" class="teal-link" style="font-size:0.8rem;">Lihat Data Pengguna (CRUD)</a></p>
                    </div>

                <?php elseif ($view === 'register'): ?>
                    <!-- CREATE: REGISTER FORM -->
                    <form method="POST" action="login.php?view=register">
                        <input type="hidden" name="action" value="register">
                        <div class="input-box">
                            <span class="input-prefix">@</span>
                            <input type="text" name="username" placeholder="Nama Pengguna Baru" required>
                        </div>

                        <div class="input-box">
                            <span class="input-prefix">&#128274;</span>
                            <input type="password" id="passwordInput" name="password" placeholder="Kata Sandi Baru" required>
                            <button type="button" id="togglePasswordBtn" class="eye-toggle-btn" aria-label="Tampilkan Kata Sandi">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>

                        <button type="submit" class="login-submit-btn">Daftar</button>
                    </form>

                    <div class="login-links">
                        <p>Sudah punya akun? Silahkan <a href="login.php" class="teal-link bold">masuk</a></p>
                    </div>

                <?php elseif ($view === 'reset'): ?>
                    <!-- UPDATE: RESET PASSWORD FORM -->
                    <form method="POST" action="login.php?view=reset">
                        <input type="hidden" name="action" value="reset">
                        <div class="input-box">
                            <span class="input-prefix">@</span>
                            <input type="text" name="username" placeholder="Nama Pengguna" required>
                        </div>

                        <div class="input-box">
                            <span class="input-prefix">&#128274;</span>
                            <input type="password" id="passwordInput" name="new_password" placeholder="Kata Sandi Baru" required>
                            <button type="button" id="togglePasswordBtn" class="eye-toggle-btn" aria-label="Tampilkan Kata Sandi">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>

                        <button type="submit" class="login-submit-btn">Simpan Kata Sandi</button>
                    </form>

                    <div class="login-links">
                        <p><a href="login.php" class="teal-link bold">Kembali ke Masuk</a></p>
                    </div>

                <?php elseif ($view === 'users'): ?>
                    <!-- READ & DELETE: USER DATABASE TABLE -->
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Pengguna</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allUsers)): ?>
                                <tr><td colspan="3" style="text-align:center;">Belum ada data pengguna.</td></tr>
                            <?php else: ?>
                                <?php foreach ($allUsers as $u): ?>
                                    <tr>
                                        <td><?php echo $u['id']; ?></td>
                                        <td>@<?php echo htmlspecialchars($u['username']); ?></td>
                                        <td>
                                            <a href="login.php?delete_id=<?php echo $u['id']; ?>" class="delete-link" onclick="return confirm('Hapus akun ini?');">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <div class="login-links" style="margin-top: 18px;">
                        <p><a href="login.php" class="teal-link bold">Kembali ke Masuk</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="js/login.js"></script>
</body>
</html>
