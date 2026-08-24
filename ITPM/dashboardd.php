<?php
session_start();
include 'conn.php';
include 'css/e.php';

// Check if user is logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT firstname, lastname, email, ContactNumber, address, pic FROM information WHERE user_id = '$user_id'")->fetch_assoc();

$profilePic = !empty($user['pic']) ? htmlspecialchars($user['pic']) : 'assets/default-profile.jpg';




?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_green.css" rel="stylesheet">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
  

  
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div>
      <nav class="nav flex-column">
        <a class="nav-link" href="#" id="collapseSidebar">
          <i class="bi bi-chevron-left"></i> <span>Collapse Menu</span>
        </a>
      </nav>

      <!-- Logo -->
      <div class="logo">
        <img src="image1.png" alt="Logo" />
      </div>

      <!-- Nav Links -->
      <nav class="nav flex-column">
        <a class="nav-link" data-target="dashboard"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
        <a class="nav-link" data-target="appointment"><i class="bi bi-calendar-check-fill"></i> <span>Appointment</span></a>
        <a class="nav-link" data-target="history"><i class="bi bi-calendar-check-fill"></i> <span>History Appointment</span></a>
      </nav>
    </div>

    <!-- Bottom Image -->
    <div class="bottom-img">
      <img src="image2.png" alt="Illustration" class="img-fluid" style="width: 100%; max-width: 220px;" />
    </div>
  </div>

  <!-- Overlay for mobile -->
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <div class="header d-flex justify-content-between align-items-center">
  <!-- Left Section -->
  <div class="d-flex align-items-center gap-3">
    <i class="bi bi-list menu-toggle" id="menuToggle"></i>
    <h3 class="m-0">WELCOME <?= htmlspecialchars($_SESSION['username']) ?></h3>
  </div>

  <!-- Right Profile Dropdown -->
  <div class="dropdown">
    <!-- Toggle Button -->
    <button class="btn dropdown-toggle d-flex align-items-center gap-2 p-0 border-0 bg-transparent text-dark"
            type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="bi bi-bell-fill"></i>
      <img src="<?= $profilePic ?>" alt="Profile" style="width: 32px; height: 32px; border-radius: 50%;" />
      <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?>
    </button>

    <!-- Dropdown Menu -->
    <ul class="dropdown-menu dropdown-menu-end text-center" aria-labelledby="profileDropdown">
      <li>
        <a class="dropdown-item nav-link d-flex align-items-center justify-content-center gap-2" href="#" id="showUserInfoBtn" data-target="user-info">
          <i class="bi bi-person-fill text-primary fs-5"></i>
          <span class="fw-semibold">View Account</span>
        </a>
      </li>
      <li>
      <a class="dropdown-item d-flex align-items-center justify-content-center gap-2 text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
          <i class="bi bi-box-arrow-right fs-5"></i>
          <span class="fw-semibold">Logout</span>
        </a>
      </li>
    </ul>
  </div>
</div>



</div>


  </div>

  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content border-0 rounded-3">
      <div class="modal-body text-center p-4">
        <p class="mb-3 fw-semibold">Logout from your account?</p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <a href="login.php" class="btn btn-success btn-sm">Yes</a>
        </div>
      </div>
    </div>
  </div>
</div>

 <!-- Main Content with Sections -->
<div class="main-content">

