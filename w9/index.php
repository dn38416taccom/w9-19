<?php
include 'db.php';

$sql = "SELECT * FROM conference_topics";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Conference Topics</title>
<style>
body{
    font-family: Arial;
    background:#f4f4f4;
}
table{
    border-collapse: collapse;
    width: 70%;
    margin:auto;
    background:white;
}
th,td{
    padding:10px;
    border:1px solid #ddd;
    text-align:left;
}
th{
    background:#007BFF;
    color:white;
}
h1{
    text-align:center;
}
</style>
</head>

<body>

<h1>Conference Topics</h1>

<table>
<tr>
<th>ID</th>
<th>Topic (English)</th>
<th>Topic (Thai)</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row["topic_id"]."</td>";
        echo "<td>".$row["topic_name_en"]."</td>";
        echo "<td>".$row["topic_name_th"]."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='3'>No Data</td></tr>";
}
?>

</table>

</body>
</html>