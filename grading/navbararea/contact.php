<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us - ICI</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI', sans-serif;}
body, html {height:100vh;overflow:auto;position:relative;color:white;background:#000;}
#background-video {position:fixed;top:0;left:0;width:100%;height:100%;object-fit:cover;filter:brightness(35%) saturate(60%);z-index:-1;}
nav {height:70px;display:flex;justify-content:space-between;align-items:center;padding:0 50px;background:rgba(255,255,255,0.3);backdrop-filter:blur(8px);box-shadow:0 2px 10px rgba(0,0,0,0.1);position:fixed;width:100%;top:0;left:0;z-index:10;}
nav .logo {width:120px; height:auto;}
nav .links {display:flex;gap:30px;}
nav .links a {text-decoration:none;color:#ffffff;font-size:14px;font-weight:500;transition:0.3s;}
nav .links a:hover {color:#00bfff;}

.contact-section {max-width:800px;margin:140px auto 50px;padding:40px;background:rgba(0,0,0,0.4);backdrop-filter:blur(12px);border-radius:25px;box-shadow:0 10px 30px rgba(0,191,255,0.3);}
.contact-section h1 {text-align:center;font-size:36px;color:#00bfff;margin-bottom:20px;}
.contact-section p {font-size:18px;line-height:1.7;color:#e0e0e0;margin-bottom:15px;text-align:center;}
.contact-section form {margin-top:30px;display:flex;flex-direction:column;gap:15px;}
.contact-section input, .contact-section textarea {padding:12px;border-radius:15px;border:none;background:rgba(255,255,255,0.1);color:#fff;}
.contact-section input:focus, .contact-section textarea:focus {outline:none;border:1px solid #00bfff;background:rgba(255,255,255,0.2);}
.contact-section button {padding:12px;border-radius:20px;border:none;background:linear-gradient(45deg,#00bfff,#1e90ff);color:#fff;font-weight:bold;cursor:pointer;}
.contact-section button:hover {background:linear-gradient(45deg,#1e90ff,#00bfff);}
</style>
</head>
<body>

<video id="background-video" autoplay muted loop>
    <source src="icivid.mp4" type="video/mp4">
</video>

<nav>
    <img src="../png&vid/logologo.png" alt="Logo" class="logo">
    <div class="links">
        <a href="../login.php">LOGIN</a> 
        <a href="index.php">HOME</a>
        <a href="service.php">SERVICES</a>
        <a href="aboutus.php">ABOUT US</a>
        <a href="contact.php">CONTACT US</a>
    </div>
</nav>

<div class="contact-section">
    <h1>Contact Us</h1>
    <p>Reach out to Iligan Computer Institute for inquiries, support, or collaborations.</p>
    
    <form method="POST" action="#">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</div>

</body>
</html>
