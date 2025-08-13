<?php
include "db.php";
session_start();

if ($_SESSION["role"] !== "admin") {
    header("Location: return_list.php");
    exit();
}

$id = $_GET["id"];
$stmt = $conn->prepare("SELECT * FROM returns WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$return = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rack = $_POST["rack"];
    $zone = $_POST["zone"];

    $stmt = $conn->prepare("UPDATE returns SET rack = ?, zone = ? WHERE id = ?");
    $stmt->bind_param("isi", $rack, $zone, $id);

    if ($stmt->execute()) {
        header("Location: return_list.php");
        exit();
    } else {
        echo "Update failed!";
    }
}
?>

<form method="post">
    <label>Rack (1-10):</label>
    <input type="number" name="rack" min="1" max="10" value="<?php echo $return['rack']; ?>" required><br>

    <label>Zone (A-Z):</label>
    <input type="text" name="zone" pattern="[A-Z]" maxlength="1" value="<?php echo $return['zone']; ?>" required><br>

    <button type="submit">Update</button>
</form>
