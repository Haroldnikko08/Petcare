<?php
session_start();
include 'conn.php';

$showModal = false;
$redirectUrl = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Join login and information table to get user ID
    $stmt = $conn->prepare("
        SELECT login.password, login.role, information.User_id FROM login INNER JOIN information ON login.login_id = information.userID WHERE login.username =  ?
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if ($password === $row["password"]) {
            $_SESSION["username"] = $username;
            $_SESSION["role"] = $row["role"];
            $_SESSION["user_id"] = $row["User_id"]; // ✅ Save User_id

            $showModal = true;
            $redirectUrl = ($row["role"] === "administrator") ? 'a.php' : 'dashboardd.php';
        } else {
            echo "<script>alert('Invalid Password!');</script>";
        }
    } else {
        echo "<script>alert('User Not Found!');</script>";
    }

    $stmt->close();
}
$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background-color: #e7f0e7;
      height: 100vh;
    }

    .login-container {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .left-image {
      background: url('image3.png') no-repeat center;
      background-size: contain;
      height: 100%;
    }

    .logo {
      width: 120px;
      margin-bottom: -10px;
    }

    .form-icon {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #2f2f2f;
    }

    .form-group {
      position: relative;
    }

    .form-control {
      padding-left: 2.5rem;
      border: none;
      border-bottom: 1px solid #333;
      border-radius: 0;
      background: transparent;
    }

    .form-control:focus {
      box-shadow: none;
      border-bottom: 1px solid #2c3e50;
    }

    .login-btn {
      background-color: #384C31;
      color: white;
      border-radius: 30px;
      font-weight: 500;
    }

    .login-btn:hover {
      background-color: #2f3f29;
    }

    .login-card h3 {
      font-weight: 700;
    }

    a {
      text-decoration: none;
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
  <div class="row justify-content-center">
    <div class="login-container d-flex flex-column flex-md-row" style="max-width: 900px; height: 500px;">

      <!-- Left image -->
      <div class="col-md-6 p-4 d-flex align-items-center justify-content-center left-image"></div>


      <!-- Right login -->
      <div class="col-md-6 p-5 login-card">
        <div class="text-center">
          <img src="image1.png" alt="Alegre Logo" class="logo">
          <h3 class="mt-2 mb-4">Welcome Back!</h3>
        </div>
        <form action="" method="POST">
          <div class="form-group mb-4">
            <i class="fas fa-envelope form-icon"></i>
            <input type="text" class="form-control" name="username" placeholder="Email" required>
          </div>
          <div class="form-group mb-0">
            <i class="fas fa-lock form-icon"></i>
            <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
            <i class="fas fa-eye position-absolute" id="togglePassword" style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"></i>
          </div>
          <div class="text-start mb-3">
            <a href="forgotpassword.php" style="color: #384C31; font-weight: 500;">Forgot Password?</a>
            </div>
          <div class="text-center mb-3">
            <button class="btn login-btn w-100 py-2" type="submit">Login</button>
          </div>
          <div class="text-center">
            <small>Don’t have an account? <a href="signup.php" class="text-dark fw-semibold">Sign Up</a></small>
          </div>
        </form>
      </div>
      
    </div>
  </div>
</div>


    <?php if ($showModal): ?>
        <!-- Login Success Modal -->
        <div class="modal fade" id="loginSuccessModal" tabindex="-1" aria-labelledby="loginSuccessModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content" style="border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);">
                    <div class="modal-body text-center">
                        <i class="fas fa-check-circle" style="font-size: 3rem; color: #28a745;"></i>
                        <p class="mt-3">Login Successfully!</p>
                    </div>
                </div>
            </div>
        </div>

        <script>

            $(document).ready(function(){
                $('#loginSuccessModal').modal('show');
                setTimeout(function(){
                    window.location.href = '<?php echo $redirectUrl; ?>'; // Redirect after the modal is shown
                }, 1000); // 2 seconds delay
            });

            $('#togglePassword').click(function () {
                const passwordField = $('#password');
                const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', type);
                $(this).toggleClass('fa-eye fa-eye-slash');
                });
        </script>
    <?php endif; ?>

</body>
</html>
