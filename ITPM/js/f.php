
  <script>



document.querySelectorAll('.nav-link[data-target]').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      const targetId = this.getAttribute('data-target');

      // Hide all content divs
      document.querySelectorAll('.class-content').forEach(div => {
        div.style.display = 'none';
      });

      // Show only the selected one
      const targetDiv = document.getElementById(targetId);
      if (targetDiv) {
        targetDiv.style.display = 'block';
      }
    });
  });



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
let calendar; // ⬅ global scope


  document.addEventListener('DOMContentLoaded', function () {
  const sidebar = document.getElementById('sidebar');
  const collapseSidebarBtn = document.getElementById('collapseSidebar');
  const menuToggle = document.getElementById('menuToggle');
  const backdrop = document.getElementById('sidebarBackdrop');

  // Sidebar toggle (desktop)
  if (collapseSidebarBtn) {
    collapseSidebarBtn.addEventListener('click', () => {
      sidebar.classList.toggle('icon-only');
    });
  }

  // Sidebar toggle (mobile)
  if (menuToggle && backdrop) {
    menuToggle.addEventListener('click', () => {
      sidebar.classList.toggle('mobile-show');
      backdrop.classList.toggle('show');
    });

    backdrop.addEventListener('click', () => {
      sidebar.classList.remove('mobile-show');
      backdrop.classList.remove('show');
    });
  }


  const calendarEl = document.getElementById('fullCalendar');
if (calendarEl) {
  calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    selectable: true,
    height: 'auto',
    dateClick: function (info) {
      const clickedDate = new Date(info.dateStr);
      const today = new Date();
      today.setHours(0, 0, 0, 0);

      // ❌ Block past dates from triggering anything
      if (clickedDate < today) {
        return;
      }

      const selectedType = window.selectedServiceType;

      fetch(`dbuser/get_slot.php?date=${info.dateStr}&type=${selectedType}`)
        .then(response => response.json())
        .then(data => {
          const container = document.getElementById('slotsContainer');
          const bookingDetails = document.getElementById('bookingDetails');
          container.innerHTML = '';

          if (data.length === 0) {
            container.innerHTML = '<p class="text-muted">No available time slots.</p>';
          } else {
            data.forEach(slot => {
              const btn = document.createElement('button');
              btn.className = 'btn m-1';
              btn.textContent = slot.time;

              if (slot.status === 'Available') {
                btn.classList.add('btn-outline-success');
                btn.title = 'Available';

                btn.onclick = () => {
                  document.querySelectorAll('#slotsContainer button').forEach(b => {
                    b.classList.remove('btn-success');
                    b.classList.add('btn-outline-success');
                  });

                  btn.classList.remove('btn-outline-success');
                  btn.classList.add('btn-success');

                  window.selectedDate = info.dateStr;
                  window.selectedTime = slot.time;
                };
              } else {
                btn.classList.add('btn-disabled-gray');
                btn.disabled = true;
                btn.title = `Slot is ${slot.status}`;
              }

              container.appendChild(btn);
            });
          }

          if (bookingDetails) {
            bookingDetails.classList.remove('d-none');
          }
        })
        .catch(err => {
          console.error('Error fetching slots:', err);
        });
    },

    // ✅ Style past dates to look disabled
    dayCellDidMount: function (info) {
      const cellDate = new Date(info.date);
      const today = new Date();
      today.setHours(0, 0, 0, 0);

      if (cellDate < today) {
        info.el.style.pointerEvents = 'none';     // Make it unclickable
        info.el.style.opacity = '0.4';            // Dim it (optional)
        info.el.style.cursor = 'not-allowed';     // Optional UX touch
      }
    }
  });

  calendar.render();
}

  // Navigation content switching
  const navLinks = document.querySelectorAll('.sidebar .nav-link[data-target]');
  const contents = document.querySelectorAll('.class-content');

  navLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();

      const targetId = link.getAttribute('data-target');

      contents.forEach(section => section.classList.remove('active'));

      const targetSection = document.getElementById(targetId);
      if (targetSection) {
        targetSection.classList.add('active');

        // Re-render calendar if appointment section is activated
        if (targetId === 'appointment' && calendar) {
          calendar.render();
          setTimeout(() => calendar.updateSize(), 200);
        }
      }

      if (window.innerWidth <= 768) {
        sidebar.classList.remove('mobile-show');
        backdrop.classList.remove('show');
      }
    });
  });

  // If appointment is active on initial load, render immediately
  if (document.getElementById('appointment').classList.contains('active') && calendar) {
    calendar.render();
    setTimeout(() => calendar.updateSize(), 200);
  }
});



