<?php
include("initialize.php");


if (isset($_POST['register'])) {


    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $username  = $_POST['username'];
    $password  = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];


    $error_message = null;


    if (empty($firstname)) {
        $error_message = "Firstname is required!";
    } elseif (empty($lastname)) {
        $error_message = "Lastname is required!";
    } elseif (empty($username)) {
        $error_message = "Username is required!";
    } elseif (empty($password)) {
        $error_message = "Password is required!";
    } elseif (empty($confirm_password)) {
        $error_message = "Confirm password is required!";
    } elseif ($password != $confirm_password) {
        $error_message = "Password and confirm password do not match!";
    }


    if (!empty($error_message)) {
        $_SESSION['alert_message'] = $error_message;
        header("Location: register.php");
        exit();
    }


    $sql = "INSERT INTO users (firstname, lastname, username, password)
            VALUES ('$firstname', '$lastname', '$username', '$password')";


    if ($connection->query($sql) === TRUE) {
        $_SESSION['alert_message'] = 'Account successfully created. You can now <a href="login.php">login</a>';
        $_SESSION['user_firstname'] = $firstname;
        header("Location: register.php");
    } else {
        $_SESSION['alert_message'] = "Error creating account.";
        header("Location: register.php");
    }
    exit();
}




elseif (isset($_POST['login'])) {


    $username = $_POST['username'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $connection->query($sql);


    if ($result->num_rows > 0) {
        $row = mysqli_fetch_assoc($result);


        $_SESSION['user_firstname'] = $row['firstname'];
        $_SESSION['is_login'] = true;
        $_SESSION['alert_message'] = "You are logged in!";
        header("Location: user_records.php");
    } else {
        $_SESSION['alert_message'] = "Username and password not found!";
        header("Location: login.php");
    }
    exit();
}


else {
    header("Location: index.php");
}
?>