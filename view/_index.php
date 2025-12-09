<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ - Shop Online</title>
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
<body class="bg-gradient-to-br from-slate-50 via-gray-50 to-amber-50 min-h-screen font-sans">
    <!-- Thông báo thêm giỏ hàng -->
    <?php if (isset($_SESSION['cart_message'])): ?>
    <div class="fixed top-5 right-5 z-50 min-w-[300px] bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-lg animate-slide-in flex items-center gap-3">
        <i class="fas fa-check-circle text-green-600"></i>
        <span><?php echo $_SESSION['cart_message']; ?></span>
        <button onclick="this.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.animate-slide-in');
            if (alert) alert.remove();
        }, 3000);
    </script>
    <?php 
        unset($_SESSION['cart_message']);
        unset($_SESSION['cart_message_type']);
    ?>
    <?php endif; ?>

    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 shadow-2xl sticky top-0 z-50 border-b border-amber-500/20">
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
                    <a href="cart.php" class="text-white hover:text-blue-200 transition font-medium flex items-center gap-2">
                        <i class="fas fa-shopping-cart"></i> Giỏ Hàng
                        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">0</span>
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="relative group">
                        <button class="text-white hover:text-blue-200 transition font-medium flex items-center gap-2">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-blue-50 rounded-t-lg"><i class="fas fa-user mr-2"></i>Thông Tin</a>
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-blue-50"><i class="fas fa-box mr-2"></i>Đơn Hàng</a>
                            <hr class="my-1">
                            <a href="logout.php" class="block px-4 py-2 text-red-600 hover:bg-red-50 rounded-b-lg"><i class="fas fa-sign-out-alt mr-2"></i>Đăng Xuất</a>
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

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white py-20 mb-12 border-b-4 border-amber-500">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4 flex items-center justify-center gap-3">
                <i class="fas fa-gift"></i> Chào Mừng Đến Shop Online
            </h1>
            <p class="text-xl mb-8 opacity-90">Khám phá hàng ngàn sản phẩm chất lượng với giá tốt nhất!</p>
            <form action="serach.php" method="GET" class="max-w-2xl mx-auto">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="q" 
                           class="w-full pl-12 pr-4 py-4 rounded-full text-gray-700 shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-300" 
                           placeholder="Tìm kiếm sản phẩm..." required>
                </div>
            </form>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="container mx-auto px-4 mb-16">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-12 relative pb-4">
            Danh Mục Sản Phẩm
            <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-amber-500 to-amber-600 rounded-full"></span>
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php if (!empty($categories)): ?>
                <?php 
                // Icon map cho các danh mục - phù hợp với theme Navy/Amber
                $category_styles = [
                    'áo nam' => ['icon' => 'fa-user-tie', 'bg' => 'bg-slate-800'],
                    'quần nam' => ['icon' => 'fa-person-walking', 'bg' => 'bg-slate-700'],
                    'áo nữ' => ['icon' => 'fa-shirt', 'bg' => 'bg-amber-500'],
                    'quần nữ' => ['icon' => 'fa-person-dress', 'bg' => 'bg-amber-600'],
                    'giày' => ['icon' => 'fa-shoe-prints', 'bg' => 'bg-emerald-600'],
                    'dép' => ['icon' => 'fa-shoe-prints', 'bg' => 'bg-emerald-600'],
                    'phụ kiện' => ['icon' => 'fa-glasses', 'bg' => 'bg-slate-600'],
                    'túi' => ['icon' => 'fa-bag-shopping', 'bg' => 'bg-amber-700'],
                    'balo' => ['icon' => 'fa-briefcase', 'bg' => 'bg-slate-800'],
                    'đồng hồ' => ['icon' => 'fa-clock', 'bg' => 'bg-slate-900'],
                    'mũ' => ['icon' => 'fa-hat-cowboy', 'bg' => 'bg-amber-800'],
                    'nón' => ['icon' => 'fa-hat-cowboy', 'bg' => 'bg-amber-800'],
                    'váy' => ['icon' => 'fa-person-dress', 'bg' => 'bg-rose-500'],
                    'đầm' => ['icon' => 'fa-person-dress', 'bg' => 'bg-rose-500'],
                    'kính' => ['icon' => 'fa-glasses', 'bg' => 'bg-slate-700'],
                    'trang sức' => ['icon' => 'fa-gem', 'bg' => 'bg-amber-500'],
                    'áo khoác' => ['icon' => 'fa-vest', 'bg' => 'bg-slate-800'],
                    'thắt lưng' => ['icon' => 'fa-ring', 'bg' => 'bg-stone-600']
                ];
                ?>
                <?php foreach ($categories as $category): ?>
                    <?php 
                    $icon = 'fa-tag';
                    $bg = 'bg-slate-700';
                    $category_lower = mb_strtolower($category['name'], 'UTF-8');
                    foreach ($category_styles as $keyword => $style) {
                        if (strpos($category_lower, $keyword) !== false) {
                            $icon = $style['icon'];
                            $bg = $style['bg'];
                            break;
                        }
                    }
                    ?>
                    <a href="category.php?id=<?php echo $category['id']; ?>" 
                       class="bg-white rounded-2xl p-6 shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group border border-gray-100">
                        <div class="w-14 h-14 rounded-xl <?php echo $bg; ?> flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas <?php echo $icon; ?> text-xl text-white"></i>
                        </div>
                        <h5 class="text-lg font-semibold text-gray-800 group-hover:text-amber-600 transition"><?php echo htmlspecialchars($category['name']); ?></h5>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center text-gray-500 py-12">
                    <p>Chưa có danh mục nào.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="container mx-auto px-4 mb-16">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-12 relative pb-4">
            Sản Phẩm Nổi Bật
            <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full"></span>
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php if (!empty($featured_products)): ?>
                <?php foreach ($featured_products as $index => $product): ?>
                    <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group">
                        <div class="relative">
                            <?php if ($index < 3): ?>
                                <span class="absolute top-4 right-4 bg-red-500 text-white text-xs px-3 py-1 rounded-full font-semibold z-10">MỚI</span>
                            <?php endif; ?>
                            <a href="products.php?id=<?php echo $product['id']; ?>" class="block">
                                <?php if (isset($product['image']) && !empty($product['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                         class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x250?text=No+Image" 
                                         class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" 
                                         alt="No image">
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="p-5">
                            <h5 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2 h-14"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2 h-10">
                                <?php 
                                $description = htmlspecialchars($product['description']);
                                echo strlen($description) > 60 ? substr($description, 0, 60) . '...' : $description;
                                ?>
                            </p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-2xl font-bold text-red-500"><?php echo number_format($product['price'], 0, ',', '.'); ?>đ</span>
                                <small class="text-gray-400 flex items-center gap-1">
                                    <i class="fas fa-eye"></i> <?php echo isset($product['view']) ? $product['view'] : 0; ?>
                                </small>
                            </div>
                            <div class="space-y-2">
                                <button onclick="addToCart(<?php echo $product['id']; ?>)" 
                                        class="w-full bg-gradient-to-r from-red-500 to-pink-500 text-white py-2.5 rounded-lg font-semibold hover:from-red-600 hover:to-pink-600 transition shadow-md hover:shadow-lg">
                                    <i class="fas fa-cart-plus mr-2"></i>Thêm Vào Giỏ
                                </button>
                                <a href="products.php?id=<?php echo $product['id']; ?>" 
                                   class="block w-full text-center border-2 border-blue-500 text-blue-500 py-2.5 rounded-lg font-semibold hover:bg-blue-500 hover:text-white transition">
                                    <i class="fas fa-info-circle mr-2"></i>Chi Tiết
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center text-gray-500 py-12">
                    <p>Chưa có sản phẩm nào.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- New Products Section -->
    <section class="container mx-auto px-4 mb-16">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-12 relative pb-4">
            Sản Phẩm Mới Nhất
            <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full"></span>
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php if (!empty($new_products)): ?>
                <?php foreach ($new_products as $product): ?>
                    <div class="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group">
                        <div class="relative">
                            <span class="absolute top-4 left-4 bg-yellow-500 text-white text-xs px-3 py-1 rounded-full font-semibold z-10">MỚI</span>
                            <a href="products.php?id=<?php echo $product['id']; ?>" class="block">
                                <?php if (isset($product['image']) && !empty($product['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                         class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x250?text=No+Image" 
                                         class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300" 
                                         alt="No image">
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="p-5">
                            <h5 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2 h-14"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2 h-10">
                                <?php 
                                $description = htmlspecialchars($product['description']);
                                echo strlen($description) > 60 ? substr($description, 0, 60) . '...' : $description;
                                ?>
                            </p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-2xl font-bold text-red-500"><?php echo number_format($product['price'], 0, ',', '.'); ?>đ</span>
                                <small class="text-gray-400 flex items-center gap-1">
                                    <i class="fas fa-box"></i> Còn: <?php echo isset($product['quantity']) ? $product['quantity'] : 0; ?>
                                </small>
                            </div>
                            <div class="space-y-2">
                                <button onclick="addToCart(<?php echo $product['id']; ?>)" 
                                        class="w-full bg-gradient-to-r from-red-500 to-pink-500 text-white py-2.5 rounded-lg font-semibold hover:from-red-600 hover:to-pink-600 transition shadow-md hover:shadow-lg">
                                    <i class="fas fa-cart-plus mr-2"></i>Thêm Vào Giỏ
                                </button>
                                <a href="products.php?id=<?php echo $product['id']; ?>" 
                                   class="block w-full text-center border-2 border-blue-500 text-blue-500 py-2.5 rounded-lg font-semibold hover:bg-blue-500 hover:text-white transition">
                                    <i class="fas fa-info-circle mr-2"></i>Chi Tiết
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center text-gray-500 py-12">
                    <p>Chưa có sản phẩm mới.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-900 to-gray-800 text-white pt-12 pb-6 mt-20">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h5 class="text-2xl font-bold text-blue-400 mb-4 flex items-center gap-2">
                        <i class="fas fa-store"></i> Shop Online
                    </h5>
                    <p class="text-gray-300 mb-4">Cung cấp các sản phẩm chất lượng cao với giá cả hợp lý. Uy tín - Chất lượng - Giá tốt.</p>
                    <div class="flex gap-4">
                        <a href="#" class="text-3xl text-blue-400 hover:text-blue-300 transition"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-3xl text-pink-400 hover:text-pink-300 transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-3xl text-blue-300 hover:text-blue-200 transition"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div>
                    <h5 class="text-xl font-semibold text-blue-400 mb-4">Liên Kết</h5>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-300 hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-angle-right"></i> Trang Chủ</a></li>
                        <li><a href="products.php" class="text-gray-300 hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-angle-right"></i> Sản Phẩm</a></li>
                        <li><a href="category.php" class="text-gray-300 hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-angle-right"></i> Danh Mục</a></li>
                        <li><a href="cart.php" class="text-gray-300 hover:text-white hover:pl-2 transition-all flex items-center gap-2"><i class="fas fa-angle-right"></i> Giỏ Hàng</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-xl font-semibold text-blue-400 mb-4">Liên Hệ</h5>
                    <ul class="space-y-3 text-gray-300">
                        <li class="flex items-center gap-3"><i class="fas fa-map-marker-alt text-blue-400"></i> 123 Đường ABC, TP.HCM</li>
                        <li class="flex items-center gap-3"><i class="fas fa-phone text-blue-400"></i> 0123 456 789</li>
                        <li class="flex items-center gap-3"><i class="fas fa-envelope text-blue-400"></i> info@shoponline.com</li>
                        <li class="flex items-center gap-3"><i class="fas fa-clock text-blue-400"></i> 8:00 - 22:00 hàng ngày</li>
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
        function addToCart(productId) {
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
            quantityInput.value = 1;
            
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
    </script>
</body>
</html>
