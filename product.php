<?php

include_once 'config/db.php';

$search = $_GET['search'] ?? '';
$filter = $_GET['category'] ?? '';

$param = [];
$whereClauses = ["1 = 1"];

if($search !==''){
    $whereClauses[]="(product_name LIKE :search OR description LIKE :search)";
    $param[':search'] = "%$search%";
}
// SELECT * FROM products WHERE name LIKE '%search%'

if($filter !==""){
    $whereClauses[]="category_id = :cat_id";
    $param[':cat_id'] = $filter;
}
// SELECT * FROM products WHERE CategoryId = :cat_id;

$whereSQL = implode(' AND ', $whereClauses);

$sql = "SELECT p.*,(SELECT image_Url FROM ProductImages WHERE product_id = p.product_id LIMIT 1) as MainImage FROM Products p WHERE $whereSQL ORDER BY p.create_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($param);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM Category") ->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce || <?php echo htmlspecialchars($_GET['productName'] ?? ''); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
    <style>
    /* 商品卡片动画 */
    .product-card {
        transition: all 0.3s ease;
        border-radius: 12px;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    /* 图片缩放效果 */
    .product-img {
        height: 220px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-img {
        transform: scale(1.05);
    }

    /* 按钮优化 */
    .btn-outline-success {
        border-radius: 8px;
    }

    .btn-outline-success:hover {
        background-color: #198754;
        color: white;
    }

    /* Sidebar */
    aside .card {
        border-radius: 12px;
    }

    .list-group-item {
        border: none;
        transition: 0.2s;
    }

    .list-group-item:hover {
        background-color: #f0f2f5;
    }
    </style>
<body>
    <?php include 'layout/nav.php'; ?>
    <div class="container mt-4">
        <div class="row">
            <aside class="col-md-3">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white fw-bold border-0">
                        🧩 Categories
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="product.php" class="list-group-item list-group-item-action <?= empty($filter) ? 'active' : '' ?>">All Categories</a>
                        <?php foreach ($categories as $category): ?>
                            <a href="product.php?category=<?= $category['category_id'] ?>" class="list-group-item list-group-item-action <?= $filter === $category['category_id'] ? 'active' : '' ?>">
                                <?= htmlspecialchars($category['category_name']) ?>
                            </a>
                        <!--
                        <a href="product.php?category=123qwe">Category Name</a>    
                        
                        -->
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>

             <main class="col-md-9">
                <div class="mb-4">
                    <h4 class="fw-bold">
                        <?= htmlspecialchars($filter ? $categories[array_search($filter, array_column($categories, 'category_id'))]['category_name'] : 'All Products') ?>
                    </h4>
                    <span class="text-muted"><?= count($products) ?> products</span>
                </div>

                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php if(empty($products)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-search fs-1 text-muted"></i>
                            <p class="mt-2">No products found.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($products as $product): ?>
                            <div class="col">
                                <a href="product_details.php?id=<?= $product['product_id'] ?>" class="text-decoration-none text-dark">
                                    <div class="card h-100 shadow-sm border-0 product-card">
                                        <div class="overflow-hidden rounded-top">
                                            <img src="<?= $product['MainImage'] ?: 'asset/image/no-image.jpg' ?>" 
                                                class="card-img-top product-img" 
                                                alt="<?= htmlspecialchars($product['product_name']) ?>">
                                        </div>

                                        <div class="card-body">
                                            <h6 class="card-title fw-semibold text-truncate">
                                                <?= htmlspecialchars($product['product_name']) ?>
                                            </h6>

                                            <p class="text-success fw-bold mb-1">
                                                RM <?= number_format($product['price'], 2) ?>
                                            </p>

                                            <p class="text-muted small mb-2">
                                                Stock: <?= $product['stock_quantity'] ?>
                                            </p>

                                            <button class="btn btn-outline-success w-100 btn-sm">
                                                View Details
                                            </button>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
             </main>
        </div>
    </div>
</body>
</html>