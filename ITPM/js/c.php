<script>

function loadDashboardStats() {
  $.ajax({
    url: 'dbadmin/get_dashboard.php',
    method: 'GET',
    dataType: 'json',
    success: function(data) {
      $('#totalPets').text(data.pets);
      $('#totalUsers').text(data.users);
      $('#todaysAppointments').text(data.today);
    }
  });
}

// Load immediately
loadDashboardStats();

// PIE CHART – Appointments by Service Type
fetch('dbadmin/get_dashboard.php?action=service_stats')
  .then(response => response.json())
  .then(data => {
    const ctx = document.getElementById('servicePieChart').getContext('2d');
    new Chart(ctx, {
      type: 'pie',
      data: {
        labels: data.labels,
        datasets: [{
          data: data.counts,
          backgroundColor: ['#2E6F40', '#68BA7F', '#CFFFDC'],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  });

// BAR CHART – Appointments Per Day
fetch('dbadmin/get_dashboard.php?action=appointments_per_day')
  .then(response => response.json())
  .then(data => {
    const ctx = document.getElementById('appointmentsBarChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: data.dates.reverse(),
        datasets: [{
          label: 'Number of Appointments',
          data: data.counts.reverse(),
          backgroundColor: '#2E6F40'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1,
              precision: 0
            }
          }
        },
        plugins: {
          legend: { display: false }
        }
      }
    });
  });

// DONUT CHART – Vaccination Rate
fetch('dbadmin/get_dashboard.php?action=vaccination_rate')
  .then(res => res.json())
  .then(data => {
    const ctx = document.getElementById('vaccinationDonut').getContext('2d');
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['Vaccinated', 'Not Vaccinated'],
        datasets: [{
          data: [data.vaccinated, data.unvaccinated],
          backgroundColor: ['#2E6F40', '#e9ecef'],
          borderWidth: 0
        }]
      },
      options: {
        cutout: '70%',
        responsive: true,
        plugins: {
          legend: { display: false }
        }
      }
    });
  });

// LINE CHART – Monthly Medical Records
let medicalChart;

function loadMedicalChart(year) {
  fetch(`dbadmin/get_dashboard.php?action=medical_monthly&year=${year}`)
    .then(res => res.json())
    .then(data => {
      const ctx = document.getElementById('medicalCasesChart').getContext('2d');
      if (medicalChart) medicalChart.destroy();

      medicalChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: data.months,
          datasets: [{
            label: `Medical Cases (${year})`,
            data: data.counts,
            borderColor: '#2E6F40',
            backgroundColor: 'rgba(46, 111, 64, 0.2)',
            pointBackgroundColor: '#2E6F40',
            pointBorderColor: '#fff',
            pointRadius: 4,
            pointHoverRadius: 6,
            borderWidth: 2,
            tension: 0.4,
            fill: true
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true,
              ticks: { stepSize: 1, precision: 0 },
              grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: {
              grid: { display: false }
            }
          },
          plugins: {
            legend: { display: false }
          }
        }
      });
    });
}


// Auto-load current year on page load
document.addEventListener('DOMContentLoaded', () => {
  const yearSelect = document.getElementById('yearSelect');
  loadMedicalChart(yearSelect.value);
  yearSelect.addEventListener('change', () => loadMedicalChart(yearSelect.value));
});



$(document).ready(function () {
  $('#showUserInfoBtn').on('click', function (e) {
    e.preventDefault(); // Only prevent View Account click

    const targetId = $(this).data('target');
    $('.class-content').hide();          
    $('#' + targetId).slideDown();       
  });
});


