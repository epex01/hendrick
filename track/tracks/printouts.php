<?php 
session_start();
include('database/dbconfig.php');

if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
    $edit_id = mysqli_real_escape_string($connection, $_POST['edit_id']);
    $query = "SELECT * FROM register WHERE id='$edit_id'";
} else if (isset($_SESSION['ref']) && !empty($_SESSION['ref'])) {
    $ref = mysqli_real_escape_string($connection, $_SESSION['ref']);
    $query = "SELECT * FROM register WHERE ref='$ref'";
} else {
    header("Location: track_details.php");
    exit();
}

$query_run = mysqli_query($connection, $query);
if ($query_run && mysqli_num_rows($query_run) > 0) {
    $row = mysqli_fetch_assoc($query_run);
} else {
    header("Location: track_details.php");
    exit();
}

$ref_code = $row['ref'];
$history_query = "SELECT * FROM history WHERE history_id='$ref_code' ORDER BY id ASC";
$history_run = mysqli_query($connection, $history_query);
$history_list = array();
if ($history_run) {
    while ($h_row = mysqli_fetch_assoc($history_run)) {
        $history_list[] = $h_row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Receipt_<?php echo htmlspecialchars($row['ref']); ?></title>
  
  <!-- Bootstrap 5 & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    body {
      background-color: #f8fafc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #1e293b;
    }
    
    .receipt-box {
      max-width: 800px;
      margin: 30px auto;
      padding: 40px;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      background: #ffffff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }
    
    .receipt-header {
      border-bottom: 2px dashed #cbd5e1;
      padding-bottom: 24px;
      margin-bottom: 24px;
    }
    
    .receipt-title {
      font-size: 1.5rem;
      font-weight: 800;
      color: #d70006;
      letter-spacing: -0.5px;
    }
    
    .receipt-table th {
      background-color: #f1f5f9;
      color: #475569;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    
    @media print {
      body {
        background: #ffffff;
      }
      .no-print {
        display: none !important;
      }
      .receipt-box {
        border: none;
        box-shadow: none;
        padding: 0;
        margin: 0;
        max-width: 100%;
      }
    }
  </style>
</head>
<body>

<div class="container no-print mt-4 mb-2">
  <div class="d-flex justify-content-between align-items-center max-width-800 mx-auto" style="max-width: 800px;">
    <a href="track_details.php" class="btn btn-outline-secondary fw-semibold">
      <i class="fa-solid fa-arrow-left me-1"></i> Back to Tracking
    </a>
    <button onclick="window.print();" class="btn btn-danger fw-bold shadow-sm" style="background-color: #d70006; border-color: #d70006;">
      <i class="fa-solid fa-print me-1"></i> Print / Save PDF Receipt
    </button>
  </div>
</div>

<div class="receipt-box" id="printableReceipt">
  <!-- Receipt Header -->
  <div class="receipt-header d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <div class="receipt-title">VELOCITY FREIGHT SYSTEMS</div>
      <div class="text-muted small">Official Shipment Receipt & Tracking Voucher</div>
      <div class="mt-2 text-secondary small">
        <i class="fa-solid fa-globe me-1"></i> www.velocityfreightsystems.com
      </div>
    </div>
    <div class="text-end">
      <div class="badge bg-danger fs-6 px-3 py-2 rounded-pill font-monospace" style="background-color: #d70006 !important;">
        REF: #<?php echo htmlspecialchars($row['ref']); ?>
      </div>
      <div class="text-muted small mt-2">
        <strong>Dispatch Date:</strong> <?php echo !empty($row['dispatch_date']) ? htmlspecialchars($row['dispatch_date']) : date('Y-m-d'); ?>
      </div>
      <div class="text-muted small">
        <strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?>
      </div>
    </div>
  </div>

  <!-- Parties Info -->
  <div class="row g-4 mb-4">
    <div class="col-6">
      <div class="p-3 bg-light rounded border">
        <h6 class="fw-bold text-uppercase text-muted small mb-2"><i class="fa-solid fa-paper-plane me-1"></i> Sender Info</h6>
        <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
        <div class="small text-muted"><?php echo htmlspecialchars($row['address']); ?></div>
        <div class="small text-muted">Contact: <?php echo !empty($row['contact']) ? htmlspecialchars($row['contact']) : 'N/A'; ?></div>
        <div class="small text-danger mt-1">Origin: <?php echo htmlspecialchars($row['dispatch_from']); ?></div>
      </div>
    </div>
    <div class="col-6">
      <div class="p-3 bg-light rounded border">
        <h6 class="fw-bold text-uppercase text-muted small mb-2"><i class="fa-solid fa-location-dot me-1"></i> Receiver Info</h6>
        <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['names']); ?></div>
        <div class="small text-muted"><?php echo htmlspecialchars($row['addresss']); ?></div>
        <div class="small text-muted">Contact: <?php echo !empty($row['contacts']) ? htmlspecialchars($row['contacts']) : 'N/A'; ?></div>
        <div class="small text-success mt-1">Destination: <?php echo htmlspecialchars($row['delivery_country']); ?></div>
      </div>
    </div>
  </div>

  <!-- Package Specifications -->
  <h6 class="fw-bold text-dark mb-2">Shipment Particulars</h6>
  <div class="table-responsive mb-4">
    <table class="table table-bordered receipt-table">
      <thead>
        <tr>
          <th>Description</th>
          <th>Weight</th>
          <th>Dimensions (W x H x L)</th>
          <th>Carrier</th>
          <th>Declared Price</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="fw-semibold"><?php echo !empty($row['package_content']) ? htmlspecialchars($row['package_content']) : 'Freight Cargo'; ?></td>
          <td><?php echo htmlspecialchars($row['weight']); ?></td>
          <td><?php echo htmlspecialchars($row['width']); ?> x <?php echo htmlspecialchars($row['height']); ?> x <?php echo htmlspecialchars($row['lenght']); ?></td>
          <td><?php echo !empty($row['deliver_by']) ? htmlspecialchars($row['deliver_by']) : 'Standard Express'; ?></td>
          <td class="fw-bold text-danger"><?php echo htmlspecialchars($row['price']); ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- History Checkpoints Summary -->
  <?php if (!empty($history_list)): ?>
    <h6 class="fw-bold text-dark mb-2">Tracking Checkpoints Log</h6>
    <div class="table-responsive mb-4">
      <table class="table table-sm table-striped border">
        <thead>
          <tr class="table-light">
            <th>Date</th>
            <th>Location</th>
            <th>Checkpoint Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($history_list as $h): ?>
            <tr>
              <td class="small"><?php echo htmlspecialchars($h['date']); ?></td>
              <td class="small"><?php echo htmlspecialchars($h['location']); ?></td>
              <td class="small fw-semibold"><?php echo htmlspecialchars($h['status']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

  <!-- Receipt Footer -->
  <div class="border-top pt-3 d-flex justify-content-between align-items-center">
    <div class="small text-muted">
      Thank you for choosing <strong>Velocity Freight Systems</strong>.
    </div>
    <div class="small text-muted">
      Generated on <?php echo date('Y-m-d H:i:s'); ?>
    </div>
  </div>
</div>

<script>
  // Auto trigger print prompt if opened via Download Receipt action
  window.addEventListener('DOMContentLoaded', (event) => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('autoprint') === '1') {
      window.print();
    }
  });
</script>
</body>
</html>