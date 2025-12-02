<?php

//include 'classes/Department.php';
//include 'classes/Gender.php';  // EmployeeでGenderを使うためGernder.phpを先にロードする
//include 'classes/Employee.php';
//include 'classes/IReadAndWrite.php';

spl_autoload_register(function (string $class) {
    include 'classes/' . $class . '.php';
});


//null coalescing  operator
$action = $_GET['action'] ?? 'showListDepartments';

//ternär operator /isset version
//$action = isset($_GET['action']) ? $_GET['action'] : 'showListDepartments';

//if-else Version
//if(isset[$_GET['action])){
//      $action = $_GET['action'];
//} else {
//      $action = 'showListDepartments';
//}


//if ($action == 'showEditDepartment') {
//    $view = 'editDepartment';
//}elseif ($action == 'showEditEmployee') {
//    $view = 'editEmployee';
//}elseif ($action == 'showListDepartments') {
//    // wir brauchen eine die Daten von $departments um sie anzeigen zu können
//    $view = 'listDepartments';
//}else {
//    //Standartausgabe
//    $view = 'listEmployees';
//}

switch ($action) {
    case 'showAddDepartment':
        $view = 'addDepartment';
        break;
    case 'showListDepartments':
        $departmentsArr = (new Department())->load();
        (new Department())->buildDepartments($departmentsArr);
        $view = 'listDepartments';
        break;
    case 'showAddEmployee':
        $view = 'addEmployee';
        break;
    case 'showListEmployees':
        $employeeArr= (new Employee())->load();
        (new Employee())->buildEmployee($employeeArr);
        $view = 'listEmployees';
        break;
    default:
        $view = 'listDepartments';
}
//$departments = [
//    new Department('HR'),
//    new Department('Verkauf'),
//    new Department('Production')
//    ];
//echo '<pre>';
//print_r($departments);
//echo '</pre>';

//ausführliche Form--------------------------------------
//$d1 = new Department('HR');
//$d2 = new Department('Verkauf');
//$d3 = new Department('Produktion');
//
//echo'<pre>';
//print_r($d1);
//print_r($d2);
//print_r($d3);
//echo'</pre>';
//--------------------------------------------------------


//echo '<pre>';
//print_r($employees);
//echo '</pre>';
//print_r( (new Dpartment())->getByName('HR'));

//$d = new Department();
//$d2 = new Department('Production');

//Kurzform
//Department::departments erstellen
//Department::setDepartments();
//Employee::setEmployees();
//departments aufrufen
//$departments = Department::getDepartments();
//
//$employees = Employee::getEmployees();

//Schreibe Funktionen, die mir angibt, welche Mitarbeiter in 'HR' arbeiten
//$d = Department::getNameDP('Production');
//echo 'getNameDP :';
//echo '<pre>';
//
//print_r(($d));
//echo '</pre>';

//für index schreibe ich eine Funktion in der Klasse Department
//brauche department, um nicht-static Funktionen aufzurufen

//print_r((new Department())->getByName('HR'));
//echo '<pre>';
//print_r(((new Employee())->getEmployeesByDepartment((new Department())->getByName('HR'))));
//echo '</pre>';
//echo '<pre>';
//print_r(((new Department())->getEmployeesInDepartments((new Department())->getName('HR'))));
//echo '</pre>';

//$departments = Department::getAllDepartments();
//$employees = Employee::getAllEmployees();
// überprüfen ob php csv-Dateien schreiben und lesen kann:
//echo '<pre>';
//print_r($departments);
//echo '</pre>';
//$fp = fopen('file2.csv', 'w');
//fputcsv($fp, ['id','name'], ',', '"', '');
//    foreach ($departments as $department) {
//        fputcsv($fp, [$department->getId(), $department->getName()], ',', '"', '');
//    }
//    fclose($fp);
//
//
//$row = 1;
//if (($handle = fopen("file2.csv", "r")) !== FALSE) {
//    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
//        $num = count($data);
//        echo "<p> $num Felder in Zeile $row: <br /></p>\n";
//        $row++;
//        for ($c=0; $c < $num; $c++) {
//            echo $data[$c] . "<br />\n";
//        }
//    }
//    fclose($handle);
//}
//echo '<pre>';
//print_r($employees);
//echo '</pre>';
//$test = new Employee();
//echo '<pre>';
//print_r($employee = $test->getById(1));
//echo '</pre>';

//bin in branch viewsEinbauen

//$view ='editDepartment';
//$view ='listDepartments';
include 'views/'.$view .'.php';