$(document).ready(function () {
  // Sidebar links click
  $(".nav-link").on("click", function () {
    const target = $(this).data("target");

    if (target) {
      $(".class-content, #timelineSection").hide(); // Hide all sections
      $("#" + target).show(); // Show the selected section

      // Special case: if user clicks "Appointment" reset calendar
      if (target === "Appointment") {
        $("#timelineSection").hide(); // Also make sure Timeline is hidden
      }
    }
  });

  // Timeline button click (inside Appointment)
  $("#timelineButton").on("click", function () {
    $(".class-content").hide(); // Hide all other content
    $("#timelineSection").show(); // Show timeline calendar
  });

  // Back button from Timeline to Appointment
  $("#backToAppointment").on("click", function () {
    $("#timelineSection").hide();
    $("#Appointment").show();
  });
});



    const sidebar = document.getElementById('sidebar');
    const collapseSidebarBtn = document.getElementById('collapseSidebar');
    const menuToggle = document.getElementById('menuToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    // Collapse (desktop)
    collapseSidebarBtn.addEventListener('click', () => {
      sidebar.classList.toggle('icon-only');
      document.body.classList.toggle('sidebar-collapsed');
    });


    // Toggle sidebar (mobile)
    menuToggle.addEventListener('click', () => {
      sidebar.classList.toggle('mobile-show');
      backdrop.classList.toggle('show');
    });

    backdrop.addEventListener('click', () => {
      sidebar.classList.remove('mobile-show');
      backdrop.classList.remove('show');
    });

    // Content Switching
    const navLinks = document.querySelectorAll('.sidebar .nav-link[data-target]');
    const contents = document.querySelectorAll('.class-content');

    navLinks.forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();

        const targetId = link.getAttribute('data-target');

        // Hide all sections
        contents.forEach(section => section.classList.remove('active'));

        // Show the selected one
        const targetSection = document.getElementById(targetId);
        if (targetSection) {
          targetSection.classList.add('active');
        }

        // Hide sidebar on mobile after selection
        if (window.innerWidth <= 768) {
          sidebar.classList.remove('mobile-show');
          backdrop.classList.remove('show');
        }
      });
    });

    document.addEventListener('DOMContentLoaded', function () {
  const serviceCards = document.querySelectorAll('.service-card');

  serviceCards.forEach(card => {
    card.addEventListener('click', function () {
      serviceCards.forEach(c => c.classList.remove('selected-service'));
      this.classList.add('selected-service');

      const selectedService = this.dataset.service;
      console.log('Selected:', selectedService);
    });

    // Optional hover scaling
    card.addEventListener('mouseenter', () => {
      card.style.transform = 'scale(1.03)';
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = 'scale(1)';
    });
  });
});
$(document).ready(function () {
  $(".service-card").on("click", function () {
    const selectedService = $(this).data("service").toLowerCase();
    const sectionMap = {
      "grooming": "#groomingSection",
      "vaccination": "#vaccinationSection",
      "check-up": "#checkupSection",
      "check up": "#checkupSection"
    };

    $(".class-content").hide();
    $("#timelineSection").hide();

    if (sectionMap[selectedService]) {
      $(sectionMap[selectedService]).show();
    } else {
      alert("No section matched for: " + selectedService);
    }
  });
});

  $(document).ready(function () {
    $('.create-appointment-btn').on('click', function () {
      const selectedService = $(this).data('service');

      // Set values in modal
      $('#appointmentService').val(selectedService);
      $('#modalServiceTitle').text('Create Appointment for ' + selectedService);

      // Optional reset
      $('#appointmentDate').val('');
      $('#appointmentTime').val('');

      $('#appointmentModal').modal('show');
    });
  });

  let slotData = [];
let selectedId = null;



function formatManilaDateTime(date, time) {
  const rawDateTime = new Date(`${date}T${time}`);
  const manilaString = rawDateTime.toLocaleString("en-US", { timeZone: "Asia/Manila" });
  const manilaDateTime = new Date(manilaString);

  const formattedDate = manilaDateTime.getFullYear() + '-' +
                        String(manilaDateTime.getMonth() + 1).padStart(2, '0') + '-' +
                        String(manilaDateTime.getDate()).padStart(2, '0');

  const formattedTime = String(manilaDateTime.getHours()).padStart(2, '0') + ':' +
                        String(manilaDateTime.getMinutes()).padStart(2, '0') + ':00';

  return { formattedDate, formattedTime };
}

function formatTime12hr(time24) {
  const [hour, minute] = time24.split(':');
  const h = parseInt(hour, 10);
  const ampm = h >= 12 ? 'PM' : 'AM';
  const hour12 = h % 12 || 12;
  return `${hour12}:${minute} ${ampm}`;
}

$('#addSlotBtn').on('click', function () {
  const date = $('#appointmentDate').val();
  const time = $('#appointmentTime').val();
  const service = $('#appointmentService').val();

  if (!date || !time || !service) {
    alert("Please fill in all fields before adding.");
    return;
  }

  const { formattedDate, formattedTime } = formatManilaDateTime(date, time);

  slotData.push({ date: formattedDate, time: formattedTime, service });

  const row = `
    <tr>
      <td>${formattedDate}</td>
      <td>${formatTime12hr(formattedTime)}</td>
      <td>${service}</td>
      <td><button class="btn btn-sm btn-danger remove-slot">Remove</button></td>
    </tr>
  `;
  $('#slotsTable tbody').append(row);
});

$(document).on('click', '.remove-slot', function () {
  const rowIndex = $(this).closest('tr').index();
  slotData.splice(rowIndex, 1);
  $(this).closest('tr').remove();
});


$('#submitSlotsBtn').on('click', function (e) {
  e.preventDefault();
  $('#confirmSlotModal').modal('show');
});

