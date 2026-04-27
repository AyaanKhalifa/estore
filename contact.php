<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Innovex</title>
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="css/global.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <h1>Contact Us</h1>
        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p>Email: support@innovex.com</p>
            <p>Phone: +1 (555) 123-4567</p>
            <p>Address: 123 Tech Street, Silicon Valley, CA 94025</p>
        </div>

        <form class="contact-form">
            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Your Email" required>
            <textarea placeholder="Your Message" rows="5" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>