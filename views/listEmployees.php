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

echo HTMLHelper::buildTable(['Id','Gender','Vorname', 'Nachname','DepartmentId','löschen','Ändern'], Employee::$employees);
?>
<style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>


