
<?php
session_start();
require_once "../config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email address.";

    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";

    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";

    } else {

        // Check whether email already exists
        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $existingUser = $check->get_result();

        if ($existingUser->num_rows > 0) {

            $error = "This email is already registered.";

        } else {

            // Securely hash the password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Create student account
            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password, role)
                 VALUES (?, ?, ?, 'student')"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashedPassword
            );

            if ($stmt->execute()) {

                $success = "Registration successful! You can now login.";

            } else {

                $error = "Registration failed. Please try again.";

            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration | CampusBite</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(120deg, #fff0e4, #ffe1cd);
            font-family: 'Poppins', Arial, sans-serif;
        }

        .register-container {
            width: 100%;
            max-width: 440px;
            background: white;
            padding: 38px;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(0,0,0,.09);
        }

        .register-logo {
            text-align: center;
            font-size: 29px;
            font-weight: 800;
        }

        .register-logo span {
            color: #f26a21;
        }

        .subtitle {
            text-align: center;
            color: #888;
            font-size: 13px;
            margin: 10px 0 25px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-size: 13px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #eee;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #f26a21;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            margin-top: 24px;
            background: #f26a21;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #d95412;
        }

        .message {
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
        }

        .success {
            background: #eaf8ee;
            color: #237a3b;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
        }

        .login-link a,
        .back-link {
            color: #f26a21;
            font-weight: 600;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 17px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="register-logo">
        Campus<span>Bite.</span>
    </div>

    <p class="subtitle">
        Create your student account and start ordering!
    </p>

    <?php if ($error !== "") { ?>
        <div class="message error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <?php if ($success !== "") { ?>
        <div class="message success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php } ?>

    <form method="POST" action="">

        <label for="name">Full Name</label>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter your full name"
            required
            maxlength="100"
        >

        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email"
            required
            maxlength="150"
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Minimum 8 characters"
            minlength="8"
            required
        >

        <label for="confirm_password">Confirm Password</label>

        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            placeholder="Re-enter your password"
            minlength="8"
            required
        >

        <button type="submit" class="submit-btn">
            Create Account
        </button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

    <a href="../index.php" class="back-link">
        ← Back to Homepage
    </a>

</div>

</body>
</html>
