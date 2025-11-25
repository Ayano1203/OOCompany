<?php

//function bubbleSort(array $arr): array {
//    $n = count($arr);// Anzahl der Elemente im Array
//
//    // Äußere Schleife: wir durchlaufen das Array n-1 Mal
//    // Mit jedem Durchlauf liegt das größte Element am Ende
//    for ($j = 0; $j < $n - 1; $j++) {
//
//        $swapped = false;
//        // Diese Variable merkt, ob während dieses Durchlaufs ein Tausch stattgefunden hat
//        // Falls nicht, ist das Array bereits sortiert und wir können abbrechen
//
//        // Innere Schleife: Vergleich benachbarter Elemente
//        // Wir brauchen nur bis zum unsortierten Teil zu gehen (n - j - 1)
//        for ($i = 0; $i < $n - $j - 1; $i++) {
//
//            // Wenn das aktuelle Element größer ist als das nächste, tauschen wir sie
//            if ($arr[$i] > $arr[$i + 1]) {
//                $temp = $arr[$i];
//                $arr[$i] = $arr[$i + 1];
//                $arr[$i + 1] = $temp;
//                $swapped = true; // Markieren, dass ein Tausch stattfand
//            }
//        }
//
//        // Wenn kein Tausch stattgefunden hat, ist das Array bereits sortiert
//        if (!$swapped) {
//            break; // Schleife vorzeitig beenden
//        }
//    }
//
//    return $arr; // Sortiertes Array zurückgeben
//
//}
//



function bubbleSort2(array $arr): array {
    $n = count($arr);

    for ($j = 0; $j < $n - 1; $j++) { // feste Anzahl Durchläufe. Es muss 4 mal duchlaufen
        for ($i = 0; $i < $n - $j - 1; $i++) {
            if ($arr[$i] > $arr[$i + 1]) {
                $temp = $arr[$i];
                $arr[$i] = $arr[$i + 1];
                $arr[$i + 1] = $temp;
            }
        }
    }

    return $arr;
}
$zahlen = [17, 3, 8, 99, 5];
$result = bubbleSort2($zahlen);
echo "<pre>";
print_r($result);
echo "</pre>";