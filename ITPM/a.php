<?php
session_start();
include 'conn.php';
include 'css/b.php';

if (!isset($_SESSION["username"])) {
  header("Location: login.php");
  exit();
}
$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT firstname, lastname, email, ContactNumber, address, pic FROM information WHERE user_id = '$user_id'")->fetch_assoc();

$profilePic = !empty($user['pic']) ? htmlspecialchars($user['pic']) : 'assets/default-profile.jpg';

// Set timezone to Manila time
date_default_timezone_set('Asia/Manila');

// Get today's date in Y-m-d format
$today = date('Y-m-d');

// Fetch available slots with current and future dates only
$result = $conn->query("SELECT * FROM available_slots WHERE date >= '$today' ORDER BY date, time");

$available_slots = [];
while ($row = $result->fetch_assoc()) {
    $available_slots[] = $row;
}

// Fetch services
$service_query = "SELECT * FROM services";
$service_result = $conn->query($service_query);

$services = [
  'Grooming' => [],
  'Vaccination' => [],
  'Check-up' => []
];

while ($row = $service_result->fetch_assoc()) {
    $type = $row['Typeofservices'];
    if (isset($services[$type])) {
        $services[$type][] = $row;
    }
}



$appointment_details = [];
while ($row = $result->fetch_assoc()) {
    $slot_id = $row['slot_id'];
    $appointment_details[$slot_id] = $row;
}



$user_query = $conn->query("SELECT User_id, firstname, lastname, ContactNumber, email FROM information");

