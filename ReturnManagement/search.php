<?php
include 'db.php';

if (isset($_GET['query'])) {
    $search = $_GET['query'];
    $query = "SELECT buyer_id, COUNT(*) as count FROM returns GROUP BY buyer_id HAVING COUNT(*) > 1";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    echo "<p style='color: red;'>Repeated Buyer ID: " . $row['buyer_id'] . "</p>";
  }
}
?>
<form method="GET">
    <input type="text" name="query" placeholder="Search...">
    <button type="submit">Search</button>
</form>
