<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elvora</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />

    <link rel="stylesheet" href="style.css">

</head>

<body>
    <?php include "navbar.php"; ?>
    <section id="page-header">
        <h2>#let's_talk</h2>
        <p>LEAVE A MESSAGE, We love to hear from you</p>
    </section>
    <section class="section-p1" id="contact-details">
        <div class="details">
            <span>GET IN TOUCH</span>
            <h2>Visit one of our agency location or contact us today</h2>
            <h3>Head Office</h3>
            <div>
                <li>
                    <i class="fa fa-map" aria-hidden="true"></i>
                    <p>123, Main Street, New York, USA</p>
                </li>
                <li>
                    <i class="fa fa-phone" aria-hidden="true"></i>
                    <p>Phone: +1 123 456 7890</p>
                </li>
                <li>
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    <p>contact@gmail.com</p>
                </li>
                <li>
                    <i class="fa fa-clock" aria-hidden="true"></i>
                    <p>Monday - Friday: 9:00 AM - 5:00 PM</p>
                </li>
            </div>
        </div>
        <div class="map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.2241401325905!2d67.02825437540923!3d24.856193207741892!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33f003c99402b%3A0xd9f9cebf35e218ab!2sMarco%20Polo%20Handi%20Craft%20Garments!5e0!3m2!1sen!2s!4v1740124820127!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    <section id="form-details">
        <form action="">
            <span>LEAVE A MESSAGE</span>
            <h2>We love to hear you</h2>
            <input type="text" placeholder="Your Name">
            <input type="text" placeholder="E-mail">
            <input type="text" placeholder="Subject">
            <textarea name="" id="" cols="30" rows="10"></textarea>
            <button type="submit" class="normal">Submit</button>
        </form>
        <div class="people">
            <div>
                <img src="img/people/1.png" alt="">
                <p><span>John Doe</span> Senior Marketing Manager <br> Phone: +123456789 <br> Email: abc@gmail.com</p>
            </div>
            <div>
                <img src="img/people/2.png" alt="">
                <p><span>John Doe</span> Senior Marketing Manager <br> Phone: +123456789 <br> Email: abc@gmail.com</p>
            </div>
            <div>
                <img src="img/people/3.png" alt="">
                <p><span>John Doe</span> Senior Marketing Manager <br> Phone: +123456789 <br> Email: abc@gmail.com</p>
            </div>
        </div>
    </section>

    <section id="newsletter" class="section-p1">
        <div class="newstext">
            <h4>Sign Up For Newsleters</h4>
            <p>Get E-mail update about our latest shop and <span>special offers.</span></p>
        </div>
        <div class="form">
            <input type="email" name="" id="" placeholder="Your email address">
            <button class="normal">Sign Up</button>
        </div>
    </section>

    <?php include "footer.php"; ?>
    <script src="script.js"></script>
</body>

</html>