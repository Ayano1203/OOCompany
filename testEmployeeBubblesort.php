<?php
function bubbleSort(array $arr): array {
    $n = count($arr);
    for ($j = 0; $j < $n - 1; $j++) { // feste Anzahl Durchläufe. Es muss 3mal duchlaufen
            for ($i = 0; $i < $n - $j - 1; $i++) {
                if ($arr[$i][2] > $arr[$i + 1][2]) {
                    $temp = $arr[$i];
                    $arr[$i] = $arr[$i + 1];
                    $arr[$i + 1] = $temp;
                }
                }
            }
    return $arr;
}
$employees = [
    [1,'Tim', 3000],
    [2,'Anna',3010],
    [3, 'Micha', 1900],
    [4, 'Carla', 900]
];
$result = bubbleSort($employees);
echo "<pre>";
print_r($result);
echo "</pre>";