document.getElementById('reserveBtn').addEventListener('click', function () {
  const selectedDate = window.selectedDate;
  const selectedTime = window.selectedTime;
  const serviceType = document.getElementById('serviceType').value;
  const description = document.getElementById('appointmentDescription').value.trim(); // <<== Description field

  if (!selectedDate || !selectedTime || !serviceType) {
    alert('Please select date, time, and service type.');
    return;
  }

  const confirmModal = new bootstrap.Modal(document.getElementById('confirmAppointmentModal'));
  confirmModal.show();

  const confirmBtn = document.getElementById('confirmCreateBtn');
  confirmBtn.onclick = () => {
    if (!selectedTime) {
      alert('No time slot selected!');
      return;
    }

    confirmModal.hide();
    const formattedTime = selectedTime;

    fetch('dbuser/save_booking.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        date: selectedDate,
        time: formattedTime,
        type_of_service: serviceType,
        description: description // <<== Send it here too!
      })
    })

    .then(response => response.json())
    .then(result => {
      if (result.success) {
        const successModalEl = document.getElementById('appointmentSuccessModal');
        const successModal = new bootstrap.Modal(successModalEl);
        successModal.show();

        setTimeout(() => {
          successModal.hide();
        }, 3000);

        loadBookings(serviceType);

        const allTimeButtons = document.querySelectorAll('#slotsContainer button');
        allTimeButtons.forEach(btn => {
          if (btn.classList.contains('btn-success')) {
            btn.classList.remove('btn-success');
            btn.classList.add('btn-secondary');
            btn.disabled = true;
          }
        });

      } else {
        alert('Failed to reserve appointment. ' + result.message);
      }
    })
    .catch(err => {
      console.error('Error reserving appointment:', err);
      alert('An error occurred.');
    });
  };
});




document.addEventListener('DOMContentLoaded', function () {
  loadBookings(); // 👈 load all bookings when the page opens
});


function convertTo12HourFormat(timeStr) {
  const [hours, minutes] = timeStr.split(':');
  const h = parseInt(hours);
  const ampm = h >= 12 ? 'PM' : 'AM';
  const hh = h % 12 || 12;
  return `${hh}:${minutes} ${ampm}`;
}



function refreshSlotButtons(date, selectedType) {
  fetch(`dbuser/get_slot.php?date=${date}&type=${selectedType}`)
    .then(response => response.json())
    .then(data => {
      const container = document.getElementById('slotsContainer');
      container.innerHTML = '';

      if (!data.length) {
        container.innerHTML = '<p class="text-muted">No available time slots.</p>';
        return;
      }

      data.forEach(slot => {
        const btn = document.createElement('button');
        btn.className = 'btn m-1';
        btn.textContent = slot.time;

        if (slot.status === 'Available') {
          btn.classList.add('btn-outline-success');
          btn.onclick = () => {
            document.querySelectorAll('#slotsContainer button').forEach(b => {
              b.classList.remove('btn-success');
              b.classList.add('btn-outline-success');
            });

            btn.classList.remove('btn-outline-success');
            btn.classList.add('btn-success');

            window.selectedDate = date;
            window.selectedTime = slot.time;
          };
        } else {
          btn.classList.add('btn-disabled-gray');
          btn.disabled = true;
          btn.title = `Slot is ${slot.status}`;
        }

        container.appendChild(btn);
      });
    });
}

