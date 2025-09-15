<?php
session_start();

// ตรวจสอบการ login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // ตรวจสอบ credentials
    if ($username) {
        // ตรวจสอบรหัสผ่าน
        if (strtolower($username) === 'admin') {
            $_SESSION['isLoggedIn'] = true;
            $_SESSION['username'] = 'admin';
            $_SESSION['userRole'] = 'admin';
            header('Location: ../admin/dashboard.php');
            exit;
        } elseif (strtolower($username) === 'pc') {
            $_SESSION['isLoggedIn'] = true;
            $_SESSION['username'] = 'pc';
            $_SESSION['userRole'] = 'pc';
            header('Location: ../pc/dashboard.php');
            exit;
        } else {
            $error = 'รหัสผ่านไม่ถูกต้อง กรุณาใช้ admin หรือ pc';
        }
    } else {
        $error = 'กรุณากรอกรหัสผ่าน';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - CCI</title>
    
    <!-- Bootstrap CSS -->
    <link href="../lib/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome CSS -->
    <link href="../lib/fontawesome/css/all.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 CSS -->
    <link href="../lib/css/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛡️</text></svg>">
</head>
<body>
    <div class="background-animation">
        <div class="floating-shapes">
            <div class="shape shape1"></div>
            <div class="shape shape2"></div>
            <div class="shape shape3"></div>
            <div class="shape shape4"></div>
        </div>
    </div>
    
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1>CCI</h1>
            </div>
            
            <div class="welcome-text">
                <h2>ยินดีต้อนรับ</h2>
                <p>กรุณาเข้าสู่ระบบเพื่อดำเนินการต่อ</p>
            </div>
            
            <div id="error-container" style="display: none;">
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <span id="error-text"></span>
                </div>
            </div>
            
            <form class="login-form" method="POST">
                <div class="input-group">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input type="password" name="username" id="username" required autocomplete="username" placeholder=" ">
                    <label for="username">รหัสผ่าน (admin หรือ pc)</label>
                    <div class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </div>
                </div>
                

                
                <div class="remember-forgot">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        <span class="checkmark"></span>
                        จดจำการเข้าสู่ระบบ
                    </label>
                    <a href="#" class="forgot-password">
                        <i class="fas fa-key"></i> ลืมรหัสผ่าน?
                    </a>
                </div>
                
                <button type="submit" class="login-btn">
                    <span class="btn-text">เข้าสู่ระบบ</span>
                    <i class="fas fa-arrow-right btn-icon"></i>
                </button>
            </form>
        </div>
    </div>
    <!-- jQuery -->
    <script src="../lib/js/jquery-3.7.1.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="../lib/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="../lib/js/sweetalert2.min.js"></script>
    
    <!-- Custom JS -->
    <script src="script.js"></script>
    
    <script>
        function togglePassword() {
            const passwordField = document.getElementById('username');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
    
    <?php if (isset($error)): ?>
    <script>
        $(document).ready(function() {
            Swal.fire({
                icon: 'error',
                title: 'เข้าสู่ระบบไม่สำเร็จ',
                text: '<?= addslashes($error) ?>',
                confirmButtonText: 'ลองใหม่',
                confirmButtonColor: '#667eea'
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>