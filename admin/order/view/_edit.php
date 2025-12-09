<!DOCTYPE html>
<html>
<head>
    <title>Edit Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="flex-1 p-6">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Order #<?php echo $order['id']; ?></h1>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-gray-50 p-4 rounded">
                <p class="text-gray-600 text-sm">Order Code</p>
                <p class="font-bold text-lg"><?php echo htmlspecialchars($order['code']); ?></p>
            </div>
            <div class="bg-gray-50 p-4 rounded">
                <p class="text-gray-600 text-sm">Customer</p>
                <p class="font-bold text-lg"><?php echo htmlspecialchars($current_user_name); ?></p>
            </div>
        </div>

        <form method="POST" action="" class="mb-8">
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="status">Status</label>
                <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500" id="status" name="status">
                    <option value="pending" <?php echo ($order['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="processing" <?php echo ($order['status'] == 'processing') ? 'selected' : ''; ?>>Processing</option>
                    <option value="completed" <?php echo ($order['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo ($order['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>

            <div class="flex items-center justify-between">
                <button class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200" type="submit">
                    Update Status
                </button>
                <a class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800" href="index.php">
                    Back to List
                </a>
            </div>
        </form>

        <h2 class="text-xl font-bold text-gray-800 mb-4">Order Details</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">Product</th>
                        <th class="py-3 px-6 text-left">Image</th>
                        <th class="py-3 px-6 text-left">Quantity</th>
                        <th class="py-3 px-6 text-left">Price</th>
                        <th class="py-3 px-6 text-left">Total</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    <?php if (count($order_details) > 0): ?>
                        <?php 
                        $grand_total = 0;
                        foreach ($order_details as $detail): 
                            $total = $detail['quantity'] * $detail['price'];
                            $grand_total += $total;
                        ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 text-left whitespace-nowrap font-medium"><?php echo htmlspecialchars($detail['product_name']); ?></td>
                            <td class="py-3 px-6 text-left">
                                <?php if (!empty($detail['image'])): ?>
                                    <img src="../../<?php echo htmlspecialchars($detail['image']); ?>" class="h-10 w-10 object-cover rounded">
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-6 text-left"><?php echo $detail['quantity']; ?></td>
                            <td class="py-3 px-6 text-left"><?php echo number_format($detail['price']); ?></td>
                            <td class="py-3 px-6 text-left"><?php echo number_format($total); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="bg-gray-50 font-bold">
                            <td colspan="4" class="py-3 px-6 text-right">Grand Total:</td>
                            <td class="py-3 px-6 text-left"><?php echo number_format($grand_total); ?></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-3 px-6 text-center text-gray-500">No details found for this order.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</body>
</html>
