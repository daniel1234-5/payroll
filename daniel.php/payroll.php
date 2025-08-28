<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Calculator</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Payroll Calculator</h4>
        </div>
        <div class="card-body">
            <form action="payrollprocess.php" method="POST">
                <!-- Full Name -->
                <div class="mb-3">
                    <label for="fullname" class="form-label">Employee Name</label>
                    <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Enter your full name" required>
                </div>

                <!-- Total days of work -->
                <div class="mb-3">
                    <label for="total days of work" class="form-label">Total Days of Work</label>
                    <input type="text" name="total days of work" id="total days of work" class="form-control" placeholder="Enter your total days of work" required>
                </div>

                <!-- Daily rate -->
                <div class="mb-3">
                    <label for="daily rate" class="form-label">Daily Rate</label>
                    <input type="text" name="daily rate" id="daily rate" class="form-control" placeholder="Enter your daily rate" required>
                </div>

                <!-- Cash Advance -->
                <div class="mb-3">
                    <label for="cash Advance" class="form-label">Cash Advance</label>
                    <input type="text" name="cash Advance" id="cash Advance" class="form-control" placeholder="Enter your cash Advance" required>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Generate Payslip</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>