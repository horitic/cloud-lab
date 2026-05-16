<?php
header("Content-type: text/html; charset=UTF-8");

$sxml = simplexml_load_file("books.xml");
?>

<html>
<head>
    <title>Каталог книг</title>
</head>
<body>

<h1>Каталог книг</h1>

<table border="1" width="100%">
<tr>
    <th>Автор</th>
    <th>Название</th>
    <th>Год</th>
    <th>Цена</th>
</tr>

<?php
foreach ($sxml->book as $book) {
    echo "<tr>";
    echo "<td>{$book->author}</td>";
    echo "<td>{$book->title}</td>";
    echo "<td>{$book->pubyear}</td>";
    echo "<td>{$book->price}</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>
