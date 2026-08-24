<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $sql_login = "INSERT INTO login (username, password, role) VALUES ('$username', '$password', 'user')";

        if (mysqli_query($conn, $sql_login)) {
            $login_id = mysqli_insert_id($conn);

            $sql_info = "INSERT INTO information (userID, Firstname, Lastname, Email, ContactNumber, Address, pic)
                         VALUES ('$login_id', '$firstname', '$lastname', '$email', '$contact', '$address', '')";

            if (mysqli_query($conn, $sql_info)) {
                echo "<script>alert('User registered successfully!'); window.location.href='dashboardd.php';</script>";
            } else {
                echo "<script>alert('Error inserting into information table: " . mysqli_error($conn) . "');</script>";
            }
        } else {
            echo "<script>alert('Error inserting into login table: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up</title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #e7f0e7;
      height: 100vh;
    }

    .signup-container {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .left-side {
      background: url('image3.png') no-repeat center;
      background-size: contain;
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

    .signup-btn {
      background-color: #384C31;
      color: white;
      border-radius: 30px;
      font-weight: 500;
    }

    .signup-btn:hover {
      background-color: #2f3f29;
    }

    .card-title {
      font-weight: 700;
    }

    a {
      text-decoration: none;
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center">
  <div class="container px-4">
    <div class="row justify-content-center">
      <div class="col-lg-10 signup-container d-flex flex-column flex-md-row">

      <div class="col-md-6 p-5">
          <h3 class="card-title text-center mb-4">Create Account</h3>
          <form method="POST" action="signup.php">
            <div class="form-group mb-3">
              <i class="fas fa-user form-icon"></i>
              <input type="text" name="firstname" class="form-control" placeholder="First Name" required>
            </div>
            <div class="form-group mb-3">
              <i class="fas fa-user form-icon"></i>
              <input type="text" name="lastname" class="form-control" placeholder="Last Name" required>
            </div>
            <div class="form-group mb-3">
              <i class="fas fa-envelope form-icon"></i>
              <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="form-group mb-3">
              <i class="fas fa-phone form-icon"></i>
              <input type="text" name="contact" class="form-control" placeholder="Contact Number" required>
            </div>
            <div class="form-group mb-3">
                <i class="fas fa-map-marker-alt form-icon"></i>
                <input type="text" name="address" class="form-control" placeholder="Address" required>
            </div>
            <div class="form-group mb-3">
              <i class="fas fa-user form-icon"></i>
              <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="form-group mb-3">
              <i class="fas fa-lock form-icon"></i>
              <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="form-group mb-4">
              <i class="fas fa-lock form-icon"></i>
              <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
            </div>
            <button type="submit" class="btn signup-btn w-100 py-2">Register</button>
            <p class="text-center mt-3">Already have an account? <a href="login.php" class="text-dark fw-semibold">Sign In</a></p>
          </form>
        </div>
        <!-- Left Image -->
        <div class="col-md-6 p-4 d-flex align-items-center justify-content-center left-side"></div>

        <!-- Right Form -->
        

      </div>
    </div>
  </div>
</body>
</html>
