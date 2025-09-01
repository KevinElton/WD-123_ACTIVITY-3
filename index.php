<?php
$product_name = "";
$category = "";
$price = "";
$stock_quantity = "";
$expiration_date = "";
$status = "";
$product_name_error = "";
$category_error = "";
$price_error = "";
$stock_error = "";
$expiration_date_error = "";
$status_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = trim(htmlspecialchars($_POST["product_name"]));
    if (empty($product_name)) {
        $product_name_error = "Product name is required";
    }

    $category = trim(htmlspecialchars($_POST["category"]));
    if (empty($category)) {
        $category_error = "Category is required";
    }

    $price = trim($_POST["price"]);
    if (empty($price)) {
        $price_error = "Price is required";
    } elseif (!is_numeric($price)) {
        $price_error = "Price must be a number";
    } elseif ($price == 0) {
        $price_error = "Price cannot be zero";
    }

    $stock_quantity = trim($_POST["stock_quantity"]);
    if (empty($stock_quantity)) {
        $stock_error = "Stock is required";
    } elseif (!is_numeric($stock_quantity)) {
        $stock_error = "Stock must be a number";
    } elseif ($stock_quantity < 0) {
        $stock_error = "Stock cannot be negative";
    }

    $expiration_date = $_POST["expiration_date"];
    if (empty($expiration_date)) {
        $expiration_date_error = "Expiration date is required";
    } elseif (strtotime($expiration_date) < strtotime(date("Y-m-d"))) {
        $expiration_date_error = "Expiration date cannot be in the past";
    }

    $status = isset($_POST["status"]) ? $_POST["status"] : "";
    if (empty($status)) {
        $status_error = "Status is required";
    }

    if (empty($product_name_error) && empty($category_error) && empty($price_error) && 
        empty($stock_error) && empty($expiration_date_error) && empty($status_error)) {
        
        header("Location: redirect.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Styled Product Form</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Product Form</h2>
        <form action="" method="post">
            
            <label>Product Name:</label>
            <input type="text" name="product_name" value="<?php echo $product_name; ?>">
            <p class="error"><?php echo $product_name_error; ?></p>

            <label>Category:</label>
            <select name="category">
                <option value="">--Select--</option>
                <option value="Category A" <?php if($category=="Category A") echo "selected"; ?>>Category A</option>
                <option value="Category B" <?php if($category=="Category B") echo "selected"; ?>>Category B</option>
                <option value="Category C" <?php if($category=="Category C") echo "selected"; ?>>Category C</option>
            </select>
            <p class="error"><?php echo $category_error; ?></p>

            <label>Price:</label>
            <input type="number" step="0.01" name="price" value="<?php echo $price; ?>">
            <p class="error"><?php echo $price_error; ?></p>

            <label>Stock Quantity:</label>
            <input type="number" name="stock_quantity" value="<?php echo $stock_quantity; ?>">
            <p class="error"><?php echo $stock_error; ?></p>

            <label>Expiration Date:</label>
            <input type="date" name="expiration_date" value="<?php echo $expiration_date; ?>">
            <p class="error"><?php echo $expiration_date_error; ?></p>

            <label>Status:</label>
            <input type="radio" name="status" value="active" <?php if($status=="active") echo "checked"; ?>> Active
            <input type="radio" name="status" value="inactive" <?php if($status=="inactive") echo "checked"; ?>> Inactive
            <p class="error"><?php echo $status_error; ?></p>

            <input type="submit" class="btn-submit" value="Submit">

            <!-- 
    The POST method sends form data inside the HTTP request body, so the values don’t appear in the browser’s address bar. 
    On the other hand, the GET method attaches the form values to the URL as query strings (e.g., ?field=value).  

    Key points:
    - GET: Data is visible in the URL, can be bookmarked or shared, but has size limits and is less private.  
    - POST: Data is hidden from the URL, safer for sensitive input, and allows larger amounts of data to be sent.  
    -->
        </form>
    </div>
</body>
</html>
