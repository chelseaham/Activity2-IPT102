<?php

$raw = file_get_contents(__DIR__ . '/subjects.json');

$data = json_decode($raw, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(500);
    exit('JSON Error: ' . json_last_error_msg());
}

$subjects = $data['subjects'];

if (isset($_GET['units'])) {

    $matches = [];

    foreach ($subjects as $subject) {

        if ($subject['units'] == $_GET['units']) {
            $matches[] = $subject;
        }

    }

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($matches, JSON_PRETTY_PRINT);

    exit;
}

$totalUnits = 0;

foreach ($subjects as $subject) {
    $totalUnits += $subject['units'];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Subjects</title>
</head>
<body>

<h1>Available Subjects</h1>

<table border="1" cellpadding="10">

    <tr>
        <th>Code</th>
        <th>Title</th>
        <th>Units</th>
        <th>Day</th>
        <th>Time</th>
    </tr>

    <?php foreach ($subjects as $subject): ?>

    <tr>
        <td><?php echo htmlspecialchars($subject['code']); ?></td>
        <td><?php echo htmlspecialchars($subject['title']); ?></td>
        <td><?php echo $subject['units']; ?></td>
        <td><?php echo htmlspecialchars($subject['schedule']['day']); ?></td>
        <td><?php echo htmlspecialchars($subject['schedule']['time']); ?></td>
    </tr>

    <?php endforeach; ?>

</table>

<h3>Total Subjects: <?php echo count($subjects); ?></h3>

<h3>Total Units: <?php echo $totalUnits; ?></h3>

</body>
</html>



