<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>MSCHF STORE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="custom-cursor"></div>
    <div id="bg-container"></div> <header>
        <div style="display:flex; justify-content:space-between; align-items:center; padding: 0 20px;">
            <h1 class="logo">MSCHF</h1>
            
            <div class="auth-zone">
                <?php if(isset($_SESSION['user'])): ?>
                    <span>ID: <?= htmlspecialchars($_SESSION['user']) ?></span>
                    <a href="login.php?logout=1" class="nav-btn" style="color: #f00;">[LOGOUT]</a>
                <?php else: ?>
                    <a href="login.php" class="nav-btn">[LOGIN / REGISTER]</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="marquee"><span>DROP 104 • SOLD OUT • ERROR • <?= date("H:i:s") ?> • SYSTEM FAILURE •</span></div>
    </header>

    <nav>
        <form method="GET" style="display:flex; gap:10px; flex:1;">
            <input type="text" name="q" placeholder="SEARCH..." value="<?= $_GET['q'] ?? '' ?>" style="flex:1;">
            <select name="brand" onchange="this.form.submit()">
                <option value="">ALL BRANDS</option>
                <?php
                $brands = $conn->query("SELECT DISTINCT brand FROM products");
                while($b = $brands->fetch_assoc()) {
                    $sel = (isset($_GET['brand']) && $_GET['brand'] == $b['brand']) ? 'selected' : '';
                    echo "<option value='{$b['brand']}' $sel>{$b['brand']}</option>";
                }
                ?>
            </select>
        </form>
        <a href="cart.php" class="nav-btn">CART (<?= count($_SESSION['cart'] ?? []) ?>)</a>
    </nav>

    <main class="container">
        <?php
        $q = $conn->real_escape_string($_GET['q'] ?? '');
        $brand = $conn->real_escape_string($_GET['brand'] ?? '');
        $sql = "SELECT * FROM products WHERE name LIKE '%$q%' AND brand LIKE '%$brand%'";
        $res = $conn->query($sql);
        
        $items = [];
        while($row = $res->fetch_assoc()) { $items[] = $row; }

        $emptyCount = floor(count($items) / 10);
        $displayList = array_merge($items, array_fill(0, $emptyCount, null));
        shuffle($displayList);

        foreach($displayList as $p): 
            if($p === null): ?>
                <div class="card" style="border:none; background:transparent; pointer-events:none;"></div>
            <?php else: ?>
                <a href="product_detail.php?id=<?= $p['id'] ?>" class="card">
                    <img src="<?= $p['image'] ?>">
                    <div style="display:flex; justify-content:space-between; margin-top:15px;">
                        <h3><?= $p['name'] ?></h3>
                        <p class="price">$<?= $p['price'] ?></p>
                    </div>
                </a>
            <?php endif; 
        endforeach; ?>
    </main>

    <script src="script.js"></script>
</body>
</html>