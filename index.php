<?php
	require 'connect.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
 <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Festivals</h1>
<form action="add.php" method="POST">
  <label for="festival_name">festival_name</label><br>
  <input type="text" id="festival_name" name="festival_name" required><br>
  <label for="days">days</label><br>
  <input type="number" id="days" name="days" required><br><br>
  <label for="city_id">city_id</label><br>
  <input type="number" id="city_id" name="city_id" required><br><br>
  <input type="submit" value="Submit">
</form>
<?php
$sql="SELECT * FROM exam_festivals";
$result=$pdo->query($sql);
?>
<table border="1">
  <tr>
    <th>festival_name</th>
    <th>days</th>
    <th>city_id</th>
  </tr>
  <?php
  while($row = $result->fetch()) {
    echo "<tr>
    <td>".htmlspecialchars($row["festival_name"])."</td>
    <td>".htmlspecialchars($row["days"])."</td>
    <td> ".htmlspecialchars($row["city_id"])."</td></tr>";
  }
  ?>



</body>
</html>