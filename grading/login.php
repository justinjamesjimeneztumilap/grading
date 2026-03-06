<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php
require 'db.php';
if (session_status() == PHP_SESSION_NONE) { session_start(); }
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $message = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, role FROM users WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            // Redirect based on role
            if ($_SESSION['role'] === 'teacher') {
                header("Location: overview.php");
            } else {
                header("Location: home.php");
            }
            exit();  // <-- only one exit here
        } else {
            $message = "Invalid credentials!";
        }

        $stmt->close();
    }
}
?>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}

body,html{height:100%;color:white;overflow:hidden;}

#background-video{
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    object-fit:cover;
    z-index:-2;
}

.overlay{
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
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
    top:0;left:0;
    z-index:10;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
}
nav .logo{width:120px;}
nav .links{display:flex;gap:30px;}
nav .links a{
    text-decoration:none;
    color:#fff;
    font-size:14px;
    transition:0.3s;
}
nav .links a:hover{color:#00bfff;}

.main{
    position:fixed;
    top:70px;
    left:0;
    width:100%;
    height:calc(100vh - 70px);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.card{
    width:100%;
    max-width:420px;
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(18px);
    border-radius:30px;
    padding:45px 35px;
    border:1px solid rgba(255,255,255,0.2);
    box-shadow:0 20px 60px rgba(0,191,255,0.45);
    animation:fadeIn 1.2s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

.card-form h2{
    color:#00bfff;
    text-align:center;
    font-size:32px;
    margin-bottom:10px;
}

.card-form p{
    text-align:center;
    margin-bottom:30px;
    color:#ddd;
}

.card-form input{
    width:100%;
    padding:15px 18px;
    border-radius:30px;
    border:1px solid rgba(255,255,255,0.25);
    margin-bottom:18px;
    font-size:15px;
    background:rgba(255,255,255,0.08);
    color:#fff;
    transition:0.3s;
}

.card-form input::placeholder{
    color:rgba(255,255,255,0.6);
}

.card-form input:focus{
    outline:none;
    border:1px solid #00bfff;
    background:rgba(255,255,255,0.15);
}

.card-form button{
    width:100%;
    padding:15px;
    border-radius:30px;
    border:none;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    background:linear-gradient(45deg,#00bfff,#1e90ff);
    color:white;
    box-shadow:0 8px 50px rgba(0,191,255,0.5);
    transition:0.3s;
}

.card-form button:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(30,144,255,0.7);
}

.links{
    text-align:center;
    margin-top:15px;
}

.links a{
    text-decoration:none;
    color:#00bfff;
    font-size:14px;
    display:block;
    margin-top:8px;
}

.message{
    text-align:center;
    margin-bottom:15px;
    color:#ff8080;
}

#background-video{
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit: cover;
    z-index:-2;
    filter: brightness(0.3  ); /* <-- this makes the whole video darker */
}
</style>

</head>
<body>

<video id="background-video" autoplay muted loop>
    <source src="png&vid/icivid2.mp4" type="video/mp4">
</video>
<div class="overlay"></div>


<nav>
    <img src="png&vid/logologo.png" alt="Logo" class="logo">
    <div class="links">
        <a href="navbararea/index.php">HOME</a>
        <a href="navbararea/service.php">SERVICES</a>
        <a href="navbararea/aboutus.php">ABOUT US</a>
        <a href="navbararea/contact.php">CONTACT US</a>
    </div>
</nav>


<div class="main">
    <div class="card">
        <div class="card-form">
            <h2>USER LOGIN</h2>
            <p>Sign in to continue</p>

            <?php if (!empty($message)): ?>
                <div class="message"><?= $message ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="email" name="email" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>

            <div class="links">
                <a href="#">Forgot Password?</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