$('#confirmSubmitSlotsBtn').on('click', function () {
  if (slotData.length === 0) {
    alert("No slots to submit.");
    return;
  }

  $.ajax({
    url: 'dbadmin/insert_slot.php',
    type: 'POST',
    data: { slots: JSON.stringify(slotData) },
    success: function (response) {
      $('#confirmSlotModal').modal('hide');
      $('#successModal').modal('show');
      $('#successModalMessage').text('Slots successfully saved!');
      setTimeout(() => $('#successModal').modal('hide'), 3000);

      response.forEach(slot => {
        const cardHtml = `
  <div class="col-lg-4 mb-4">
    <div class="card shadow-sm border rounded-4" id="slot-card-${slot.id}">
      <div class="card-body text-center py-3 px-2" style="font-size: 0.9rem;">
        <p><strong>ID:</strong> ${slot.id}</p>
        <p><strong>Date:</strong> ${slot.date}</p>
        <p><strong>Time:</strong> ${formatTime12hr(slot.time)}</p>
        <p><strong>Status:</strong> ${slot.status}</p>

        <!-- ✅ Action Buttons -->
        <div class="d-flex justify-content-center mt-3">
          <button class="btn btn-warning btn-sm me-2 edit-slot-btn"
            data-id="${slot.id}"
            data-date="${slot.date}"
            data-time="${slot.time}"
            data-service="${slot.type_of_service}"
            data-status="${slot.status}">
            <i class="bi bi-pencil-square me-1"></i>
          </button>

          <button class="btn btn-outline-secondary btn-sm me-2 view-slot-btn"
            data-id="${slot.id}"
            data-date="${slot.date}"
            data-time="${slot.time}"
            data-service="${slot.type_of_service}"
            ${slot.status !== 'Pending' ? 'disabled' : ''}>
            <i class="bi ${slot.status === 'Pending' ? 'bi-eye' : 'bi-eye-slash'}"></i>
          </button>

          <button class="btn btn-danger btn-sm delete-slot-btn" data-id="${slot.id}">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
`;


        if (slot.type_of_service === 'Grooming') {
          $('#groomingSection .row:last').append(cardHtml);
        } else if (slot.type_of_service === 'Vaccination') {
          $('#vaccinationSection .row:last').append(cardHtml);
        } else if (slot.type_of_service === 'Check-up') {
          $('#checkupSection .row:last').append(cardHtml);
        }
      });

      // Reset
      slotData = [];
      $('#slotsTable tbody').empty();
      $('#appointmentModal').modal('hide');
    },
    error: function () {
      alert("Error saving slots.");
    }
  });
});

$(document).on('click', '.edit-slot-btn', function () {
  selectedId = $(this).data('id');
  $('#editSlotIdDisplay').val(selectedId);
  $('#editSlotDate').val($(this).data('date'));
  $('#editSlotTime').val($(this).data('time'));
  $('#editSlotService').val($(this).data('service'));
  $('#editSlotStatus').val($(this).data('status'));
  new bootstrap.Modal(document.getElementById('editSlotModal')).show();
});

// === EDIT SLOT ===
$('#confirmEditSlotBtn').on('click', function () {
  const newDate = $('#editSlotDate').val();
  const newTime = $('#editSlotTime').val();
  const { formattedDate, formattedTime } = formatManilaDateTime(newDate, newTime);

  const formData = new FormData();
  formData.append("action", "edit");
  formData.append("slot_id", selectedId);
  formData.append("date", formattedDate);
  formData.append("time", formattedTime);
  formData.append("type_of_service", $('#editSlotService').val());

  fetch("dbadmin/slot_action.php", {
    method: "POST",
    body: formData
  })
  .then(response => response.text())
  .then(() => {
    const card = $(`#slot-card-${selectedId}`);
    card.find("p:nth-child(2)").html(`<strong>Date:</strong> ${formattedDate}`);
    card.find("p:nth-child(3)").html(`<strong>Time:</strong> ${formatTime12hr(formattedTime)}`);
    bootstrap.Modal.getInstance(document.getElementById('editSlotModal')).hide();
    
    const updateSuccessModal = new bootstrap.Modal(document.getElementById('slotUpdateSuccessModal'));
    updateSuccessModal.show();
    setTimeout(() => updateSuccessModal.hide(), 3000);
  })
  .catch(error => console.error("Edit failed:", error));
});

// === DELETE SLOT (Trigger modal) ===
$(document).on('click', '.delete-slot-btn', function () {
  selectedId = $(this).data('id');
  const deleteModal = new bootstrap.Modal(document.getElementById('deleteSlotModal'));
  deleteModal.show();
});

// === DELETE SLOT (Confirm delete) ===
$('#confirmDeleteSlotBtn').on('click', function () {
  const formData = new FormData();
  formData.append("action", "delete");
  formData.append("slot_id", selectedId);

  fetch("dbadmin/slot_action.php", {
    method: "POST",
    body: formData
  })
  .then(response => response.text())
  .then(() => {
    $(`#slot-card-${selectedId}`).remove();
    bootstrap.Modal.getInstance(document.getElementById('deleteSlotModal')).hide();

    const deleteSuccessModal = new bootstrap.Modal(document.getElementById('slotDeleteSuccessModal'));
    deleteSuccessModal.show();
    setTimeout(() => deleteSuccessModal.hide(), 3000);
  })
  .catch(error => console.error("Delete failed:", error));
});






