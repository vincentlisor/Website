<?php
session_start();
$message = "";
require_once "db.php";

function usernameExists($username, $conn) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        if (!usernameExists($username, $conn)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $hashed_password);
            $stmt->execute();

            $message = "Account created successfully! <a href='login.php'>Login now</a>";
        } else {
            $message = "<span class='error'>Username already exists. Choose a different one.</span>";
        }
    } else {
        $message = "<span class='error'>Please fill in all fields.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('bgimage.png');
            background-repeat: no-repeat;
            background-position: center;
            background-size: 100%;        
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .create-container {
            background-color: rgba(255, 255, 255, 0.0); 
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }
        .create-container img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }
        .create-container h2 {
            margin-bottom: 20px;
            color: #f87d47;
        }
        .create-container input {
            width: calc(100% - 24px); 
            padding: 12px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;    
        }
        .create-container button {
            background-color: orange;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            width: 70%;
        }
        .create-container button:hover {
            background-color: #a96b40;
        }
        .message {
            color: green;
            font-size: 0.9em;
            margin-top: 10px;
        }
        .error {
            color: red;
        }
        .login-link {
            margin-top: 15px;
            font-size: 0.9em;
        }
        .login-link a {
            color: #d7d8da;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="create-container">
        <img src="logo.jpg" alt="Logo">
        <h2>Create Account</h2>
        <?php if (!empty($message)) { echo "<p class='message'>$message</p>"; } ?>
        <form method="POST" action="create_account.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Create Account</button>
        </form>
        <div class="login-link">
            <a href="login.php">Already have an account? Login!</a>
        </div>
    </div>
</body>
</html>