// Fetch users to be displayed in modal
$user_query_modal = $conn->query("
  SELECT information.User_id, login.username, information.firstname, information.lastname
  FROM information
  JOIN login ON information.userID= login.login_id
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
<!-- ✅ Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- ✅ Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- ✅ Boxicons (Optional, for icons) -->
<link href="https://cdn.jsdelivr.net/npm/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">

<!-- ✅ Font Awesome (Pick only ONE version to avoid conflicts) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- ✅ Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" >
<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>


<!-- ✅ jQuery (Needed for some of your logic) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- ✅ Bootstrap Bundle JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>



<!-- ✅ Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    

  
</head>
<body>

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
      <a class="nav-link" data-target="manage-pet"><i class="bi bi-patch-question-fill"></i> <span>Manage Pet</span></a>
      <a class="nav-link" data-target="Appointment"><i class="bi bi-calendar-check-fill"></i> <span>Appointment</span></a>
      <a class="nav-link" data-target="history"><i class="bi bi-clock-history"></i> <span>History</span></a>
      <li class="nav-item">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#reportSubmenu" role="button" aria-expanded="false" aria-controls="reportSubmenu">
          <span><i class="bi bi-file-earmark-bar-graph-fill"></i> Report</span>
          <i class="bi bi-chevron-down ms-2"></i>
        </a>
        <div class="collapse ps-4" id="reportSubmenu">
        <a href="#" class="nav-link small" data-target="report-appointment">📅 Appointment</a>
        <a href="#" class="nav-link small" data-target="report-medical">🩺 Medical History</a>
        <a href="#" class="nav-link small" data-target="report-registered">🐾 Registered Pets</a>
        </div>
      </li>

      <a class="nav-link" data-target="medical"><i class="bi bi-heart-pulse-fill"></i> <span>Medical</span></a>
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


<!-- Main Content -->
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



<!-- Edit Profile Modal -->
<!-- Edit Profile Modal -->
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




<!-- Dashboard -->
<div class="class-content active" id="dashboard">
  <div class="text-center my-4">
    <h3 class="m-0">Welcome back <?= htmlspecialchars($_SESSION['username']) ?></h3>
    <p class="text-muted fst-italic">“Pets are not our whole life, but they make our lives whole.”</p>
  </div>

  <div class="container mt-5">
    <div class="row g-4">

      <!-- 🐾 Total Registered Pets -->
      <div class="col-md-4">
        <div class="card text-center shadow-sm border-0 rounded-4 bg-body">
          <div class="card-body py-4" style="background-color: #f4f8f4;">
            <div class="mb-3">
              <i class="bi bi-box2-heart fs-1" style="color: #00b140;"></i>
            </div>
            <h3 class="fw-bold" id="totalPets">0</h3>
            <p class="mb-0 text-muted">Total Pets</p>
            <small class="text-muted">Registered Records</small>
          </div>
        </div>
      </div>

      <!-- 👥 Total Users -->
      <div class="col-md-4">
        <div class="card text-center shadow-sm border-0 rounded-4 bg-body">
          <div class="card-body py-4" style="background-color: #f4f8f4;">
            <div class="mb-3">
              <i class="bi bi-people-fill fs-1" style="color: #00b140;"></i>
            </div>
            <h3 class="fw-bold" id="totalUsers">0</h3>
            <p class="mb-0 text-muted">Total Users</p>
            <small class="text-muted">System Accounts</small>
          </div>
        </div>
      </div>

      <!-- 📅 Today's Appointments -->
      <div class="col-md-4">
        <div class="card text-center shadow-sm border-0 rounded-4 bg-body">
          <div class="card-body py-4" style="background-color: #f4f8f4;">
            <div class="mb-3">
              <i class="bi bi-calendar-check-fill fs-1" style="color: #00b140;"></i>
            </div>
            <h3 class="fw-bold" id="todaysAppointments">0</h3>
            <p class="mb-0 text-muted">Today’s Appointments</p>
            <small class="text-muted">Scheduled for Today</small>
          </div>
        </div>
      </div>

    </div>

    <div class="row g-4 align-items-start mt-5">

      <!-- Bar Chart -->
      <div class="col-md-6">
        <div class="card text-center shadow-sm border-0 rounded-4 bg-body">
          <div class="card-body p-4" style="background-color: #f4f8f4;">
            <h6 class="text-primary fw-bold mb-4">Appointments Per Day (Last 7 Days)</h6>
            <div class="chart-container" style="position: relative; width: 100%; height: 300px;">
              <canvas id="appointmentsBarChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Pie Chart -->
      <div class="col-md-6">
        <div class="card text-center shadow-sm border-0 rounded-4 bg-body">
          <div class="card-body p-4" style="background-color: #f4f8f4;">
            <h6 class="text-primary fw-bold mb-4">Appointments by Service Type</h6>
            <div class="chart-container" style="position: relative; width: 100%; height: 300px;">
              <canvas id="servicePieChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Donut Chart -->
      <div class="col-md-6">
        <div class="card text-center shadow-sm border-0 rounded-4 bg-body">
          <div class="card-body p-4" style="background-color: #f4f8f4;">
            <h6 class="text-primary fw-bold mb-4">Vaccination Rate</h6>
            <div class="chart-container" style="position: relative; width: 100%; max-width: 300px; margin: 0 auto;">
              <canvas id="vaccinationDonut"></canvas>
            </div>
            <div class="mt-4 d-flex justify-content-center gap-4 small">
              <span><span class="badge bg-success me-1">&nbsp;</span> Vaccinated</span>
              <span><span class="badge bg-light border me-1">&nbsp;</span> Not Vaccinated</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Line Chart with Year Dropdown -->
      <div class="col-md-6">
        <div class="card text-center shadow-sm border-0 rounded-4 bg-body">
          <div class="card-body p-4" style="background-color: #f4f8f4;">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="text-primary fw-bold mb-0">Monthly Medical Records</h6>
              <select id="yearSelect" class="form-select form-select-sm w-auto">
                <?php
                  $currentYear = date('Y');
                  for ($y = $currentYear; $y >= 2020; $y--) {
                    echo "<option value='$y'>$y</option>";
                  }
                ?>
              </select>
            </div>
            <div class="chart-container" style="position: relative; width: 100%; height: 300px;">
              <canvas id="medicalCasesChart"></canvas>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>


  <div class="class-content" id="manage-pet">
  <div class="container-fluid py-4" style="background-color: #e7f0e5; border-radius: 12px;">

    <!-- 🔍 Search & Filter Right Aligned -->
    <div class="d-flex justify-content-end align-items-center mb-3 gap-2">
    <div class="position-relative mb-3" style="max-width: 280px;">
      <input type="text" class="form-control rounded-pill ps-5 text-center" placeholder="Search UID or Pet Name" id="petSearchInput" style="border: 1px solid #8bbf68;">
      <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
    </div>
    </div>

    <!-- 📄 White Table Card -->
    <div class="card border-0 rounded-4 shadow-sm" style="background-color: white;">
      <div class="card-body p-4" style="height: 450px; overflow-y: auto;">
        <div class="table-responsive rounded-4 border">
          <table class="table table-hover align-middle mb-0">
          <thead class="custom-thead">
            <tr>
              <th>ID</th>
              <th>Pet Name</th>
              <th>RFID UID</th>
              <th>Gender</th>
              <th>Owner Name</th>
              <th>Action</th>
            </tr>
          </thead>

            <tbody id="petTableBody">
              <!-- Dynamic content -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <button class="btn btn-success px-3 py-2 rounded-pill d-flex align-items-center gap-2"
        style="background-color: #a6d785; border: none; margin-top: 25px;"
        data-bs-toggle="offcanvas" data-bs-target="#addPetOffcanvas">
  <i class="bi bi-plus-circle-fill"></i> Add pet
</button>



  </div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="addPetOffcanvas" aria-labelledby="addPetOffcanvasLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="addPetOffcanvasLabel">Manage pet</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>

  <!-- 🐾 Offcanvas Body with Scroll -->
  <div class="offcanvas-body d-flex flex-column" style="height: 100%;">

  <form id="addPetForm" enctype="multipart/form-data" class="flex-grow-1">

            <!-- 📸 Image Upload -->
            <!-- 📸 Image Upload -->
      <div class="d-flex justify-content-center mb-4">
        <div class="position-relative" style="width: 120px; height: 120px;">
          <img src="" alt=""
              class="rounded-circle border border-dark object-fit-cover"
              id="petImagePreview" style="width: 100%; height: 100%; object-fit: cover;">
          <label for="petImageInput" class="position-absolute bottom-0 end-0 bg-light border rounded-circle p-1"
                style="cursor: pointer; transform: translate(25%, 25%);">
            <i class="bi bi-camera-fill"></i>
          </label>
          <input type="file" name="pet_image" id="petImageInput" accept="image/png, image/jpeg" style="display: none;">
        </div>
      </div>

      <!-- 🐾 Pet Name -->
      <div class="mb-3">
        <input type="text" name="petname" id="petname" class="form-control border border-dark rounded-pill"
              placeholder="Pet Name" required>
      </div>

      <!-- 🏷️ RFID UID -->
      <div class="mb-3">
        <input type="text" name="rfid_uid" class="form-control border border-dark rounded-pill text-center"
              id="rfidUIDInput" placeholder="Scan or enter RFID UID" required>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label for="dobInput" class="form-label fw-medium ps-1">Date of Birth</label>
          <input type="date" id="dobInput" name="dob" class="form-control border border-dark rounded-pill" required>
        </div>
        <div class="col-md-6">
          <label for="ageInput" class="form-label fw-medium ps-1">Age</label>
          <input type="text" id="ageInput" name="age" class="form-control border border-dark rounded-pill text-center" readonly>
        </div>
      </div>


      <!-- ♂️♀️ Gender -->
      <div class="mb-3 d-flex align-items-center gap-3 ps-1">
        <label class="fw-medium mb-0">Gender:</label>
        <div class="form-check d-flex align-items-center gap-1">
          <input class="form-check-input" type="checkbox" id="genderMale">
          <label class="form-check-label" for="genderMale">Male</label>
        </div>
        <div class="form-check d-flex align-items-center gap-1">
          <input class="form-check-input" type="checkbox" id="genderFemale">
          <label class="form-check-label" for="genderFemale">Female</label>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-md-6">
        <input type="text" id="breedInput" name="breed" class="form-control border border-dark rounded-pill" placeholder="Breed" required>
        </div>
        <div class="col-md-6">
        <input type="text" id="speciesInput" name="species" class="form-control border border-dark rounded-pill" placeholder="Species" required>
        </div>
      </div>


      <!-- 👤 User ID Dropdown -->
      <div class="mb-3">
        <label for="userSelect" class="form-label fw-semibold ps-1">Select Owner (User ID)</label>
        <div class="input-group">
          <select class="form-select border border-dark rounded-pill" name="user_id" id="userSelect" required>
            <option value="" disabled selected>Select user ID</option>
            <?php while($user = $user_query->fetch_assoc()): ?>
              <option value="<?= $user['User_id'] ?>"
                      data-name="<?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?>"
                      data-contact="<?= htmlspecialchars($user['ContactNumber']) ?>"
                      data-email="<?= htmlspecialchars($user['email']) ?>">
                  <?= htmlspecialchars($user['User_id']) ?>
              </option>
            <?php endwhile; ?>
          </select>
          <button type="button" class="btn btn-outline-secondary border-dark rounded-pill ms-2"
                  data-bs-toggle="modal" data-bs-target="#userListModal" title="View User Info">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>




      <!-- Owner Name -->
        <div class="mb-3">
          <input type="text" class="form-control border border-dark rounded-pill"
                id="ownerName" placeholder="Owner Name" readonly>
        </div>

        <!-- Contact No. -->
        <div class="mb-3">
          <input type="text" class="form-control border border-dark rounded-pill"
                id="ownerContact" placeholder="Contact No." readonly>
        </div>

        <!-- Email -->
        <div class="mb-3">
          <input type="email" class="form-control border border-dark rounded-pill"
                id="ownerEmail" placeholder="Email" readonly>
        </div>

    </form>

    <!-- ✅ Fixed Bottom Buttons -->
    <div class="mt-auto pt-2 d-flex justify-content-end gap-2 border-top">
      <button type="button" class="btn border border-dark rounded-pill px-4 py-1"
              style="background-color: white; color: black;" data-bs-dismiss="offcanvas">
        <i class="bi bi-x-circle-fill me-1"></i> CANCEL
      </button>
      <button type="submit" form="addPetForm" class="btn rounded-pill px-4 py-1"
              style="background-color: #8fbf73; color: white;">
        <i class="bi bi-bookmark-fill me-1"></i> SAVE
      </button>
    </div>
  </div>
</div>


<!-- User List Modal -->
<div class="modal fade" id="userListModal" tabindex="-1" aria-labelledby="userListModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header">
        <h5 class="modal-title" id="userListModalLabel">Registered Users</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- 🔍 Styled Search Input -->
          <div class="input-group mb-3" style="max-width: 300px; margin-left: auto; margin-right: auto;">
            <input type="text" class="form-control rounded-pill border-success" placeholder="Search"
                  id="userSearchInput" onkeyup="filterUsers()"
                  style="border-width: 2px;">
            <span class="input-group-text bg-transparent border-0 position-absolute end-0 me-2">
              <i class="bi bi-search text-success"></i>
            </span>
          </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover text-center align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Firstname</th>
                <th>Lastname</th>
              </tr>
            </thead>
            <tbody>
                <?php while ($user = $user_query_modal->fetch_assoc()): ?>
                  <tr>
                    <td><?= $user['User_id'] ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['firstname']) ?></td>
                    <td><?= htmlspecialchars($user['lastname']) ?></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>

          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Timeline Calendar Section -->
