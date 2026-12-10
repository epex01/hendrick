    <?php 
    session_start();
    include('database/dbconfig.php');

    if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
        $edit_id = mysqli_real_escape_string($connection, $_POST['edit_id']);
        $query = "SELECT * FROM register WHERE id='$edit_id'";
    } else if (isset($_SESSION['ref']) && !empty($_SESSION['ref'])) {
        $ref = mysqli_real_escape_string($connection, $_SESSION['ref']);
        $query = "SELECT * FROM register WHERE ref='$ref'";
    } else if (isset($_GET['ref']) && !empty($_GET['ref'])) {
        $ref = mysqli_real_escape_string($connection, $_GET['ref']);
        $_SESSION['ref'] = $ref;
        $query = "SELECT * FROM register WHERE ref='$ref'";
    } else {
        header("Location: ../index.php");
        exit();
    }

    $query_run = mysqli_query($connection, $query);
    if ($query_run && mysqli_num_rows($query_run) > 0) {
        $row = mysqli_fetch_assoc($query_run);
    } else {
        $_SESSION['status'] = "Parcel tracking details not found.";
        header("Location: ../index.php");
        exit();
    }

    $ref_code = $row['ref'];
    $history_query = "SELECT * FROM history WHERE history_id='$ref_code' ORDER BY id DESC";
    $history_run = mysqli_query($connection, $history_query);
    $history_list = array();
    if ($history_run) {
        while ($h_row = mysqli_fetch_assoc($history_run)) {
            $history_list[] = $h_row;
        }
    }

    // Progress status mapping
    $prog = strtolower(trim($row['progess_bar']));
    $is_registered = in_array($prog, ['registered', 'picked_up', 'on_the_way', 'delivered']);
    $is_picked = in_array($prog, ['picked_up', 'on_the_way', 'delivered']);
    $is_on_way = in_array($prog, ['on_the_way', 'delivered']);
    $is_delivered = ($prog == 'delivered');

    // Status Badge styling helper
    $status_text = !empty($row['status']) ? $row['status'] : 'In Transit';
    $status_lower = strtolower($status_text);
    $badge_class = 'bg-primary';
    if (strpos($status_lower, 'deliver') !== false) {
        $badge_class = 'bg-success';
    } else if (strpos($status_lower, 'hold') !== false || strpos($status_lower, 'delay') !== false || strpos($status_lower, 'pending') !== false) {
        $badge_class = 'bg-warning text-dark';
    } else if (strpos($status_lower, 'cancel') !== false) {
        $badge_class = 'bg-danger';
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Details #<?php echo htmlspecialchars($row['ref']); ?> - Velocity Freight Systems</title>

    <!-- Google Fonts & Bootstrap 5 & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f4f6f9;
        color: #1e293b;
        }
        
        .tracking-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        background: #ffffff;
        overflow: hidden;
        margin-bottom: 24px;
        }

        .tracking-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 24px 32px;
        border-bottom: 3px solid #d70006;
        }

        /* Stepper Styling */
        .stepper-wrapper {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin: 30px 0 10px;
        }

        .stepper-wrapper::before {
        content: '';
        position: absolute;
        top: 24px;
        left: 10%;
        right: 10%;
        height: 4px;
        background: #e2e8f0;
        z-index: 1;
        }

        .stepper-progress {
        position: absolute;
        top: 24px;
        left: 10%;
        height: 4px;
        background: #d70006;
        z-index: 2;
        transition: width 0.4s ease;
        }

        .stepper-item {
        position: relative;
        z-index: 3;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        }

        .stepper-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #ffffff;
        border: 3px solid #cbd5e1;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        }

        .stepper-item.active .stepper-icon {
        background: #d70006;
        border-color: #d70006;
        color: #ffffff;
        box-shadow: 0 0 0 6px rgba(215, 0, 6, 0.15);
        }

        .stepper-title {
        margin-top: 12px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #64748b;
        text-align: center;
        }

        .stepper-item.active .stepper-title {
        color: #0f172a;
        font-weight: 700;
        }

        /* Info Cards */
        .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 4px;
        }

        .info-value {
        font-size: 1rem;
        font-weight: 600;
        color: #0f172a;
        }

        .spec-badge {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 10px 14px;
        border-radius: 10px;
        text-align: center;
        }

        /* Collapsible History */
        .history-header-btn {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-weight: 700;
        font-size: 1.1rem;
        color: #0f172a;
        }

        .history-header-btn:focus {
        outline: none;
        box-shadow: none;
        }

        .history-timeline {
        position: relative;
        padding-left: 24px;
        margin: 10px 0;
        }

        .history-timeline::before {
        content: '';
        position: absolute;
        left: 7px;
        top: 10px;
        bottom: 10px;
        width: 2px;
        background: #e2e8f0;
        }

        .history-item {
        position: relative;
        margin-bottom: 20px;
        }

        .history-item::before {
        content: '';
        position: absolute;
        left: -21px;
        top: 6px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #d70006;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 2px #d70006;
        }

        /* Mobile adjustments */
        @media (max-width: 767.98px) {
        .tracking-header {
            padding: 20px;
        }
        .stepper-title {
            font-size: 0.75rem;
        }
        .stepper-icon {
            width: 38px;
            height: 38px;
            font-size: 0.9rem;
        }
        .stepper-wrapper::before, .stepper-progress {
            top: 19px;
        }
        }
    </style>
    </head>

    <body class="py-4">

    <div class="container">
    
    <!-- Action Bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
        <h4 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-truck-fast text-danger me-2"></i>Shipment Tracking</h4>
        <p class="text-muted small mb-0">Real-time status updates for your parcel</p>
        </div>
        <div class="d-flex gap-2">
        <form action="printouts.php" method="post" class="d-inline">
            <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($row['id']); ?>">
            <button type="submit" name="edit_btn" class="btn btn-danger fw-bold rounded-3 shadow-sm px-3 py-2 d-inline-flex align-items-center gap-2" style="background-color: #d70006; border-color: #d70006;">
            <i class="fa-solid fa-file-arrow-down"></i> Download Receipt
            </button>
        </form>
        <a href="../index.php" class="btn btn-outline-secondary fw-semibold rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        </div>
    </div>

    <!-- Main Hero Tracking Card -->
    <div class="tracking-card">
        <div class="tracking-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <span class="badge bg-white text-danger font-monospace px-3 py-2 rounded-pill fw-bold fs-6 mb-2">
            #<?php echo htmlspecialchars($row['ref']); ?>
            </span>
            <h3 class="mb-0 fw-bold">Tracking Overview</h3>
        </div>
        <div class="text-end">
            <span class="badge <?php echo $badge_class; ?> fs-6 px-3 py-2 rounded-pill text-uppercase tracking-wider">
            <i class="fa-solid fa-circle-dot me-1"></i> <?php echo htmlspecialchars($status_text); ?>
            </span>
        </div>
        </div>

        <div class="p-4">
        <!-- 4 Quick Stats Grid -->
        <div class="row g-3 p-3 bg-light rounded-4 mb-4 border">
            <div class="col-6 col-md-3">
            <div class="info-label">Estimated Delivery</div>
            <div class="info-value text-danger"><i class="fa-regular fa-calendar-check me-1"></i> <?php echo !empty($row['arrival_date']) ? htmlspecialchars($row['arrival_date']) : 'N/A'; ?></div>
            </div>
            <div class="col-6 col-md-3">
            <div class="info-label">Carrier / Service</div>
            <div class="info-value"><i class="fa-solid fa-plane-up me-1 text-muted"></i> <?php echo !empty($row['deliver_by']) ? htmlspecialchars($row['deliver_by']) : 'Express Logistics'; ?></div>
            </div>
            <div class="col-6 col-md-3">
            <div class="info-label">Current Status</div>
            <div class="info-value"><i class="fa-solid fa-location-dot me-1 text-muted"></i> <?php echo htmlspecialchars($status_text); ?></div>
            </div>
            <div class="col-6 col-md-3">
            <div class="info-label">Dispatch Date</div>
            <div class="info-value"><i class="fa-regular fa-calendar me-1 text-muted"></i> <?php echo !empty($row['dispatch_date']) ? htmlspecialchars($row['dispatch_date']) : 'N/A'; ?></div>
            </div>
        </div>

        <!-- Stepper Progress Timeline -->
        <?php 
            $progress_width = '10%';
            if ($is_delivered) {
                $progress_width = '80%';
            } else if ($is_on_way) {
                $progress_width = '55%';
            } else if ($is_picked) {
                $progress_width = '30%';
            }
        ?>
        <div class="stepper-wrapper my-4">
            <div class="stepper-progress" style="width: <?php echo $progress_width; ?>;"></div>
            
            <div class="stepper-item <?php if($is_registered) echo 'active'; ?>">
            <div class="stepper-icon"><i class="fa-solid fa-clipboard-check"></i></div>
            <div class="stepper-title">Registered</div>
            </div>
            <div class="stepper-item <?php if($is_picked) echo 'active'; ?>">
            <div class="stepper-icon"><i class="fa-solid fa-user-check"></i></div>
            <div class="stepper-title">Picked Up</div>
            </div>
            <div class="stepper-item <?php if($is_on_way) echo 'active'; ?>">
            <div class="stepper-icon"><i class="fa-solid fa-truck-fast"></i></div>
            <div class="stepper-title">On The Way</div>
            </div>
            <div class="stepper-item <?php if($is_delivered) echo 'active'; ?>">
            <div class="stepper-icon"><i class="fa-solid fa-box-open"></i></div>
            <div class="stepper-title">Delivered</div>
            </div>
        </div>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="row g-4 mb-4">
        <!-- Sender & Receiver Information -->
        <div class="col-lg-7">
        <div class="tracking-card h-100 p-4">
            <h5 class="fw-bold mb-4 pb-2 border-bottom text-dark">
            <i class="fa-solid fa-route text-danger me-2"></i>Route & Parties Information
            </h5>
            
            <div class="row g-4">
            <!-- Sender Card -->
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border h-100">
                <div class="d-flex align-items-center gap-2 mb-3 text-primary">
                    <i class="fa-solid fa-paper-plane fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">Sender Details</h6>
                </div>
                <div class="mb-2">
                    <div class="info-label">Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($row['name']); ?></div>
                </div>
                <div class="mb-2">
                    <div class="info-label">Contact</div>
                    <div class="info-value"><?php echo !empty($row['contact']) ? htmlspecialchars($row['contact']) : 'N/A'; ?></div>
                </div>
                <div class="mb-2">
                    <div class="info-label">Address</div>
                    <div class="info-value"><?php echo htmlspecialchars($row['address']); ?></div>
                </div>
                <div>
                    <div class="info-label">Dispatch Origin</div>
                    <div class="info-value text-danger"><?php echo htmlspecialchars($row['dispatch_from']); ?></div>
                </div>
                </div>
            </div>

            <!-- Receiver Card -->
            <div class="col-md-6">
                <div class="p-3 rounded-3 bg-light border h-100">
                <div class="d-flex align-items-center gap-2 mb-3 text-success">
                    <i class="fa-solid fa-location-dot fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">Receiver Details</h6>
                </div>
                <div class="mb-2">
                    <div class="info-label">Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($row['names']); ?></div>
                </div>
                <div class="mb-2">
                    <div class="info-label">Contact</div>
                    <div class="info-value"><?php echo !empty($row['contacts']) ? htmlspecialchars($row['contacts']) : 'N/A'; ?></div>
                </div>
                <div class="mb-2">
                    <div class="info-label">Address</div>
                    <div class="info-value"><?php echo htmlspecialchars($row['addresss']); ?></div>
                </div>
                <div>
                    <div class="info-label">Destination Country</div>
                    <div class="info-value text-success"><?php echo htmlspecialchars($row['delivery_country']); ?></div>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>

        <!-- Package Content & Specifications -->
        <div class="col-lg-5">
        <div class="tracking-card h-100 p-4">
            <h5 class="fw-bold mb-4 pb-2 border-bottom text-dark">
            <i class="fa-solid fa-cube text-danger me-2"></i>Package Specifications
            </h5>

            <div class="mb-3">
            <div class="info-label">Package Description</div>
            <div class="p-3 bg-light rounded-3 border fw-semibold text-dark">
                <?php echo !empty($row['package_content']) ? htmlspecialchars($row['package_content']) : 'Standard Package Content'; ?>
            </div>
            </div>

            <div class="row g-2 mb-3">
            <div class="col-4">
                <div class="spec-badge">
                <div class="info-label">Weight</div>
                <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['weight']); ?></div>
                </div>
            </div>
            <div class="col-4">
                <div class="spec-badge">
                <div class="info-label">Dimensions</div>
                <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['width']); ?>x<?php echo htmlspecialchars($row['height']); ?>x<?php echo htmlspecialchars($row['lenght']); ?></div>
                </div>
            </div>
            <div class="col-4">
                <div class="spec-badge">
                <div class="info-label">Declared Price</div>
                <div class="fw-bold text-danger"><?php echo htmlspecialchars($row['price']); ?></div>
                </div>
            </div>
            </div>

            <?php if (!empty($row['parcel_img'])): ?>
            <div class="mt-3 text-center">
                <div class="info-label mb-2">Parcel Photo</div>
                <img src="upload/<?php echo htmlspecialchars($row['parcel_img']); ?>" alt="Parcel Image" class="img-fluid rounded-3 border shadow-sm" style="max-height: 120px; object-fit: cover;">
            </div>
            <?php endif; ?>
        </div>
        </div>
    </div>

    <!-- Collapsible Shipping History -->
    <div class="tracking-card">
        <div class="border-bottom">
        <button class="history-header-btn" type="button" data-bs-toggle="collapse" data-bs-target="#shippingHistoryCollapse" aria-expanded="true" aria-controls="shippingHistoryCollapse">
            <span>
            <i class="fa-solid fa-clock-rotate-left text-danger me-2"></i>
            Shipping History Log
            <span class="badge bg-danger rounded-pill ms-2 font-monospace fs-6" style="background-color: #d70006 !important;">
                <?php echo count($history_list); ?> Updates
            </span>
            </span>
            <i class="fa-solid fa-chevron-down text-muted transition-transform" id="historyChevron"></i>
        </button>
        </div>

        <div class="collapse show" id="shippingHistoryCollapse">
        <div class="p-4">
            <?php if (!empty($history_list)): ?>
            <div class="history-timeline">
                <?php foreach ($history_list as $h_item): ?>
                <div class="history-item">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <h6 class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($h_item['status']); ?></h6>
                    <span class="badge bg-light text-muted border px-2 py-1 small">
                        <i class="fa-regular fa-clock me-1"></i><?php echo htmlspecialchars($h_item['date']); ?>
                    </span>
                    </div>
                    <p class="text-muted small mb-0">
                    <i class="fa-solid fa-location-dot text-danger me-1"></i> Location: <strong><?php echo htmlspecialchars($h_item['location']); ?></strong>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-4 text-muted">
                <i class="fa-solid fa-circle-info fs-3 mb-2 d-block"></i>
                No detailed history checkpoints recorded yet.
            </div>
            <?php endif; ?>
        </div>
        </div>
    </div>

    </div>

    <!-- Bootstrap JS & Chevron Toggle Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    const collapseEl = document.getElementById('shippingHistoryCollapse');
    const chevronEl = document.getElementById('historyChevron');

    if (collapseEl && chevronEl) {
        collapseEl.addEventListener('hide.bs.collapse', function () {
        chevronEl.classList.remove('fa-chevron-up');
        chevronEl.classList.add('fa-chevron-down');
        });
        collapseEl.addEventListener('show.bs.collapse', function () {
        chevronEl.classList.remove('fa-chevron-down');
        chevronEl.classList.add('fa-chevron-up');
        });
    }
    </script>
    </body>
    </html>