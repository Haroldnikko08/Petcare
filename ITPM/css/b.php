<style>
    body {
      background-color: #e7f0e8;
      font-family: 'Segoe UI', sans-serif;
      overflow-x: hidden;
    }

    .sidebar {
      width: 250px;
      background-color: #000;
      color: white;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.3s ease, width 0.3s ease;
      overflow: hidden;
      z-index: 999;
       overflow-y: auto;
  max-height: 100vh;
  scrollbar-width: thin; /* for Firefox */
    }

    .sidebar .logo {
      padding: 20px 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .sidebar .logo img {
      width: 100px;
    }

    .sidebar .nav-link {
      color: white;
      padding: 15px 25px;
      display: flex;
      align-items: center;
      gap: 10px;
      border-left: 5px solid transparent;
      white-space: nowrap;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .sidebar .nav-link:hover {
      background-color: #2c3a1e;
      color: #c3ff89 !important;
      border-left: 5px solid #c3ff89;
    }

    .sidebar .bottom-img {
      padding: 20px;
      text-align: center;
    }

    .sidebar.icon-only {
      width: 80px;
    }

    .sidebar.icon-only .nav-link {
      justify-content: center;
      padding: 15px 0;
    }

    .sidebar.icon-only .nav-link span,
    .sidebar.icon-only .logo img,
    .sidebar.icon-only .bottom-img {
      display: none !important;
    }

    .sidebar.icon-only:hover {
      width: 250px;
    }

    .sidebar.icon-only:hover .nav-link {
      justify-content: flex-start;
      padding: 15px 25px;
    }

    .sidebar.icon-only:hover .nav-link span,
    .sidebar.icon-only:hover .logo img,
    .sidebar.icon-only:hover .bottom-img {
      display: block !important;
    }

    .header {
      margin-left: 250px;
      padding: 20px;
      background-color: #dce8dd;
      transition: margin-left 0.3s ease;
    }

    .main-content {
      margin-left: 250px;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }

    .sidebar.icon-only ~ .header,
    .sidebar.icon-only ~ .main-content {
      margin-left: 80px;
    }

    .class-content {
      display: none;
    }

    .class-content.active {
      display: block;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        position: fixed;
      }

      .sidebar.mobile-show {
        transform: translateX(0);
      }

      .header,
      .main-content {
        margin-left: 0;
      }

      .menu-toggle {
        display: block;
        font-size: 1.5rem;
        cursor: pointer;
      }

      .sidebar-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background-color: rgba(0, 0, 0, 0.3);
        z-index: 998;
        display: none;
      }

      .sidebar-backdrop.show {
        display: block;
      }
    }
    .service-card {
    transition: transform 0.2s, background-color 0.3s;
            }

            .service-card.selected-service {
            background-color: #d4edda !important; /* light green */
            border-color: #c3e6cb;
            }

            .service-card:hover {
            background-color: #eafaf1; /* even lighter green on hover */
            }
            .class-content {
    display: none;
  }
  .class-content.active {
    display: block;
  }


    #calendarContainer .flatpickr-calendar {
        background-color: #e9f5e9;
        border: 1px solid #c3ff89;
        border-radius: 10px;
        padding: 10px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        #manage-pet {
    background-color: #edf5eb;
    border-radius: 16px;
    min-height: 500px;
  }
  #manage-pet .form-control:focus,
  #manage-pet .btn:focus {
    box-shadow: none;
  }

  #petSearchInput::placeholder {
    color: #7a997a;
  }

  #addPetBtn {
    background-color: #a6d785;
    border: none;
  }

  #addPetBtn:hover {
    background-color: #3e670c;
  }

  #filterBtn {
    border: 1px solid #a6d785;
  }

  .card-body {
  background-color: #f5f9f4;
  border-radius: 16px;
}

/* ✅ Custom Table Head */
.custom-thead {
  background-color: #a6d785 !important;
  color: white !important;
}
.custom-thead th {
  background-color: #a6d785 !important;
  color: white !important;
  border: none;
}

/* ✅ Hide time labels on the left (for time-based views) */
.fc-timegrid-axis {
  display: none !important;
}

/* ✅ Hide horizontal slot lines */
.fc-timegrid-slot {
  border: none !important;
}

/* ✅ Remove full grid borders */
.fc .fc-scrollgrid, 
.fc .fc-scrollgrid-section-body, 
.fc .fc-scrollgrid-sync-table {
  border: none !important;
}

/* ✅ Overall calendar background */
.fc-theme-standard .fc-scrollgrid {
  background-color: white !important;
}

/* ✅ Header background (Sun, Mon, Tue area) */
.fc-col-header {
  background-color: white !important;
}

/* ✅ Today highlighted background (green) */
.fc-day-today {
  background-color:rgb(255, 255, 255) !important; /* Light green highlight for today */
}

/* ✅ Day Names Text */
.fc-col-header-cell-cushion {
  color: #28a745 !important; /* Green text */
  font-weight: bold;
}

/* ✅ Today Button and Navigation Buttons */
.fc-button, .fc-button-primary {
  background-color: #28a745 !important;
  border: none;
}
.fc-button:hover, .fc-button-primary:hover {
  background-color: #218838 !important;
}
.fc-button-primary .fc-icon, .fc-button-primary {
  color: white !important;
}

/* ✅ Appointment Cards */
.fc-event {
  background-color: #f8f9fa !important;
  border: none;
  padding: 5px 8px;
  font-size: 0.8rem;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  transition: 0.3s;
}
.fc-event:hover {
  background-color: #d4edda !important;
  cursor: pointer;
}

/* ✅ Minor Polishing */
#calendar {
  max-height: 500px;
  overflow: hidden;
}
#timelineSection {
  margin-top: 10px;
}
.fc-daygrid-day {
  vertical-align: top;
}

/* ✅ RESPONSIVENESS SETTINGS */
@media (max-width: 768px) { /* 📱 Tablet and Mobile */
  .fc-toolbar-title {
    font-size: 1.2rem;
  }
  .fc-button {
    padding: 0.3rem 0.7rem;
    font-size: 0.8rem;
  }
  .fc-col-header-cell-cushion {
    font-size: 0.85rem;
    padding: 5px;
  }
  .fc .fc-daygrid-day-frame {
    padding: 3px;
  }
  #calendar {
    max-height: unset;
    overflow: visible;
  }
  .fc-event {
    font-size: 0.75rem;
    padding: 4px 6px;
    border-radius: 8px;
  }
  #timelineSection {
    margin-top: 5px;
  }
}

@media (max-width: 480px) { /* 📱 Small Phones */
  .fc-toolbar-title {
    font-size: 1rem;
  }
  .fc-button {
    padding: 0.2rem 0.5rem;
    font-size: 0.75rem;
  }
  .fc-col-header-cell-cushion {
    font-size: 0.75rem;
    padding: 4px;
  }
  .fc-event {
    font-size: 0.7rem;
    padding: 3px 5px;
    border-radius: 6px;
  }
}
.chart-container canvas {
    max-height: 300px;
  }
    </style>