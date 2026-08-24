<?php
include '../conn.php';

$year = $_GET['year'] ?? '';
$month = $_GET['month'] ?? '';
$service = $_GET['service'] ?? '';

$where = "s.status IN ('Approved', 'Completed')";

// ✅ Add filtering if values are selected
if (!empty($year)) {
  $where .= " AND YEAR(s.date) = '$year'";
}
if (!empty($month)) {
  $where .= " AND MONTH(s.date) = '$month'";
}
if (!empty($service)) {
  $where .= " AND s.type_of_service = '$service'";
}

$sql = "SELECT 
          CONCAT(i.Firstname, ' ', i.Lastname) AS fullname,
          s.date,
          s.time,
          s.type_of_service,
          s.status
        FROM appointments a
        JOIN available_slots s ON a.slot_id = s.id
        JOIN information i ON a.user_id = i.User_id
        WHERE $where
        ORDER BY s.date DESC, s.time DESC";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>" . htmlspecialchars($row['fullname']) . "</td>
            <td>" . htmlspecialchars($row['date']) . "</td>
            <td>" . date('h:i A', strtotime($row['time'])) . "</td>
            <td>" . htmlspecialchars($row['type_of_service']) . "</td>
            <td><span class='badge bg-" .
               ($row['status'] === 'Completed' ? 'success' : 'primary') . "'>" .
               $row['status'] . "</span></td>
          </tr>";
  }
} else {
  echo "<tr><td colspan='5' class='text-muted'>No matching records found.</td></tr>";
}
?>
