
<?php
session_start();

require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {

        $error = "Please enter a valid email and password.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password, role FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_role"] = $user["role"];

            header("Location: ../index.php");
            exit();

        } else {

            $error = "Incorrect email or password.";

        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | CampusBite</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(120deg, #fff0e4, #ffe1cd);
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(0,0,0,.09);
        }

        .login-logo {
            text-align: center;
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .login-logo span {
            color: #f26a21;
        }

        .login-subtitle {
            text-align: center;
            color: #888;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .login-container label {
            display: block;
            margin: 16px 0 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .login-container input {
            width: 100%;
            padding: 14px;
            border: 1px solid #eee;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
        }

        .login-container input:focus {
            border-color: #f26a21;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: #f26a21;
            color: white;
            border: none;
            border-radius: 9px;
            margin-top: 25px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
        }

        .submit-btn:hover {
            background: #d95412;
        }

        .error-message {
            background: #fff0f0;
            color: #c0392b;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #f26a21;
            font-size: 13px;
        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="login-logo">
            Campus<span>Bite.</span>
        </div>

        <p class="login-subtitle">
            Welcome back! Login to order your favourite food.
        </p>

        <?php if ($error !== "") { ?>

            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>

        <form method="POST" action="">

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your college email"
                required
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit" class="submit-btn">
                Login to CampusBite
            </button>

        </form>

        <p style="text-align:center; margin-top:20px; font-size:13px;">
    Don't have an account?
    <a href="register.php" style="color:#f26a21;">
        Register here
    </a>
</p>

<a href="../index.php" class="back-link">
    ← Back to Home
</a>

    </div>

</body>
</html>