flatpickr("#appointmentDate", {
  inline: true,
  dateFormat: "d/m/Y",  // for display
  defaultDate: "today",
  appendTo: document.getElementById("calendarContainer"),
  onChange: function(selectedDates) {
    let selectedDate = selectedDates[0];
    const manilaDate = new Date(selectedDate.toLocaleString("en-US", { timeZone: "Asia/Manila" }));

    // Add one day to the selected date
    manilaDate.setDate(manilaDate.getDate() + 1);  // Add 1 day

    // Ensure the text field is correctly updated to match the adjusted Manila date
    const formattedDate = manilaDate.toISOString().split('T')[0];  // e.g. "2025-04-10"
    document.getElementById("appointmentDate").value = formattedDate;
  }
});



$(document).ready(function () {

// ✅ Fetch slots immediately on page load
fetchSlots(); 

// ✅ VIEW SLOT BUTTON CLICK
$(document).on("click", ".view-slot-btn", function () {
  $("#view-id").text($(this).data("id"));
  $("#view-date").text($(this).data("date"));
  $("#view-time").text($(this).data("time"));
  $("#view-service").text($(this).data("service"));
  $("#view-fullname").text($(this).data("fullname"));
  $("#view-email").text($(this).data("email"));
  $("#view-description").text($(this).data("description") || 'No description provided');
  $("#approve-slot-id").val($(this).data("id"));

  const modal = new bootstrap.Modal(document.getElementById("viewSlotModal"));
  modal.show();
});

// ✅ APPROVE FORM SUBMIT
$("#approve-form").on("submit", function (e) {
  e.preventDefault();
  const formData = new FormData(this);

  let percent = 0;
  $('#loadingBar').css('width', '0%').attr('aria-valuenow', 0);
  $('#loadingPercent').text('0%');

  // Show loading modal
  $('#loadingModal').modal('show');

  const interval = setInterval(() => {
    if (percent < 90) {
      percent += 5;
      $('#loadingBar').css('width', percent + '%').attr('aria-valuenow', percent);
      $('#loadingPercent').text(percent + '%');
    }
  }, 200);

  $.ajax({
    url: "dbadmin/approve_booking.php",
    type: "POST",
    data: formData,
    dataType: "json",
    processData: false,
    contentType: false,
    success: function (data) {
      clearInterval(interval);
      percent = 100;
      $('#loadingBar').css('width', '100%').attr('aria-valuenow', 100);
      $('#loadingPercent').text('100%');

      setTimeout(() => {
        $('#loadingModal').modal('hide');

        if (data.success) {
          $("#viewSlotModal").modal("hide");
          const successModal = new bootstrap.Modal(document.getElementById("approveSuccessModal"));
          successModal.show();
          setTimeout(() => {
            // Instead of reload, fetch slots again
            fetchSlots();
          }, 2000);
        } else {
          alert("Error: " + data.message);
        }
      }, 500);
    },
    error: function (xhr, status, error) {
      clearInterval(interval);
      $('#loadingModal').modal('hide');
      alert("Request failed: " + error);
      console.log(xhr.responseText);
    }
  });
});

// ✅ FETCH SLOTS FUNCTION
function fetchSlots() {
  $.ajax({
    url: "dbadmin/fetch_slots.php",
    type: "GET",
    dataType: "json",
    success: function (slots) {
      if (slots.length > 0) {
        const slot = slots[0]; // Get the first slot (or whichever logic you want)

        $("#mainViewSlotButton")
          .attr("data-id", slot.slot_id)
          .attr("data-date", slot.date)
          .attr("data-time", slot.time)
          .attr("data-service", slot.type_of_service)
          .attr("data-fullname", `${slot.firstname} ${slot.lastname}`)
          .attr("data-email", slot.email)
          .attr("data-description", slot.description ? slot.description : "No description provided");

        // Optionally update icon or text
        $("#mainViewSlotButton i").removeClass().addClass(`bi ${slot.status === 'Pending' ? 'bi-eye' : 'bi-eye-slash'}`);
      }
    },
    error: function () {
      alert("Failed to fetch slots!");
    }
  });
}

});


document.getElementById('petImageInput').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function (event) {
        document.getElementById('petImagePreview').src = event.target.result;
      };
      reader.readAsDataURL(file);
    }
  });

  function filterUsers() {
  const input = document.getElementById("userSearchInput");
  const filter = input.value.toLowerCase();
  const rows = document.querySelectorAll("#userListModal tbody tr");

  rows.forEach(row => {
    const text = row.innerText.toLowerCase();
    row.style.display = text.includes(filter) ? "" : "none";
  });
}
  document.getElementById('userSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    document.getElementById('ownerName').value = selected.dataset.name || '';
    document.getElementById('ownerContact').value = selected.dataset.contact || '';
    document.getElementById('ownerEmail').value = selected.dataset.email || '';
  });

  document.querySelector('button[form="addPetForm"]').addEventListener('click', function (e) {
  e.preventDefault();
  const form = document.getElementById('addPetForm');
  if (form.checkValidity()) {
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmSaveModal'));
    confirmModal.show();
  } else {
    form.reportValidity();
  }
});