<div class="class-content" id="user-info" style="display: none;">
  <div class="container py-4">
    <h2 class="mb-4 text-center" style="color: #007f5f;">My Profile</h2>
    <div class="d-lg-flex align-items-start gap-3">

      <!-- Profile Picture Section -->
      <div class="text-center mb-4 ms-lg-0">
        <div class="position-relative d-inline-block">
          <div class="rounded-circle shadow-sm d-flex justify-content-center align-items-center" style="width: 180px; height: 180px; background-color: #f5f5f5;">
            <img src="<?= $profilePic ?>" id="profilePicPreview" alt="Profile" class="rounded-circle border shadow-sm" style="width: 140px; height: 140px; object-fit: cover;">
          </div>
        </div>
      </div>

      <!-- Profile Info Card -->
      <div class="flex-grow-1">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4" style="background-color: #dfe9df;">
            <div class="row g-3">

              <!-- Viewing Fields (Disabled Inputs) -->
              <div class="col-md-6">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" id="viewFirstname" value="<?= htmlspecialchars($user['firstname']) ?>" disabled>
              </div>
              <div class="col-md-6">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" id="viewLastname" value="<?= htmlspecialchars($user['lastname']) ?>" disabled>
              </div>
              <div class="col-12">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="viewEmail" value="<?= htmlspecialchars($user['email']) ?>" disabled>
              </div>
              <div class="col-12">
                <label class="form-label">Contact Number</label>
                <input type="text" class="form-control" id="viewContact" value="<?= htmlspecialchars($user['ContactNumber']) ?>" disabled>
              </div>
              <div class="col-12">
                <label class="form-label">Address</label>
                <input type="text" class="form-control" id="viewAddress" value="<?= htmlspecialchars($user['address']) ?>" disabled>
              </div>

            </div>

            <!-- Edit Button -->
            <div class="mt-4 text-center">
              <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                Edit Profile
              </button>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>



    



  <div class="class-content active" id="dashboard">
    <h4>Dashboard</h4>
    <p>Welcome to the dashboard.</p>
  </div>

  <div class="class-content" id="appointment">

 <!-- Book Now Summary Card (Initially Hidden) -->
<div id="bookingSummaryCard" style="display: none;">
  <div class="card mb-3" style="min-height: 100px; border-radius: 8px;">
    <div class="card-body py-2 px-3">

      <!-- 🔙 Back + Book Now Title in one row -->
      <div class="d-flex align-items-center mb-3">
        <button id="backToServicesBtn" class="btn p-0 me-2" style="font-size: 1.4rem; border: none; background: none;">
          ⤶
        </button>
        <p class="text-success mb-0 position-absolute start-50 translate-middle-x" style="font-size: 1.2rem; font-weight: 600;">
          Book Now
        </p>
      </div>

      <div id="bookingSummary" class="row text-center" style="width: 100%;">
        <!-- Appointment details will go here -->
      </div>
    </div>
  </div>
</div>


  <!-- Service Cards Row -->
  <div class="container mb-4">
    <div class="row justify-content-center">

    <?php

$sql = "SELECT Typeofservices FROM services";
$result = $conn->query($sql);
?>

<div class="row" id="servicesContainer">
  <?php if ($result && $result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): 
      $type = $row['Typeofservices'];
      // Set default descriptions based on type
      switch (strtolower($type)) {
        case 'grooming':
          $desc = 'Bath, haircut, and pampering for your pet.';
          break;
        case 'check-up':
          $desc = 'Routine health assessments and consultations.';
          break;
        case 'vaccination':
          $desc = 'Keep your pet protected with timely shots.';
          break;
        default:
          $desc = 'No description available.';
      }
    ?>
      <div class="col-md-4 mb-3">
        <div class="card h-100 service-card" data-service="<?php echo htmlspecialchars($type); ?>" style="cursor: pointer;">
          <div class="card-body text-center">
            <h5 class="card-title"><?php echo htmlspecialchars($type); ?></h5>
            <p class="card-text"><?php echo $desc; ?></p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-muted">No services available.</p>
  <?php endif; ?>