<div class="container mt-2" id="timelineSection" style="display:none;">
<div class="d-flex align-items-center justify-content-start mb-3 gap-2">
  <button id="backToAppointment" class="btn btn-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
    <i class="bi bi-arrow-left" style="font-size: 1.2rem;"></i>
  </button>
  <h4 class="fw-bold mb-0">Appointment Timeline</h4>
</div>



  <div id="calendar"></div>
</div>


  <div class="class-content text-center" id="Appointment">
  
  <div class="container mb-4 position-relative">
    <h4 class="text-center fw-bold mb-0">Select a Service</h4>
    <button id="timelineButton" class="btn btn-success btn-sm rounded-pill shadow-sm position-absolute" style="top: 50%; right: 0; transform: translateY(-50%);">
      <i class="bi bi-clock-history me-1"></i> Timeline
    </button>
  </div>
  <div class="container">
    <div class="row justify-content-center">
      <?php
      $service_query = "SELECT * FROM services";
      $service_result = $conn->query($service_query);

      if ($service_result->num_rows > 0):
          while ($service = $service_result->fetch_assoc()):
      ?>
        <div class="col-md-4 col-sm-6 mb-4 d-flex justify-content-center">
          <div class="card service-card h-100 rounded-4 border shadow-sm" 
               data-service="<?= htmlspecialchars($service['Typeofservices']) ?>" 
               style="cursor: pointer; width: 100%; max-width: 280px;">
            <div class="card-body text-center py-5">
              <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($service['Typeofservices']) ?></h5>
            </div>
          </div>
        </div>
      <?php
          endwhile;
      else:
      ?>
        <div class="col-12">
          <p class="text-muted text-center">No services available.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php
