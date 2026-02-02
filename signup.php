<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Real Estate Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url("assets/images/download.png") no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .signup-container {
            width: 420px;
            background: rgba(255, 255, 255, 0.15);
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1s ease-in-out;
        }

        .signup-container h2 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
            color: #ffffff;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.6);
        }

        label {
            color: #fff;
            font-weight: 500;
        }

        .form-control {
            border-radius: 10px;
        }

        .form-check-label {
            color: white;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        a {
            color: #fff;
            font-weight: 600;
        }

        a:hover {
            color: #d1e7ff;
        }
    </style>
</head>

<body>

<div class="signup-container">
    <h2>Create Account</h2>

    <!-- Backend stays the same -->
    <form action="backend/signup_process.php" method="POST">

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone Number</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Create Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Register As</label><br>

            <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="role" value="buyer" required>
        <label class="form-check-label">Buyer</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="role" value="seller" required>
        <label class="form-check-label">Seller</label>
    </div>
        </div>

        <button type="submit" class="btn btn-light w-100 mt-2" style="border-radius:10px; font-weight:600;">
            Signup
        </button>

        <p class="text-center mt-3">
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </form>
</div>

</body>
</html>
