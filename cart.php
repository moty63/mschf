<?php
include 'db.php';
// Fontos: a db.php-ban KELL lennie egy session_start(); sornak, 
// ha nincs, akkor írd ide a legelejére: session_start();

// --- 1. EGY TERMÉK TÖRLÉSE (X gomb) ---
if (isset($_GET['remove'])) {
    $key_to_remove = $_GET['remove'];
    if (isset($_SESSION['cart'][$key_to_remove])) {
        unset($_SESSION['cart'][$key_to_remove]);
    }
    // Újratöltés, hogy eltűnjön a paraméter az URL-ből
    header("Location: cart.php");
    exit;
}

// --- 2. KOSÁR TELJES ÜRÍTÉSE (Finalize Order utáni OK gomb) ---
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: index.php");
    exit;
}

// --- 3. TERMÉK HOZZÁADÁSA ---
if (isset($_POST['add_id'])) {
    $id = $_POST['add_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = $id;
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>CART - MSCHF</title>
</head>
<body>
    <div class="custom-cursor"></div>
    <div id="bg-container"></div>

    <header><h1 class="logo">YOUR TRASH</h1></header>
    <nav><a href="index.php" class="nav-btn">← BACK TO STORE</a></nav>

    <main style="padding: 40px; position: relative; z-index: 10;">
        <?php if(empty($_SESSION['cart'])): ?>
            <h1 style="font-size: 4rem; text-align:center;">EMPTY.</h1>
        <?php else: 
            $total = 0;
            // Végigmegyünk a kosáron
            foreach($_SESSION['cart'] as $key => $id): 
                // Biztonságos lekérdezés intval-al
                $p = $conn->query("SELECT * FROM products WHERE id = " . intval($id))->fetch_assoc();
                if($p):
                    $total += $p['price'];
            ?>
                <div style="display:flex; justify-content:space-between; border-bottom:2px solid #fff; padding:20px 0; font-size: 1.5rem;">
                    <span><?= htmlspecialchars($p['name']) ?></span>
                    <span>
                        $<?= number_format($p['price'], 0) ?> 
                        <a href="cart.php?remove=<?= $key ?>" style="color:red; margin-left:20px; text-decoration:none; border:1px solid red; padding:2px 10px;">[X]</a>
                    </span>
                </div>
            <?php endif; endforeach; ?>

            <div style="margin-top:40px; text-align:right;">
                <h2 style="font-size: 3rem;">TOTAL: $<?= number_format($total, 0) ?></h2>
                <button id="openModal" style="background:#ff0; color:#000; padding:20px 50px; font-weight:900; font-size:2rem; border:none; margin-top:20px; width:100%; cursor:none;">FINALIZE ORDER</button>
            </div>
        <?php endif; ?>
    </main>

    <div id="orderModal" class="modal">
        <div class="modal-content">
            <h1 style="font-size: 4rem; color: #ff0;">SUCCESS?</h1>
            <p style="margin: 20px 0; font-size: 1.2rem;">WE HAVE RECEIVED YOUR DATA. <br> WE WILL PROBABLY DO NOTHING WITH IT.</p>
            <button onclick="window.location.href='cart.php?clear=1'" style="background:#fff; color:#000; padding:15px 30px; border:none; font-weight:900; cursor:none;">OK, WHATEVER</button>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        const modal = document.getElementById("orderModal");
        const btn = document.getElementById("openModal");
        if(btn) {
            btn.onclick = () => { modal.style.display = "block"; }
        }

        // Bezárás, ha a modal mellé kattintasz (opcionális)
        window.onclick = (event) => {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>