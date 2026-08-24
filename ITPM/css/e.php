<style>
    .service-card {
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .service-card:hover {
      transform: scale(1.03);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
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
    #fullCalendar {
  max-width: 100%;
  height: 400px;
  font-size: 0.67rem; /* Optional: make calendar text slightly smaller */
}

/* Green header & buttons in calendar */
.fc .fc-toolbar-title {
  color: #2e7d32; /* Green font */
}

.fc .fc-button {
  background-color: #2e7d32;
  border-color: #2e7d32;
  color: white;
}

.fc .fc-button:hover {
  background-color: #256428;
  border-color: #256428;
}

.fc .fc-daygrid-day.fc-day-today {
  background-color: #e0f2f1 !important; /* Light green background for today */
}

/* Optional: make calendar text green */
#fullCalendar {
  font-family: 'Segoe UI', sans-serif;
  color: #2e7d32;
  min-height: 400px; /* Adjust as necessary */
}
/* Weekday headers */
#fullCalendar .fc-col-header-cell-cushion {
  color: #2e7d32;
  font-weight: 600;
}

/* Today's date with green background */
#fullCalendar .fc-day-today {
  background-color: #e6f4ea !important;
  border-radius: 6px;
}
#fullCalendar .fc-daygrid-day-number {
  color: #2e7d32;
  font-weight: bold;
}
#slotsContainer {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 3 columns */
  gap: 0.5rem;
}

#bookingSummary div {
  font-size: 0.95rem;
  padding: 8px 0;
}

.btn-disabled-gray {
  background-color: #dee2e6 !important;
  color: #6c757d !important;
  border-color: #ced4da !important;
  pointer-events: none;
  opacity: 1 !important;
}
.appointment-card {
  display: none;
  animation-duration: 0.5s;
  animation-fill-mode: both;
}

.appointment-card.slide-in {
  display: block;
  animation-name: slideInLeft;
}

.appointment-card.slide-out {
  animation-name: slideOutRight;
}

@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(100%);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideOutRight {
  from {
    opacity: 1;
    transform: translateX(0);
  }
  to {
    opacity: 0;
    transform: translateX(-100%);
  }
}
#history .table-responsive {
  margin-left: 20px;
  margin-right: 0px;
}
#history {
  padding-left: 250px;
  padding-right: 20px;
}

  </style>