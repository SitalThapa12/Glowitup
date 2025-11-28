<?php
include_once('includes/dbconnection.php');

// Get search and category filter input
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';


$query = "SELECT * FROM tblproduct WHERE 1";
$params = [];
$types = '';

if (!empty($search)) {
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}
if (!empty($category)) {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}

$stmt = $con->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Function to compute cosine similarity between two vectors
function cosineSimilarity($vec1, $vec2) {
    $dotProduct = 0.0;
    $norm1 = 0.0;
    $norm2 = 0.0;
    foreach ($vec1 as $key => $value) {
        if (isset($vec2[$key])) {
            $dotProduct += $value * $vec2[$key];
            $norm1 += $value * $value;
            $norm2 += $vec2[$key] * $vec2[$key];
        }
    }
    $norm1 = sqrt($norm1);
    $norm2 = sqrt($norm2);
    if ($norm1 == 0 || $norm2 == 0) return 0.0;
    return $dotProduct / ($norm1 * $norm2);
}

// Function to get similar products based on content
function getSimilarProducts($productId, $products, $limit = 3) {
    try {
        // Step 1: Find current product
        $currentProduct = null;
        foreach ($products as $product) {
            if ($product['id'] == $productId) {
                $currentProduct = $product;
                break;
            }
        }
        if (!$currentProduct) return [];

        // Step 2: Create product data array
        $productData = [];
        foreach ($products as $product) {
            $productData[] = [
                'id' => $product['id'],
                'text' => strtolower($product['category'] . ' ' . $product['name'] . ' ' . $product['description']),
                'price' => floatval($product['price'])
            ];
        }

        // Step 3: TF-IDF-like computation
        $allWords = [];
        foreach ($productData as $data) {
            $words = array_unique(array_filter(explode(' ', preg_replace('/[^\w]/', ' ', $data['text']))));
            $allWords = array_merge($allWords, $words);
        }
        $allWords = array_unique($allWords);

        // Compute document frequency (DF) for each word
        $docCount = count($productData);
        $docFreq = array_fill_keys($allWords, 0);
        foreach ($productData as $data) {
            $words = array_unique(array_filter(explode(' ', preg_replace('/[^\w]/', ' ', $data['text']))));
            foreach ($words as $word) {
                $docFreq[$word]++;
            }
        }

        // Compute TF-IDF vectors
        $tfidfVectors = [];
        foreach ($productData as $index => $data) {
            $words = array_filter(explode(' ', preg_replace('/[^\w]/', ' ', $data['text'])));
            $wordCount = array_count_values($words);
            $totalWords = count($words);
            $vector = [];
            foreach ($allWords as $word) {
                $tf = isset($wordCount[$word]) ? $wordCount[$word] / $totalWords : 0;
                $idf = $docFreq[$word] > 0 ? log($docCount / $docFreq[$word]) : 0;
                $vector[$word] = $tf * $idf;
            }
            $tfidfVectors[$index] = $vector;
        }

        // Step 4: Normalize prices
        $prices = array_column($productData, 'price');
        $minPrice = min($prices);
        $maxPrice = max($prices);
        $priceRange = $maxPrice - $minPrice;
        $normalizedPrices = array_map(function($price) use ($minPrice, $priceRange) {
            return $priceRange > 0 ? ($price - $minPrice) / $priceRange : 0;
        }, $prices);

        // Step 5: Combine TF-IDF and normalized price
        $featureVectors = [];
        foreach ($productData as $index => $data) {
            $vector = $tfidfVectors[$index];
            $vector['price'] = $normalizedPrices[$index];
            $featureVectors[$index] = $vector;
        }

        // Step 6: Compute cosine similarity
        $targetIndex = array_search($productId, array_column($productData, 'id'));
        $simScores = [];
        foreach ($featureVectors as $index => $vector) {
            if ($index == $targetIndex) continue;
            $similarity = cosineSimilarity($featureVectors[$targetIndex], $vector);
            $simScores[] = ['index' => $index, 'score' => $similarity];
        }

        // Step 7: Sort by similarity
        usort($simScores, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Step 8: Get top similar products
        $recommendedIds = array_slice(array_column($simScores, 'index'), 0, $limit);
        $similarProducts = [];
        foreach ($recommendedIds as $index) {
            $productIndex = array_search($productData[$index]['id'], array_column($products, 'id'));
            if ($productIndex !== false) {
                $similarProducts[] = $products[$productIndex];
            }
        }

        return $similarProducts;
    } catch (Exception $e) {
        error_log("Error in recommendation logic: " . $e->getMessage());
        return [];
    }
}

// Highly Recommended Products
$recommendedQuery = "SELECT * FROM tblproduct WHERE purchase_count >= 10 ORDER BY purchase_count DESC LIMIT 6";
$recommendedResult = $con->query($recommendedQuery);
$recommendedProducts = $recommendedResult->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - GlowItUp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .product-card { width: 300px; height: 450px; display: flex; flex-direction: column; justify-content: space-between; }
        .product-img { max-height: 200px; object-fit: cover; width: 100%; }
        .product-title, .product-description, .product-price { max-height: 40px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .hover-shadow:hover { box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15); }
        .product-link:hover { text-decoration: underline; color: #28a745; }
    </style>
</head>
<body>
<?php include_once('includes/header.php'); ?>

<section class="w3l-inner-banner-main">
    <div class="about-inner services">
        <div class="container">
            <section class="search-section text-center">
                <div class="main-titles-head">
                    <h3 class="header-name">Products</h3><br>
                </div>
                <form method="GET" action="" class="form-inline justify-content-center">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Search for products..." value="<?php echo htmlspecialchars($search); ?>">
                    <select name="category" class="form-control mr-2">
                        <option value="">All Categories</option>
                        <?php
                        $catQuery = "SELECT DISTINCT category FROM tblproduct WHERE category IS NOT NULL";
                        $catResult = mysqli_query($con, $catQuery);
                        while ($catRow = mysqli_fetch_array($catResult)) {
                            $selected = (isset($_GET['category']) && $_GET['category'] == $catRow['category']) ? 'selected' : '';
                            echo "<option value='{$catRow['category']}' $selected>{$catRow['category']}</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </section>
        </div>
    </div>
    <div class="breadcrumbs-sub">
        <div class="container">   
            <ul class="breadcrumbs-custom-path">
                <li class="right-side propClone">
                    <a href="index.php" class="">Home <span class="fa fa-angle-right" aria-hidden="true"></span></a>
                </li>
                <li class="active">Products</li>
            </ul>
        </div>
    </div>
</section>

<div class="container">
    <div class="row">
        <?php foreach ($products as $product) { ?>
            <div class="col-md-4 mb-4">
                <div class="product-card card">
                    <img src="admin/images/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="card-body text-center">
                        <h5 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="product-price text-danger">RS. <?php echo htmlspecialchars($product['price']); ?></p>
                        <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                        <button class="btn btn-success btn-add-to-cart"
                            data-name="<?php echo htmlspecialchars($product['name']); ?>"
                            data-price="<?php echo htmlspecialchars($product['price']); ?>"
                            data-image="<?php echo htmlspecialchars($product['image']); ?>"
                            data-id="<?php echo htmlspecialchars($product['id']); ?>">Add to Cart</button>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- Similar Products Only Section -->
    <?php 
    $similarDisplayed = 0;
    foreach ($products as $product) {
        if ($similarDisplayed >= 1) break; // Only once
        $similar = getSimilarProducts($product['id'], $products, 3);
        if (!empty($similar)) { ?>
            <h4 class="mt-5">Similar Products Only</h4>
            <div class="row">
                <?php foreach ($similar as $simProduct) { ?>
                    <div class="col-md-4 mb-3">
                        <div class="card product-card">
                            <img src="admin/images/<?php echo htmlspecialchars($simProduct['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($simProduct['name']); ?>">
                            <div class="card-body text-center">
                                <h6 class="product-title"><?php echo htmlspecialchars($simProduct['name']); ?></h6>
                                <p class="product-price">RS. <?php echo htmlspecialchars($simProduct['price']); ?></p>
                                <button class="btn btn-sm btn-outline-success btn-add-to-cart"
                                    data-name="<?php echo htmlspecialchars($simProduct['name']); ?>"
                                    data-price="<?php echo htmlspecialchars($simProduct['price']); ?>"
                                    data-image="<?php echo htmlspecialchars($simProduct['image']); ?>"
                                    data-id="<?php echo htmlspecialchars($simProduct['id']); ?>">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php
        }
        $similarDisplayed++;
    }
    ?>

    <!-- Highly Recommended Products -->
    <section class="text-center mt-5">
        <h3 class="font-weight-bold" style="color: #28a745;">Highly Recommended Products</h3>
        <div class="row justify-content-center">
            <?php foreach ($recommendedProducts as $recommendedProduct) { ?>
                <div class="col-md-4 mb-4 d-flex justify-content-center">
                    <div class="product-card card shadow-lg hover-shadow" style="border: 2px solid #28a745;">
                        <div class="position-relative">
                            <span class="badge badge-success position-absolute" style="top: 10px; left: 10px;">Highly Recommended</span>
                            <img src="admin/images/<?php echo htmlspecialchars($recommendedProduct['image']); ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($recommendedProduct['name']); ?>">
                        </div>
                        <div class="card-body text-center">
                            <h5 class="product-title"><?php echo htmlspecialchars($recommendedProduct['name']); ?></h5>
                            <p class="product-price text-success">RS. <?php echo htmlspecialchars($recommendedProduct['price']); ?></p>
                            <p class="product-description"><?php echo htmlspecialchars($recommendedProduct['description']); ?></p>
                            <button class="btn btn-success btn-add-to-cart"
                                    data-name="<?php echo htmlspecialchars($recommendedProduct['name']); ?>"
                                    data-price="<?php echo htmlspecialchars($recommendedProduct['price']); ?>"
                                    data-image="<?php echo htmlspecialchars($recommendedProduct['image']); ?>"
                                    data-id="<?php echo htmlspecialchars($recommendedProduct['id']); ?>">Add to Cart</button>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
</div>

<?php include_once('includes/footer.php'); ?>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$(document).ready(function () {
    function updateCartCount(count) {
        $('.cart-count').text(count);
    }

    $('.btn-add-to-cart').click(function () {
        const productName = $(this).data('name');
        const productPrice = $(this).data('price');
        const productImage = $(this).data('image');
        const productId = $(this).data('id');

        $.ajax({
            url: 'cart.php',
            type: 'POST',
            data: {
                action: 'add_to_cart',
                product_name: productName,
                product_price: productPrice,
                product_image: productImage,
                product_id: productId
            },
            dataType: 'json',
            success: function (response) {
                alert(response.message);
                if (response.success && response.cart_count !== undefined) {
                    updateCartCount(response.cart_count);
                }
            },
            error: function () {
                alert('An error occurred while adding the product to the cart.');
            }
        });
    });

    $.get('cart.php', function (data) {
        if (data.cart_count !== undefined) {
            updateCartCount(data.cart_count);
        }
    }, 'json');
});
</script>

</body>
</html>