renderServiceSection("groomingSection", "Grooming", $services, $available_slots, $appointment_details);
renderServiceSection("vaccinationSection", "Vaccination", $services, $available_slots, $appointment_details);
renderServiceSection("checkupSection", "Check-up", $services, $available_slots, $appointment_details);
function renderServiceSection($sectionId, $serviceName, $services, $available_slots, $appointment_details) {
?>
<div class="class-content" id="<?= $sectionId ?>">
  <div class="row">
    <?php foreach ($services[$serviceName] as $service): ?>
      <div class=" mx-auto mb-4">
        <div class="card shadow-sm border rounded-4">
          <div class="card-body text-center py-4">
            <p class="fw-bold fs-3 mb-4 text-success">
              Create an appointment in <?= htmlspecialchars($service['Typeofservices']) ?> Services
            </p>
            <button class="btn btn-success create-appointment-btn" data-service="<?= htmlspecialchars($service['Typeofservices']) ?>">
              Create Now!
            </button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="row">
  <?php foreach ($available_slots as $slot): ?>
    <?php if ($slot['type_of_service'] === $serviceName): ?>
      <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border rounded-4" id="slot-card-<?= $slot['id'] ?>">
          <div class="card-body text-center py-3 px-2" style="font-size: 0.9rem;">
            <p><strong>ID:</strong> <?= htmlspecialchars($slot['id']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($slot['date']) ?></p>
            <p><strong>Time:</strong> <?= date('g:i A', strtotime($slot['time'])) ?></p> <!-- 12hr format -->
            <p><strong>Status:</strong> <?= htmlspecialchars($slot['status']) ?></p>

            <!-- ✅ Action Buttons -->
            <div class="d-flex justify-content-center mt-3">
              <button class="btn btn-warning btn-sm me-2 edit-slot-btn"
                data-id="<?= $slot['id'] ?>"
                data-date="<?= $slot['date'] ?>"
                data-time="<?= $slot['time'] ?>"
                data-service="<?= $slot['type_of_service'] ?>"
                data-status="<?= $slot['status'] ?>">
                <i class="bi bi-pencil-square me-1"></i>
              </button>

              <button class="btn btn-outline-secondary btn-sm me-2 view-slot-btn"
                data-id="<?= $slot['id'] ?>"
                data-date="<?= $slot['date'] ?>"
                data-time="<?= $slot['time'] ?>"
                data-service="<?= $slot['type_of_service'] ?>"
                <?= $slot['status'] !== 'Pending' ? 'disabled' : '' ?>>
                <i class="bi <?= $slot['status'] === 'Pending' ? 'bi-eye' : 'bi-eye-slash' ?>"></i>
              </button>

              <button class="btn btn-danger btn-sm delete-slot-btn" data-id="<?= $slot['id'] ?>">
                <i class="bi bi-trash"></i>
              </button>
            </div>
            <!-- ✅ End of Buttons -->
          </div>
        </div>
      </div>
    <?php endif; ?>
  <?php endforeach; ?>
</div>


</div>
<?php
}
?>

<div class="class-content" id="history">
  <h4 class="mb-4">Appointment History</h4>

  <div class="d-flex flex-wrap gap-2 align-items-center mb-3 justify-content-start">

  <!-- Year -->
  <select id="filterYear" class="form-select form-select-sm" style="width: auto;">
    <option value="">All Years</option>
    <?php
      $currentYear = date('Y');
      for ($y = $currentYear; $y >= 2020; $y--) {
        echo "<option value='$y'>$y</option>";
      }
    ?>
  </select>

  <!-- Month -->
  <select id="filterMonth" class="form-select form-select-sm" style="width: auto;">
    <option value="">All Months</option>
    <?php
      foreach (range(1, 12) as $m) {
        $monthName = date('F', mktime(0, 0, 0, $m, 1));
        echo "<option value='" . str_pad($m, 2, '0', STR_PAD_LEFT) . "'>$monthName</option>";
      }
    ?>
  </select>

  <!-- Service -->
  <select id="filterService" class="form-select form-select-sm" style="width: auto;">
    <option value="">All Services</option>
    <option value="Grooming">Grooming</option>
    <option value="Vaccination">Vaccination</option>
    <option value="Check-up">Check-up</option>
  </select>

</div>


  <div class="card shadow-sm rounded-4 border-0">
    <div class="card-body" style="background-color: #f4f8f4;">
      <div class="table-responsive">
        <table class="table align-middle text-center">
        <thead class="custom-thead">
            <tr>
              <th>Owner Name</th>
              <th>Date</th>
              <th>Time</th>
              <th>Type of Service</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="adminHistoryTableBody">
            <tr><td colspan="5" class="text-muted">Loading...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>





  


<!-- PDF Preview Modal -->
<div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfModalLabel">Appointment Report (PDF Preview)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <iframe id="pdfFrame" src="" style="width: 100%; height: 80vh;" frameborder="0"></iframe>
      </div>
    </div>
  </div>
</div>


<div id="report-appointment" class="class-content">
  <h3 class="mb-3">📅 Appointment Report</h3>

  <!-- Dropdown Filter -->
  <div class="row g-3 mb-4 align-items-end">
    <div class="col-md-4">
      <label for="filterSelect" class="form-label d-flex align-items-center gap-2">
        <i class="bi bi-funnel"></i> Filter by:
      </label>
      <div class="input-group">
        <span class="input-group-text bg-success text-white"><i class="bi bi-calendar-week"></i></span>
        <select id="filterSelect" class="form-select border-success text-success">
          <option value="week"> Week</option>
          <option value="month">Month</option>
          <option value="year">Year</option>
        </select>
      </div>
    </div>
    <div class="col-auto d-flex align-items-end">
      <button type="button" class="btn btn-success d-flex justify-content-center align-items-center rounded px-3 py-2" id="viewReportBtn" title="Generate Report">
        <i class="bi bi-file-earmark-pdf"></i>
      </button>
    </div>
  </div>

  <!-- Totals -->
  <div class="mb-3">
    <p><strong>Total Appointments Booked:</strong> <span id="totalBooked">0</span></p>
    <p><strong>Status Summary:</strong>
      ✅ Completed: <span id="totalCompleted">0</span> |
      🕒 Pending: <span id="totalPending">0</span> |
      ❌ Cancelled/No-shows: <span id="totalCancelled">0</span>
    </p>
  </div>

  <!-- Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
      <thead class="table-success text-center">
        <tr>
          <th>UID</th>
          <th>Pet Name</th>
          <th>Owner Name</th>
          <th>Date</th>
          <th>Time</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="appointmentTableBody">
        <!-- Filled dynamically via JS -->
      </tbody>
    </table>
  </div>
</div>

<div id="report-medical" class="class-content">
<h4 class="mb-4">🩺 Medical History Report</h4>

<!-- Option A: Per Pet Report -->
<div class="card mb-3">
  <div class="card-header bg-info text-white">
    Option A – Per Pet
  </div>
  <div class="card-body">
    <?php
    $query = "SELECT m.*, p.petname, p.Species, i.Firstname, i.Lastname
              FROM medical m
              JOIN pet_info p ON m.pet_id = p.pet_id
              JOIN information i ON p.user_id = i.User_id
              ORDER BY m.Date DESC";
    $result = mysqli_query($conn, $query);
    $current_pet = '';
    while ($row = mysqli_fetch_assoc($result)) {
        if ($current_pet !== $row['petname']) {
            if ($current_pet !== '') echo "</tbody></table><hr>";
            $current_pet = $row['petname'];
            echo "<h5 class='mt-3 text-success'>Pet: {$row['petname']} ({$row['Species']}) - Owner: {$row['Firstname']} {$row['Lastname']}</h5>";
            echo "<table class='table table-bordered mt-2'><thead><tr>
                    <th>Date</th><th>Time</th><th>Weight</th><th>Temp</th><th>Symptoms</th>
                    <th>Diagnosis</th><th>Treatment</th><th>Next Visit</th><th>Vet Notes</th>
                  </tr></thead><tbody>";
        }
        echo "<tr>
                <td>{$row['Date']}</td><td>{$row['Time']}</td><td>{$row['weight']}</td><td>{$row['temperature']}</td>
                <td>{$row['symptoms']}</td><td>{$row['diagnosis']}</td><td>{$row['treatment']}</td>
                <td>{$row['next_visit']}</td><td>{$row['vet_notes']}</td>
              </tr>";
    }
    if ($current_pet !== '') echo "</tbody></table>";
    ?>
  </div>
</div>

<!-- Option B: Summary Report -->
<div class="card">
  <div class="card-header bg-secondary text-white">
    Option B – Monthly Summary
  </div>
  <div class="card-body">
    <?php
    // Total treated pets
    $treated = mysqli_query($conn, "SELECT DISTINCT pet_id FROM medical");
    $total_treated = mysqli_num_rows($treated);

    // Count per vet - dummy: since no vet name in table, simulate with user_id or vet_notes
    $count_per_vet = mysqli_query($conn, "SELECT vet_notes AS vet, COUNT(*) AS count FROM medical GROUP BY vet_notes");

    // Most common diagnosis
    $common_diag = mysqli_query($conn, "SELECT diagnosis, COUNT(*) AS count FROM medical GROUP BY diagnosis ORDER BY count DESC LIMIT 1");
    $top_diag = mysqli_fetch_assoc($common_diag);

    // Service summary - count from medical + vaccination
    $med_count = mysqli_query($conn, "SELECT COUNT(*) AS count FROM medical");
    $vac_count = mysqli_query($conn, "SELECT COUNT(*) AS count FROM vaccination");
    $med_total = mysqli_fetch_assoc($med_count)['count'];
    $vac_total = mysqli_fetch_assoc($vac_count)['count'];
    ?>

    <ul class="list-group">
      <li class="list-group-item">Total Pets Treated: <strong><?= $total_treated ?></strong></li>
      <li class="list-group-item">Most Common Diagnosis: <strong><?= $top_diag['diagnosis'] ?> (<?= $top_diag['count'] ?> cases)</strong></li>
      <li class="list-group-item">Service Summary:
        <ul>
          <li>Check-up: <?= $med_total ?> records</li>
          <li>Vaccination: <?= $vac_total ?> records</li>
        </ul>
      </li>
    </ul>

    <h6 class="mt-3">Records per Vet (Simulated from vet_notes):</h6>
    <table class="table table-striped">
      <thead>
        <tr><th>Vet</th><th>Record Count</th></tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($count_per_vet)) : ?>
          <tr><td><?= $row['vet'] ?: 'Unknown' ?></td><td><?= $row['count'] ?></td></tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</div>

