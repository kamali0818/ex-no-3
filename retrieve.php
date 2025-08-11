<?php
// Connect to MySQL
$con = mysqli_connect("localhost", "root", "", "registration");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Run query
$sql = "SELECT * FROM student";
$result = mysqli_query($con, $sql);
if ($result === false) {
    die("Query failed: " . mysqli_error($con));
}

// Start HTML output
?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Records</title>
  <style>
    table { border-collapse: collapse; width: 70%; margin: 20px auto; }
    td, th { border: 1px solid #ccc; padding: 10px; text-align: center; }
    .even { background-color: #f2f2f2; }
    .odd { background-color: #fff; }
  </style>
</head>
<body>
  <h2 style="text-align:center;">Student Records</h2>
  <table>
    <tr>
      <th>First Name</th>
      <th>Last Name</th>
      <th>City</th>
      <th>Email ID</th>
    </tr>

<?php
if (mysqli_num_rows($result) > 0) {
    $i = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $classname = ($i % 2 == 0) ? "even" : "odd";
        echo "<tr class='{$classname}'>";
        echo "<td>" . htmlspecialchars($row["first_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["last_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["city_name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
        echo "</tr>";
        $i++;
    }
} else {
    echo "<tr><td colspan='4'>No records found</td></tr>";
}
mysqli_close($con);
?>
  </table>
</body>
</html>