document.getElementById('confirmSaveBtn').addEventListener('click', () => {
  const form = document.getElementById('addPetForm');
const formData = new FormData(form);

// gender fix
const gender = document.getElementById('genderMale').checked ? 'Male' :
               document.getElementById('genderFemale').checked ? 'Female' : '';
formData.append('gender', gender);


  fetch('dbadmin/save_pet.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      bootstrap.Modal.getInstance(document.getElementById('confirmSaveModal')).hide();
      
      const successModalElement = document.getElementById('saveSuccessModal');
      const successModal = new bootstrap.Modal(successModalElement);
      successModal.show();

      // Auto-hide after 2 seconds
      setTimeout(() => {
        successModal.hide();
      }, 2000);
      form.reset();
      document.getElementById('petImagePreview').src = '';
      loadPets(); // reload table
    } else {
      alert(data.message || "Failed to save pet.");
    }
  })
  .catch(err => {
    console.error('Error:', err);
    alert("Something went wrong.");
  });
});

document.getElementById('dobInput').addEventListener('change', function () {
  const dob = new Date(this.value);
  const now = new Date();

  if (dob > now) {
    document.getElementById('ageInput').value = "Invalid date";
    return;
  }

  const diffInMonths = (now.getFullYear() - dob.getFullYear()) * 12 + (now.getMonth() - dob.getMonth());
  const age = diffInMonths < 12
    ? `${diffInMonths} month${diffInMonths !== 1 ? 's' : ''}`
    : `${Math.floor(diffInMonths / 12)} year${Math.floor(diffInMonths / 12) !== 1 ? 's' : ''}`;

  document.getElementById('ageInput').value = age;
});

function loadPets() {
  fetch('dbadmin/get_pets.php')
    .then(res => res.json())
    .then(data => {
      const tbody = document.getElementById('petTableBody');
      tbody.innerHTML = ''; // Clear current rows

      if (data.success && data.data.length > 0) {
        data.data.forEach(pet => {
          const row = document.createElement('tr');
          row.innerHTML = `
            <td>${pet.pet_id}</td>
            <td>${pet.petname}</td>
            <td>${pet.rfid_uid}</td> 
            <td>${pet.gender}</td>
            <td>${pet.firstname} ${pet.lastname}</td>
            <td>
              <button class="btn btn-sm me-1 edit-pet-btn"
                 style="background-color: #a6d785; color: #000;" 
                 data-id="${pet.pet_id}">
                <i class="bi bi-pencil-square"></i>
              </button>

              <button class="btn btn-danger btn-sm delete-pet-btn" data-id="${pet.pet_id}">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          `;
          tbody.appendChild(row);
        });
      } else {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No pets found.</td></tr>';
      }
    });
}

// Load on page ready
loadPets();


