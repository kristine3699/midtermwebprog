<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Registration Successful</h4>
        </div>
        <div class="card-body">
            <?php
                $daysofwork = 10; 
                $dailyrate = 1000
                $grosspay = 10000
                $tax = 0.2 200
                $sss = 10000
                $pagibig = 
                $cashadvance =

                $
            if ($_SERVER['REQUEST_METHOD'] == "POST") {
               
                $fullname = $_POST['name'];
                $daysofwork = $_POST['days'];
                $dailyrate = $_POST['rate'];
                $grosspay = $_POST['grosspay'];
                $tax = $_POST['tax'];
                $sss = $_POST['sss'];
                $pag_ibig = $_POST['pagibig'];
                $cashadvance = $_POST['cash'];
            } else{
                echo "<div class='alert alert-danger'>No Data Received.</div>";
                exit;
            }
            
            ?>
       
            <p class="lead">Here are the details you submitted:</p>
           
            <ul class="list-group">
                <li class="list-group-item"><strong>Full Name:</strong> - </li>
                <li class="list-group-item"><strong>Total Days of Work:</strong> - </li>
                <li class="list-group-item"><strong>Daily Rate:</strong> - </li>
                <li class="list-group-item"><strong>Gross Pay:</strong> - </li>
                <li class="list-group-item"><strong>Tax(2%):</strong> - </li>
                <li class="list-group-item"><strong>SSS(1.5%):</strong> - </li>
                <li class="list-group-item"><strong>PAG-IBIG:</strong> - </li>
                <li class="list-group-item"><strong>Cash Advance:</strong> - </li>
                <li class="list-group-item"><strong>Total Deduction:</strong> - </li>
                <li class="list-group-item"><strong>Net Pay:</strong> - </li>
            </ul>

            <div class="mt-4">
                <a href="index.php" class="btn btn-primary">Register Another Student</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>