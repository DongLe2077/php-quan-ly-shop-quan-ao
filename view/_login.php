<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Shop Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/tailwind-config.css">
    <link rel="stylesheet" href="assets/css/components.css">
</head>
<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden max-w-5xl w-full grid md:grid-cols-2">
        <!-- Left Side - Brand -->
        <div class="bg-gradient-to-br from-blue-600 to-purple-700 text-white p-12 flex flex-col justify-center">
            <h2 class="text-4xl font-bold mb-6 flex items-center gap-3">
                <i class="fas fa-store"></i> Shop Online
            </h2>
            <p class="text-xl text-blue-100 mb-8">Chào mừng bạn trở lại! Đăng nhập để tiếp tục mua sắm.</p>
            
            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <i class="fas fa-truck text-5xl opacity-80"></i>
                    <div>
                        <strong class="text-lg">Miễn phí vận chuyển</strong>
                        <p class="text-blue-200 text-sm">Cho đơn hàng trên 500.000đ</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <i class="fas fa-shield-alt text-5xl opacity-80"></i>
                    <div>
                        <strong class="text-lg">Thanh toán an toàn</strong>
                        <p class="text-blue-200 text-sm">Bảo mật thông tin 100%</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <i class="fas fa-gift text-5xl opacity-80"></i>
                    <div>
                        <strong class="text-lg">Ưu đãi độc quyền</strong>
                        <p class="text-blue-200 text-sm">Dành cho thành viên</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="p-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Đăng Nhập</h1>
            <p class="text-gray-600 mb-8">Nhập thông tin đăng nhập của bạn</p>
            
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
            
            <form method="POST" action="login.php" class="space-y-5">
                <input type="hidden" name="action" value="login">
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-envelope text-blue-500"></i> Email
                    </label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" 
                               name="email" 
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none transition" 
                               placeholder="Nhập email của bạn"
                               required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                        <i class="fas fa-lock text-blue-500"></i> Mật khẩu
                    </label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" 
                               name="password" 
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:outline-none transition" 
                               placeholder="Nhập mật khẩu"
                               required>
                    </div>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" id="remember" class="w-4 h-4 text-blue-600 rounded">
                    <label for="remember" class="ml-2 text-gray-700">Ghi nhớ đăng nhập</label>
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all duration-300 hover:scale-105 flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Đăng Nhập
                </button>
            </form>
            
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500">Hoặc</span>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-3 mb-6">
                <button class="flex items-center justify-center gap-2 py-3 border-2 border-gray-300 rounded-xl font-semibold hover:border-blue-500 hover:text-blue-500 transition">
                    <i class="fab fa-facebook text-blue-600"></i> Facebook
                </button>
                <button class="flex items-center justify-center gap-2 py-3 border-2 border-gray-300 rounded-xl font-semibold hover:border-red-500 hover:text-red-500 transition">
                    <i class="fab fa-google text-red-600"></i> Google
                </button>
            </div>
            
            <div class="text-center space-y-3">
                <p class="text-gray-600">
                    Chưa có tài khoản? <a href="register.php" class="text-blue-600 font-semibold hover:underline">Đăng ký ngay</a>
                </p>
                <a href="index.php" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Trở về trang chủ
                </a>
            </div>
        </div>
    </div>
</body>
</html>