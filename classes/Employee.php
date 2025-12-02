<?php


class Employee implements IReadAndWrite
{
    public static array $employees =[];
    private int $id;
    private Gender $gender;
    private string $firstName;
    private string $lastName;
    private int $departmentId;
    static int $counter = 0;



    /**
     * @param Gender $gender
     * @param string $firstName
     * @param string $lastName
     * @param int $departmentId
     */
    public function __construct(Gender $gender = null, string $firstName=null, string $lastName = null, Department $department= null)
    {
        if(isset($gender, $firstName, $lastName, $department)) {
            $this->id = self::$counter;
            self::$counter++;

            $this->gender = $gender;
            $this->firstName = $firstName;
            $this->lastName = $lastName;

            //employee dem passenden Department zufügen
            $this->departmentId = $department->getId();
            $department-> addEmployee($this);

            self::$employees[] = $this;
        }
        // DepartmentId ごとにArrayに名前を入れる
//        switch ($departmentId) {
//            case 1:
//                Department::$HRArray[] .= "$firstName $lastName";
//                break;
//            case 2:
//                Department::$ProductionArray[] .= "$firstName $lastName";
//                break;
//            case 3:
//                Department::$VerkaufArray[] = "$firstName $lastName";
//                break;
//        }
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function getGender(): string
    {
        return $this->gender->value;
    }


    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): self
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getDepartmentId(): int
    {
        return $this->departmentId;
    }

    public function setDepartmentId(int $departmentId): void
    {
        $this->departmentId = $departmentId;
    }

    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function setGender(Gender $gender): void
    {
        $this->gender = $gender;
    }




    //strg + leertasten でGenderを選択肢から選ぶことができる
//    public static function createEmployee(Gender $gender, string $firstName, string $lastName, int $departmentId)
//    {
//        $e = new Employee();
//        $e -> gender = $gender;
//        $e -> firstName = $firstName;
//        $e -> lastName = $lastName;
//        $e -> departmentId = $departmentId;
//        self::$counter++;
//        $e-> id = self::$counter;
//        self::$employees[] = $this;
//    }


    public static function setEmployees():void
    {
        $departments = Department::getAllDepartments();
        [$hr, $verkauf, $production] = $departments;

        new Employee(Gender::W, 'Petra', 'Pan', $hr);
        new Employee(Gender::W, 'Lina', 'Nakamura', $production);
        new Employee(Gender::D, 'Nico', 'Kamijo', $verkauf);
        new Employee(Gender::M, 'Kotaro', 'Takahashi', $verkauf);
        new Employee(Gender::W, 'Nana', 'Moroboshi', $hr);
    }
    public function getAllEmployees():array
    {
        return self::$employees;
    }

    public function getEmployeesByDepartment(Department $department): array{
        $emps = [];
        foreach (self::getAllEmployees() as $employee){
            if($department ->getId()===$employee->getDepartmentId()){
                $emps[] = $employee;
            }
        }
        return $emps;
    }
public function getByName(string $fullName):array
{
    $result =[];
    foreach (self::$employees as $employee){
        if($employee->getFullName() === $fullName){
            $result = $employee;
        }
    }
    return $result;
}

    /**
     * @param int $id
     * @return Employee|null
     */
public function getById(int $id): ?Employee
{
    $employee = null;
    $employees = self::getAllEmployees();
    foreach ($employees as $e){
        if($e->getId() === $id){
            $employee = $e;
            break;
        }
    }
    return $employee;
}

public function setId(int $id): Employee
{
    $this->id = $id;
    return $this;
}


    public function load():  array
{

    // Alle Zeilen der Datei lesen und Zeilenumbrüche ignorieren
    $lines = file("csv/employees.csv", FILE_IGNORE_NEW_LINES);
    $employeeArr = [];
    // Jede Zeile durchlaufen
    foreach ($lines as $line) {
        // Zeile anhand von Kommas in ein Array aufteilen
        $data = str_getcsv($line);
        // Daten verarbeiten

        $employeeArr[] = $data;
    }
    return $employeeArr;
}
public function buildEmployee(array $employeeArr): void
{
    foreach ($employeeArr as $employee) {
        $newEmployee = new Employee();
        $genderInstance =Gender::from($employee[1]);  //mit Gender::from() erzeugt enum Instance
        $newEmployee -> setGender($genderInstance);
        $newEmployee ->setFirstName($employee[2]);
        $newEmployee ->setLastName($employee[3]);
        $newEmployee ->setId($employee[0]);
        $newEmployee -> setDepartmentId($employee[4]);
        self::$employees[] =$newEmployee;
    }

}

}