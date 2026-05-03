<?php
include "../../includes/auth_check.php";
include "../../config/db.php";

$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"))['total'];
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM courses"))['total'];
$total_notices = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM notices"))['total'];

$paid_fees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(paid_fee) AS total FROM students"))['total'];
$pending_fees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(remaining_fee) AS total FROM students"))['total'];

$paid_fees = $paid_fees ? $paid_fees : 0;
$pending_fees = $pending_fees ? $pending_fees : 0;

$recent_payments = mysqli_query($conn, "
    SELECT fp.*, s.student_name, s.photo 
    FROM fee_payments fp
    JOIN students s ON fp.student_id = s.id
    ORDER BY fp.id DESC
    LIMIT 8
");

$course_data = mysqli_query($conn, "
    SELECT c.course_name, COUNT(s.id) AS total
    FROM courses c
    LEFT JOIN students s ON s.course_id = c.id
    GROUP BY c.id
    ORDER BY c.id ASC
");

$course_labels = [];
$course_values = [];

while ($row = mysqli_fetch_assoc($course_data)) {
    $course_labels[] = $row['course_name'];
    $course_values[] = (int)$row['total'];
}

$monthly_data = mysqli_query($conn, "
    SELECT DATE_FORMAT(payment_date, '%b') AS month_name,
           MONTH(payment_date) AS month_no,
           SUM(payment_amount) AS total
    FROM fee_payments
    GROUP BY MONTH(payment_date), DATE_FORMAT(payment_date, '%b')
    ORDER BY month_no ASC
");

$months = [];
$amounts = [];

while ($row = mysqli_fetch_assoc($monthly_data)) {
    $months[] = $row['month_name'];
    $amounts[] = (float)$row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - DreamLift Academy</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="admin-wrapper">

<?php include "../sidebar.php"; ?>

<main class="admin-main">

    <div class="topbar">
        <div>
            <h2>Admin Dashboard</h2>
            <p>Welcome back, <?php echo $_SESSION['admin_name']; ?></p>
        </div>
        <a href="../../index.php" class="btn-orange">View Website</a>
    </div>

    <div class="dashboard-cards">

        <div class="dash-card blue-card">
            <h4>Total Students</h4>
            <h2><?php echo $total_students; ?></h2>
            <p>Registered students</p>
        </div>

        <div class="dash-card orange-card">
            <h4>Total Courses</h4>
            <h2><?php echo $total_courses; ?></h2>
            <p>Active courses</p>
        </div>

        <div class="dash-card green-card">
            <h4>Paid Fees</h4>
            <h2>₹<?php echo number_format($paid_fees); ?></h2>
            <p>Total collected fees</p>
        </div>

        <div class="dash-card red-card">
            <h4>Pending Fees</h4>
            <h2>₹<?php echo number_format($pending_fees); ?></h2>
            <p>Remaining balance</p>
        </div>

    </div>

    <div class="section-card analytics-card">
        <h3>Analytics Overview</h3>

        <div class="chart-grid">
            <div class="chart-box">
                <h4>Students Per Course</h4>
                <canvas id="courseChart"></canvas>
            </div>

            <div class="chart-box">
                <h4>Fees Overview</h4>
                <canvas id="feeChart"></canvas>
            </div>
        </div>

        <div class="chart-box large">
            <h4>Monthly Payments</h4>
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

    <div class="dashboard-section">

        <div class="section-card">
            <div class="section-header">
                <h3>Recent Payments</h3>
                <a href="../fees/payment-history.php">View All</a>
            </div>

            <div class="recent-payments-box">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Receipt No</th>
                            <th>Amount</th>
                            <th>Mode</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (mysqli_num_rows($recent_payments) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($recent_payments)) { ?>
                            <tr>
                                <td>
                                    <div class="student-mini">
                                        <img src="../../uploads/students/<?php echo $row['photo'] ? $row['photo'] : 'default-student.png'; ?>">
                                        <span><?php echo $row['student_name']; ?></span>
                                    </div>
                                </td>
                                <td><?php echo $row['receipt_no']; ?></td>
                                <td>₹<?php echo number_format($row['payment_amount']); ?></td>
                                <td><?php echo $row['payment_mode']; ?></td>
                                <td><?php echo date("d M Y", strtotime($row['payment_date'])); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="empty-text">No payment found</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section-card small-info-card">
            <h3>Quick Summary</h3>

            <div class="summary-box">
                <span>Total Notices</span>
                <strong><?php echo $total_notices; ?></strong>
            </div>

            <div class="summary-box">
                <span>Fee Status</span>
                <strong class="green-text">Tracking Active</strong>
            </div>

            <div class="summary-box">
                <span>Receipt System</span>
                <strong class="blue-text">Ready</strong>
            </div>
        </div>

    </div>

</main>
</div>

<script>
const courseLabels = <?php echo json_encode($course_labels); ?>;
const courseData = <?php echo json_encode($course_values); ?>;

const paidFee = <?php echo $paid_fees; ?>;
const pendingFee = <?php echo $pending_fees; ?>;

const months = <?php echo json_encode($months); ?>;
const amounts = <?php echo json_encode($amounts); ?>;

new Chart(document.getElementById('courseChart'), {
    type: 'bar',
    data: {
        labels: courseLabels.length ? courseLabels : ['No Course'],
        datasets: [{
            label: 'Students',
            data: courseData.length ? courseData : [0],
            backgroundColor: [
                '#1976D2',
                '#FF9800',
                '#2E7D32',
                '#E53935',
                '#7B1FA2',
                '#00897B',
                '#FBC02D'
            ],
            borderRadius: 12,
            barThickness: 42
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});

new Chart(document.getElementById('feeChart'), {
    type: 'doughnut',
    data: {
        labels: ['Paid', 'Remaining'],
        datasets: [{
            data: [paidFee, pendingFee],
            backgroundColor: ['#2E7D32', '#E53935'],
            borderColor: '#ffffff',
            borderWidth: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: months.length ? months : ['No Data'],
        datasets: [{
            label: 'Monthly Payments',
            data: amounts.length ? amounts : [0],
            borderColor: '#1976D2',
            backgroundColor: 'rgba(25, 118, 210, 0.15)',
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#FF9800',
            pointBorderColor: '#ffffff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>