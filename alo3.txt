<?php
$arr = [1, 2, 3, 4, 5]; // Исходный массив
echo "Было: " . implode(", ", $arr) . "<br>";

$lastElement = array_pop($arr); // Забираем последний
array_unshift($arr, $lastElement); // Ставим его в начало

echo "Стало: " . implode(", ", $arr);
?>