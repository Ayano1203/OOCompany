<?php

class HTMLHelper
{
    // Aufruf in der "View" sieht dann so aus:
    // echo HTMLHelper::buildTable(['Id','Name'], Department::$departments);
    public static function buildTable(array $headers, array $data): string      // $header Übergabe der Tabellenüberschriften, $data übergabe array mit Objekten
    {
        $htmlContent = '<table border="1" cellpadding="4" cellspacing="0">';    //Tabellen Start und String Start (Tabellen design mag er nicht inline)
        $htmlContent .= '<tr>';
        foreach ($headers as $header) {                                         //Schleife um die Überschriften zu setzen
            $htmlContent .= '<th>' . $header . '</th>';
        }
        $htmlContent .= '</tr>';
        foreach ($data as $obj) {                                               //Schleife um die Objekte aus dem Array zu nehmen

            $reflection = new ReflectionClass($obj);                            //das Objekt umwandeln in ein anderes Objekt, das vordefinierte Methoden hat und Private und Protected ignoriert

            $properties = $reflection->getProperties();                         //liest alle Attribute als Objekte aus und packt sie in ein Array

            $prob = [];                                                         //zwischenspeicher Array
            foreach ($properties as $property) {                                //schleife durch das Array
                if (!$property->isStatic()) {                                   //abfangen von attributen die man nicht haben möchte hier die statischen
                    $prob[] = $property->getName();                             //der attribut Name wird gespeichert
                }
            }

            $htmlContent .= '<tr>';

            for ($i = 0; $i < count($prob); $i++) {                             //schleife, um durch das zwischenspeicher Array zu gehen
                $d = 'get' . ucfirst($prob[$i]);                                //string basteln um die get befehle in Kamelcase zu bauen
                $htmlContent .= '<td>' . $obj->$d() . '</td>';                  //Aufruf der "get"methode und den "Wert" in die Tabelle eintragen
            }

            $className = strtolower(get_class($obj));                           //den Namen der Klasse ausgeben und in kleingeschrieben umwandeln

            $htmlContent .= '<td><a href="index.php?entity='. $className .'&action=delete&id=' . $obj->getId(). '"><button>Löschen</button></a>' .  '</td>';
            $htmlContent .= '<td><a href="index.php?entity='. $className .'&action=showUpdate&id=' . $obj->getId(). '"><button>Ändern</button></a>' .  '</td>';

            $htmlContent .= '</tr>';
        }

        $htmlContent .= '</table>';                                             //Tabellen Ende
        return $htmlContent;                                                    //rückgabe des zusammengebastelten HTML String
    }
//    public static function buildTable(array $headers, array $data): string
//    {
//        $htmlContent = '<table border ="1", cellpadding="4", cellspacing="0">';
//        $htmlContent .= '<tr>';
//        foreach($headers as $header){
//            $htmlContent .= '<th>'.$header.'</th>';
//        }
//        $htmlContent .= '</tr>';
//        foreach($data as $department) {
//            $htmlContent .= '<tr>';
//                $htmlContent .= '<td>' . $department->getId() . '</td>';
//                $htmlContent .= '<td>' . $department->getName() . '</td>';
//                $htmlContent .= '<td><a href="index.php?entity=department&action=delete&id=' . $department->getId() . '"><button>Löschen</button></a>' . '</td>';
//                $htmlContent .= '<td><a href="index.php?entity=department&action=showUpdate&id=' . $department->getId() . '"><button>Ändern</button></a>' . '</td>';
//                $htmlContent .= '</tr>';
//        }
//        $htmlContent .= '</table>';
//    return $htmlContent;
//    }


    /**
     * @param array IPullDown[]
     * @return string
     */
    // Aufruf in der "View" sieht dann so aus:
    // echo HTMLHelper::buildDropDown('Name', 'Wähle ein Department', Department::$departments);
    public static function buildDropDown(string $attribut, string $label, array $entities): string {    // $attribut: Übergabe welches Attribut man haben möchte z.b. Name,
        // $label: was im label anzeigetext stehen soll, $data: übergabe array mit Objekten
        $entityName = get_class($entities[0]);                                                  //den Namen der Klasse ausgeben und in kleingeschrieben umwandeln
        $htmlContent = '<label for='. $attribut .'>'. $label . ': </label>';                    // das Attribut steht dann vor dem Drop Down Menü beim Beispiel Name:
        $htmlContent .= '<select name='. $entityName .'Id' . ' id=' . $attribut .'>';           // anfang vom Drop Down
        foreach ($entities as $obj) {                                                           // Schleife um durch das data Array um die einzelnen Objekte auszuwählen
            $order = 'get'. ucfirst($attribut);                                                 // get Befehl basteln
            $htmlContent .= '<option value='. $obj->getId(). '>'. $obj->$order() .'</option>';          // Aufruf der "get"methode und den "Wert" in die Auswahl einzutragen
        }
        $htmlContent .= '</select>';                                                            // ende vom Drop Down

        return $htmlContent;                                                                    //rückgabe des zusammengebastelten HTML String
    }

//
//// Department name Optionen erzeugen auszuwählen
//    public static function selectOption($entities) :string
//    {
//        //Welche entity?
//        $entityName = strtolower(get_class($entities[0]));
//
//        // Beginnt das HTML für das Label und das Select-Element
//        $htmlcontent = "
//            <!-- label for='department'>Department: </label> -->
//
//            <select name='". $entityName .  "Id' id='departments'>\n";
//        //Durchläuft das $departments-Array und erzeugt eine Option pro Department
//        foreach ($entities as $entity) {
//            //Holt den Department-Namen und macht ihn HTML-sicher
//            $name= htmlspecialchars($entity->getName());
//            $id= htmlspecialchars($entity->getId());
//            //Holt den Department-Namen und macht ihn HTML-sicher
//            $htmlcontent .= '<option value="' .$id .'">' .$name . '</option>';
//        }
//        // Schließt das Select-Element ab
//        $htmlcontent .= '</select>';
//        return $htmlcontent;
//    }
//


}