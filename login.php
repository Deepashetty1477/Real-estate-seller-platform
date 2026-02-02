<?php
session_start();

$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    if ($email === "" || $password === "" || $role === "") {
        $error = "All fields are required.";
    } else {

        // Database connection
        $conn = new mysqli("localhost", "root", "", "realestate_db", 3307);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch user (FIXED: include id)
        $stmt = $conn->prepare(
            "SELECT id, email, password, role FROM users WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {

                // Verify role
                if ($role === $user['role']) {

                    // FIX: required for dashboard access
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['email']   = $user['email'];
                    $_SESSION['role']    = $user['role'];

                    if ($role === "seller") {
                        header("Location: seller/dashboard.php");
                        exit();
                    } else {
                        header("Location: buyer/dashboard.php");
                        exit();
                    }

                } else {
                    $error = "Selected role does not match your account.";
                }

            } else {
                $error = "Invalid Email or Password";
            }
        } else {
            $error = "Invalid Email or Password";
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login | Real Estate</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: url("assets/images/download.png") no-repeat center center/cover;
    height: 100vh;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
}
.box {
    width: 420px;
    background: #fff;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0px 10px 40px rgba(0,0,0,0.3);
    animation: fadeUp 1s ease;
}
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}
.btn-login {
    background: #4e4376;
    color: #fff;
    font-weight: bold;
}
.btn-login:hover {
    background: #6b57a6;
}
</style>
</head>

<body>

<div class="box">
    <h3 class="text-center mb-4">User Login</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <label class="mb-2">Login As:</label>
        <select name="role" class="form-control mb-3" required>
            <option value="">-- Select Role --</option>
            <option value="seller">Seller</option>
            <option value="buyer">Buyer</option>
        </select>

        <button type="submit" class="btn btn-login w-100">Login</button>

        <p class="text-center mt-3">
            Don’t have an account?
            <a href="signup.php">Signup</a>
        </p>
    </form>
</div>

</body>
</html>