<div id="report-registered" class="class-content">
<h3>🐶 Registered Pets Report</h3>
  <p>Summary of all registered pets and breakdown by type, age, and location.</p>

  <button class="btn btn-primary mb-3" id="loadPetsReport">📥 Load Report</button>

  <div id="petsReportContent"></div>
</div>





<!-- Medical Folders Section -->
<div class="class-content" id="medical" style="display: none;">
  <div class="container py-4">
    <h4 class="fw-bold mb-4">Medical Records</h4>

    <div class="row" id="petFolders">
      <?php
      $query = "SELECT petname FROM pet_info";
      $result = mysqli_query($conn, $query);

      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo '
          <div class="col-md-3 mb-4 d-flex flex-column align-items-center">
            <button class="folder-btn border-0 bg-transparent" data-petname="' . htmlspecialchars($row['petname']) . '">
              <i class="bi bi-folder-fill" style="font-size: 80px; color: #f7c600;"></i>
              <p class="mt-2 fw-bold text-center">' . htmlspecialchars($row['petname']) . '</p>
            </button>
          </div>
          ';
        }
      } else {
        echo '
        <div class="card shadow-sm border-0 rounded-4">
          <div class="card-body p-4">
            <p class="text-muted">No medical records available yet.</p>
          </div>
        </div>
        ';
      }
      ?>
    </div>
  </div>
