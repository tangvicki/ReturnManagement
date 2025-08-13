<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['return_date'];
    $sku = $_POST['sku_name'];
    $buyer = $_POST['buyer_id'];
    $reason = $_POST['return_reason'];
    $remarks = $_POST['remarks'];
    $tracking = $_POST['tracking_number'];
    $order = $_POST['order_id'];
    $rack = $_POST['rack'];
    $zone = $_POST['zone'];

    $query = "INSERT INTO returns (return_date, sku_name, buyer_id, return_reason, remarks, tracking_number, order_id, rack, zone) 
              VALUES ('$date', '$sku', '$buyer', '$reason', '$remarks', '$tracking', '$order', '$rack', '$zone')";
    
    if ($conn->query($query)) {
        echo "Return added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<form method="POST">
    <input type="date" name="return_date" required>
    <input type="text" name="sku_name" placeholder="SKU Name" required>
    <input type="text" name="buyer_id" placeholder="Buyer ID" required>
    <select name="return_reason">
        <option value="Change of mind">Change of Mind</option>
        <option value="Wrong items">Wrong Items</option>
        <option value="Damaged">Damaged</option>
        <option value="Others">Others</option>
    </select>
    <input type="text" name="remarks" placeholder="Remarks">
    <input type="text" name="tracking_number" placeholder="Return Tracking Number">
    <input type="text" name="order_id" placeholder="Order ID" required>
    <input type="number" name="rack" min="1" max="10" required>
    <input type="text" name="zone" maxlength="1" pattern="[A-Z]" required>
    <button type="submit">Add Return</button>
</form>
