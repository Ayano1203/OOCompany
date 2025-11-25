<?php

class Department implements IReadAndWrite
{
    // wie PK
    private int $id;

    private string $name;

    static int $counter = 0;

    static array $departments = [];

    /**
     * @param string $name
     */
    public function __construct(string $name = null)
    {
        if (isset ($name)) {

            $this->name = $name;
            self::$counter++;
            $this->id = self::$counter;
            self::$departments[] = $this;
        }

    }


    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): Department
    {
        $this->name = $name;
        return $this;
    }

// alle departments als Array erstellen und in self $departments schreiben
    public static function setDepartments(): void
    {
        new Department('HR');
        new Department('Verkauf');
        new Department('Produktion');
    }

    public function getDepartments(): array
    {
        return self::$departments;
    }

    // alle erstellten departments auslesen

    /**
     * @return Department[]
     */
    public function getAll(): array
    {
        return self::$departments;
    }

    public function getByName(string $name): ?Department
    {
        $d = null;
        $departments = $this->getAll();

        foreach ($departments as $department) {

            if ($department->getName() === $name) {
                $d = $department;
            }

        }
        return $d;
    }

    public function getById(int $id): ?Department
    {
        $department = null;
        $departments = $this->getAll();
        // welches Department hat die richtige id?
        foreach ($departments as $d) {
            if ($d->getId() === $id) {
                $department = $d;
                break;
            }
        }
        return $department;
    }

    public function load():  array
    {

    // Alle Zeilen der Datei lesen und Zeilenumbrüche ignorieren
        $lines = file("csv/departments.csv", FILE_IGNORE_NEW_LINES);
        $departmentArr = [];
    // Jede Zeile durchlaufen
        foreach ($lines as $line) {
            // Zeile anhand von Kommas in ein Array aufteilen
            $data = str_getcsv($line);
            // Daten verarbeiten

            $departmentArr[] = $data;
        }
        return $departmentArr;
    }

    public function buildDepartments(array $departmentArr): void
    {

        foreach ($departmentArr as $department) {
            self::$departments[] = (new Department())->setName($department[1])->setId($department[0]);
        }

    }

    public function setId(int $id): Department
    {
        $this->id = $id;
        return $this;
    }



}