// Load bookings (with real-time card and cancel)
function loadBookings(selectedService = null) {
  fetch('dbuser/get_bookings.php')
    .then(res => res.json())
    .then(result => {
      const summaryContainer = document.getElementById('bookingSummary');
      summaryContainer.innerHTML = '';

      if (result.success && result.data.length > 0) {
        const cards = [];

        const filtered = selectedService
          ? result.data.filter(b => b.type_of_service.toLowerCase() === selectedService.toLowerCase())
          : result.data;

        filtered.forEach((booking, index) => {
          const shortTime = booking.time.slice(0, 5);
          const rowId = `booking-${booking.date}-${shortTime.replace(':', '')}-${booking.type_of_service}`;

          const card = document.createElement('div');
          card.classList.add('card', 'w-100', 'mb-2', 'appointment-card');
          card.id = rowId;
          if (index === 0) card.classList.add('slide-in');

          card.innerHTML = `
            <div class="row text-center align-items-center">
              <div class="col-1"></div> <!-- Spacer -->

              <div class="col-2 text-start mb-2"><strong>Date:</strong><br>${booking.date}</div>
              <div class="col-2 text-start mb-2"><strong>Time:</strong><br>${shortTime}</div>
              <div class="col-2 text-start mb-2"><strong>Service:</strong><br>${booking.type_of_service}</div>
              <div class="col-2 text-start mb-2"><strong>Status:</strong><br>${booking.status}</div>

              <div class="col-2 d-flex justify-content-center align-items-center mb-2">
                <button class="btn btn-sm ${booking.status === 'Approved' ? 'btn-success' : 'btn-danger'} cancel-btn"
                  data-date="${booking.date}"
                  data-time="${booking.time}"
                  data-service="${booking.type_of_service}"
                  ${booking.status === 'Approved' ? 'disabled' : ''}>
                  ${booking.status === 'Approved' ? 'Booked' : 'Cancel'}
                </button>
              </div>
              <div class="col-1"></div> <!-- Spacer -->
              <!-- Textarea Row -->
              <div class="col-1"></div> <!-- spacer start -->
              <div class="col-10 text-start mt-2 position-relative">
                <div class="position-relative">
                  <textarea class="form-control mt-0 pe-5 rounded-2" rows="1" readonly style="resize: none; height: 40px;">
        Description: ${booking.description ? booking.description : 'No description provided.'}
                  </textarea>
                  <button class="btn btn-sm btn-light position-absolute top-50 end-0 translate-middle-y me-4 edit-comment-btn"
                    data-date="${booking.date}"
                    data-time="${booking.time}"
                    data-service="${booking.type_of_service}"
                    style="border: 1px solid #ced4da; background-color: #f8f9fa;">
                    ✏️
                  </button>
                </div>
              </div>
              <div class="col-1"></div> <!-- spacer end -->
              </div>
            </div>
        `;

          cards.push(card);
          summaryContainer.appendChild(card);
        });

        cards.forEach((card, idx) => {
        card.style.display = idx === 0 ? 'block' : 'none';
        });

        // ✅ ONLY create animation if there's more than 1 card
        if (cards.length > 1) {
        let current = 0;

        window.bookingSliderInterval = setInterval(() => {
            cards[current].classList.remove('slide-in');
            cards[current].classList.add('slide-out');

            const prev = current;
            current = (current + 1) % cards.length;

            setTimeout(() => {
            cards[prev].style.display = 'none';
            cards[prev].classList.remove('slide-out');

            cards[current].style.display = 'block';
            cards[current].classList.add('slide-in');
            }, 500);
        }, 5000);
        }



        // Handle cancel buttons
        document.querySelectorAll('.cancel-btn').forEach(button => {
          button.addEventListener('click', function () {
            const date = this.getAttribute('data-date');
            const time = this.getAttribute('data-time');
            const service = this.getAttribute('data-service');

            const cancelModal = new bootstrap.Modal(document.getElementById('cancelConfirmModal'));
            cancelModal.show();

            const confirmCancelBtn = document.getElementById('confirmCancelBtn');
            const newConfirmBtn = confirmCancelBtn.cloneNode(true);
            confirmCancelBtn.parentNode.replaceChild(newConfirmBtn, confirmCancelBtn);

            newConfirmBtn.addEventListener('click', () => {
              cancelModal.hide();

              fetch('dbuser/cancel_booking.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ date, time, type_of_service: service })
              })
              .then(res => res.json())
              .then(result => {
                if (result.success) {
                  const shortTime = time.slice(0, 5).replace(':', '');
                  const rowId = `booking-${date}-${shortTime}-${service}`;
                  const row = document.getElementById(rowId);
                  if (row) row.remove();

                  refreshSlotButtons(date, service); // ✅ real-time update

                  const successModalEl = document.getElementById('cancelSuccessModal');
                  const successModal = new bootstrap.Modal(successModalEl);
                  successModal.show();

                  setTimeout(() => {
                    successModal.hide();
                  }, 3000);
                } else {
                  alert('Failed to cancel: ' + result.message);
                }
              })
              .catch(err => {
                console.error('Cancel failed:', err);
              });
            });
          });
        });

      } else {
        summaryContainer.innerHTML = '<p class="text-muted">No upcoming appointments found.</p>';
      }
    })
    .catch(err => {
      console.error('Error fetching saved bookings:', err);
    });
}

