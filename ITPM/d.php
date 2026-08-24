<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>RFID Pet Lookup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    #rfidInput {
      letter-spacing: 2px;
      text-align: center;
      font-size: 1.5rem;
    }

    #petDetails {
      display: none;
      margin-top: 30px;
    }

    .pet-image {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #198754;
    }
  </style>
</head>
<body class="bg-light">

<div class="container py-5">
  <h3 class="text-center mb-4">Scan Pet RFID</h3>

  <!-- RFID Input -->
  <div class="d-flex justify-content-center">
    <input type="text" id="rfidInput" class="form-control w-50 text-uppercase" placeholder="Scan RFID..." autofocus>
  </div>

  <!-- Pet Details Card -->
  <div id="petDetails" class="card shadow-sm p-4 mt-4">
    <div class="text-center">
      <img src="" id="petImage" class="pet-image mb-3" alt="Pet Image">
      <h4 id="petName" class="fw-bold"></h4>
      <p><strong>Gender:</strong> <span id="petGender"></span></p>
    </div>
  </div>
</div>

<script>
  const rfidInput = document.getElementById('rfidInput');

  rfidInput.addEventListener('input', function () {
    const rfid = this.value.trim();

    if (rfid.length >= 4) { // adjust based on actual RFID length
      fetch('get_pet_by_rfid.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ rfid: rfid })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          document.getElementById('petName').textContent = data.pet.PetName;
          document.getElementById('petGender').textContent = data.pet.Gender;
          document.getElementById('petImage').src = 'uploads/' + data.pet.Petpic;
          document.getElementById('petDetails').style.display = 'block';
        } else {
          document.getElementById('petDetails').style.display = 'none';
        }
      });
    }
  });
</script>

</body>
</html>
