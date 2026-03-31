<?php include 'db.php';
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        $u = $_POST['user'];
        $p = password_hash($_POST['pass'], PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (username, password) VALUES ('$u', '$p')");
        $error = "REGISTRATION SUCCESSFUL. LOGIN NOW.";
    } else {
        $u = $_POST['user'];
        $res = $conn->query("SELECT * FROM users WHERE username = '$u'");
        $user = $res->fetch_assoc();
        if ($user && password_verify($_POST['pass'], $user['password'])) {
            $_SESSION['user'] = $u;
            header("Location: index.php");
        } else { $error = "ACCESS DENIED."; }
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="custom-cursor"></div>
    <div style="display:flex; justify-content:center; align-items:center; height:100vh;">
        <div style="border: 5px solid #fff; padding: 50px; background:#000; width: 400px;">
            <h1 class="glitch" style="font-size: 3rem;">AUTHENTICATE</h1>
            <p style="color:#ff0"><?= $error ?></p>
            <form method="POST">
                <input type="text" name="user" placeholder="USERNAME" style="width:100%; margin: 10px 0;">
                <input type="password" name="pass" placeholder="PASSWORD" style="width:100%; margin: 10px 0;">
                <button name="login" style="width:100%; background:#fff; color:#000; padding:10px; margin-top:20px;">LOGIN</button>
                <button name="register" style="width:100%; background:#000; color:#fff; padding:10px; margin-top:10px;">SIGN UP</button>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>