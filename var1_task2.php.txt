<?php
$matrix = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
$sum = 0;
for ($i = 0; $i < count($matrix); $i++) {
    $sum += $matrix[$i][$i];
}
echo "Сумма главной диагонали: " . $sum;
?>