<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>List Departments</title>
</head>
<body>
<?php include 'views/nav.php'; ?>
listDepartments
<?php

echo HTMLHelper::buildTable(['Id','Name','Löschen', 'Ändern'], Department::$departments);

?>
</body>
</html>
<!--//-->
<!--//$lines = file("csv/departments.csv", FILE_IGNORE_NEW_LINES);-->
<!--//-->
<!--//$departmentsArr = [];-->
<!--//// Jede Zeile durchlaufen-->
<!--//foreach ($lines as $line) {-->
<!--//// Zeile anhand von Kommas in ein Array aufteilen-->
<!--//$departmentsArr[] = str_getcsv($line);-->
<!--//}-->
<!--////print_r($departmentsArr);-->
<!--//-->
<!--//-->
<!--//?>-->
<!--<style>-->
<!--    table, th, td {-->
<!--        border: 1px solid black;-->
<!--        border-collapse: collapse;-->
<!--    }-->
<!--</style>-->
<!---->
<!--<!doctype html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <meta name="viewport"-->
<!--          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">-->
<!--    <meta http-equiv="X-UA-Compatible" content="ie=edge">-->
<!--    <title>Abteilung Liste</title>-->
<!--</head>-->
<!--<body>-->
<!--<table>-->
<!--    <thead>-->
<!--    <tr>-->
<!--        <th>id</th>-->
<!--        <th>Department</th>-->
<!--    </tr>-->
<!--    </thead>-->
<!--    <tbody>-->
<!--    --><?php //foreach ($departmentsArr as $department): ?>
<!--        <tr>-->
<!--            --><?php //foreach ($department as $cell): ?>
<!--                <td>--><?php //= htmlspecialchars($cell) ?><!--</td>-->
<!--            --><?php //endforeach; ?>
<!--        </tr>-->
<!--    --><?php //endforeach; ?>
<!--    </tbody>-->
<!--</table>-->

