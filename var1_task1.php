<?php
$arr = [5, 2, 9, 1, 7];
$maxIndex = 0;
$minIndex = 0;

for ($i = 1; $i < count($arr); $i++) {
    if ($arr[$i] > $arr[$maxIndex]) $maxIndex = $i;
    if ($arr[$i] < $arr[$minIndex]) $minIndex = $i;
}

$temp = $arr[$maxIndex];
$arr[$maxIndex] = $arr[$minIndex];
$arr[$minIndex] = $temp;

echo "Результат: " . implode(", ", $arr);
?>