</div>

    </div>
  </div>

  <!-- Main Booking Section (Initially Hidden) -->
  <div class="container mt-4" id="bookingSection" style="display: none;">
    <div class="row">

      <!-- LEFT SIDE: Calendar -->
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="text-muted mb-3">📅 Please choose a date to view available time slots.</h5>
            <div id="fullCalendar" style="display:block;"></div>
          </div>
        </div>
      </div>

      <!-- RIGHT SIDE: Time Slots & Service Selection -->
      <div class="col-md-6">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">

          <!-- Time Slots Section -->
          <div id="bookingDetails" class="mb-4 d-none">
            <h5>Select Time</h5>
            <div id="slotsContainer" class="row"></div>
          </div>

          <!-- Description Section -->
          <div class="mb-4">
            <h5 class="mb-2">Description</h5>
            <textarea class="form-control" id="appointmentDescription" rows="3" placeholder="Enter additional details..."></textarea>
          </div>

          <!-- Type of Service and Button -->
          <div class="mt-4">
            <h5 class="mb-2">Type of Service</h5>
            <select class="form-control mb-3" id="serviceType" disabled>
              <option value="" selected disabled>Select service</option>
              <option value="Grooming">Grooming</option>
              <option value="Check-up">Check-up</option>
              <option value="Vaccination">Vaccination</option>
            </select>

            <div class="d-flex justify-content-center">
              <button class="btn w-50" style="background-color: #384C31; color: white;" id="reserveBtn">Reserve Appointment</button>
            </div>
          </div>

        </div>
      </div>
    </div>


    </div>
  </div>

</div>

<!-- Edit Description Modal -->
<div class="modal fade" id="editDescriptionModal" tabindex="-1" aria-labelledby="editDescriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editDescriptionModalLabel">Edit Description</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <textarea id="editDescriptionTextarea" class="form-control" rows="3"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveDescriptionBtn">Save Changes</button>
      </div>
    </div>
  </div>
</div>

    <!-- Success Modal -->
    <div class="modal fade" id="appointmentSuccessModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);">
          <div class="modal-body text-center">
            <i class="fas fa-check-circle" style="font-size: 3rem; color: #28a745;"></i>
            <p class="mt-3 mb-0" id="appointmentSuccessModalMessage">Appointment created successfully!</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Confirm Appointment Modal -->
    <div class="modal fade" id="confirmAppointmentModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
          <div class="modal-body text-center">
            <p class="mb-3 fw-semibold">Confirm appointment?</p>
            <div class="d-flex justify-content-center gap-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
              <button type="button" class="btn btn-success btn-sm" id="confirmCreateBtn">Yes</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Cancel Success Modal -->
    <div class="modal fade" id="cancelSuccessModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
          <div class="modal-body text-center">
            <i class="fas fa-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
            <p class="mt-2 mb-0">Appointment cancelled successfully!</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Cancel Confirmation Modal -->
    <div class="modal fade" id="cancelConfirmModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
          <div class="modal-body text-center">
            <p class="mb-3 fw-semibold">Cancel this appointment?</p>
            <div class="d-flex justify-content-center gap-2">
              <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
              <button type="button" class="btn btn-danger btn-sm" id="confirmCancelBtn">Yes</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content border-0 rounded-3">
      <div class="modal-body text-center p-4">
        <p class="mb-3 fw-semibold">Logout from your account?</p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <a href="login.php" class="btn btn-success btn-sm">Yes</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <form id="updateProfileForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Edit Profile</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">

            <!-- Editable Inputs inside Modal -->
            <div class="col-md-6">
              <label class="form-label">First Name</label>
              <input type="text" class="form-control" name="firstname" id="editFirstname" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Last Name</label>
              <input type="text" class="form-control" name="lastname" id="editLastname" required>
            </div>
            <div class="col-12">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" id="editEmail" required>
            </div>
            <div class="col-12">
              <label class="form-label">Contact Number</label>
              <input type="text" class="form-control" name="ContactNumber" id="editContact">
            </div>
            <div class="col-12">
              <label class="form-label">Address</label>
              <input type="text" class="form-control" name="address" id="editAddress">
            </div>
            <div class="col-12">
              <label class="form-label">Profile Picture (optional)</label>
              <input type="file" name="pic" class="form-control">
            </div>

          </div>
        </div>
        <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="successModall" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 shadow-sm">
      <div class="modal-body text-center p-4">
        <i class="bi bi-check-circle-fill text-success fs-1 mb-3"></i>
        <p class="fw-semibold mb-0">Profile updated successfully!</p>
      </div>
    </div>
  </div>
</div>

  </div> <!-- end of #appointment -->
  
  </div> <!-- end of #appointment -->





</div> <!-- end of .main-content -->



<?php include 'js/f.php';?>

</body>
</html>
