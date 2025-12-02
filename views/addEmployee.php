<?php
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<?php include 'views/nav.php'; ?>
editEmployee <br>

<?php
$departmentsArr = (new Department())->load();
(new Department())->buildDepartments($departmentsArr);
$departmentsForSelect = Department::$departments;
?>
<form method="post" action="test2.php">

<?php

$output = HTMLHelper::buildDropDown(
        'Name',
        'Department auswählen ',
        $departmentsForSelect);
echo $output;
?>
<input type = 'submit' value="senden">  <!--mit submit button landet test2.php und zeigt die gesendet data -->
</form>
</body>
</html>
