<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Initialize search variables
$search = "";
$query = "SELECT * FROM returns WHERE 1=1";
$params = [];
$types = "";

// Search functionality
if (!empty($_GET["search"])) {
    $search = $_GET["search"];
    $query .= " AND (buyer_id LIKE ? OR sku_name LIKE ? OR return_reason LIKE ?)";
    $search_param = "%$search%";
    array_push($params, $search_param, $search_param, $search_param);
    $types .= "sss";
}

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Handle Delete Request
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM returns WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        echo "<script>alert('Return deleted successfully'); window.location.href='return_list.php';</script>";
    } else {
        echo "<script>alert('Error deleting return');</script>";
    }
}

// Handle Add Request
if (isset($_POST["add_return"])) {
    $stmt = $conn->prepare("INSERT INTO returns (return_date, sku_name, buyer_id, return_reason, return_tracking_number, order_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $_POST["return_date"], $_POST["sku_name"], $_POST["buyer_id"], $_POST["return_reason"], $_POST["tracking_number"], $_POST["order_id"]);
    $stmt->execute();
    echo "<script>window.location.href='return_list.php';</script>";
}

// Handle Update Request
if (isset($_POST["update_return"])) {
    $stmt = $conn->prepare("UPDATE returns SET return_date=?, sku_name=?, buyer_id=?, return_reason=?, return_tracking_number=?, order_id=? WHERE id=?");
    $stmt->bind_param("ssssssi", $_POST["return_date"], $_POST["sku_name"], $_POST["buyer_id"], $_POST["return_reason"], $_POST["tracking_number"], $_POST["order_id"], $_POST["id"]);
    $stmt->execute();
    echo "<script>window.location.href='return_list.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Return List</h2>

    <!-- Search Form -->
    <form action="return_list.php" method="get" class="mb-3 row">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Search by Buyer ID, SKU, or Reason" value="<?php echo $search; ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <!-- Returns Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>SKU</th>
                <th>Buyer ID</th>
                <th>Reason</th>
                <th>Tracking</th>
                <th>Order ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) : ?>
                <tr id="row_<?php echo $row['id']; ?>">
                    <td><?php echo $row["return_date"]; ?></td>
                    <td><?php echo $row["sku_name"]; ?></td>
                    <td><?php echo $row["buyer_id"]; ?></td>
                    <td><?php echo $row["return_reason"]; ?></td>
                    <td><?php echo $row["return_tracking_number"]; ?></td>
                    <td><?php echo $row["order_id"]; ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editReturn(<?php echo htmlspecialchars(json_encode($row)); ?>)">Edit</button>
                        <a href="return_list.php?delete=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

<script>
function editReturn(data) {
    let row = document.getElementById("row_" + data.id);

    // Save the current row's HTML in case the user cancels
    let originalHTML = row.innerHTML;

    row.innerHTML = `
        <form action="return_list.php" method="post">
            <input type="hidden" name="id" value="${data.id}">
            <td><input type="date" name="return_date" value="${data.return_date}" class="form-control" required></td>
            <td><input type="text" name="sku_name" value="${data.sku_name}" class="form-control" required></td>
            <td><input type="text" name="buyer_id" value="${data.buyer_id}" class="form-control" required></td>
            <td>
                <select name="return_reason" class="form-select" required>
                    <option value="Change of mind" ${data.return_reason === "Change of mind" ? "selected" : ""}>Change of mind</option>
                    <option value="Wrong items" ${data.return_reason === "Wrong items" ? "selected" : ""}>Wrong items</option>
                    <option value="Damaged" ${data.return_reason === "Damaged" ? "selected" : ""}>Damaged</option>
                    <option value="Others" ${data.return_reason === "Others" ? "selected" : ""}>Others</option>
                </select>
            </td>
            <td><input type="text" name="tracking_number" value="${data.return_tracking_number}" class="form-control" required></td>
            <td><input type="text" name="order_id" value="${data.order_id}" class="form-control" required></td>
            <td>
                <button type="submit" name="update_return" class="btn btn-primary btn-sm">Save</button>
                <button type="button" class="btn btn-secondary btn-sm" onclick="cancelEdit('${data.id}', \`${originalHTML}\`)">Cancel</button>
            </td>
        </form>
    `;
}

function cancelEdit(id, originalHTML) {
    document.getElementById("row_" + id).innerHTML = originalHTML;
}
</script>

</body>
</html>