</div>

<!-- Pet Medical Record Details Section -->
<div class="class-content" id="petMedicalRecord" style="display: none;">
  <div class="container py-4">
  <div class="d-flex align-items-center mb-4">
  <button id="backToFolders" class="btn rounded-circle d-flex align-items-center justify-content-center me-3" 
      style="width: 60px; height: 60px; background-color: #228B22; border: none;">
      <i class="bi bi-arrow-left" style="font-size: 24px; color: white;"></i>
  </button>

  <h5 id="petNameTitle" class="fw-bold mb-0"></h5>
</div>


<div class="card shadow-sm border-0 rounded-4">
  <div class="card-body p-4">
    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" id="medicalTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="checkup-tab" data-bs-toggle="tab" data-bs-target="#checkup" type="button" role="tab" aria-controls="checkup" aria-selected="true">
          Check-up
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="vaccination-tab" data-bs-toggle="tab" data-bs-target="#vaccination" type="button" role="tab" aria-controls="vaccination" aria-selected="false">
          Vaccination
        </button>
      </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="medicalTabsContent">
      <!-- Check-up Tab -->
        <div class="tab-pane fade show active" id="checkup" role="tabpanel" aria-labelledby="checkup-tab">
          <div class="table-responsive mb-3">
            <table class="table table-bordered" id="checkupTable">
            <thead>
              <tr>
                <th>UID</th>
                <th>Pet Name</th>
                <th>Species</th>
                <th>Weight</th>
                <th>Temperature</th>
                <th>Symptoms</th>
                <th>Diagnosis</th>
                <th>Treatment</th>
                <th>Next Visit</th>
                <th>Vet Notes</th>
                <th>Date</th>
                <th>Time</th>
              </tr>
            </thead>

              <tbody>
                <!-- Dynamic records will be injected here -->
              </tbody>
            </table>
          </div>
          <div class="text-end">
            <button class="btn btn-success" id="addCheckupBtn">
              <i class="bi bi-plus-circle me-1"></i> Add Check-up
            </button>
          </div>
        </div>

        <!-- Vaccination Tab -->
        <div class="tab-pane fade" id="vaccination" role="tabpanel" aria-labelledby="vaccination-tab">
          <div class="table-responsive mb-3">
          <table class="table table-bordered" id="vaccinationTable">
          <thead>
          <tr>
            <th>UID</th>
            <th>Pet Name</th>
            <th>Species</th>
            <th>Vaccine</th>
            <th>Dosage</th>
            <th>Frequency</th>
            <th>Symtopms</th>
            <th>Disease</th>
            <th>Date</th>
            <th>Time</th>
          </tr>
        </thead>
            <tbody>
              <!-- Dynamic records will be injected here -->
            </tbody>
          </table>
          </div>
          <div class="text-end">
            <button class="btn btn-success" id="addVaccineBtn">
              <i class="bi bi-plus-circle me-1"></i> Add Vaccination
            </button>
          </div>
        </div>

    </div>
  </div>
</div>


  </div>
</div>





</div> <!-- main-content -->

<div class="modal fade" id="addVaccineModal" tabindex="-1" aria-labelledby="addVaccineModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="addVaccineModalLabel">Add Vaccine Record</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="addVaccineForm">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">UID</label>
              <input type="text" class="form-control" name="uid_vac" id="uid_vac" required autofocus>
            </div>
            <div class="col-md-6">
              <label class="form-label">Pet Name</label>
              <input type="text" class="form-control" name="petname_vac" id="petname_vac" readonly required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Species</label>
              <input type="text" class="form-control" name="species_vac" id="species_vac" readonly required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Vaccine</label>
              <input type="text" class="form-control" name="vaccine" id="vaccine" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Dosage</label>
              <input type="text" class="form-control" name="dosage" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Frequency</label>
              <input type="text" class="form-control" name="frequency" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Symptom</label>
              <input type="text" class="form-control" name="symptom" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Disease</label>
              <input type="text" class="form-control" name="disease" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Date</label>
              <input type="date" class="form-control" name="date_vac" required>
            </div>
            <div class="col-md-6 mt-3">
              <label class="form-label">Time</label>
              <input type="time" class="form-control" name="time_vac" required>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="addVaccineForm" class="btn btn-success">Save</button>
      </div>
    </div>
  </div>
