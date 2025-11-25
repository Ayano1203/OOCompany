<?php
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>list Employees</title>
</head>
<body>
<?php include 'views/nav.php'; ?>
listEmployees
<?php

$lines = file("csv/employees.csv", FILE_IGNORE_NEW_LINES);

$employeesArr = [];
// Jede Zeile durchlaufen
foreach ($lines as $line) {
// Zeile anhand von Kommas in ein Array aufteilen
    $employeesArr[] = str_getcsv($line);
}
//print_r($departmentsArr);


?>
<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>

<table>
    <thead>
    <tr>
        <th></th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($employeesArr as $employee): ?>
        <tr>
            <?php foreach ($employee as $cell): ?>
                <td><?= htmlspecialchars($cell) ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
