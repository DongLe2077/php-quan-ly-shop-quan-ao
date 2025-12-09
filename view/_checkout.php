<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - Shop Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/tailwind-config.css">
    <link rel="stylesheet" href="assets/css/components.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-900 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <a href="index.php" class="text-white text-2xl font-bold flex items-center gap-2 hover:text-blue-300 transition">
                <i class="fas fa-store"></i> Shop Online
            </a>
        </div>
    </nav>

    <!-- Checkout Header -->
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 text-white py-12 mb-10 border-b-4 border-amber-500">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-8 flex items-center justify-center gap-3">
                <i class="fas fa-credit-card"></i> Thanh Toán
            </h1>
            <div class="flex justify-center items-center gap-8">
                <div class="flex items-center gap-3 opacity-50">
                    <div class="w-10 h-10 rounded-full bg-white/30 flex items-center justify-center font-bold">1</div>
                    <span class="text-white/70">Giỏ Hàng</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white text-green-600 flex items-center justify-center font-bold">2</div>
                    <span class="font-semibold">Thanh Toán</span>
                </div>
                <div class="flex items-center gap-3 opacity-50">
                    <div class="w-10 h-10 rounded-full bg-white/30 flex items-center justify-center font-bold">3</div>
                    <span class="text-white/70">Hoàn Tất</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <?php if ($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="checkout.php" id="checkoutForm">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <!-- Thông tin giao hàng -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b-4 border-green-500 flex items-center gap-2">
                            <i class="fas fa-shipping-fast text-green-500"></i> Thông Tin Giao Hàng
                        </h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                                    <i class="fas fa-user text-green-500"></i> Họ và tên *
                                </label>
                                <input type="text" 
                                       name="full_name" 
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:outline-none transition" 
                                       placeholder="Nhập họ và tên người nhận"
                                       value=""
                                       required>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                                        <i class="fas fa-phone text-green-500"></i> Số điện thoại *
                                    </label>
                                    <input type="tel" 
                                           name="phone" 
                                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:outline-none transition" 
                                           placeholder="Nhập số điện thoại"
                                           value=""
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                                        <i class="fas fa-envelope text-green-500"></i> Email
                                    </label>
                                    <input type="email" 
                                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl bg-gray-50" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>"
                                           readonly>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-green-500"></i> Địa chỉ giao hàng *
                                </label>
                                <textarea name="address" 
                                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:outline-none transition" 
                                          rows="3" 
                                          placeholder="Nhập địa chỉ chi tiết (đường, phường, quận, thành phố)"
                                          required></textarea>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                                    <i class="fas fa-sticky-note text-green-500"></i> Ghi chú
                                </label>
                                <textarea name="note" 
                                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:outline-none transition" 
                                          rows="2" 
                                          placeholder="Ghi chú về đơn hàng (tuỳ chọn)"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Phương thức thanh toán -->
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b-4 border-green-500 flex items-center gap-2">
                            <i class="fas fa-wallet text-green-500"></i> Phương Thức Thanh Toán
                        </h2>
                        
                        <div class="space-y-4">
                            <div class="border-2 border-green-500 bg-green-50 rounded-xl p-4 cursor-pointer transition hover:shadow-lg payment-method" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="cod" checked class="mr-3">
                                <strong class="text-lg flex items-center gap-2 inline"><i class="fas fa-money-bill-wave text-green-600"></i> Thanh toán khi nhận hàng (COD)</strong>
                                <p class="text-gray-600 ml-7 mt-2">Thanh toán bằng tiền mặt khi nhận hàng</p>
                            </div>
                            
                            <div class="border-2 border-gray-300 rounded-xl p-4 cursor-pointer transition hover:border-green-500 hover:shadow-lg payment-method" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="bank" class="mr-3">
                                <strong class="text-lg flex items-center gap-2 inline"><i class="fas fa-university text-blue-600"></i> Chuyển khoản ngân hàng</strong>
                                <p class="text-gray-600 ml-7 mt-2">Chuyển khoản trước khi nhận hàng</p>
                            </div>
                            
                            <div class="border-2 border-gray-300 rounded-xl p-4 cursor-pointer transition hover:border-green-500 hover:shadow-lg payment-method" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="momo" class="mr-3">
                                <strong class="text-lg flex items-center gap-2 inline"><i class="fas fa-mobile-alt text-pink-600"></i> Ví điện tử MoMo</strong>
                                <p class="text-gray-600 ml-7 mt-2">Thanh toán qua ví MoMo</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <!-- Tổng kết đơn hàng -->
                    <div class="bg-white rounded-2xl shadow-xl p-8 sticky top-4">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b-4 border-green-500 flex items-center gap-2">
                            <i class="fas fa-file-invoice text-green-500"></i> Đơn Hàng
                        </h2>
                        
                        <div class="max-h-[300px] overflow-y-auto mb-6 space-y-4">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="flex items-center gap-4 pb-4 border-b last:border-0">
                                    <?php if (isset($item['image']) && !empty($item['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                             class="w-16 h-16 object-cover rounded-lg" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/60" 
                                             class="w-16 h-16 object-cover rounded-lg" 
                                             alt="No image">
                                    <?php endif; ?>
                                    <div class="flex-1">
                                        <div class="font-bold text-gray-800 text-sm">
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        </div>
                                        <div class="text-gray-500 text-xs">
                                            <?php echo $item['cart_quantity']; ?> x <?php echo number_format($item['price'], 0, ',', '.'); ?>đ
                                        </div>
                                    </div>
                                    <div class="font-bold text-green-600">
                                        <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>đ
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="bg-gray-50 rounded-xl p-4 space-y-3 mb-6">
                            <div class="flex justify-between text-gray-700">
                                <span>Tạm tính:</span>
                                <span class="font-semibold"><?php echo number_format($total_amount, 0, ',', '.'); ?>đ</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>Phí vận chuyển:</span>
                                <span class="text-green-600 font-semibold">Miễn phí</span>
                            </div>
                            <div class="flex justify-between text-xl font-bold text-red-600 pt-3 mt-3 border-t-2 border-gray-300">
                                <span>Tổng cộng:</span>
                                <span><?php echo number_format($total_amount, 0, ',', '.'); ?>đ</span>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 py-4 rounded-xl font-bold text-lg hover:shadow-xl hover:shadow-amber-500/50 transition-all duration-300 hover:scale-105 flex items-center justify-center gap-2 mb-4">
                            <i class="fas fa-check-circle"></i> Đặt Hàng
                        </button>
                        
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg mb-4">
                            <div class="flex items-center gap-2 text-green-700">
                                <i class="fas fa-shield-alt text-xl"></i>
                                <div>
                                    <strong class="block">Bảo mật thông tin</strong>
                                    <small>Thông tin của bạn được bảo mật 100%</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <a href="cart.php" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-2">
                                <i class="fas fa-arrow-left"></i> Quay lại giỏ hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white py-8 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-400">
            <p>&copy; 2025 Shop Online. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function selectPayment(element) {
            // Remove selected classes from all payment methods
            document.querySelectorAll('.payment-method').forEach(pm => {
                pm.classList.remove('border-green-500', 'bg-green-50');
                pm.classList.add('border-gray-300');
            });
            
            // Add selected classes to clicked element
            element.classList.remove('border-gray-300');
            element.classList.add('border-green-500', 'bg-green-50');
            
            // Check the radio button
            element.querySelector('input[type="radio"]').checked = true;
        }
    </script>
</body>
</html>