</div>

<!-- 💾 Vaccination Save Confirmation Modal -->
<div class="modal fade" id="confirmSaveVaccinationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="mb-3 fw-semibold">Do you want to save this vaccination?</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <button class="btn btn-success btn-sm" id="confirmSaveVaccinationBtn">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- ✅ Vaccine Added Success Modal -->
<div class="modal fade" id="vaccinationAddedSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-check-circle text-success" style="font-size: 2.5rem;"></i>
        <p class="mt-2 mb-0">Vaccine record successfully added!</p>
      </div>
    </div>
  </div>
</div>


<!-- 💾 Check-up Save Confirmation Modal -->
<div class="modal fade" id="confirmSaveCheckupModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="mb-3 fw-semibold">Do you want to save this check-up?</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <button class="btn btn-success btn-sm" id="confirmSaveCheckupBtn">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Check-up Added Success Modal -->
<div class="modal fade" id="checkupAddedSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-check-circle text-success" style="font-size: 2.5rem;"></i>
        <p class="mt-2 mb-0">Check-up record successfully added!</p>
      </div>
    </div>
  </div>
</div>



<!-- Add Check-up Modal -->
<div class="modal fade" id="addCheckupModal" tabindex="-1" aria-labelledby="addCheckupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="addCheckupModalLabel">Add Check-up Record</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="addCheckupForm">
          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">UID</label>
              <input type="text" class="form-control" name="uid" id="uid_check" required autofocus>
            </div>
            <div class="col-md-4">
              <label class="form-label">Pet Name</label>
              <input type="text" class="form-control" name="petname" id="petname_check" readonly required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Species</label>
              <input type="text" class="form-control" name="species" id="species_check" readonly required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Weight</label>
              <input type="text" class="form-control" name="weight" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Temperature</label>
              <input type="text" class="form-control" name="temperature" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Next Visit</label>
              <input type="date" class="form-control" name="next_visit" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Symptoms</label>
              <input type="text" class="form-control" name="symptoms" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Diagnosis</label>
              <input type="text" class="form-control" name="diagnosis" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Treatment</label>
              <input type="text" class="form-control" name="treatment" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Vet Notes</label>
              <input type="text" class="form-control" name="vet_notes" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Date</label>
              <input type="date" class="form-control" name="date" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Time</label>
              <input type="time" class="form-control" name="time" required>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="addCheckupForm" class="btn btn-success">Save</button>
      </div>
    </div>
  </div>
</div>



<!-- View Slot Modal -->
<div class="modal fade" id="viewSlotModal" tabindex="-1" aria-labelledby="viewSlotModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="viewSlotModalLabel">Appointment Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="font-size: 0.95rem;">
        <p><strong>ID:</strong> <span id="view-id"></span></p>
        <p><strong>Date:</strong> <span id="view-date"></span></p>
        <p><strong>Time:</strong> <span id="view-time"></span></p>
        <p><strong>Type of Service:</strong> <span id="view-service"></span></p>
        <p><strong>Full Name:</strong> <span id="view-fullname"></span></p>
        <p><strong>Email:</strong> <span id="view-email"></span></p>
        <p><strong>Description:</strong> <span id="view-description"></span></p>
      </div>
      <div class="modal-footer">
        <form id="approve-form">
          <input type="hidden" name="approve_slot_id" id="approve-slot-id">
          <button type="submit" class="btn btn-success btn-sm">Approve Booking</button>
        </form>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>




<!-- Appointment Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-labelledby="appointmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body p-4" style="background-color: #f8f9fa;">

        <!-- Modal Title with dynamic service type -->
        <h5 class="mb-4" id="modalServiceTitle">Create Appointment</h5>

        <div class="row g-3">
          <!-- Left Side: Calendar -->
          <div class="col-lg-4">
            <label class="form-label">Date</label>
            <div class="d-flex flex-column">
              <input type="text" id="appointmentDate" class="form-control mb-1" readonly style="background-color: #f1f1f1; cursor: default; width: 100%;">
              <div id="calendarContainer" style="margin-top: 10px;"></div>
            </div>
          </div>

          <!-- Right Side: Time & Service -->
          <div class="col-lg-8">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Time</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-clock"></i></span>
                  <input type="time" class="form-control" id="appointmentTime">
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Service</label>
                <input type="text" class="form-control" id="appointmentService" readonly style="background-color: #e9ecef;">
              </div>
            </div>

            <!-- Preview Table -->
            <h6 class="mt-4">Preview of Added Slots</h6>
            <div class="table-responsive">
              <table class="table table-bordered" id="slotsTable">
                <thead class="table-light">
                  <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>

            <!-- Buttons under table -->
            <div class="d-flex flex-column flex-md-row gap-2 mt-3">
              <button type="button" class="btn btn-success w-100" id="addSlotBtn">Add</button>
              <form method="POST" id="batchInsertForm" class="w-100">
                <input type="hidden" name="batch_data" id="batchData">
                <button type="submit" name="submit_slots" class="btn btn-primary w-100" id="submitSlotsBtn">Submit All Slots</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>




<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content" style="border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);">
      <div class="modal-body text-center">
        <i class="fas fa-check-circle" style="font-size: 3rem; color: #28a745;"></i>
        <p class="mt-3" id="successModalMessage">Success!</p>
      </div>
    </div>
  </div>
