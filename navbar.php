<?php
if (!isset($page))  $page = "";
?>
<link rel="stylesheet" href="assets/css/navbar.css">

<header class="navbar">
    <div class="nav-inner">
        <div class="brand">
            <img src="assets/images/logo.png" alt="logo image" class="logo-img">
            SHI'SY CAFE
        </div>

        <ul class="links">
            <li>
                <a href="index.php" class="<?php echo ($page == 'HOME') ? 'active' : ''; ?>">Home</a>
            </li>
            <li>
                <a href="about.php" class="<?php echo ($page == 'ABOUT') ? 'active' : ''; ?>">About</a>
            </li>
            <li>
                <a href="contact.php" class="<?php echo ($page == 'CONTACT') ? 'active' : ''; ?>">Contact</a>
            </li>
        </ul>
    </div>
</header>
