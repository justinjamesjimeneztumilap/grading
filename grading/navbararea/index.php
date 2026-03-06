<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home - ICI</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body, html{
    height:100%;
    color:white;
}

#background-video{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:-2;
}

.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.65);
    z-index:-1;
}

nav{
    height:70px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 60px;
    position:fixed;
    width:100%;
    top:0;
    left:0;
    z-index:10;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
}

nav .logo{
    width:120px;
}

nav .links{
    display:flex;
    gap:30px;
}

nav .links a{
    text-decoration:none;
    color:#fff;
    font-size:14px;
    letter-spacing:1px;
    transition:0.3s;
}

nav .links a:hover{
    color:#00bfff;
}

.hero{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:20px;
}

.hero-content{
    max-width:900px;
    padding:50px;
    border-radius:25px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(15px);
    box-shadow:0 15px 50px rgba(0,191,255,0.4);
    animation:fadeIn 1.5s ease-in-out;
}

.hero h1{
    font-size:48px;
    margin-bottom:20px;
    color:#00bfff;
}

.hero p{
    font-size:20px;
    line-height:1.8;
    color:#e0e0e0;
    margin-bottom:30px;
}

.hero-buttons{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
}

.btn{
    padding:14px 28px;
    border-radius:30px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.btn-primary{
    background:linear-gradient(45deg,#00bfff,#1e90ff);
    color:white;
    box-shadow:0 5px 25px rgba(0,191,255,0.5);
}

.btn-primary:hover{
    transform:translateY(-3px);
}

.btn-outline{
    border:2px solid #00bfff;
    color:#00bfff;
}

.btn-outline:hover{
    background:#00bfff;
    color:white;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}

#background-video{
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit: cover;
    z-index:-2;
    filter: brightness(0.3);
}
</style>
</head>
<body>


<video id="background-video" autoplay muted loop>
    <source src="../png&vid/icivid3.mp4" type="video/mp4">
</video>

<div class="overlay"></div>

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

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to ICI</h1>
        <p>
            Your gateway to modern technology education and innovative learning experiences.
            Explore our programs, services, and join our growing community of tech innovators.
        </p>

        <div class="hero-buttons">
            <a href="service.php" class="btn btn-primary">Explore Services</a>
            <a href="aboutus.php" class="btn btn-outline">Learn More</a>
        </div>
    </div>
</section>


</body>
</html>
