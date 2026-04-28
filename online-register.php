<?php
include 'db.php';

$error = '';
$success = '';

if(isset($_POST['register'])){
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $mobile = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if username exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $error = "Username already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(username, password, mobile) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashedPassword, $mobile);
        if($stmt->execute()){
            $success = "Registered Successfully!";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | REERUI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #4e6bff;
            --dark-blue: #3a4eb3;
            --bg-gray: #e9e9e9;
        }

        body {
            background-color: var(--bg-gray);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: 'Arial', sans-serif;
        }

        .login-card-exact {
            background: white;
            width: 100%;
            max-width: 900px;
            height: 550px;
            border-radius: 0px;
            display: flex;
            overflow: hidden;
            position: relative;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .panel-form {
            flex: 1;
            padding: 50px;
            z-index: 2;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-header {
            font-weight: bold;
            color: #333;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-header {
            font-size: 2rem;
            font-weight: 800;
            color: #333;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .form-control-custom {
            border: none;
            border-bottom: 2px solid #333;
            border-radius: 0;
            padding: 10px 0;
            margin-bottom: 20px;
            font-size: 0.9rem;
            background: transparent;
        }

        .form-control-custom:focus {
            box-shadow: none;
            border-bottom-color: var(--primary-blue);
        }

        .form-label-custom {
            font-size: 0.8rem;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
        }

        .btn-register-exact {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 8px 40px;
            font-weight: bold;
            width: fit-content;
            transition: 0.3s;
        }

        .btn-register-exact:hover {
            background-color: var(--dark-blue);
        }

        .panel-illustration {
            flex: 1.2;
            position: relative;
            background-color: #6c84ff;
            background-image: url('Log in landing page digital design.jpg');
            background-size: cover;
            background-position: center;
        }

        .panel-illustration::before {
            content: "";
            position: absolute;
            top: 0;
            left: -1px;
            width: 100%;
            height: 100%;
            background: white;
            clip-path: ellipse(95% 100% at 0% 50%);
            z-index: 1;
        }

        .login-link {
            margin-top: 20px;
            font-size: 0.8rem;
        }

        .login-link a {
            color: #aaa;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .panel-illustration {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="login-card-exact">

        <div class="panel-form">
            <div class="brand-header">
                <div style="width:20px; height:20px; background:var(--primary-blue); border-radius:50%;"></div>
                LOGO
            </div>

            <h1 class="login-header">Register</h1>

            <!-- Display messages -->
            <?php if($error) { echo '<div class="alert alert-danger">'.$error.'</div>'; } ?>
            <?php if($success) { echo '<div class="alert alert-success">'.$success.'</div>'; } ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label-custom">Username</label>
                    <input type="text" name="username" class="form-control-custom w-100"
                        placeholder="Create A Username" required autocomplete="username">
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Password</label>
                    <input type="password" name="password" class="form-control-custom w-100"
                        placeholder="Create A Password" required autocomplete="new-password">
                </div>
<div class="mb-3">
    <label class="form-label-custom">Mobile Number</label>
    <input type="tel" name="mobile" class="form-control-custom w-100"
           placeholder="Enter Your Mobile Number" required autocomplete="tel">
</div>

                <div class="mt-4">
                    <button type="submit" name="register" class="btn btn-register-exact">REGISTER</button>
                </div>
            </form>

            <div class="login-link active">
                <a href="https://dpsbokaro.schoolerp.org/School/OnlineForm/FormLogin.aspx">Exixting User</a>
                </a>
            </div>
        </div>

        <div class="panel-illustration"></div>

    </div>
    




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>