document.addEventListener('DOMContentLoaded', function () {
  const editModal = document.getElementById('editProfileModal');
  const updateForm = document.getElementById('updateProfileForm');

  // Prefill modal inputs
  document.querySelector('[data-bs-target="#editProfileModal"]').addEventListener('click', function () {
    document.getElementById('editFirstname').value = document.getElementById('viewFirstname').value;
    document.getElementById('editLastname').value = document.getElementById('viewLastname').value;
    document.getElementById('editEmail').value = document.getElementById('viewEmail').value;
    document.getElementById('editContact').value = document.getElementById('viewContact').value;
    document.getElementById('editAddress').value = document.getElementById('viewAddress').value;
  });

  // Handle submit
  updateForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(updateForm);

    fetch('dbuser/update_profile.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      const modalInstance = bootstrap.Modal.getInstance(editModal);
      modalInstance.hide();

      if (data.success) {
        // Show success modal instead of alert
        const successModal = new bootstrap.Modal(document.getElementById('successModall'));
        successModal.show();
        setTimeout(() => {
          successModal.hide();
        }, 2000);

        // Optional: update view fields without reload
        document.getElementById('viewFirstname').value = document.getElementById('editFirstname').value;
        document.getElementById('viewLastname').value = document.getElementById('editLastname').value;
        document.getElementById('viewEmail').value = document.getElementById('editEmail').value;
        document.getElementById('viewContact').value = document.getElementById('editContact').value;
        document.getElementById('viewAddress').value = document.getElementById('editAddress').value;

      } else {
        alert(data.message || 'Update failed.');
      }
    })
    .catch(err => {
      console.error(err);
      alert('Error while updating profile.');
    });
  });
});


  $(document).ready(function() {
  
  $('#timelineButton').on('click', function() {
    $('#Appointment').hide();
    $('#timelineSection').fadeIn();

    if (window.calendarInstance) {
      window.calendarInstance.destroy();
    }

    let calendarEl = document.getElementById('calendar');
    window.calendarInstance = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridWeek',
      events: {
        url: 'dbadmin/fetch_timeline.php',
        method: 'GET',
        failure: function() {
          alert('There was an error fetching appointments.');
        }
      },
      eventContent: function(arg) {
        const startDate = arg.event.start;
        const optionsDate = { month: 'short', day: 'numeric', year: 'numeric' };
        const optionsTime = { hour: '2-digit', minute: '2-digit' };
        const dateString = startDate.toLocaleDateString(undefined, optionsDate);
        const timeString = startDate.toLocaleTimeString([], optionsTime);

        let bgColor = '';

        if (arg.event.extendedProps.status === 'Pending') {
          bgColor = '#f8d7da'; // Light Red
        } else if (arg.event.extendedProps.status === 'Approved') {
          bgColor = '#dee2e6'; // Light Gray
        } else if (arg.event.extendedProps.status === 'Completed') {
          bgColor = '#d4edda'; // Light Green
        } else {
          bgColor = '#f8f9fa'; // Default
        }

        return {
          html: `
            <div style="font-size: 0.8rem; padding: 8px; color: black; background-color: ${bgColor}; border-radius: 10px;">
              <div class="fw-bold" style="color: black;">${arg.event.title}</div>
              <div style="color: black;">Status: ${arg.event.extendedProps.status}</div>
              <div style="color: black;">${dateString} - ${timeString}</div>
            </div>
          `
        };
      }
    });

    window.calendarInstance.render();
  });

  // ✅ Back Button logic
  $('#backToAppointment').on('click', function() {
    $('#timelineSection').hide();
    $('#Appointment').fadeIn();
  });

});


document.addEventListener('DOMContentLoaded', function () {
  // Open modal when Add Check-up is clicked
  document.getElementById('addCheckupBtn').addEventListener('click', function() {
    var addModal = new bootstrap.Modal(document.getElementById('addCheckupModal'));
    addModal.show();
  });

  // Open modal when Add Vaccination is clicked
  document.getElementById('addVaccineBtn').addEventListener('click', function() {
    var vaccineModal = new bootstrap.Modal(document.getElementById('addVaccineModal'));
    vaccineModal.show();
  });
});

document.addEventListener('DOMContentLoaded', function () {
  function setupUidFetch(uidFieldId, petnameId, speciesId) {
    const uidInput = document.getElementById(uidFieldId);
    const petnameInput = document.getElementById(petnameId);
    const speciesInput = document.getElementById(speciesId);

    let typingTimer;
    const typingDelay = 500;

    function clearFields() {
      petnameInput.value = '';
      speciesInput.value = '';
    }

    function setLoading() {
      petnameInput.value = 'Loading...';
      speciesInput.value = 'Loading...';
    }

    uidInput.addEventListener('input', function () {
      clearTimeout(typingTimer);
      const uid = uidInput.value.trim();

      if (uid.length >= 3) {
        typingTimer = setTimeout(() => {
          setLoading();

          fetch(`dbadmin/fetch_pet_info.php?uid=${encodeURIComponent(uid)}`)
            .then(response => {
              if (!response.ok) throw new Error('Network error');
              return response.json();
            })
            .then(data => {
              if (data.error) {
                clearFields();
                console.warn('No record found for UID:', uid);
              } else {
                petnameInput.value = data.petname || '';
                speciesInput.value = data.species || '';
              }
            })
            .catch(error => {
              console.error('Fetch error:', error);
              clearFields();
            });
        }, typingDelay);
      } else {
        clearFields();
      }
    });
  }

  // 👉 Setup for Add Vaccine modal
  setupUidFetch('uid_vac', 'petname_vac', 'species_vac');

  // 👉 Setup for Add Check-up modal (adjust IDs based on your form)
  setupUidFetch('uid_check', 'petname_check', 'species_check');
});





document.addEventListener('DOMContentLoaded', function () {
  const checkupForm = document.getElementById('addCheckupForm');
  let pendingCheckupFormData = null;

  if (checkupForm) {
    checkupForm.addEventListener('submit', function (e) {
      e.preventDefault();
      pendingCheckupFormData = new FormData(checkupForm);

      const confirmModal = new bootstrap.Modal(document.getElementById('confirmSaveCheckupModal'));
      confirmModal.show();
    });

    document.getElementById('confirmSaveCheckupBtn').addEventListener('click', function () {
      const confirmModal = bootstrap.Modal.getInstance(document.getElementById('confirmSaveCheckupModal'));
      confirmModal.hide();

      fetch('dbadmin/save_checkup.php', {
        method: 'POST',
        body: pendingCheckupFormData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          bootstrap.Modal.getInstance(document.getElementById('addCheckupModal')).hide();
          checkupForm.reset();

          const successModal = new bootstrap.Modal(document.getElementById('checkupAddedSuccessModal'));
          successModal.show();
          setTimeout(() => successModal.hide(), 2000);
        } else {
          alert('Error: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Fetch error:', error);
        alert('Unexpected error occurred.');
      });
    });
  }
});


