<?php
include '../conn.php';

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'service_stats') {
    // Pie Chart Data
    $sql = "SELECT type_of_service, COUNT(*) AS total 
            FROM available_slots 
            WHERE status IN ('Approved', 'Completed') 
            GROUP BY type_of_service";
    $result = $conn->query($sql);

    $data = ['labels' => [], 'counts' => []];
    while ($row = $result->fetch_assoc()) {
        $data['labels'][] = $row['type_of_service'];
        $data['counts'][] = $row['total'];
    }
    echo json_encode($data);
    exit;
}

if ($action === 'appointments_per_day') {
    $sql = "SELECT date, COUNT(*) AS total
            FROM available_slots
            WHERE status IN ('Approved', 'Completed')
            GROUP BY date
            ORDER BY date DESC
            LIMIT 7";

    $result = $conn->query($sql);
    $dates = [];
    $counts = [];

    while ($row = $result->fetch_assoc()) {
        $dates[] = $row['date'];
        $counts[] = $row['total'];
    }

    echo json_encode([
        'dates' => $dates,
        'counts' => $counts
    ]);
    exit;
}

if ($action === 'vaccination_rate') {
    $vaccinated = $conn->query("SELECT COUNT(DISTINCT pet_id) AS total FROM vaccination")->fetch_assoc()['total'];
    $allPets = $conn->query("SELECT COUNT(*) AS total FROM pet_info")->fetch_assoc()['total'];
    $unvaccinated = $allPets - $vaccinated;

    echo json_encode([
        'vaccinated' => $vaccinated,
        'unvaccinated' => $unvaccinated
    ]);
    exit;
}

if ($action === 'medical_monthly') {
    $year = isset($_GET['year']) ? $_GET['year'] : date('Y');

    $allMonths = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    $sql = "SELECT DATE_FORMAT(Date, '%b') AS month, COUNT(*) AS total
            FROM medical
            WHERE YEAR(Date) = $year
            GROUP BY month";

    $result = $conn->query($sql);
    $countsByMonth = [];
    while ($row = $result->fetch_assoc()) {
        $countsByMonth[$row['month']] = $row['total'];
    }

    $months = [];
    $counts = [];
    foreach ($allMonths as $m) {
        $months[] = $m;
        $counts[] = isset($countsByMonth[$m]) ? (int)$countsByMonth[$m] : 0;
    }

    echo json_encode(['months' => $months, 'counts' => $counts]);
    exit;
}


// Card Stats
$petCount = $conn->query("SELECT COUNT(*) AS total FROM pet_info")->fetch_assoc()['total'];
$userCount = $conn->query("SELECT COUNT(*) AS total FROM information")->fetch_assoc()['total'];
$todaysCount = $conn->query("SELECT COUNT(*) AS total FROM appointments a JOIN available_slots s ON a.slot_id = s.id WHERE s.date = CURDATE()")->fetch_assoc()['total'];

echo json_encode([
    'pets' => $petCount,
    'users' => $userCount,
    'today' => $todaysCount
]);
?>
