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
            <div class="col-md-6">
              <label class="form-label">UID</label>
              <input type="text" class="form-control" name="uid" required autofocus oninput="fetchPetInfo(this.value)">
            </div>
            <div class="col-md-6">
              <label class="form-label">Pet Name</label>
              <input type="text" class="form-control" name="petname" readonly required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Medication Name</label>
              <input type="text" class="form-control" name="medicationname" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Dosage</label>
              <input type="text" class="form-control" name="dosage" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Frequency</label>
              <input type="text" class="form-control" name="frequency" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Symptoms</label>
              <input type="text" class="form-control" name="symptoms" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Diseases</label>
              <input type="text" class="form-control" name="diseases" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Date</label>
              <input type="date" class="form-control" name="date" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Time</label>
              <input type="time" class="form-control" name="time" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label class="form-label">Fullname</label>
              <input type="text" class="form-control" name="fullname" readonly required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Address</label>
              <input type="text" class="form-control" name="address" readonly required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" readonly required>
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

<!-- Inline JavaScript for fetching Pet Info -->
<script>
function fetchPetInfo(uid) {
  if (uid.length > 0) {
    fetch('dbadmin/fetch_pet_info.php?uid=' + encodeURIComponent(uid))
      .then(response => response.json())
      .then(data => {
        const form = document.getElementById('addCheckupForm');
        if (data.error) {
          form.petname.value = '';
          form.fullname.value = '';
          form.address.value = '';
          form.email.value = '';
        } else {
          form.petname.value = data.petname;
          form.fullname.value = data.fullname;
          form.address.value = data.address;
          form.email.value = data.email;
        }
      })
      .catch(error => {
        console.error('Fetch error:', error);
      });
  } else {
    const form = document.getElementById('addCheckupForm');
    form.petname.value = '';
    form.fullname.value = '';
    form.address.value = '';
    form.email.value = '';
  }
}
</script>
