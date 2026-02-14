<?php $page = "ABOUT"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHI'SY Cafe - About</title>
    <link rel="stylesheet" href="assets/css/about.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<main class="container">
    <h2 class="title">About SHI'SY Café</h2>

    <section class="about">
        <p>
            SHI'SY Café as founded in 2025 with one goal — to serve warmth,
            comfort, and high-quality coffee to every customer.
        </p>

        <p>
            We believe that coffee is more than just a drink. It’s a moment of
            relaxation, a space for conversations, and a place where memories are made.
        </p>

        <p>
            From our sweet Matcha Latte to our rich Espresso blends,
            every cup is crafted with passion and love.
        </p>
    </section>
     <h3 class="title">Our Café Gallery</h3>
    <div class="gallery">
        <img src="assets/images/pastry.png" alt="Pastry Display">
        <img src="assets/images/pic1.png" alt="Beverage Preparation">
        <img src="assets/images/pastry1.png" alt="PAstry Close-up">
        <img src="assets/images/pic2.png" alt="BEverage Close-up">
    </div>
</main>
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