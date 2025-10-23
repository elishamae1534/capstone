<?php
include 'db.php'; 


$totalAppointments = $conn->query("SELECT COUNT(*) as c FROM appointments")->fetch_assoc()['c'] ?? 0;


$emergencies = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE reason LIKE '%Emergency%'")->fetch_assoc()['c'] ?? 0;
$regularVisits = $totalAppointments - $emergencies;


$totalPatients = $conn->query("SELECT COUNT(*) as c FROM patients")->fetch_assoc()['c'] ?? 0;


$medUsage = $conn->query("
    SELECT name, dosage, SUM(quantity) as total_quantity, expiration_date
    FROM medications
    GROUP BY name, dosage, expiration_date
");


$latestAppointmentDate = $conn->query("SELECT MAX(created_at) as date FROM appointments")->fetch_assoc()['date'] ?? date('Y-m-d');

$reasons = $conn->query("SELECT reason, COUNT(*) as c, MAX(created_at) as latest_date FROM appointments GROUP BY reason ORDER BY c DESC");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Health Utilization Report</title>
  <style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #BB1D1D; color: #fff; margin: 0; padding: 0; }
    .container { width: 100%; margin: 0; padding: 20px; border-radius: 0; box-shadow: none; background-color: #fff; color: #000; }
    .header { background-color: #BB1D1D; color: white; padding: 30px 20px; border-radius: 0; text-align: center; position: relative; }
    .header .logo { position: absolute; top: 10px; right: 20px; }
    .logo img { width: 100px; height: auto; }
    .header h2, .header h3 { margin: 5px 0; }
    .back-link { text-align: left; margin-bottom: 20px; }
    .back-link a { color: #b30000; text-decoration: none; font-size: 16px; font-weight: bold; }
    .back-link a:hover { text-decoration: underline; }
    .section { background: #fff; padding: 20px; margin-top: 20px; border-radius: 8px; border: 1px solid #e0e0e0; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .section h3 { margin-top: 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table, th, td { border: 1px solid #ddd; }
    th, td { padding: 12px; text-align: left; }
    th { background-color: #f8f9fa; font-weight: bold; }
    tr:nth-child(even) { background-color: #f8f9fa; }
    .flex-sections { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px; }
    .left-column { flex: 1; min-width: 300px; }
    .right-column { flex: 0 0 400px; }
    @media (max-width: 768px) {
      .flex-sections { flex-direction: column; }
      .header .logo { position: static; margin: 10px auto; }
    }
  </style>
</head>
<body>

  <div class="header">
    <div class="text">
      <h2>Health Services Utilization Report</h2>
      <h2>Date: <?= date('F d, Y') ?></h2>
      <h3>Nurse: Mrs. L. Verallo</h3>
    </div>
    <div class="logo">
      <img src="images/logo.png" alt="School Logo">
    </div>
  </div>

  <div class="container">
    <div class="back-link">
      <a href="nurse.php">&#8617; Go Back</a>
    </div>

    <div class="flex-sections">
      <div class="left-column">
        <div class="section">
          <h3>Clinic Usage Overview</h3>
          <table>
            <tr>
              <th>Metric</th>
              <th>Count</th>
              <th>Date</th>
            </tr>
            <tr>
              <td>Total Student Visits</td>
              <td><?= $totalAppointments ?></td>
              <td><?= date('F d, Y', strtotime($latestAppointmentDate)) ?></td>
            </tr>
            <tr>
              <td>Number of Unique Students</td>
              <td><?= $totalPatients ?></td>
              <td><?= date('F d, Y', strtotime($latestAppointmentDate)) ?></td>
            </tr>
            <tr>
              <td>Return Visits</td>
              <td><?= $regularVisits ?></td>
              <td><?= date('F d, Y', strtotime($latestAppointmentDate)) ?></td>
            </tr>
            <tr>
              <td>Emergency Cases Handled</td>
              <td><?= $emergencies ?></td>
              <td><?= date('F d, Y', strtotime($latestAppointmentDate)) ?></td>
            </tr>
          </table>
        </div>

        <div class="section">
          <h3>Medical Supplies Usage</h3>
          <table>
            <tr>
              <th>Item Name</th>
              <th>Dosage</th>
              <th>Quantity Used</th>
              <th>Expiration Date</th>
              <th>Date</th>
            </tr>
            <?php while($row = $medUsage->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['dosage']) ?></td>
                <td><?= $row['total_quantity'] ?></td>
                <td><?= htmlspecialchars($row['expiration_date']) ?></td>
                <td><?= date('F d, Y', strtotime($latestAppointmentDate)) ?></td>
              </tr>
            <?php endwhile; ?>
          </table>
        </div>
      </div>

      
      <div class="right-column">
        <div class="section">
          <h3>Reason for Visit Breakdown</h3>
          <table>
            <tr>
              <th>Health Concern</th>
              <th>Number of Cases</th>
              <th>Date</th>
            </tr>
            <?php while($row = $reasons->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['reason']) ?></td>
                <td><?= $row['c'] ?></td>
                <td><?= date('F d, Y', strtotime($row['latest_date'])) ?></td>
              </tr>
            <?php endwhile; ?>
          </table>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
