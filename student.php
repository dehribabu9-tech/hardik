<?php
include 'db.php';

$error = '';
$success = '';

if(isset($_POST['submit'])){
    $userid = isset($_POST['userid']) ? trim($_POST['userid']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if username exists
    $stmt = $conn->prepare("SELECT * FROM student WHERE userid=?");
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $error = "Userid already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO student(userid, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $userid, $hashedPassword);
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
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #aa5dc2;
        
            font-family: Arial, sans-serif;
        }

        .login-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            width: 360px;
            position: relative;
        }

        .login-box h4 {
            font-weight: 500;
            color: #5a9bd5;
            margin-bottom: 20px;
        }

        .login-box input,
        .login-box select {
            margin-bottom: 15px;
            padding-left: 35px;
            height: 40px;
        }

        .input-icon {
            position: absolute;
            margin-left: 10px;
            margin-top: 10px;
            color: #aaa;
        }

        .message {
            color: red;
            margin-bottom: 10px;
        }

        .submit-btn {
            width: 100%;
            background-color: #4e6bff;
            border: none;
            color: white;
            font-weight: bold;
        }

        .submit-btn:hover {
            background-color: #3a4eb3;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 15px;
        }

        
        }
    </style>
</head>

<body>
    

    <div class="login-box position-relative">
        <h4> Please Enter Your Information</h4>



        <form method="POST" action="">
            <div class="position-relative">
                <span class="input-icon">👤</span>
                <input type="text" name="userid" class="form-control" placeholder="Please Enter User Id" required>
            </div>

            <div class="position-relative">
                <span class="input-icon">🔒</span>
                <input type="password" name="password" class="form-control" placeholder="Please Enter Password"
                    required>
            </div>



            <div class="remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember Me</label>
            </div>

            <button type="submit" name="submit" class="btn submit-btn">Submit</button>
        </form>

        <a href="https://dpsbokaro.schoolerp.org/School/Student/ForgetPassord.aspx" class="forgot-link">I forgot my password ➔</a>
    </div>

</body>

</html>