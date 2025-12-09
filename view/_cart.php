<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng - Shop Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/tailwind-config.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#7c3aed',
                        accent: '#0ea5e9'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in {
            animation: slideIn 0.3s ease-out;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen font-sans">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 shadow-2xl sticky top-0 z-40 border-b border-amber-500/20">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <a href="index.php" class="text-white text-2xl font-bold flex items-center gap-2 hover:text-blue-200 transition">
                    <i class="fas fa-store"></i>
                    <span>Shop Online</span>
                </a>
                
                <div class="hidden md:flex items-center space-x-6">
                    <a href="index.php" class="text-white hover:text-blue-200 transition font-medium flex items-center gap-2">
                        <i class="fas fa-home"></i> Trang Chủ
                    </a>
                    <a href="products.php" class="text-white hover:text-blue-200 transition font-medium flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i> Sản Phẩm
                    </a>
                    <a href="category.php" class="text-white hover:text-blue-200 transition font-medium flex items-center gap-2">
                        <i class="fas fa-list"></i> Danh Mục
                    </a>
                    <a href="cart.php" class="text-blue-200 font-bold flex items-center gap-2">
                        <i class="fas fa-shopping-cart"></i> Giỏ Hàng
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="relative group">
                        <button class="text-white hover:text-blue-200 transition font-medium flex items-center gap-2">
                            <i class="fas fa-user-circle"></i> User
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                            <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-50"><i class="fas fa-sign-out-alt mr-2"></i>Đăng Xuất</a>
                        </div>
                    </div>
                    <?php else: ?>
                    <a href="login.php" class="text-white hover:text-blue-200 transition font-medium flex items-center gap-2">
                        <i class="fas fa-user"></i> Đăng Nhập
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white py-16 mb-12 border-b-4 border-amber-500">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4 flex items-center justify-center gap-3">
                <i class="fas fa-shopping-cart"></i> Giỏ Hàng Của Bạn
            </h1>
            <p class="text-xl opacity-90">Quản lý và thanh toán đơn hàng của bạn</p>
        </div>
    </section>

    <div class="container mx-auto px-4 mb-16">
        <?php if (isset($_SESSION['cart_message'])): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-6 animate-slide-in flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    <span><?php echo $_SESSION['cart_message']; ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php 
            unset($_SESSION['cart_message']);
            unset($_SESSION['cart_message_type']);
            ?>
        <?php endif; ?>

        <?php if (!empty($cart_items)): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-shopping-basket text-blue-600"></i> Sản Phẩm Trong Giỏ
                            </h3>
                            <form method="POST" class="inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tất cả?');">
                                <input type="hidden" name="action" value="clear">
                                <button type="submit" class="px-4 py-2 border-2 border-red-500 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition font-semibold">
                                    <i class="fas fa-trash-alt mr-2"></i>Xóa Tất Cả
                                </button>
                            </form>
                        </div>

                        <form method="POST" id="cartForm">
                            <input type="hidden" name="action" value="update">
                            
                            <div class="space-y-4">
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-all">
                                        <div class="flex flex-col md:flex-row gap-4 items-center">
                                            <div class="w-24 h-24 flex-shrink-0">
                                                <?php if (isset($item['image']) && !empty($item['image'])): ?>
                                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                                         class="w-full h-full object-cover rounded-lg shadow" 
                                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                                <?php else: ?>
                                                    <img src="https://via.placeholder.com/120" 
                                                         class="w-full h-full object-cover rounded-lg shadow" 
                                                         alt="No image">
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex-1 text-center md:text-left">
                                                <div class="text-lg font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($item['name']); ?></div>
                                                <small class="text-gray-500">
                                                    <i class="fas fa-box"></i> 
                                                    Còn: <?php echo isset($item['quantity']) ? $item['quantity'] : 0; ?>
                                                </small>
                                            </div>
                                            <div class="text-center">
                                                <div class="text-xl font-bold text-red-500">
                                                    <?php echo number_format($item['price'], 0, ',', '.'); ?>đ
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <button type="button" class="w-10 h-10 border-2 border-blue-500 text-blue-500 rounded-lg hover:bg-blue-500 hover:text-white transition font-bold" onclick="decreaseQuantity(<?php echo $item['id']; ?>)">-</button>
                                                <input type="number" 
                                                       name="quantities[<?php echo $item['id']; ?>]" 
                                                       id="qty_<?php echo $item['id']; ?>"
                                                       class="w-16 text-center border-2 border-gray-300 rounded-lg py-2 font-semibold" 
                                                       value="<?php echo $item['cart_quantity']; ?>" 
                                                       min="1" 
                                                       max="<?php echo isset($item['quantity']) ? $item['quantity'] : 99; ?>">
                                                <button type="button" class="w-10 h-10 border-2 border-blue-500 text-blue-500 rounded-lg hover:bg-blue-500 hover:text-white transition font-bold" onclick="increaseQuantity(<?php echo $item['id']; ?>, <?php echo isset($item['quantity']) ? $item['quantity'] : 99; ?>)">+</button>
                                            </div>
                                            <div class="text-center min-w-[120px]">
                                                <div class="text-xl font-bold text-green-600 mb-2">
                                                    <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>đ
                                                </div>
                                                <form method="POST" class="inline" onsubmit="return confirm('Xóa sản phẩm này?');">
                                                    <input type="hidden" name="action" value="remove">
                                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                                    <button type="submit" class="px-4 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="text-right mt-6">
                                <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold text-lg shadow-lg">
                                    <i class="fas fa-sync-alt mr-2"></i>Cập Nhật Giỏ Hàng
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-blue-600 to-purple-600 text-white rounded-2xl shadow-xl p-6 sticky top-24">
                        <h3 class="text-2xl font-bold mb-6 border-b border-white/30 pb-4 flex items-center gap-2">
                            <i class="fas fa-file-invoice-dollar"></i> Tổng Kết Đơn Hàng
                        </h3>
                        
                        <div class="space-y-4 mb-4">
                            <div class="flex justify-between text-lg">
                                <span>Số lượng sản phẩm:</span>
                                <span class="font-bold"><?php echo $total_items; ?></span>
                            </div>
                            
                            <div class="flex justify-between text-lg">
                                <span>Tạm tính:</span>
                                <span class="font-bold"><?php echo number_format($total_amount, 0, ',', '.'); ?>đ</span>
                            </div>
                            
                            <div class="flex justify-between text-lg">
                                <span>Phí vận chuyển:</span>
                                <span class="text-green-300 font-bold">Miễn phí</span>
                            </div>
                        </div>
                        
                        <div class="border-t border-white/30 pt-4 mb-6">
                            <div class="flex justify-between text-2xl font-bold">
                                <span>Tổng cộng:</span>
                                <span><?php echo number_format($total_amount, 0, ',', '.'); ?>đ</span>
                            </div>
                        </div>

                        <a href="checkout.php" class="block w-full bg-gradient-to-r from-emerald-500 to-emerald-600 text-white px-6 py-4 rounded-xl text-center font-bold text-lg mb-3 hover:shadow-2xl hover:shadow-emerald-500/50 transition-all duration-300 hover:scale-105 transform">
                            <i class="fas fa-credit-card mr-2"></i> Tiến Hành Thanh Toán
                        </a>
                        
                        <a href="index.php" class="block w-full bg-gradient-to-r from-slate-800 to-slate-900 text-amber-400 px-6 py-4 rounded-xl text-center font-bold text-lg border-2 border-amber-500/30 hover:border-amber-500 transition-all duration-300 hover:scale-105 transform">
                            <i class="fas fa-arrow-left mr-2"></i> Tiếp Tục Mua Sắm
                        </a>

                        <div class="mt-6 text-sm space-y-2">
                            <div class="flex items-center gap-2 opacity-90">
                                <i class="fas fa-shield-alt"></i> Thanh toán an toàn và bảo mật
                            </div>
                            <div class="flex items-center gap-2 opacity-90">
                                <i class="fas fa-truck"></i> Giao hàng nhanh chóng
                            </div>
                            <div class="flex items-center gap-2 opacity-90">
                                <i class="fas fa-undo"></i> Hỗ trợ đổi trả trong 7 ngày
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Empty Cart -->
            <div class="max-w-7xl mx-auto px-4 py-20">
                <div class="text-center bg-white rounded-3xl shadow-2xl p-16 max-w-2xl mx-auto">
                    <div class="text-gray-300 mb-6">
                        <i class="fas fa-shopping-cart text-9xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-4">Giỏ Hàng Của Bạn Đang Trống</h3>
                    <p class="text-gray-500 mb-8 text-lg">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                    <a href="index.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <i class="fas fa-home"></i> Quay Về Trang Chủ
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h5 class="text-xl font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-store text-blue-400"></i> Shop Online
                    </h5>
                    <p class="text-gray-300 leading-relaxed">Cung cấp các sản phẩm chất lượng cao với giá cả hợp lý. Uy tín - Chất lượng - Giá tốt.</p>
                </div>
                <div>
                    <h5 class="text-xl font-bold mb-4">Liên Kết</h5>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-300 hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-angle-right"></i> Trang Chủ</a></li>
                        <li><a href="products.php" class="text-gray-300 hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-angle-right"></i> Sản Phẩm</a></li>
                        <li><a href="category.php" class="text-gray-300 hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-angle-right"></i> Danh Mục</a></li>
                        <li><a href="cart.php" class="text-gray-300 hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-angle-right"></i> Giỏ Hàng</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-xl font-bold mb-4">Liên Hệ</h5>
                    <ul class="space-y-2 text-gray-300">
                        <li class="flex items-start gap-2"><i class="fas fa-map-marker-alt mt-1 text-blue-400"></i> 123 Đường ABC, TP.HCM</li>
                        <li class="flex items-center gap-2"><i class="fas fa-phone text-blue-400"></i> 0123 456 789</li>
                        <li class="flex items-center gap-2"><i class="fas fa-envelope text-blue-400"></i> info@shoponline.com</li>
                    </ul>
                </div>
            </div>
            <hr class="border-gray-700 mb-6">
            <div class="text-center text-gray-400">
                <p>&copy; 2025 Shop Online. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script>
        function decreaseQuantity(productId) {
            const input = document.getElementById('qty_' + productId);
            const currentValue = parseInt(input.value);
            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
        }

        function increaseQuantity(productId, max) {
            const input = document.getElementById('qty_' + productId);
            const currentValue = parseInt(input.value);
            if (currentValue < max) {
                input.value = currentValue + 1;
            }
        }
    </script>
</body>
</html>