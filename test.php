<?php
spl_autoload_register(function ($class) {
    include  'classes/'. $class . '.php';
});

Department::setDepartments();
$departments = Department::getAllDepartments(); //Department Classで作ったArray



//$departmentsArr = [
//    [$departments[0]-> getId(), $departments[0]-> getName()],
//    [$departments[1]-> getId(), $departments[1]-> getName()],
//    [$departments[2]-> getId(), $departments[2]-> getName()],
//];
$departmentsArr = [];
$fp = fopen('departments.csv', 'w');
foreach ($departments as $department) {
    $departmentsArr[] = [$department->getId(), $department->getName()];
}
print_r($departmentsArr);

foreach ($departmentsArr as $fields) {
    fputcsv($fp,$fields, ',');
}
fclose($fp);
//$fp = fopen('departments.csv', 'r');
//$dep = new Department();

//$departments = $dep->getAllDepartments();
//print_r($departments);
//foreach ($departments as $department) {
//    fputcsv($fp, [$department->getId(), $department->getName()], ',');
//}
//fclose($fp);


//echo 'csv-Datei auslesen<br>';
//$filename = 'departments.csv';
//
//if (($handle = fopen($filename, "r")) !== FALSE) {
//    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
////        $d = new Department();
////        $d->setId($data[0]);
////        $d->setName($data[1]);
////        $departmentsArr[] = $d;
////        print_r($departmentsArr);
//    }
//    $d = new Department((int)$data[1],$data[0]);
//    $departmentsArr[] = $d;



