<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex">
    <?php include '../includes/sidebar.php'; ?>
    <div class="flex-1 p-6">
    <div class="max-w-7xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Products</h1>
            <a href="create.php" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition duration-200">
                Add New Product
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">ID</th>
                        <th class="py-3 px-6 text-left">Image</th>
                        <th class="py-3 px-6 text-left">Name</th>
                        <th class="py-3 px-6 text-left">Price</th>
                        <th class="py-3 px-6 text-left">Qty</th>
                        <th class="py-3 px-6 text-left">Category</th>
                        <th class="py-3 px-6 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $product): ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 text-left whitespace-nowrap font-medium"><?php echo $product['id']; ?></td>
                            <td class="py-3 px-6 text-left">
                                <?php if (!empty($product['image'])): ?>
                                    <img src="../../<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image" class="h-12 w-12 object-cover rounded">
                                <?php else: ?>
                                    <span class="text-gray-400">No image</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($product['name']); ?></td>
                            <td class="py-3 px-6 text-left"><?php echo number_format($product['price']); ?></td>
                            <td class="py-3 px-6 text-left"><?php echo isset($product['quantity']) ? $product['quantity'] : 'N/A'; ?></td>
                            <td class="py-3 px-6 text-left">
                                <?php echo isset($category_map[$product['category_id']]) ? htmlspecialchars($category_map[$product['category_id']]) : 'Unknown'; ?>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <div class="flex item-center">
                                    <a href="edit.php?id=<?php echo $product['id']; ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded mr-2 transition duration-200">Edit</a>
                                    <a href="delete.php?id=<?php echo $product['id']; ?>" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded transition duration-200" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="py-3 px-6 text-center text-gray-500">No products found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</body>
</html>