document.addEventListener('DOMContentLoaded', function () {
  const formVaccine = document.getElementById('addVaccineForm');
  let pendingVaccineFormData = null;

  if (formVaccine) {
    formVaccine.addEventListener('submit', function (e) {
      e.preventDefault();
      pendingVaccineFormData = new FormData(formVaccine);

      const confirmModal = new bootstrap.Modal(document.getElementById('confirmSaveVaccinationModal'));
      confirmModal.show();
    });

    document.getElementById('confirmSaveVaccinationBtn').addEventListener('click', function () {
      const confirmModalEl = document.getElementById('confirmSaveVaccinationModal');
      bootstrap.Modal.getInstance(confirmModalEl).hide();

      fetch('dbadmin/save_vaccine.php', {
        method: 'POST',
        body: pendingVaccineFormData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          bootstrap.Modal.getInstance(document.getElementById('addVaccineModal')).hide();
          formVaccine.reset();

          const successModal = new bootstrap.Modal(document.getElementById('vaccinationAddedSuccessModal'));
          successModal.show();
          setTimeout(() => successModal.hide(), 2000);
        } else {
          alert('Error: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Fetch error:', error);
        alert('Unexpected error occurred.');
      });
    });
  }
});


document.addEventListener('DOMContentLoaded', function () {
  const folderButtons = document.querySelectorAll('.folder-btn');
  const medicalSection = document.getElementById('medical');
  const petMedicalSection = document.getElementById('petMedicalRecord');
  const backToFoldersBtn = document.getElementById('backToFolders');
  const petNameTitle = document.getElementById('petNameTitle');

  let selectedPetName = '';

  function loadRecords(type, tableId) {
    fetch(`dbadmin/fetch_medical_vaccination.php?type=${type}&petname=${encodeURIComponent(selectedPetName)}`)
      .then(response => response.json())
      .then(data => {
        const tbody = document.querySelector(`#${tableId} tbody`);
        tbody.innerHTML = '';

        if (data.length === 0) {
          tbody.innerHTML = `<tr><td colspan="9" class="text-center">No records found.</td></tr>`;
          return;
        }

        data.forEach(record => {
          let row = '';

          if (type === 'medical') {
            row = `
              <tr>
                <td>${record.RFID_UID}</td>
                <td>${record.petname}</td>
                <td>${record.species}</td>
                <td>${record.weight}</td>
                <td>${record.temperature}</td>
                <td>${record.symptoms}</td>
                <td>${record.diagnosis}</td>
                <td>${record.treatment}</td>
                <td>${record.next_visit}</td>
                <td>${record.vet_notes}</td>
                <td>${record.Date}</td>
                <td>${record.Time}</td>
              </tr>
            `;
          }
          else if (type === 'vaccination') {
            row = `
              <tr>
                <td>${record.RFID_UID}</td>
                <td>${record.petname}</td>
                <td>${record.species}</td>
                <td>${record.Vaccine}</td>
                <td>${record.Dosage}</td>
                <td>${record.Frequency}</td>
                <td>${record.Symptom}</td>
                <td>${record.Disease}</td>
                <td>${record.Date}</td>
                <td>${record.Time}</td>
              </tr>
            `;
          }

          tbody.insertAdjacentHTML('beforeend', row);
        });
      })
      .catch(error => {
        console.error('Fetch error:', error);
      });
  }

  folderButtons.forEach(function(button) {
    button.addEventListener('click', function() {
      selectedPetName = this.getAttribute('data-petname');

      // Hide folders, show pet medical record section
      medicalSection.style.display = 'none';
      petMedicalSection.style.display = 'block';

      // Update Pet Name Title
      petNameTitle.innerText = selectedPetName + "'s Medical Record";

      // Always load new medical and vaccination records based on selected pet
      loadRecords('medical', 'checkupTable');
      loadRecords('vaccination', 'vaccinationTable');

      // Optional: Reset to Check-up tab
      const firstTab = new bootstrap.Tab(document.querySelector('#checkup-tab'));
      firstTab.show();
    });
  });

  // Handle back button
  backToFoldersBtn.addEventListener('click', function() {
    petMedicalSection.style.display = 'none';
    medicalSection.style.display = 'block';
  });
});



function loadAdminHistory() {
  fetch('dbadmin/load_history.php')
    .then(res => res.text())
    .then(data => {
      document.getElementById('adminHistoryTableBody').innerHTML = data;
    });
}

