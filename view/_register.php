<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - Shop Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/tailwind-config.css">
    <link rel="stylesheet" href="assets/css/components.css">
</head>
<body class="bg-gradient-to-br from-green-600 via-teal-500 to-emerald-500 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden max-w-5xl w-full grid md:grid-cols-2">
        <!-- Left Side - Benefits -->
        <div class="bg-gradient-to-br from-green-600 to-emerald-700 text-white p-12 flex flex-col justify-center">
            <h2 class="text-4xl font-bold mb-6 flex items-center gap-3">
                <i class="fas fa-user-plus"></i> Tham Gia Ngay
            </h2>
            <p class="text-xl text-green-100 mb-8">Tạo tài khoản để trải nghiệm mua sắm tốt nhất!</p>
            
            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <i class="fas fa-percent text-5xl opacity-80"></i>
                    <div>
                        <strong class="text-lg">Giảm giá lên đến 50%</strong>
                        <p class="text-green-200 text-sm">Cho thành viên mới</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <i class="fas fa-star text-5xl opacity-80"></i>
                    <div>
                        <strong class="text-lg">Tích điểm thưởng</strong>
                        <p class="text-green-200 text-sm">Đổi quà hấp dẫn</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <i class="fas fa-bell text-5xl opacity-80"></i>
                    <div>
                        <strong class="text-lg">Nhận thông báo</strong>
                        <p class="text-green-200 text-sm">Về khuyến mãi mới nhất</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Register Form -->
        <div class="p-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Đăng Ký Tài Khoản</h1>
            <p class="text-gray-600 mb-6">Nhập thông tin của bạn để tạo tài khoản</p>
            
            <?php if ($error): ?>
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="register.php" id="registerForm" class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-envelope text-green-500"></i> Email
                    </label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" 
                               name="email" 
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:outline-none transition" 
                               placeholder="Nhập email của bạn"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                               required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-lock text-green-500"></i> Mật khẩu
                    </label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" 
                               name="password" 
                               id="password"
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:outline-none transition" 
                               placeholder="Nhập mật khẩu (ít nhất 3 ký tự)"
                               required>
                    </div>
                    <div class="h-1 bg-gray-200 rounded-full mt-2">
                        <div id="passwordStrength" class="h-full rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-lock text-green-500"></i> Xác nhận mật khẩu
                    </label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" 
                               name="confirm_password" 
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:outline-none transition" 
                               placeholder="Nhập lại mật khẩu"
                               required>
                    </div>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" id="terms" class="w-4 h-4 text-green-600 rounded" required>
                    <label for="terms" class="ml-2 text-gray-700">
                        Tôi đồng ý với <a href="#" class="text-green-600 hover:underline">điều khoản và điều kiện</a>
                    </label>
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-emerald-600 text-white py-4 rounded-xl font-bold text-lg hover:shadow-xl hover:shadow-emerald-500/50 transition-all duration-300 hover:scale-105 flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus"></i> Đăng Ký
                </button>
            </form>
            
            <div class="text-center space-y-3 mt-6">
                <p class="text-gray-600">
                    Đã có tài khoản? <a href="login.php" class="text-green-600 font-semibold hover:underline">Đăng nhập ngay</a>
                </p>
                <a href="index.php" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Trở về trang chủ
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // Kiểm tra độ mạnh mật khẩu
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strength = document.getElementById('passwordStrength');
            
            if (password.length === 0) {
                strength.style.width = '0%';
                return;
            }
            
            let score = 0;
            if (password.length >= 6) score++;
            if (password.length >= 10) score++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
            if (/\d/.test(password)) score++;
            if (/[^a-zA-Z\d]/.test(password)) score++;
            
            const width = (score / 5) * 100;
            strength.style.width = width + '%';
            
            if (score <= 2) {
                strength.style.backgroundColor = '#ef4444'; // red-500
            } else if (score <= 3) {
                strength.style.backgroundColor = '#f59e0b'; // amber-500
            } else {
                strength.style.backgroundColor = '#10b981'; // emerald-500
            }
        });
    </script>
</body>
</html>