// Handle edit comment buttons (delegated listener)
document.addEventListener('click', function (e) {
  if (e.target.classList.contains('edit-comment-btn')) {
    const parent = e.target.closest('.position-relative');
    const textarea = parent.querySelector('textarea');

    // Set current description sa modal textarea
    const modalTextarea = document.getElementById('editDescriptionTextarea');
    const currentDescription = textarea.value.replace('Description: ', '').trim();
    modalTextarea.value = currentDescription;

    // Save target elements
    document.getElementById('saveDescriptionBtn').dataset.date = e.target.dataset.date;
    document.getElementById('saveDescriptionBtn').dataset.time = e.target.dataset.time;
    document.getElementById('saveDescriptionBtn').dataset.service = e.target.dataset.service;
    document.getElementById('saveDescriptionBtn').dataset.cardid = parent.closest('.appointment-card').id;
    
    // Open modal
    const editModal = new bootstrap.Modal(document.getElementById('editDescriptionModal'));
    editModal.show();
  }
});


// Handle save description button
document.getElementById('saveDescriptionBtn').addEventListener('click', function () {
  const newDescription = document.getElementById('editDescriptionTextarea').value.trim();
  const { date, time, service, cardid } = this.dataset;

  fetch('dbuser/update_description.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ date, time, type_of_service: service, description: newDescription })
  })
  .then(res => res.json())
  .then(result => {
    if (result.success) {
      // Update the textarea content in the card without reloading
      const card = document.getElementById(cardid);
      const textarea = card.querySelector('textarea');
      textarea.value = 'Description: ' + newDescription;

      // Close modal
      const editModal = bootstrap.Modal.getInstance(document.getElementById('editDescriptionModal'));
      editModal.hide();
    } else {
      alert('Failed to update description.');
    }
  })
  .catch(err => {
    console.error('Update failed:', err);
  });
});


document.querySelectorAll('.service-card').forEach(card => {
  card.addEventListener('click', () => {
    const selectedService = card.getAttribute('data-service');
    
    // Show the booking summary card
    document.getElementById('bookingSummaryCard').style.display = 'block';

    // Load only the bookings of the selected service
    loadBookings(selectedService);
  });
});


document.querySelectorAll('.service-card').forEach(card => {
  card.addEventListener('click', () => {
    const selectedService = card.getAttribute('data-service');

    const serviceSelect = document.getElementById('serviceType');
    serviceSelect.value = selectedService;
    serviceSelect.disabled = false;

    window.selectedServiceType = selectedService;

    document.getElementById('bookingSummaryCard').style.display = 'block';
    document.getElementById('bookingSection').style.display = 'block';
    card.closest('.container').style.display = 'none';

    // Scroll to booking card
    document.getElementById('bookingSummaryCard').scrollIntoView({ behavior: 'smooth' });

    // ✅ Fix FullCalendar render in hidden container
    setTimeout(() => {
      if (calendar) {
        calendar.render();
        calendar.updateSize();
      }
    }, 200);

    loadBookings(selectedService);
  });
});


  document.addEventListener('DOMContentLoaded', function () {
  const backBtn = document.getElementById('backToServicesBtn');
  if (backBtn) {
    backBtn.addEventListener('click', () => {
      document.getElementById('bookingSummaryCard').style.display = 'none';
      document.getElementById('bookingSection').style.display = 'none';
      document.querySelector('.service-card').closest('.container').style.display = 'block';
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
});


  </script>