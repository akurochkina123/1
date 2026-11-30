<?php
$arr = [1, 2, 3, 4, 5];
$isSorted = true;
for ($i = 1; $i < count($arr); $i++) {
    if ($arr[$i] < $arr[$i - 1]) {
        $isSorted = false;
        break;
    }
}
echo $isSorted ? "Массив отсортирован по возрастанию" : "Массив НЕ отсортирован";
?>