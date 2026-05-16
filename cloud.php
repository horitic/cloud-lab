<?php
header("Content-type: text/html; charset=UTF-8");

$sxml = simplexml_load_file("cloud.xml");
?>

<html>
<head>
    <title>Облачные услуги</title>
</head>
<body>

<h1>Облачные услуги</h1>

<table border="1" width="100%">
<tr>
    <th>Тип услуги</th>
    <th>Конфигурация</th>
    <th>Диск</th>
    <th>Цена (руб/мес)</th>
</tr>

<?php
foreach ($sxml->service as $service) {
    echo "<tr>";
    echo "<td>{$service->type}</td>";
    echo "<td>{$service->name}</td>";
    echo "<td>{$service->disk}</td>";
    echo "<td>{$service->price}</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>
