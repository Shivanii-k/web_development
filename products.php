<?php
session_start();
include("../config/db.php");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";

// Initialize variables
$edit_id = "";
$product_name = "";
$category_id = "";
$brand_id = "";
$price = "";
$stock = "";
$description = "";
$edit_image = "";
$error_message = "";
$success_message = "";

// Check for session messages
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

// Fetch categories & brands for form
$categories_for_form = mysqli_query($conn, "SELECT * FROM categories");
$brands_for_form = mysqli_query($conn, "SELECT * FROM brands");

// Add Product
if (isset($_POST['add'])) {
    $product_name = trim($_POST['product_name']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : NULL;
    $brand_id = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : NULL;
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = trim($_POST['description']);

    // Validation: At least one of category or brand must be selected
    if ($category_id === NULL && $brand_id === NULL) {
        $_SESSION['error_message'] = "Please select at least one category or brand.";
    } else {
        // Validate image
        $image = $_FILES['product_image']['name'];
        $temp = $_FILES['product_image']['tmp_name'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif','image/avif'];
        if (!in_array($_FILES['product_image']['type'], $allowed_types)) {
            $_SESSION['error_message'] = "Invalid image type. Only JPG, PNG, GIF,AVIF, WEBP allowed.";
        } elseif (!is_dir("../image")) {
            mkdir("../image", 0755, true);
        } elseif (!move_uploaded_file($temp, "../image/" . $image)) {
            $_SESSION['error_message'] = "Image upload failed.";
        } else {
            // Use prepared statement
            $stmt = mysqli_prepare($conn, "INSERT INTO products (product_name, category_id, brand_id, price, stock, description, product_image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                $_SESSION['error_message'] = "Prepare failed: " . mysqli_error($conn);
            } else {
                mysqli_stmt_bind_param($stmt, "siiidss", $product_name, $category_id, $brand_id, $price, $stock, $description, $image);
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION['success_message'] = "Product is added.";  // Set in session
                } else {
                    $_SESSION['error_message'] = "Failed to add product: " . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
    header("Location: products.php");
    exit();
}

// Delete Product
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Removed image deletion code
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
    if (!$stmt) {
        $_SESSION['error_message'] = "Prepare failed: " . mysqli_error($conn);
    } else {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_message'] = "Product deleted.";
        } else {
            $_SESSION['error_message'] = "Failed to delete product.";
        }
        mysqli_stmt_close($stmt);
    }
    header("Location: products.php");
    exit();
}

// Load Product for Edit
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
    if (!$stmt) {
        $error_message = "Prepare failed: " . mysqli_error($conn);
    } else {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
            $product_name = $row['product_name'];
            $category_id = $row['category_id'];
            $brand_id = $row['brand_id'];
            $price = $row['price'];
            $stock = $row['stock'];
            $description = $row['description'];
            $edit_image = $row['product_image'];
        }
        mysqli_stmt_close($stmt);
    }
}

// Update Product
if (isset($_POST['update'])) {
    $id = (int)$_POST['edit_id'];
    $product_name = trim($_POST['product_name']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : NULL;
    $brand_id = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : NULL;
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = trim($_POST['description']);

    // Validation: At least one of category or brand must be selected
    if ($category_id === NULL && $brand_id === NULL) {
        $_SESSION['error_message'] = "Please select at least one category or brand.";
    } else {
        $image_updated = false;
        if ($_FILES['product_image']['name'] != "") {
            $image = $_FILES['product_image']['name'];
            $temp = $_FILES['product_image']['tmp_name'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($_FILES['product_image']['type'], $allowed_types)) {
                $_SESSION['error_message'] = "Invalid image type.";
            } elseif (!move_uploaded_file($temp, "../image/" . $image)) {
                $_SESSION['error_message'] = "Image upload failed.";
            } else {
                $image_updated = true;
            }
        }

        if (!isset($_SESSION['error_message'])) {
            if ($image_updated) {
                $stmt = mysqli_prepare($conn, "UPDATE products SET product_name=?, category_id=?, brand_id=?, price=?, stock=?, description=?, product_image=? WHERE id=?");
                if (!$stmt) {
                    $_SESSION['error_message'] = "Prepare failed: " . mysqli_error($conn);
                } else {
                    mysqli_stmt_bind_param($stmt, "siiidssi", $product_name, $category_id, $brand_id, $price, $stock, $description, $image, $id);
                }
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE products SET product_name=?, category_id=?, brand_id=?, price=?, stock=?, description=? WHERE id=?");
                if (!$stmt) {
                    $_SESSION['error_message'] = "Prepare failed: " . mysqli_error($conn);
                } else {
                    mysqli_stmt_bind_param($stmt, "siiidsi", $product_name, $category_id, $brand_id, $price, $stock, $description, $id);
                }
            }
            if (!isset($_SESSION['error_message']) && mysqli_stmt_execute($stmt)) {
                $_SESSION['success_message'] = "Product updated.";
            } elseif (!isset($_SESSION['error_message'])) {
                $_SESSION['error_message'] = "Failed to update product.";
            }
            if (isset($stmt)) mysqli_stmt_close($stmt);
        }
    }
    header("Location: products.php");
    exit();
}

// Fetch all products with categories & brands
$result = mysqli_query($conn, "
    SELECT products.*, categories.category_name, brands.brand_name 
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    LEFT JOIN brands ON products.brand_id = brands.id
    ORDER BY products.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI'; background: #f1f8f4; }
        .navbar { height: 65px; background: #2e7d32; color: #fff; display: flex; justify-content: space-between; align-items: center; padding: 0 30px; }
        .wrapper { display: flex; }
        .sidebar { width: 230px; background: #1b5e20; min-height: calc(100vh - 65px); padding-top: 20px; }
        .sidebar a { display: block; padding: 14px 20px; color: #fff; text-decoration: none; }
        .sidebar a:hover { background: #2e7d32; }
        .main { flex: 1; padding: 40px; }
        h2 { color: #2e7d32; }
        .form-box { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        input, select, textarea { padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 6px; width: 250px; }
        textarea { height: 80px; }
        button { padding: 10px 15px; border: none; border-radius: 6px; cursor: pointer; color: #fff; }
        .add-btn { background: #2e7d32; }
        .update-btn { background: #1565c0; }
        .delete-btn { background: #c62828; padding: 5px 10px; color: #fff; text-decoration: none; border-radius: 5px; }
        .edit-btn { background: #1565c0; padding: 5px 10px; color: #fff; text-decoration: none; border-radius: 5px; }
        table { width: 100%; background: #fff; border-collapse: collapse; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        th { background: #2e7d32; color: #fff; padding: 12px; }
        td { padding: 10px; text-align: center; border-bottom: 1px solid #eee; }
        img { width: 70px; height: 70px; object-fit: contain; }
        .message { padding: 10px; margin-bottom: 10px; border-radius: 5px; }
        .error { background: #ffebee; color: #c62828; }
        .success { background: #e8f5e8; color: #2e7d32; }
    </style>
</head>
<body>
    <div class="navbar">
        <h3>🌿 Martigo Admin</h3>
        <div>Welcome <?php echo htmlspecialchars($admin_name); ?></div>
    </div>

    <div class="wrapper">
        <div class="sidebar">
            <a href="dashboard.php">Dashboard</a>
            <a href="categories.php">Categories</a>
            <a href="brands.php">Brands</a>
            <a href="products.php">Products</a>
            <a href="contact_messages.php">Messages</a>
            <a href="admin_feedback.php">Customer Feedback</a>
            <a href="orders.php">Orders</a>
            <a href="logout.php">Logout</a>
        </div>

        <div class="main">
            <h2>Manage Products</h2>

            <?php if ($error_message): ?>
                <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            <?php if ($success_message): ?>
                <div class="message success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <div class="form-box">
                <form method="POST" enctype="multipart/form-data">
                    <input type="text" name="product_name" value="<?php echo htmlspecialchars($product_name); ?>" placeholder="Product Name" required><br>

                    <select name="category_id">
                        <option value="">Select Category (Optional)</option>
                        <?php
                        mysqli_data_seek($categories_for_form, 0);
                        while ($c = mysqli_fetch_assoc($categories_for_form)) {
                        ?>
                            <option value="<?php echo $c['id']; ?>" <?php if ($category_id == $c['id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($c['category_name']); ?>
                            </option>
                        <?php } ?>
                    </select><br>

                    <select name="brand_id">
                        <option value="">Select Brand (Optional)</option>
                        <?php
                        mysqli_data_seek($brands_for_form, 0);
                        while ($b = mysqli_fetch_assoc($brands_for_form)) {
                        ?>
                            <option value="<?php echo $b['id']; ?>" <?php if ($brand_id == $b['id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($b['brand_name']); ?>
                            </option>
                        <?php } ?>
                    </select><br>

                    <input type="number" name="price" value="<?php echo htmlspecialchars($price); ?>" placeholder="Price" step="0.01" required><br>
                    <input type="number" name="stock" value="<?php echo htmlspecialchars($stock); ?>" placeholder="Stock" required><br>

                    <textarea name="description" placeholder="Description"><?php echo htmlspecialchars($description); ?></textarea><br>

                    <input type="file" name="product_image" <?php echo ($edit_id == "") ? "required" : ""; ?>><br>

                    <?php if ($edit_image != "") { ?>
                        <img src="../image/<?php echo htmlspecialchars($edit_image); ?>" style="width:100px;height:100px;object-fit:contain;">
                    <?php } ?>

                    <?php if ($edit_id == "") { ?>
                        <button type="submit" name="add" class="add-btn">Add Product</button>
                    <?php } else { ?>
                        <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
                        <button type="submit" name="update" class="update-btn">Update Product</button>
                    <?php } ?>
                </form>
            </div>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php if ($row['product_image'] != "") { ?><img src="../image/<?php echo htmlspecialchars($row['product_image']); ?>"><?php } ?></td>
                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['brand_name'] ?? 'N/A'); ?></td>
                        <td>₹<?php echo htmlspecialchars($row['price']); ?></td>
                        <td><?php echo htmlspecialchars($row['stock']); ?></td>
                        <td>
                            <a href="?edit=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                            <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>