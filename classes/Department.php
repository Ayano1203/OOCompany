<?php

class Department implements IReadAndWrite
{

    private int $id;
    private string $name;
    static int $counter = 0;
//    static array $HRArray = [];
//    static array $ProductionArray = [];
//    static array $VerkaufArray = [];
    static array $departments = [];
    //employee Array, welches alle Mitarbeiter dieser Abteilung enthält
/**
*var Employee[]
*/
    private array $employees = [];

    /**
     * @param string $name
     */

public function __construct(string $name = null)
    {
        if (isset ($name)){

            $this->name = $name;
            self::$counter++;
            $this->id = self::$counter;
            self::$departments[] = $this;

        }

    }

    /**
     * @return int
     */
    public function getId():int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getName():string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getEmployees(): array
    {
        return $this->employees;
    }


    public function setEmployees(array $employees): void
    {
        $this->employees = $employees;
    }


//    public static function getSumDepartmentEmployee(string $departmentName):int
//    {
//        switch ($departmentName) {
//            case 'HR':
//                $ausgabe = Department::$HRSum;
//                break;
//            case 'Production':
//                $ausgabe = Department::$ProductionSum;
//                break;
//            case 'Verkauf':
//                $ausgabe = Department::$VerkaufSum;
//                break;
//        }
//        return $ausgabe;
//
//    }
//この関数で部署名を入れれば部署ごとのメンバーの名前を出す
//public static function getNameDP(string $departmentName):array
//{
//    switch ($departmentName) {
//            case 'HR':
//                $array = Department::$HRArray;
//                break;
//            case 'Production':
//                $array = Department::$ProductionArray;
//                break;
//            case 'Verkauf':
//                $array = Department::$VerkaufArray;
//                break;
//        }
//        return $array;
//}

//alle Departments als Array erstellen und in self $departments schreiben:indexではなくここでDepartmentを作成
    public static function setDepartments(): void
    {
            new Department('HR');
            new Department('Verkauf');
            new Department('Production');
    }

    // alle erstellten departments auslesen
    public function getAllDepartments(): array
    {
        return self::$departments;

    }


    public function getByName(string $name): ?Department
    {
        $d = null;
        $departments = self::getAllDepartments();

        foreach ($departments as $department) {
            if ($department->getName() === $name) {
                $d = $department;
            }
        }
        return $d;
    }

    public function addEmployee(Employee $employee): void
    {
        $this->employees[] = $employee;
    }

//    public function getEmployeesInDepartments(Department $department): array
//    {
//        Employee::setEmployees() =$this->employees;
//        foreach ($this->employees as $employee) {
//            if($employee->getDepartment()->getDepartmentName() === $department->getName()) {
//                $emps[] = $employee;
//            }
//        }
//        return $emps;
//    }

    public function getById(int $id): ?Department
    {
        $department= null;
        $departments = self::getAllDepartments();
        //welches Department hat die richtige id?
        foreach ($departments as $d) {
            if ($d->getId() === $id) {
                $department = $d;
            break;
            }
        }
        return $department;
    }

}