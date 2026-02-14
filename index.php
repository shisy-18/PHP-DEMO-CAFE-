<?php $page = "HOME"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHI'SY Cafe - Beverages</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="drinks">
<?php include 'navbar.php'; ?>
<main class="container">
    <h2 class="title">Beverage Menu</h2>
    <section class="section">
        <h3 class="title">Cafe Classics</h3>
        <div class="item">
            <div class="item-header">
                <span>MATCHA LATTE</span>
                <span class="price">₱145.00</span>
            </div>
            <p class="caption">Sweetened matcha with milk</p>
        </div>
        <div class="item">
            <div class="item-header">
                <span>SPANISH LATTE</span>
                <span class="price">₱145.00</span>
            </div>
            <p class="caption">Espresso and condensed milk</p>
        </div>
        <div class="item">
            <div class="item-header">
                <span>NATIVE CHOCOLATE</span>
                <span class="price">₱145.00</span>
            </div>
            <p class="caption">Thick chocolate made from local choco beans</p>
        </div>
    </section>
    <section class="section">
        <h3 class="title">Original Blends</h3>
        <div class="item">
            <div class="item-header">
                <span>ESPRESSO</span>
                <span class="price">₱120.00</span>
            </div>
            <p class="caption">Rich and caramelly</p>
        </div>
        <div class="item">
            <div class="item-header">
                <span>AMERICANO</span>
                <span class="price">₱120.00</span>
            </div>
            <p class="caption">Espresso with hot water</p>
        </div>
    </section>

</main>
<footer class="footer">
     <div class="col">
            <h3>Contact Us</h3>
            <a href="https://www.facebook.com/cangshisy" target="_blank">Facebook</a><br>
            <a href="https://www.instagram.com/cangshisy" target="_blank">Instagram</a><br>
            <a href="https://github.com/shisy-18" target="_blank">GitHub</a>
        </div>
         <div class="bottom">
            <h3>Shisy Café</h3>
            <p>Serving warmth, comfort, and coffee since 2025.</p>
        © <?php echo date("Y"); ?> Shisy Café | All Rights Reserved
    </div>
    </footer>
</body>
</html>