document.addEventListener('DOMContentLoaded', loadAdminHistory);

// Optional: also fetch when tab is clicked
document.querySelector('[data-target="history"]').addEventListener('click', loadAdminHistory);;

document.addEventListener('DOMContentLoaded', function () {
  function loadFilteredHistory() {
    const year = document.getElementById('filterYear').value;
    const month = document.getElementById('filterMonth').value;
    const service = document.getElementById('filterService').value;

    fetch(`dbadmin/load_history.php?year=${year}&month=${month}&service=${service}`)
      .then(res => res.text())
      .then(data => {
        document.getElementById('adminHistoryTableBody').innerHTML = data;
      });
  }

  ['filterYear', 'filterMonth', 'filterService'].forEach(id => {
    document.getElementById(id).addEventListener('change', loadFilteredHistory);
  });

  // Load on page start
  loadFilteredHistory();
});




let appointmentData = [];

function populateTable(data) {
  const tbody = document.getElementById('appointmentTableBody');
  tbody.innerHTML = '';

  let completed = 0, pending = 0, cancelled = 0;

  data.forEach(row => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${row.RFID_UID}</td>
      <td>${row.petname}</td>
      <td>${row.owner_name}</td>
      <td>${row.date}</td>
      <td>${row.time}</td>
      <td>${row.status}</td>
    `;
    tbody.appendChild(tr);

    if (row.status === 'Completed') completed++;
    else if (row.status === 'Pending') pending++;
    else cancelled++;
  });

  document.getElementById('totalBooked').textContent = data.length;
  document.getElementById('totalCompleted').textContent = completed;
  document.getElementById('totalPending').textContent = pending;
  document.getElementById('totalCancelled').textContent = cancelled;
}

function fetchReport(filter = 'week') {
  fetch(`dbadmin/fetch_appointment_report.php?filter=${filter}`)
    .then(res => res.json())
    .then(data => {
      appointmentData = data;
      populateTable(data);
    });
}

window.addEventListener('DOMContentLoaded', () => {
  fetchReport(); // Default to week

  document.getElementById('filterSelect').addEventListener('change', function () {
    fetchReport(this.value);
  });
});

document.getElementById("loadPetsReport").addEventListener("click", function () {
  fetch('dbadmin//fetch_pets_report.php')
    .then(response => response.text())
    .then(data => {
      document.getElementById("petsReportContent").innerHTML = data;
    })
    .catch(error => {
      console.error('Error loading report:', error);
      document.getElementById("petsReportContent").innerHTML = "<p class='text-danger'>Failed to load report.</p>";
    });
});

let lastUID = "";
let alreadyScanned = false;

setInterval(() => {
  fetch('http://192.168.1.14/uid')
    .then(res => res.text())
    .then(uid => {
      uid = uid.trim();

      if (uid && uid !== "None" && uid !== lastUID && !alreadyScanned) {
        lastUID = uid;
        alreadyScanned = true;

        const isOffcanvasOpen = document.getElementById("addPetOffcanvas").classList.contains("show");

        if (isOffcanvasOpen) {
          // 🟢 We're in the Add Pet Offcanvas → inject UID only to pet form
          document.getElementById("rfidUIDInput").value = uid;

          // Reset after short delay (optional)
          setTimeout(() => {
            lastUID = "";
            alreadyScanned = false;
            fetch('http://192.168.1.14/reset');
          }, 1000);

        } else {
          // 🔍 We're in the Manage/Search section → inject to search and open modal
          document.getElementById("petSearchInput").value = uid;

          fetch('dbadmin/fetch_pet_by_uid.php?uid=' + encodeURIComponent(uid))
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              document.getElementById('rfidUID').value = data.RFID_UID;
              document.getElementById('petName').innerText = data.petname;
              document.getElementById('age').value = data.age;
              document.getElementById('species').value = data.Species;
              document.getElementById('breed').value = data.Breed;
              document.getElementById('gender').value = data.gender;
              document.getElementById('petOwner').value = data.fullname;
              document.getElementById('petPic').src = data.petpic ? 'uploads/pets/' + data.petpic : 'default_pet.jpg';


                const modal = new bootstrap.Modal(document.getElementById('viewRFIDModal'));
                modal.show();

                document.getElementById('viewRFIDModal').addEventListener('hidden.bs.modal', () => {
                  document.getElementById("petSearchInput").value = '';
                  lastUID = "";
                  alreadyScanned = false;
                  fetch('http://192.168.1.14/reset');
                }, { once: true });
              } else {
                alert("No matching pet found.");
                document.getElementById("petSearchInput").value = '';
                lastUID = "";
                alreadyScanned = false;
                fetch('http://192.168.1.14/reset');
              }
            });
        }
      }
    })
    .catch(err => {
      console.error("UID fetch failed:", err);
    });
}, 2000);




</script>