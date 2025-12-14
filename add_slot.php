<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Park a Car</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body style="background-color: #f4f6f9;">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Park a Car</h4>
                    </div>
                    <div class="card-body">

                        <?php
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            $reg_number = $_POST['reg_number'];
                            $company = $_POST['company'];
                            $category = $_POST['category'];
                            $owner_name = $_POST['owner_name'];
                            $contact = $_POST['contact'];
                            $charges = 500;

                            $check_sql = "SELECT * FROM parked_cars WHERE registration_number = ? OR contact = ?";
                            $stmt_check = $conn->prepare($check_sql);
                            $stmt_check->bind_param("ss", $reg_number, $contact);
                            $stmt_check->execute();
                            $result = $stmt_check->get_result();

                            if ($result->num_rows > 0) {
                                echo "<div class='alert alert-danger'>Duplicate registration number or contact found!</div>";
                            } else {
                                $insert_sql = "INSERT INTO parked_cars (registration_number, company, category, owner_name, contact, charges)
                                           VALUES (?, ?, ?, ?, ?, ?)";
                                $stmt = $conn->prepare($insert_sql);
                                $stmt->bind_param("sssssi", $reg_number, $company, $category, $owner_name, $contact, $charges);

                                if ($stmt->execute()) {
                                    echo "<div class='alert alert-success'>Car parked successfully with ₹500 charge!</div>";
                                } else {
                                    echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
                                }
                            }
                        }
                        ?>

                        <form method="post">
                            <div class="form-group">
                                <label>Registration Number</label>
                                <input type="text" name="reg_number" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Car Company Name</label>
                                <input type="text" name="company" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Car Category</label>
                                <select name="category" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    <option value="Petrol">Petrol</option>
                                    <option value="Diesel">Diesel</option>
                                    <option value="Electric">Electric</option>
                                    <option value="CNG">CNG</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Owner Full Name</label>
                                <input type="text" name="owner_name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Owner's Contact Number</label>
                                <input type="text" name="contact" class="form-control" pattern="\d{10}" maxlength="10" required>

                            </div>

                            <div class="form-group">
                                <label>Charges (Rs)</label>
                                <input type="number" name="charges" class="form-control" value="500" readonly>
                            </div>

                            <div class="d-flex justify-content-between">
                                <input type="submit" value="Park Car" class="btn btn-success">
                                <input type="reset" value="Reset" class="btn btn-secondary">
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>