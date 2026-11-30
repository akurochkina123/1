<?php
$arr = [1, 2, 2, 3, 3, 3, 4, 4, 4, 4, 2];
$maxCount = 1;
$currentCount = 1;
$maxNum = $arr[0];

for ($i = 1; $i < count($arr); $i++) {
    if ($arr[$i] == $arr[$i - 1]) {
        $currentCount++;
    } else {
        if ($currentCount > $maxCount) {
            $maxCount = $currentCount;
            $maxNum = $arr[$i - 1];
        }
        $currentCount = 1;
    }
}
// Проверка для последнего элемента
if ($currentCount > $maxCount) {
    $maxCount = $currentCount;
    $maxNum = $arr[count($arr) - 1];
}
echo "Самое длинное повторение: число $maxNum, повторяется $maxCount раз(а).";
?>