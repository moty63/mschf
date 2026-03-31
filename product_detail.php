<?php include 'db.php'; 
$id = $_GET['id'] ?? 1;
$p = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="custom-cursor"></div>
    <header>
        <a href="index.php" style="color:#fff; text-decoration:none"><h1 class="logo">MSCHF</h1></a>
    </header>

    <div class="product-detail-container">
        <div class="product-image">
            <img src="<?= $p['image'] ?>" style="width:100%; border: 3px solid #fff;">
        </div>
        <div class="product-info">
            <h2 style="font-size: 5rem; line-height: 0.9; margin-bottom: 20px;"><?= $p['name'] ?></h2>
            <p style="background: #ff0; color: #000; display: inline-block; padding: 5px; font-weight: bold;">
                BRAND: <?= $p['brand'] ?>
            </p>
            <div style="margin: 40px 0; font-size: 1.2rem; border-left: 5px solid #ff0; padding-left: 20px;">
                <?= $p['description'] ?? 'LIMITÁLT KIADÁS. NINCS VISSZATÉRÍTÉS.' ?>
            </div>
            <p style="font-size: 3rem; font-weight: 900;">$<?= $p['price'] ?></p>
            
            <form method="POST" action="cart.php">
                <input type="hidden" name="add_id" value="<?= $p['id'] ?>">
                <button type="submit" style="background:#ff0; color:#000; width:100%; padding:20px; font-weight:900; font-size:1.5rem; border:none; margin-top:20px; cursor:none">
                    ADD TO CART
                </button>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>