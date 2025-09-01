<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>viewproduct</title>
</head>
<body>
    <h2>Submitted Product</h2>

    <label>Product Name: 
        <?php echo htmlspecialchars($_POST["product_name"]); ?>
    </label><br>

    <label>Category: 
        <?php echo htmlspecialchars($_POST["category"]); ?>
    </label><br>

    <label>Price (₱): 
        <?php echo number_format((float)$_POST["price"], 2); ?>
    </label><br>

    <label>Stock Quantity: 
        <?php echo htmlspecialchars($_POST["stock_quantity"]); ?>
    </label><br>

    <label>Expiration Date: 
        <?php echo htmlspecialchars(date("M-d-Y", strtotime($_POST["expiration_date"]))); ?>
    </label><br>

    <label>Status: 
        <?php echo htmlspecialchars($_POST["status"]); ?>
    </label><br>

    
</body>
</html>