
<?php
$matrix = [
    [1, 5, 3],
    [9, 2, 8],
    [4, 7, 6]
];

$max = $matrix[0][0];
foreach ($matrix as $row) {
    foreach ($row as $val) {
        if ($val > $max) {
            $max = $val;
        }
    }
}
echo "Максимальный элемент: " . $max;
?>