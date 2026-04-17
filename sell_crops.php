<?php
include 'includes/db.php';
include 'includes/header.php';

// Insert Data (When Form Submitted)
if(isset($_POST['submit'])){

    $farmer = $_POST['farmer_name'];
    $contact = $_POST['contact'];
    $crop = $_POST['crop'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $query = "INSERT INTO sell_crops 
              (farmer_name, contact, crop, quantity, price)
              VALUES 
              ('$farmer', '$contact', '$crop', '$quantity', '$price')";

    mysqli_query($conn, $query);
}

// Fetch Data
$result = mysqli_query($conn, "SELECT * FROM sell_crops ORDER BY id DESC");
?>

<div class="container mt-5">

    <!-- Heading + Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-success">🌾 Farmers Selling Crops</h2>

        <button class="btn btn-success" onclick="toggleForm()">
            + Add Your Crop
        </button>
    </div>

    <!-- Sell Form (Hidden by Default) -->
    <div id="sellForm" style="display:none;">
        <div class="card shadow p-4 mb-4">
            <h4 class="text-center text-success mb-3">Add Your Crop</h4>

            <form method="POST">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Farmer Name</label>
                        <input type="text" name="farmer_name" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Contact Number</label>
                        <input type="text" name="contact" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Crop Name</label>
                        <input type="text" name="crop" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Quantity (kg)</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Price (₹ per kg)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                </div>

                <button type="submit" name="submit" class="btn btn-success w-100">
                    Submit Crop
                </button>

            </form>
        </div>
    </div>

    <!-- Crop List -->
    <div class="card shadow p-3">

        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th>Farmer</th>
                    <th>Contact</th>
                    <th>Crop</th>
                    <th>Quantity (kg)</th>
                    <th>Price (₹)</th>
                </tr>
            </thead>
            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['farmer_name']; ?></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><?php echo $row['crop']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>₹<?php echo $row['price']; ?></td>
                </tr>

            <?php } ?>

            </tbody>
        </table>

    </div>

</div>

<!-- Toggle Script -->
<script>
function toggleForm() {
    var form = document.getElementById("sellForm");
    if (form.style.display === "none") {
        form.style.display = "block";
    } else {
        form.style.display = "none";
    }
}
</script>

<?php include 'includes/footer.php'; ?>
