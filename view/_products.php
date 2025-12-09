<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($product) ? htmlspecialchars($product['name']) : 'Sản Phẩm'; ?> - Shop Online</title>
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
</head>
<body class="bg-gray-50">
    <!-- Thông báo thêm giỏ hàng -->
    <?php if (isset($_SESSION['cart_message'])): ?>
    <div class="fixed top-5 right-5 z-50 min-w-[300px] bg-green-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-center gap-3" id="cartAlert">
        <i class="fas fa-check-circle text-2xl"></i>
        <span class="font-medium"><?php echo $_SESSION['cart_message']; ?></span>
        <button onclick="document.getElementById('cartAlert').remove()" class="ml-4 text-white hover:text-gray-200">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <script>
        setTimeout(function() {
            const alert = document.getElementById('cartAlert');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.3s';
                setTimeout(() => alert.remove(), 300);
            }
        }, 3000);
    </script>
    <?php 
        unset($_SESSION['cart_message']);
        unset($_SESSION['cart_message_type']);
    ?>
    <?php endif; ?>

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 shadow-2xl sticky top-0 z-40 border-b border-amber-500/20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="index.php" class="text-white text-2xl font-bold flex items-center gap-2 hover:text-blue-300 transition">
                    <i class="fas fa-store"></i> Shop Online
                </a>
                
                <div class="hidden md:flex items-center gap-8">
                    <a href="index.php" class="text-gray-200 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-home"></i> Trang Chủ
                    </a>
                    <a href="products.php" class="text-white font-semibold flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i> Sản Phẩm
                    </a>
                    <a href="category.php" class="text-gray-200 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-list"></i> Danh Mục
                    </a>
                    <a href="cart.php" class="text-gray-200 hover:text-white transition flex items-center gap-2 relative">
                        <i class="fas fa-shopping-cart"></i> Giỏ Hàng
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">0</span>
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="relative group">
                        <button class="text-gray-200 hover:text-white transition flex items-center gap-2">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 rounded-t-lg transition flex items-center gap-2">
                                <i class="fas fa-user"></i> Thông Tin
                            </a>
                            <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 transition flex items-center gap-2">
                                <i class="fas fa-box"></i> Đơn Hàng
                            </a>
                            <hr class="my-1">
                            <a href="logout.php" class="block px-4 py-3 text-red-600 hover:bg-red-50 rounded-b-lg transition flex items-center gap-2">
                                <i class="fas fa-sign-out-alt"></i> Đăng Xuất
                            </a>
                        </div>
                    </div>
                    <?php else: ?>
                    <a href="login.php" class="text-gray-200 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-user"></i> Đăng Nhập
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center gap-2 bg-white px-4 py-3 rounded-lg shadow-sm">
                <li><a href="index.php" class="text-blue-600 hover:text-blue-800 transition"><i class="fas fa-home"></i> Trang Chủ</a></li>
                <?php if (isset($product)): ?>
                    <li class="text-gray-400">/</li>
                    <li><a href="products.php" class="text-blue-600 hover:text-blue-800 transition">Sản Phẩm</a></li>
                    <?php if (isset($category)): ?>
                        <li class="text-gray-400">/</li>
                        <li class="text-gray-600"><?php echo htmlspecialchars($category['name']); ?></li>
                    <?php endif; ?>
                    <li class="text-gray-400">/</li>
                    <li class="text-gray-800 font-medium"><?php echo htmlspecialchars($product['name']); ?></li>
                <?php else: ?>
                    <li class="text-gray-400">/</li>
                    <li class="text-gray-800 font-medium">Sản Phẩm</li>
                <?php endif; ?>
            </ol>
        </nav>

        <?php if (isset($product)): ?>
            <!-- Chi tiết sản phẩm -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <?php if (isset($product['image']) && !empty($product['image'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                 class="w-full rounded-2xl shadow-lg" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/600x600?text=No+Image" 
                                 class="w-full rounded-2xl shadow-lg" 
                                 alt="No image">
                        <?php endif; ?>
                    </div>
                    <div>
                        <h1 class="text-4xl font-bold text-gray-800 mb-4"><?php echo htmlspecialchars($product['name']); ?></h1>
                        
                        <div class="text-5xl font-bold text-red-600 mb-6">
                            <?php echo number_format($product['price'], 0, ',', '.'); ?>đ
                        </div>

                        <div class="bg-gray-50 rounded-xl p-6 mb-6 space-y-4">
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="font-semibold text-gray-700 flex items-center gap-2"><i class="fas fa-tag text-blue-500"></i> Danh mục:</span>
                                <span class="text-gray-600"><?php echo isset($category) ? htmlspecialchars($category['name']) : 'Chưa phân loại'; ?></span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="font-semibold text-gray-700 flex items-center gap-2"><i class="fas fa-eye text-blue-500"></i> Lượt xem:</span>
                                <span class="text-gray-600"><?php echo number_format(isset($product['view']) ? $product['view'] : 0); ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="font-semibold text-gray-700 flex items-center gap-2"><i class="fas fa-box text-blue-500"></i> Tình trạng:</span>
                                <span>
                                    <?php 
                                    $quantity = isset($product['quantity']) ? $product['quantity'] : 0;
                                    if ($quantity > 10) {
                                        echo '<span class="px-4 py-2 bg-green-100 text-green-700 rounded-full font-semibold"><i class="fas fa-check-circle"></i> Còn hàng (' . $quantity . ')</span>';
                                    } elseif ($quantity > 0) {
                                        echo '<span class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-full font-semibold"><i class="fas fa-exclamation-triangle"></i> Sắp hết (' . $quantity . ')</span>';
                                    } else {
                                        echo '<span class="px-4 py-2 bg-red-100 text-red-700 rounded-full font-semibold"><i class="fas fa-times-circle"></i> Hết hàng</span>';
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mb-6">
                            <label class="font-semibold text-gray-700">Số lượng:</label>
                            <button class="w-10 h-10 border-2 border-blue-600 text-blue-600 font-bold rounded-lg hover:bg-blue-600 hover:text-white transition" onclick="decreaseQuantity()">-</button>
                            <input type="number" id="quantity" class="w-20 text-center border-2 border-gray-300 rounded-lg py-2 font-bold" value="1" min="1" max="<?php echo isset($product['quantity']) ? $product['quantity'] : 1; ?>">
                            <button class="w-10 h-10 border-2 border-blue-600 text-blue-600 font-bold rounded-lg hover:bg-blue-600 hover:text-white transition" onclick="increaseQuantity()">+</button>
                        </div>

                        <button class="w-full bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 px-10 py-4 rounded-xl text-xl font-bold hover:shadow-2xl hover:shadow-amber-500/50 transition-all duration-300 hover:scale-105 mb-3 flex items-center justify-center gap-2" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-cart-plus"></i> Thêm Vào Giỏ Hàng
                        </button>
                        <button class="w-full bg-gradient-to-r from-emerald-500 to-emerald-600 text-white px-10 py-4 rounded-xl text-xl font-bold hover:shadow-2xl hover:shadow-emerald-500/50 transition-all duration-300 hover:scale-105 flex items-center justify-center gap-2" onclick="buyNow(<?php echo $product['id']; ?>)">
                            <i class="fas fa-bolt"></i> Mua Ngay
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mô tả sản phẩm -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-6 pb-4 border-b-4 border-red-500 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500"></i> Mô Tả Sản Phẩm
                </h2>
                <p class="text-gray-700 leading-relaxed whitespace-pre-line"><?php echo htmlspecialchars($product['description']); ?></p>
            </div>

            <!-- Sản phẩm liên quan -->
            <?php if (!empty($related_products)): ?>
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-6 pb-4 border-b-4 border-red-500 flex items-center gap-2">
                    <i class="fas fa-th text-blue-500"></i> Sản Phẩm Liên Quan
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach ($related_products as $related): ?>
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl group">
                            <a href="products.php?id=<?php echo $related['id']; ?>" class="block">
                                <div class="relative overflow-hidden">
                                    <?php if (isset($related['image']) && !empty($related['image'])): ?>
                                        <img src="<?php echo htmlspecialchars($related['image']); ?>" 
                                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300" 
                                             alt="<?php echo htmlspecialchars($related['name']); ?>">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/300x250?text=No+Image" 
                                             class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300" 
                                             alt="No image">
                                    <?php endif; ?>
                                </div>
                            </a>
                            <div class="p-4">
                                <a href="products.php?id=<?php echo $related['id']; ?>" class="block">
                                    <h5 class="font-bold text-gray-800 min-h-[50px] mb-3 group-hover:text-blue-600 transition"><?php echo htmlspecialchars($related['name']); ?></h5>
                                </a>
                                <p class="text-red-600 font-bold text-xl mb-3"><?php echo number_format($related['price'], 0, ',', '.'); ?>đ</p>
                                <a href="products.php?id=<?php echo $related['id']; ?>" class="block w-full text-center bg-gradient-to-r from-slate-800 to-slate-900 text-amber-400 py-3 rounded-xl font-semibold hover:shadow-xl hover:shadow-amber-500/30 transition-all duration-300 hover:scale-105 border border-amber-500/30">
                                    <i class="fas fa-eye"></i> Xem Chi Tiết
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- Danh sách sản phẩm -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                        <h5 class="font-bold text-xl mb-4 flex items-center gap-2"><i class="fas fa-filter text-blue-500"></i> Bộ Lọc</h5>
                        <h6 class="font-bold text-gray-700 mb-3">Danh Mục</h6>
                        <ul class="space-y-2">
                            <li>
                                <a href="products.php" class="flex items-center gap-2 py-2 px-3 rounded-lg transition <?php echo !isset($_GET['category_id']) ? 'bg-red-100 text-red-600 font-bold' : 'text-gray-600 hover:bg-gray-100'; ?>">
                                    <i class="fas fa-angle-right"></i> Tất cả sản phẩm
                                </a>
                            </li>
                            <?php if (isset($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <li>
                                        <a href="products.php?category_id=<?php echo $cat['id']; ?>" 
                                           class="flex items-center gap-2 py-2 px-3 rounded-lg transition <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'bg-red-100 text-red-600 font-bold' : 'text-gray-600 hover:bg-gray-100'; ?>">
                                            <i class="fas fa-angle-right"></i> <?php echo htmlspecialchars($cat['name']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                
                <div class="lg:col-span-3">
                    <div class="mb-6">
                        <h2 class="text-3xl font-bold text-gray-800 pb-4 border-b-4 border-red-500 flex items-center gap-2">
                            <i class="fas fa-shopping-bag text-blue-500"></i> 
                            <?php echo isset($current_category) ? htmlspecialchars($current_category['name']) : 'Tất Cả Sản Phẩm'; ?>
                        </h2>
                    </div>
                    
                    <?php if (!empty($products)): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                            <?php foreach ($products as $prod): ?>
                                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl group">
                                    <a href="products.php?id=<?php echo $prod['id']; ?>" class="block">
                                        <div class="relative overflow-hidden">
                                            <?php if (isset($prod['image']) && !empty($prod['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($prod['image']); ?>" 
                                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300" 
                                                     alt="<?php echo htmlspecialchars($prod['name']); ?>">
                                            <?php else: ?>
                                                <img src="https://via.placeholder.com/300x250?text=No+Image" 
                                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300" 
                                                     alt="No image">
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                    <div class="p-4">
                                        <a href="products.php?id=<?php echo $prod['id']; ?>" class="block">
                                            <h5 class="font-bold text-gray-800 min-h-[50px] mb-2 group-hover:text-blue-600 transition"><?php echo htmlspecialchars($prod['name']); ?></h5>
                                        </a>
                                        <p class="text-gray-500 text-sm min-h-[40px] mb-3">
                                            <?php 
                                            $desc = htmlspecialchars($prod['description']);
                                            echo strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc;
                                            ?>
                                        </p>
                                        <div class="flex justify-between items-center mb-4">
                                            <span class="text-red-600 font-bold text-xl"><?php echo number_format($prod['price'], 0, ',', '.'); ?>đ</span>
                                            <span class="text-gray-500 text-sm flex items-center gap-1">
                                                <i class="fas fa-eye"></i> <?php echo isset($prod['view']) ? $prod['view'] : 0; ?>
                                            </span>
                                        </div>
                                        <a href="products.php?id=<?php echo $prod['id']; ?>" class="block w-full text-center bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 py-3 rounded-xl font-semibold hover:shadow-xl hover:shadow-amber-500/50 transition-all duration-300 hover:scale-105">
                                            <i class="fas fa-eye"></i> Xem Chi Tiết
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-6 rounded-lg text-center">
                            <i class="fas fa-info-circle text-2xl mb-2"></i>
                            <p class="font-medium">Không có sản phẩm nào trong danh mục này.</p>
                        </div>
                    <?php endif; ?>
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
        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            if (currentValue > 1) {
                input.value = currentValue - 1;
            }
        }

        function increaseQuantity() {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            const max = parseInt(input.max);
            if (currentValue < max) {
                input.value = currentValue + 1;
            }
        }

        function addToCart(productId) {
            const quantity = document.getElementById('quantity') ? document.getElementById('quantity').value : 1;
            
            // Tạo form ẩn và gửi POST request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'cart.php';
            
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'add';
            
            const productInput = document.createElement('input');
            productInput.type = 'hidden';
            productInput.name = 'product_id';
            productInput.value = productId;
            
            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = 'quantity';
            quantityInput.value = quantity;
            
            // Thêm tham số redirect để quay về trang hiện tại
            const redirectInput = document.createElement('input');
            redirectInput.type = 'hidden';
            redirectInput.name = 'redirect';
            redirectInput.value = window.location.pathname + window.location.search;
            
            form.appendChild(actionInput);
            form.appendChild(productInput);
            form.appendChild(quantityInput);
            form.appendChild(redirectInput);
            
            document.body.appendChild(form);
            form.submit();
        }

        function buyNow(productId) {
            const quantity = document.getElementById('quantity').value;
            // Thêm vào giỏ và chuyển đến trang thanh toán
            addToCart(productId);
        }
    </script>
</body>
</html>