<?php
include_once 'config/db.php';

// Get product ID from URL
$product_id = $_GET['id'] ?? null;

if (!$product_id) {
    die("Product not found.");
}

// Fetch product
$sql = "SELECT * FROM Products WHERE product_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $product_id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

// Fetch product images
$imgStmt = $pdo->prepare("SELECT * FROM ProductImages WHERE product_id = :id");
$imgStmt->execute([':id' => $product_id]);
$images = $imgStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['product_name']) ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'layout/nav.php'; ?>

<div class="container mt-5">
    <div class="row">

        <!-- LEFT: Product Images -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <img id="mainImage"
                     src="<?= $images[0]['image_Url'] ?? 'asset/image/no-image.jpg' ?>"
                     class="img-fluid rounded"
                     style="height:400px; object-fit:cover;">
            </div>

            <!-- Thumbnail Images -->
            <div class="d-flex mt-3 gap-2">
                <?php foreach ($images as $img): ?>
                    <img src="<?= $img['image_Url'] ?>"
                         class="img-thumbnail"
                         style="width:80px; height:80px; object-fit:cover; cursor:pointer;"
                         onclick="changeImage(this)">
                <?php endforeach; ?>
            </div>
        </div>

        <!-- RIGHT: Product Info -->
        <div class="col-md-6">
            <p class="text-success fw-bold">
                <?= $product['stock_quantity'] > 0 ? '● In Stock' : 'Out of Stock' ?>
            </p>

            <h2><?= htmlspecialchars($product['product_name']) ?></h2>

            <h4 class="text-success">RM <?= number_format($product['price'], 2) ?></h4>

            <p class="text-muted">
                Available Quantity: <?= $product['stock_quantity'] ?>
            </p>

            <hr>

            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

            <!-- Quantity + Add to Cart -->
            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1"
                           max="<?= $product['stock_quantity'] ?>"
                           class="form-control w-25">
                </div>
                <button type="submit" class="btn btn-success">
                    🛒 Buy Now
                </button>
            </form>
            <form action="cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

                <div class="mb-3">
                    <!-- <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1"
                           max="<?= $product['stock_quantity'] ?>"
                           class="form-control w-25"> -->
                </div>
                <button type="submit" class="btn btn-success">
                    🛒 Add to Cart
                </button>
            </form>
        </div>

    </div>
</div>

<script>
function changeImage(img) {
    document.getElementById('mainImage').src = img.src;
}
</script>

</body>
</html>