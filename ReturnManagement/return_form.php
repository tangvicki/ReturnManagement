<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h2 class="mt-5">Return Form</h2>
        <form method="POST" action="return_process.php">
            <div class="mb-3">
                <label for="return_date" class="form-label">Return Date</label>
                <input type="date" class="form-control" name="return_date" required>
            </div>
            <div class="mb-3">
                <label for="sku_name" class="form-label">SKU Name</label>
                <input type="text" class="form-control" name="sku_name" required>
            </div>
            <div class="mb-3">
                <label for="buyer_id" class="form-label">Buyer ID</label>
                <input type="number" class="form-control" name="buyer_id" required>
            </div>
            <div class="mb-3">
                <label for="return_reason" class="form-label">Return Reason</label>
                <select class="form-control" name="return_reason" id="return_reason" required>
                    <option value="Change of mind">Change of mind</option>
                    <option value="Wrong items">Wrong items</option>
                    <option value="Damaged">Damaged</option>
                    <option value="Others">Others</option>
                </select>
            </div>
            <div class="mb-3" id="remarks-container">
                <label for="remarks" class="form-label">Remarks</label>
                <input type="text" class="form-control" name="remarks">
            </div>
            <div class="mb-3">
                <label for="tracking_number" class="form-label">Tracking Number</label>
                <input type="text" class="form-control" name="tracking_number">
            </div>
            <div class="mb-3">
                <label for="order_id" class="form-label">Order ID</label>
                <input type="number" class="form-control" name="order_id" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <script>
        // Show remarks field only when "Others" is selected
        document.getElementById('return_reason').addEventListener('change', function() {
            if (this.value === 'Others') {
                document.getElementById('remarks-container').style.display = 'block';
            } else {
                document.getElementById('remarks-container').style.display = 'none';
            }
        });
    </script>
</body>
</html>
