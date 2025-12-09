<!DOCTYPE html>
<html>
<head>
    <title>Order List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="flex-1 p-6">
    <div class="max-w-6xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Orders</h1>
            <a href="create.php" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition duration-200">
                Add New Order
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">ID</th>
                        <th class="py-3 px-6 text-left">Code</th>
                        <th class="py-3 px-6 text-left">User</th>
                        <th class="py-3 px-6 text-left">Status</th>
                        <th class="py-3 px-6 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 text-left whitespace-nowrap font-medium"><?php echo $order['id']; ?></td>
                            <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($order['order_code'] ?? $order['code'] ?? 'N/A'); ?></td>
                            <td class="py-3 px-6 text-left">
                                <?php 
                                $user_id = $order['user_id'] ?? $order['users_id'] ?? null;
                                echo $user_id && isset($user_map[$user_id]) ? htmlspecialchars($user_map[$user_id]) : ($order['full_name'] ?? 'N/A');
                                ?>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <?php 
                                    $statusColor = 'bg-gray-200 text-gray-600';
                                    if ($order['status'] == 'pending') $statusColor = 'bg-yellow-200 text-yellow-800';
                                    if ($order['status'] == 'processing') $statusColor = 'bg-blue-200 text-blue-600';
                                    if ($order['status'] == 'completed') $statusColor = 'bg-green-200 text-green-600';
                                    if ($order['status'] == 'cancelled') $statusColor = 'bg-red-200 text-red-600';
                                ?>
                                <span class="<?php echo $statusColor; ?> py-1 px-3 rounded-full text-xs">
                                    <?php echo htmlspecialchars($order['status']); ?>
                                </span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <div class="flex item-center">
                                    <a href="edit.php?id=<?php echo $order['id']; ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded mr-2 transition duration-200">Edit</a>
                                    <a href="delete.php?id=<?php echo $order['id']; ?>" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded transition duration-200" onclick="return confirm('Are you sure you want to delete this order?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="py-3 px-6 text-center text-gray-500">No orders found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</body>
</html>
