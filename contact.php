<?php $page = "CONTACT"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHI'SY Cafe - Contact</title>
    <link rel="stylesheet" href="assets/css/contact.css">
</head>
<body>

<?php include 'navbar.php'; ?>
<main class="container">
    <h2 class="title">Contact Us</h2>

    <section class="section">
        <div class="box">
            <form class="form">
                <input type="text" placeholder="Your Name" required>
                <input type="email" placeholder="Your Email" required>
                <textarea rows="5" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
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