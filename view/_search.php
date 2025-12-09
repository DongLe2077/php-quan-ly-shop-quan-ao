<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm Kiếm: <?php echo htmlspecialchars($keyword); ?> - Shop Online</title>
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
                <a href="index.php" class="text-white text-2xl font-bold flex items-center gap-2 hover:text-blue-300 transition">
                    <i class="fas fa-store"></i> Shop Online
                </a>
                
                <div class="hidden md:flex items-center gap-8">
                    <a href="index.php" class="text-gray-200 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-home"></i> Trang Chủ
                    </a>
                    <a href="products.php" class="text-gray-200 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i> Sản Phẩm
                    </a>
                    <a href="category.php" class="text-gray-200 hover:text-white transition flex items-center gap-2">
                        <i class="fas fa-list"></i> Danh Mục
                    </a>
                    <a href="cart.php" class="text-gray-200 hover:text-white transition flex items-center gap-2 relative">
                        <i class="fas fa-shopping-cart"></i> Giỏ Hàng
                        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?php echo count($_SESSION['cart']); ?>
                        </span>
                        <?php endif; ?>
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

    <!-- Search Header -->
    <section class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white py-16 mb-10 border-b-4 border-amber-500">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-6 flex items-center justify-center gap-3">
                <i class="fas fa-search"></i> Tìm Kiếm Sản Phẩm
            </h1>
            <div class="max-w-3xl mx-auto">
                <form action="serach.php" method="GET" class="relative">
                    <input type="text" 
                           name="q" 
                           class="w-full px-6 py-4 pr-32 rounded-full text-gray-800 text-lg focus:outline-none focus:ring-4 focus:ring-purple-300 shadow-2xl" 
                           placeholder="Nhập tên sản phẩm bạn muốn tìm..."
                           value="<?php echo htmlspecialchars($keyword); ?>">
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 px-6 py-3 rounded-full font-bold hover:shadow-xl hover:shadow-amber-500/50 transition-all hover:scale-105 shadow-lg">
                        <i class="fas fa-search mr-2"></i> Tìm
                    </button>
                </form>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 pb-16">
        <?php if (!empty($keyword)): ?>
            <!-- Result Info -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                            <i class="fas fa-info-circle text-blue-500"></i> 
                            Kết quả cho: <span class="text-purple-600">"<?php echo htmlspecialchars($keyword); ?>"</span>
                        </h4>
                        <p class="text-gray-600">
                            Tìm thấy <strong class="text-red-600"><?php echo $result_count; ?></strong> sản phẩm
                        </p>
                    </div>
                    <?php if (!empty($search_results)): ?>
                    <div>
                        <a href="serach.php" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-slate-800 to-slate-900 text-amber-400 rounded-xl font-semibold hover:shadow-xl hover:shadow-amber-500/30 transition-all duration-300 hover:scale-105 border border-amber-500/30">
                            <i class="fas fa-redo"></i> Tìm kiếm mới
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($search_results)): ?>
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                    <!-- Filter Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                            <h5 class="text-xl font-bold mb-4 flex items-center gap-2 text-gray-800">
                                <i class="fas fa-filter text-blue-500"></i> Bộ Lọc
                            </h5>
                            
                            <h6 class="font-bold text-gray-700 mb-3 mt-6">Danh Mục</h6>
                            <ul class="space-y-2">
                                <li>
                                    <a href="serach.php?q=<?php echo urlencode($keyword); ?>" 
                                       class="flex items-center gap-2 py-2 px-3 rounded-lg transition <?php echo !isset($_GET['category_id']) ? 'bg-purple-100 text-purple-600 font-bold' : 'text-gray-600 hover:bg-gray-100'; ?>">
                                        <i class="fas fa-angle-right"></i> Tất cả
                                    </a>
                                </li>
                                <?php if (isset($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <li>
                                            <a href="serach.php?q=<?php echo urlencode($keyword); ?>&category_id=<?php echo $cat['id']; ?>" 
                                               class="flex items-center gap-2 py-2 px-3 rounded-lg transition <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'bg-purple-100 text-purple-600 font-bold' : 'text-gray-600 hover:bg-gray-100'; ?>">
                                                <i class="fas fa-angle-right"></i> <?php echo htmlspecialchars($cat['name']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="lg:col-span-3">
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                            <?php foreach ($search_results as $product): ?>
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
                                    <div class="p-5">
                                        <h5 class="font-bold text-gray-800 min-h-[50px] mb-3">
                                            <?php 
                                            $name = htmlspecialchars($product['name']);
                                            $highlighted = str_ireplace($keyword, '<span class="bg-yellow-200 px-1 rounded font-bold">' . $keyword . '</span>', $name);
                                            echo $highlighted;
                                            ?>
                                        </h5>
                                        <p class="text-gray-500 text-sm min-h-[40px] mb-3">
                                            <?php 
                                            $desc = htmlspecialchars($product['description']);
                                            echo strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc;
                                            ?>
                                        </p>
                                        <div class="flex justify-between items-center mb-4">
                                            <span class="text-red-600 font-bold text-xl">
                                                <?php echo number_format($product['price'], 0, ',', '.'); ?>đ
                                            </span>
                                            <span class="text-gray-500 text-sm flex items-center gap-1">
                                                <i class="fas fa-eye"></i> <?php echo isset($product['view']) ? $product['view'] : 0; ?>
                                            </span>
                                        </div>
                                        <a href="products.php?id=<?php echo $product['id']; ?>" 
                                           class="block w-full text-center bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 py-3 rounded-xl font-semibold hover:shadow-xl hover:shadow-amber-500/50 transition-all duration-300 hover:scale-105">
                                            <i class="fas fa-eye"></i> Xem Chi Tiết
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="bg-white rounded-3xl shadow-2xl p-16 text-center max-w-2xl mx-auto">
                    <div class="text-gray-300 mb-6">
                        <i class="fas fa-search text-9xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800 mb-4">Không Tìm Thấy Kết Quả</h3>
                    <p class="text-gray-600 mb-6 text-lg">
                        Không tìm thấy sản phẩm với từ khóa <strong class="text-purple-600">"<?php echo htmlspecialchars($keyword); ?>"</strong>
                    </p>
                    
                    <div class="bg-blue-50 rounded-2xl p-6 mb-8">
                        <h5 class="font-bold text-gray-800 mb-4">Gợi ý tìm kiếm:</h5>
                        <ul class="text-left text-gray-600 space-y-2">
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-blue-500 mt-1"></i>
                                <span>Kiểm tra chính tả từ khóa</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-blue-500 mt-1"></i>
                                <span>Thử sử dụng từ khóa khác</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check text-blue-500 mt-1"></i>
                                <span>Sử dụng từ khóa ngắn gọn hơn</span>
                            </li>
                        </ul>
                    </div>

                    <a href="products.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 px-8 py-4 rounded-xl font-bold text-lg hover:shadow-xl hover:shadow-amber-500/50 transition-all duration-300 hover:scale-105">
                        <i class="fas fa-shopping-bag"></i> Xem Tất Cả Sản Phẩm
                    </a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- No Keyword State -->
            <div class="bg-white rounded-3xl shadow-2xl p-16 text-center max-w-2xl mx-auto">
                <div class="text-gray-300 mb-6">
                    <i class="fas fa-search text-9xl"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-800 mb-4">Tìm Kiếm Sản Phẩm</h3>
                <p class="text-gray-600 mb-8 text-lg">
                    Nhập từ khóa vào ô tìm kiếm phía trên để bắt đầu
                </p>
                <a href="products.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                    <i class="fas fa-shopping-bag"></i> Xem Tất Cả Sản Phẩm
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
                    <p class="text-gray-300 leading-relaxed">Cung cấp các sản phẩm chất lượng cao với giá cả hợp lý.</p>
                </div>
                <div>
                    <h5 class="text-xl font-bold mb-4">Liên Kết</h5>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="text-gray-300 hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-angle-right"></i> Trang Chủ</a></li>
                        <li><a href="products.php" class="text-gray-300 hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-angle-right"></i> Sản Phẩm</a></li>
                        <li><a href="category.php" class="text-gray-300 hover:text-blue-400 transition flex items-center gap-2"><i class="fas fa-angle-right"></i> Danh Mục</a></li>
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
</body>
</html>
