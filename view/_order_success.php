<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Hàng Thành Công - Shop Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/tailwind-config.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <style>
        @keyframes successPop {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from { 
                opacity: 0;
                transform: translateY(30px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes checkmark {
            0% { stroke-dashoffset: 100; }
            100% { stroke-dashoffset: 0; }
        }
        
        .animate-success {
            animation: successPop 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        .animate-fade-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background: #f0f;
            position: absolute;
            animation: confetti-fall 3s linear infinite;
        }
        
        @keyframes confetti-fall {
            to {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 via-blue-50 to-purple-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 shadow-2xl sticky top-0 z-40 border-b border-amber-500/20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="index.php" class="text-white text-2xl font-bold flex items-center gap-2 hover:text-blue-300 transition">
                    <i class="fas fa-store"></i> Shop Online
                </a>
                
                <div class="flex items-center gap-6">
                    <a href="index.php" class="text-white hover:text-blue-200 transition flex items-center gap-2">
                        <i class="fas fa-home"></i> Trang Chủ
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <!-- Success Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 text-center opacity-0 animate-fade-up">
                <!-- Success Icon -->
                <div class="mb-8">
                    <div class="w-32 h-32 bg-gradient-to-br from-green-400 to-green-600 rounded-full mx-auto flex items-center justify-center animate-success shadow-2xl">
                        <i class="fas fa-check text-6xl text-white"></i>
                    </div>
                </div>

                <!-- Success Title -->
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4 opacity-0 animate-fade-up delay-100">
                    🎉 Đặt Hàng Thành Công!
                </h1>
                
                <p class="text-xl text-gray-600 mb-8 opacity-0 animate-fade-up delay-200">
                    Cảm ơn bạn đã tin tưởng và mua sắm tại Shop Online.<br>
                    Đơn hàng của bạn đã được tiếp nhận và đang được xử lý.
                </p>

                <!-- Order Info Box -->
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-6 md:p-8 mb-8 opacity-0 animate-fade-up delay-300">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-sm text-gray-600 mb-2">Mã Đơn Hàng</div>
                            <div class="text-2xl font-bold text-green-600">
                                <?php echo htmlspecialchars($order_info['order_code']); ?>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="text-sm text-gray-600 mb-2">Tổng Tiền</div>
                            <div class="text-2xl font-bold text-red-600">
                                <?php echo number_format($order_info['total_amount'], 0, ',', '.'); ?>đ
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="text-sm text-gray-600 mb-2">Trạng Thái</div>
                            <div>
                                <span class="inline-block px-4 py-2 bg-yellow-100 text-yellow-700 rounded-full font-semibold">
                                    <i class="fas fa-clock"></i> Đang xử lý
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Alert -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-8 rounded-lg opacity-0 animate-fade-up delay-400">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-info-circle text-blue-500 text-2xl"></i>
                        <p class="text-blue-700 text-left">
                            <strong>Lưu ý:</strong> Chúng tôi sẽ liên hệ với bạn qua số điện thoại để xác nhận đơn hàng trong thời gian sớm nhất.
                        </p>
                    </div>
                </div>

                <!-- Delivery Process -->
                <div class="text-left mb-8 opacity-0 animate-fade-up delay-400">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                        <i class="fas fa-shipping-fast text-blue-600"></i> Quy Trình Giao Hàng
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4 bg-green-50 p-4 rounded-xl border-2 border-green-200">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 mb-1">1. Đơn hàng đã được tiếp nhận</h4>
                                <p class="text-sm text-gray-600">Hệ thống đã ghi nhận đơn hàng của bạn</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4 bg-gray-50 p-4 rounded-xl">
                            <div class="w-12 h-12 bg-gray-400 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-box text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 mb-1">2. Đang chuẩn bị hàng</h4>
                                <p class="text-sm text-gray-600">Nhân viên đang kiểm tra và đóng gói sản phẩm</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4 bg-gray-50 p-4 rounded-xl">
                            <div class="w-12 h-12 bg-gray-400 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-truck text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 mb-1">3. Đang giao hàng</h4>
                                <p class="text-sm text-gray-600">Đơn vị vận chuyển sẽ giao hàng đến địa chỉ của bạn</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4 bg-gray-50 p-4 rounded-xl">
                            <div class="w-12 h-12 bg-gray-400 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check-double text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 mb-1">4. Giao hàng thành công</h4>
                                <p class="text-sm text-gray-600">Bạn nhận hàng và xác nhận hoàn tất</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center opacity-0 animate-fade-up delay-400">
                    <a href="index.php" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-amber-500 to-amber-600 text-slate-900 px-8 py-4 rounded-xl font-bold text-lg hover:shadow-2xl hover:shadow-amber-500/50 transition-all duration-300 hover:scale-105">
                        <i class="fas fa-home"></i> Về Trang Chủ
                    </a>
                    <a href="products.php" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-slate-800 to-slate-900 text-amber-400 px-8 py-4 rounded-xl font-bold text-lg border-2 border-amber-500/30 hover:border-amber-500 transition-all duration-300 hover:scale-105">
                        <i class="fas fa-shopping-bag"></i> Tiếp Tục Mua Sắm
                    </a>
                </div>

                <!-- Support Info -->
                <div class="mt-8 pt-8 border-t border-gray-200 opacity-0 animate-fade-up delay-400">
                    <p class="text-gray-600 mb-4">
                        <i class="fas fa-headset text-blue-600"></i> 
                        Cần hỗ trợ? Liên hệ: <a href="tel:0123456789" class="text-blue-600 font-bold hover:underline">0123 456 789</a>
                    </p>
                    <div class="flex justify-center gap-6 text-sm text-gray-500">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shield-alt text-green-600"></i> Thanh toán bảo mật
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-truck text-blue-600"></i> Giao hàng nhanh
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-undo text-orange-600"></i> Đổi trả 7 ngày
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-400">&copy; 2025 Shop Online. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Auto scroll to top
        window.scrollTo(0, 0);
        
        // Play success sound (optional)
        // const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBR');
        // audio.play().catch(e => console.log('Audio play failed'));
    </script>
</body>
</html>
                    <div class="timeline-icon pending">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <strong>Đang chuẩn bị hàng</strong><br>
                        <small class="text-muted">Chúng tôi sẽ đóng gói sản phẩm trong 1-2 giờ</small>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon pending">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div>
                        <strong>Đang giao hàng</strong><br>
                        <small class="text-muted">Dự kiến giao hàng trong 2-3 ngày</small>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon pending">
                        <i class="fas fa-home"></i>
                    </div>
                    <div>
                        <strong>Giao hàng thành công</strong><br>
                        <small class="text-muted">Bạn sẽ nhận được hàng</small>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="index.php" class="btn btn-primary-custom btn-action">
                    <i class="fas fa-home"></i> Về Trang Chủ
                </a>
                <a href="products.php" class="btn btn-outline-primary btn-action">
                    <i class="fas fa-shopping-bag"></i> Tiếp Tục Mua Sắm
                </a>
            </div>
            
            <div class="mt-4">
                <small class="text-muted">
                    Cần hỗ trợ? Liên hệ hotline: <strong>0123 456 789</strong>
                </small>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
