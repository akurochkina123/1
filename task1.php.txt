
<?php
$users = [
    ["name" => "Иван", "age" => 25],
    ["name" => "Петр", "age" => 17],
    ["name" => "Ольга", "age" => 30]
];

$sum = 0;
foreach ($users as $user) {
    $sum += $user['age'];
}
$average = $sum / count($users);
echo "Средний возраст: " . $average;
?>
