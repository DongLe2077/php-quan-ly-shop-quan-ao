<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($current_category) ? htmlspecialchars($current_category['name']) : 'Danh Mục'; ?> - Shop Online</title>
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
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 shadow-2xl sticky top-0 z-40 border-b border-amber-500/20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="index.php" class="text-white text-2xl font-bold flex items-center gap-2 hover:text-amber-400 transition">
                    <i class="fas fa-store"></i> Shop Online
                </a>
                
                <div class="hidden md:flex items-center gap-8">
                    <a href="index.php" class="text-gray-200 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-home"></i> Trang Chủ
                    </a>
                    <a href="products.php" class="text-gray-200 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i> Sản Phẩm
                    </a>
                    <a href="category.php" class="text-white font-semibold flex items-center gap-2">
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

    <!-- Page Header -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white py-16 mb-10 border-b-4 border-amber-500">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4 flex items-center justify-center gap-3">
                <i class="fas fa-<?php echo isset($current_category) ? 'tag' : 'th-large'; ?>"></i>
                <?php echo isset($current_category) ? htmlspecialchars($current_category['name']) : 'Danh Mục Sản Phẩm'; ?>
            </h1>
            <?php if (isset($current_category)): ?>
                <p class="text-xl text-amber-200">Khám phá các sản phẩm trong danh mục này</p>
            <?php else: ?>
                <p class="text-xl text-amber-200">Chọn danh mục để xem sản phẩm</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <ol class="flex items-center gap-2 bg-white px-4 py-3 rounded-lg shadow-sm">
                <li><a href="index.php" class="text-amber-600 hover:text-amber-800 transition"><i class="fas fa-home"></i> Trang Chủ</a></li>
                <li class="text-gray-400">/</li>
                <li><a href="category.php" class="text-amber-600 hover:text-amber-800 transition">Danh Mục</a></li>
                <?php if (isset($current_category)): ?>
                    <li class="text-gray-400">/</li>
                    <li class="text-gray-800 font-medium"><?php echo htmlspecialchars($current_category['name']); ?></li>
                <?php else: ?>
                    <li class="text-gray-400">/</li>
                    <li class="text-gray-800 font-medium">Tất Cả Danh Mục</li>
                <?php endif; ?>
            </ol>
        </nav>

        <?php if (!isset($current_category)): ?>
            <!-- Hiển thị tất cả danh mục -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 mb-12">
                <?php if (!empty($categories)): ?>
                    <?php 
                    // Icon và màu cho từng danh mục - phù hợp với theme Navy/Amber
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
                    <?php foreach ($categories as $cat): ?>
                        <?php 
                        $cat_products = get_products_by_category($cat['id']);
                        $product_count = count($cat_products);
                        
                        // Xác định icon và màu
                        $icon = 'fa-tag';
                        $bg = 'bg-slate-700';
                        $cat_lower = mb_strtolower($cat['name'], 'UTF-8');
                        foreach ($category_styles as $keyword => $style) {
                            if (strpos($cat_lower, $keyword) !== false) {
                                $icon = $style['icon'];
                                $bg = $style['bg'];
                                break;
                            }
                        }
                        ?>
                        <a href="category.php?id=<?php echo $cat['id']; ?>" class="bg-white rounded-2xl shadow-lg p-8 text-center hover:-translate-y-3 transition-all duration-300 hover:shadow-2xl group border border-gray-100">
                            <div class="w-20 h-20 rounded-2xl <?php echo $bg; ?> flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                                <i class="fas <?php echo $icon; ?> text-3xl text-white"></i>
                            </div>
                            <div class="text-xl font-bold text-gray-800 mb-3 group-hover:text-amber-600 transition"><?php echo htmlspecialchars($cat['name']); ?></div>
                            <div class="text-gray-500 flex items-center justify-center gap-2">
                                <i class="fas fa-box"></i> <?php echo $product_count; ?> sản phẩm
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full">
                        <div class="text-center py-20">
                            <i class="fas fa-folder-open text-8xl text-gray-300 mb-6"></i>
                            <h3 class="text-2xl text-gray-500 mb-4">Chưa có danh mục nào</h3>
                            <p class="text-gray-400">Vui lòng quay lại sau.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Hiển thị sản phẩm theo danh mục -->
            <?php if (!empty($products)): ?>
                <!-- Filter Bar -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                        <h5 class="text-lg font-semibold flex items-center gap-2">
                            <i class="fas fa-box text-blue-500"></i> 
                            Tìm thấy <strong class="text-blue-600"><?php echo count($products); ?></strong> sản phẩm
                        </h5>
                        <div class="flex items-center gap-3">
                            <label class="font-medium text-gray-700 flex items-center gap-2"><i class="fas fa-sort"></i> Sắp xếp:</label>
                            <select class="border-2 border-gray-300 rounded-lg px-4 py-2 focus:border-blue-500 outline-none" onchange="window.location.href='category.php?id=<?php echo $current_category['id']; ?>&sort=' + this.value">
                                <option value="">Mặc định</option>
                                <option value="price_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : ''; ?>>Giá: Thấp đến cao</option>
                                <option value="price_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : ''; ?>>Giá: Cao đến thấp</option>
                                <option value="name_asc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'name_asc') ? 'selected' : ''; ?>>Tên: A-Z</option>
                                <option value="view_desc" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'view_desc') ? 'selected' : ''; ?>>Xem nhiều nhất</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <?php foreach ($products as $product): ?>
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition-all duration-300 hover:shadow-2xl">
                            <div class="relative">
                                <?php if (isset($product['image']) && !empty($product['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                         class="w-full h-64 object-cover" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x250?text=No+Image" 
                                         class="w-full h-64 object-cover" 
                                         alt="No image">
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h5 class="font-bold text-gray-800 min-h-[50px] mb-2"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="text-gray-500 text-sm min-h-[40px] mb-3">
                                    <?php 
                                    $description = htmlspecialchars($product['description']);
                                    echo strlen($description) > 60 ? substr($description, 0, 60) . '...' : $description;
                                    ?>
                                </p>
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-2xl font-bold text-red-600"><?php echo number_format($product['price'], 0, ',', '.'); ?>đ</span>
                                    <span class="bg-gray-100 px-3 py-1 rounded-lg text-sm text-gray-600">
                                        <i class="fas fa-eye"></i> <?php echo isset($product['view']) ? $product['view'] : 0; ?>
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <small class="text-sm flex items-center gap-1">
                                        <i class="fas fa-box"></i> 
                                        <?php 
                                        $qty = isset($product['quantity']) ? $product['quantity'] : 0;
                                        if ($qty > 10) {
                                            echo '<span class="text-green-600 font-medium">Còn hàng</span>';
                                        } elseif ($qty > 0) {
                                            echo '<span class="text-yellow-600 font-medium">Sắp hết (' . $qty . ')</span>';
                                        } else {
                                            echo '<span class="text-red-600 font-medium">Hết hàng</span>';
                                        }
                                        ?>
                                    </small>
                                </div>
                                <div class="space-y-2">
                                    <a href="products.php?id=<?php echo $product['id']; ?>" class="block w-full text-center bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 py-2 rounded-lg font-semibold hover:shadow-lg hover:shadow-amber-500/50 transition">
                                        <i class="fas fa-eye"></i> Xem Chi Tiết
                                    </a>
                                    <button class="w-full bg-gradient-to-r from-red-500 to-red-600 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition" onclick="addToCart(<?php echo $product['id']; ?>)">
                                        <i class="fas fa-cart-plus"></i> Thêm Vào Giỏ
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-20">
                    <i class="fas fa-box-open text-8xl text-gray-300 mb-6"></i>
                    <h3 class="text-2xl text-gray-500 mb-4">Chưa có sản phẩm nào</h3>
                    <p class="text-gray-400 mb-8">Danh mục này hiện chưa có sản phẩm.</p>
                    <a href="category.php" class="inline-block bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 px-8 py-3 rounded-xl font-semibold hover:shadow-xl hover:shadow-amber-500/50 transition">
                        <i class="fas fa-arrow-left"></i> Xem Danh Mục Khác
                    </a>
                </div>
            <?php endif; ?>
            
            <!-- Back to Categories -->
            <div class="text-center mt-12 mb-8">
                <a href="category.php" class="inline-block border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-xl font-semibold hover:bg-blue-600 hover:text-white transition text-lg">
                    <i class="fas fa-arrow-left"></i> Quay Lại Danh Mục
                </a>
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
            
            form.appendChild(actionInput);
            form.appendChild(productInput);
            form.appendChild(quantityInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>