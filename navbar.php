<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$menuItems = [
    ['name' => 'Home', 'href' => 'index.php', 'pages' => ['index.php']],
    ['name' => 'Shop', 'href' => 'shop.php', 'pages' => ['shop.php', 'sproduct.php']],
    ['name' => 'Blog', 'href' => 'blog.php', 'pages' => ['blog.php']],
    ['name' => 'About Us', 'href' => 'about.php', 'pages' => ['about.php']],
    ['name' => 'Contact Us', 'href' => 'contact.php', 'pages' => ['contact.php']],
];

$iconItems = [
    ['name' => '<i class="far fa-shopping-bag"></i>', 'href' => 'cart.php', 'pages' => ['cart.php']],
    ['name' => '<i class="fa fa-user-circle" aria-hidden="true"></i>', 'href' => 'profile.php', 'pages' => ['profile.php']]
];
?>

<section id="header">
    <a href="#"><img src="img/logo.png" class="logo" alt="Logo"></a>
    <div>
        <ul id="navbar">
            <?php foreach ($menuItems as $item):
                $activeClass = in_array($currentPage, $item['pages']) ? 'active' : '';
            ?>
                <li><a class="<?= $activeClass ?>" href="<?= $item['href'] ?>"><?= $item['name'] ?></a></li>
            <?php endforeach; ?>

            <?php foreach ($iconItems as $icon):
                $activeClass = in_array($currentPage, $icon['pages']) ? 'active-icon' : '';
            ?>
                <li><a class="<?= $activeClass ?>" href="<?= $icon['href'] ?>"><?= $icon['name'] ?></a></li>
            <?php endforeach; ?>
            <a href="#" id="close"><i class="far fa-times" aria-hidden="true"></i></a>
        </ul>
    </div>
    <div id="mobile">
        <a href="cart.php"><i class="far fa-shopping-bag"></i></a>
        <i id="bar" class="fas fa-outdent" aria-hidden="true"></i>
    </div>
</section>