</div>

<!-- Submit Confirmation Modal -->
<div class="modal fade" id="confirmSlotModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="mb-3 fw-semibold">Submit these appointment slots?</p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <button type="button" class="btn btn-primary btn-sm" id="confirmSubmitSlotsBtn">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Success Modal -->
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


<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="mb-3 fw-semibold">Are you sure you want to delete this appointment slot?</p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 🛠️ Main Edit Modal -->
<div class="modal fade" id="editSlotModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Slot Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- ID -->
        <div class="mb-2">
          <label class="form-label">ID</label>
          <input type="text" id="editSlotIdDisplay" class="form-control" disabled>
        </div>

        <!-- Date -->
        <div class="mb-2">
          <label class="form-label">Date</label>
          <input type="date" id="editSlotDate" class="form-control">
        </div>

        <!-- Time -->
        <div class="mb-2">
          <label class="form-label">Time</label>
          <input type="time" id="editSlotTime" class="form-control">
        </div>

        <!-- Type of Service -->
        <div class="mb-2">
          <label class="form-label">Type of Service</label>
          <input type="text" id="editSlotService" class="form-control" disabled>
        </div>

        <!-- Status -->
        <div class="mb-2">
          <label class="form-label">Status</label>
          <input type="text" id="editSlotStatus" class="form-control" disabled>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary btn-sm" id="openConfirmEditModal">Save</button>
      </div>
    </div>
  </div>
</div>




<!-- Confirm Edit Modal -->
<div class="modal fade" id="confirmEditSlotModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="mb-3 fw-semibold">Save changes to this slot?</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <button class="btn btn-primary btn-sm" id="confirmEditSlotBtn">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<!-- Confirm Delete Modal -->
<div class="modal fade" id="deleteSlotModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="mb-3 fw-semibold">Delete this slot?</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <button class="btn btn-danger btn-sm" id="confirmDeleteSlotBtn">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 🟢 Update Success Modal -->
<div class="modal fade" id="slotUpdateSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-check-circle text-success" style="font-size: 2.5rem;"></i>
        <p class="mt-2 mb-0">Slot updated successfully!</p>
      </div>
    </div>
  </div>
</div>

<!-- 🔴 Delete Success Modal -->
<div class="modal fade" id="slotDeleteSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-check-circle text-danger" style="font-size: 2.5rem;"></i>
        <p class="mt-2 mb-0">Slot deleted successfully!</p>
      </div>
    </div>
  </div>
</div>


<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 bg-transparent">
      <div class="modal-body text-center">

        <!-- Progress Bar -->
        <div class="progress" style="height: 25px; border-radius: 20px;">
          <div id="loadingBar" class="progress-bar bg-success" role="progressbar"
            style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
            <span id="loadingPercent" class="fw-bold text-white">0%</span>
          </div>
        </div>

        <!-- Label -->
        <p class="text-success mt-3 fw-semibold">Processing approval...</p>

      </div>
    </div>
  </div>
</div>





<div class="modal fade" id="confirmApproveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="mb-3 fw-semibold">Approve this appointment?</p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <button type="button" class="btn btn-success btn-sm" id="confirmApproveBtn">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Success Modal -->
<div class="modal fade" id="approveSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
        <p class="mt-2 mb-0">Appointment approved successfully!</p>
      </div>
    </div>
  </div>
</div>

<!-- 📋 Confirm Save Pet Modal -->
<div class="modal fade" id="confirmSaveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="mb-3 fw-semibold">Save this pet to the system?</p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">No</button>
          <button type="button" class="btn btn-success btn-sm" id="confirmSaveBtn">Yes</button>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- ✅ Pet Save Success Modal -->
<div class="modal fade" id="saveSuccessModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-body text-center">
        <i class="fas fa-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
        <p class="mt-2 mb-0">Pet added successfully!</p>
      </div>
    </div>
  </div>
</div>
<!-- Logout Confirmation Modal -->
<!-- Minimal Logout Confirmation Modal -->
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


<div class="modal fade" id="viewRFIDModal" tabindex="-1" aria-labelledby="viewRFIDModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 shadow border-0" style="background-color: #e7f0e5;">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold text-success" id="viewRFIDModalLabel">Pet Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body px-4">
        <div class="row g-4">
          <!-- Circular Pet Image + Pet Name Below -->
          <div class="col-md-4 d-flex flex-column justify-content-start align-items-center">
            <div class="rounded-circle border shadow mb-2" style="width: 150px; height: 150px; overflow: hidden;">
              <img id="petPic" src="" alt="Pet Picture"
                   class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <h5 id="petName" class="fw-bold text-center text-dark" style="font-size: 1.3rem; margin-bottom: 0;"></h5>
          </div>

          <!-- Info fields in profile style -->
          <div class="col-md-8">
            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">RFID UID</label>
                <input type="text" id="rfidUID" class="form-control bg-light border-0 rounded-pill" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Age</label>
                <input type="text" id="age" class="form-control bg-light border-0 rounded-pill" readonly>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Species</label>
                <input type="text" id="species" class="form-control bg-light border-0 rounded-pill" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Breed</label>
                <input type="text" id="breed" class="form-control bg-light border-0 rounded-pill" readonly>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Gender</label>
                <input type="text" id="gender" class="form-control bg-light border-0 rounded-pill" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Owner</label>
                <input type="text" id="petOwner" class="form-control bg-light border-0 rounded-pill" readonly>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



 <?php include 'js/c.php' ?>
 <?php include 'js/report.php' ?>

  </body>
  </html>