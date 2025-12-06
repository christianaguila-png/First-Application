<?php
session_start();

$connection = new mysqli("localhost", "root", "", "sample_db");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$message = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check empty fields
    if (empty($username) || empty($password)) {
        $message = "Please fill in all fields.";
    } else {
        // Search in database
        $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = $connection->query($sql);

        if ($result->num_rows > 0) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;

            header("Location: home.php");
            exit();
        } else {
            $message = "Invalid username or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            /* Background gradient + mountains look */
            background: linear-gradient(to bottom, #7b2ff7, #8e44ad, #5e2b8a);
        }

        .login-box {
            width: 350px;
            background: rgba(255, 255, 255, 0.07);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            color: white;
            text-align: center;
            box-shadow: 0 0 15px rgba(255,255,255,0.2);
        }

        h2 {
            margin-bottom: 20px;
            color: #fff;
        }

        .input-field {
            width: 100%;
            margin-bottom: 15px;
            position: relative;
        }

        .input-field input {
            width: 90%;
            padding: 12px 40px 12px 15px;
            border-radius: 25px;
            border: none;
            outline: none;
            background: rgba(255,255,255,0.2);
            color: white;
            font-size: 15px;
        }

        .input-field i {
            position: absolute;
            right: 15px;
            top: 12px;
            color: #ddd;
        }

        button {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: none;
            background: white;
            color: #7b2ff7;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #f1f1f1;
        }

        .links {
            margin-top: 15px;
            font-size: 14px;
        }

        .links a {
            color: #ddd;
            text-decoration: none;
        }

        .message {
            color: yellow;
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>

</head>
<body>

<div class="login-box">

    <h2>Login</h2>

    <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

    <form method="POST" action="">
        
        <div class="input-field">
            <input type="text" name="username" placeholder="Username">
            <i>👤</i>
        </div>

        <div class="input-field">
            <input type="password" name="password" placeholder="Password">
            <i>🔒</i>
        </div>

        <div style="text-align:left; margin-bottom:10px;">
            <input type="checkbox"> Remember me
            <span style="float:right;"><a href="#">Forgot password?</a></span>
        </div>

        <button type="submit" name="login">Login</button>

        <div class="links">
            Don’t have an account? <a href="register.php">Register</a>
        </div>

    </form>
</div>

</body>
</html>
