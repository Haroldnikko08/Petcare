<?php
include '../conn.php';

// Total registered pets
$total_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pet_info");
$total = mysqli_fetch_assoc($total_query)['total'];

// Breakdown by Type
$type_query = mysqli_query($conn, "SELECT Species, COUNT(*) AS count FROM pet_info GROUP BY Species");

// Owner Location (optional)
$location_query = mysqli_query($conn, "SELECT Address, COUNT(*) AS count FROM information GROUP BY Address");

// Pet info table
$pet_query = mysqli_query($conn, "SELECT p.petname, p.Species, p.Breed, i.Firstname, i.Lastname
                                  FROM pet_info p
                                  JOIN information i ON p.user_id = i.User_id
                                  ORDER BY p.petname ASC");

echo "<div class='card'>
        <div class='card-body'>
          <h5>Total Pets Registered: <strong>$total</strong></h5>";

echo "<h6 class='mt-3'>Breakdown by Type:</h6><ul>";
while ($row = mysqli_fetch_assoc($type_query)) {
  echo "<li>{$row['Species']}: {$row['count']}</li>";
}
echo "</ul>";

echo "<h6 class='mt-3'>Owner Locations (optional):</h6><ul>";
while ($row = mysqli_fetch_assoc($location_query)) {
  echo "<li>{$row['Address']}: {$row['count']}</li>";
}
echo "</ul>";

echo "<h6 class='mt-3'>Table of Registered Pets:</h6>
      <table class='table table-bordered'>
        <thead><tr><th>Pet Name</th><th>Type</th><th>Breed</th><th>Owner Name</th></tr></thead>
        <tbody>";
while ($row = mysqli_fetch_assoc($pet_query)) {
  $owner = htmlspecialchars($row['Firstname'] . ' ' . $row['Lastname']);
  echo "<tr>
          <td>{$row['petname']}</td>
          <td>{$row['Species']}</td>
          <td>{$row['Breed']}</td>
          <td>$owner</td>
        </tr>";
}
echo "</tbody></table>
    </div>
  </div>";
?>
