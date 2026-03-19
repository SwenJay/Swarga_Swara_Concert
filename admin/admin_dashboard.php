<?php
session_start();
require_once '../includes/db_connection.php'; // make sure this sets up $conn with mysqli
require_once '../includes/functions.php';

requireLogin();

// Get recent tickets with full customer details
$recent_tickets = [];
$result = $conn->query("SELECT * FROM tickets ORDER BY created_at DESC LIMIT 10");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $recent_tickets[] = $row;
    }
}

// Get total count
$total_tickets = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM tickets");
if ($row = $result->fetch_assoc()) {
    $total_tickets = $row['total'];
}

// Get today's tickets
$today_tickets = 0;
$result = $conn->query("SELECT COUNT(*) as today FROM tickets WHERE DATE(created_at) = CURDATE()");
if ($row = $result->fetch_assoc()) {
    $today_tickets = $row['today'];
}

// Get total ticket count (sum of all tickets)
$total_ticket_count = 0;
$result = $conn->query("SELECT SUM(number_of_tickets) as total_count FROM tickets");
if ($row = $result->fetch_assoc()) {
    $total_ticket_count = $row['total_count'] ?? 0;
}

// Get revenue data (assuming you have a price field)
$total_revenue = 0;
$result = $conn->query("SELECT SUM(number_of_tickets * 300) as revenue FROM tickets");
if ($row = $result->fetch_assoc()) {
    $total_revenue = $row['revenue'] ?? 0;
}

// Get daily ticket trends (last 7 days)
$daily_data = [];
$result = $conn->query("
    SELECT 
        DATE(created_at) as date, 
        COUNT(*) as bookings,
        SUM(number_of_tickets) as tickets
    FROM tickets 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $daily_data[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard - Swarga Swara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #06b6d4;
            --dark-color: #1f2937;
            --light-bg: #f8fafc;
            --border-color: #e5e7eb;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--light-bg);
            font-size: 14px;
        }

        .navbar {
            background: linear-gradient(135deg, var(--dark-color) 0%, #374151 100%) !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: none;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .stat-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.1) 100%);
        }

        .stat-card .card-body {
            padding: 2rem 1.5rem;
            position: relative;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0.5rem 0;
            line-height: 1;
        }

        .stat-icon {
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 2rem;
            opacity: 0.3;
        }

        .stat-change {
            font-size: 0.875rem;
            font-weight: 500;
            opacity: 0.9;
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, var(--info-color) 0%, #0891b2 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, #d97706 100%);
        }

        .bg-gradient-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, #dc2626 100%);
        }

        .dashboard-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .dashboard-card .card-header {
            background: white;
            border-bottom: 1px solid var(--border-color);
            border-radius: 16px 16px 0 0 !important;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .table {
            margin: 0;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: var(--border-color);
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-confirmed {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
        }

        .status-pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
        }

        .status-cancelled {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);
        }

        .page-header {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .chart-container {
            position: relative;
            height: 300px;
            padding: 1rem;
        }

        .quick-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .quick-action-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            background: white;
            color: var(--dark-color);
        }

        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            color: var(--primary-color);
            text-decoration: none;
        }

        .customer-details {
            font-size: 0.85rem;
            color: #6b7280;
        }

        .customer-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .contact-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .stat-number {
                font-size: 2rem;
            }
            
            .stat-card .card-body {
                padding: 1.5rem 1rem;
            }
            
            .quick-actions {
                flex-direction: column;
            }

            .table-responsive {
                font-size: 0.85rem;
            }
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-music me-2"></i>Swarga Swara Concert Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text me-3">
                        <i class="fas fa-user-circle me-1"></i>
                        Welcome, <?= htmlspecialchars($_SESSION['admin_username']); ?>
                    </span>
                    <a class="nav-link" href="add_ticket.php">
                        <i class="fas fa-plus me-1"></i>Verify & Upload Ticket
                    </a>
                    <a class="nav-link" href="manage_tickets.php">
                        <i class="fas fa-list me-1"></i>Manage Tickets
                    </a>
                    <a class="nav-link" href="../download.php" target="_blank">
                        <i class="fas fa-download me-1"></i>Download Page
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <!-- Page Header -->
        <div class="page-header fade-in">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2 class="mb-1">
                        <i class="fas fa-tachometer-alt me-2 text-primary"></i>Concert Ticket Dashboard
                    </h2>
                    <p class="text-muted mb-0">Manage verified tickets and monitor concert bookings for Swarga Swara Concert.</p>
                </div>
                <div class="quick-actions">
                    <a href="add_ticket.php" class="btn btn-primary">
                        <i class="fas fa-check-circle me-2"></i>Verify New Ticket
                    </a>
                    <a href="manage_tickets.php" class="quick-action-btn">
                        <i class="fas fa-list"></i>View All Tickets
                    </a>
                    <a href="../download.php" class="quick-action-btn" target="_blank">
                        <i class="fas fa-external-link-alt"></i>Public Download
                    </a>
                    <a href="#" class="quick-action-btn" onclick="refreshDashboard()">
                        <i class="fas fa-sync-alt"></i>Refresh
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4 fade-in">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card bg-gradient-primary text-white">
                    <div class="card-body">
                        <i class="fas fa-receipt stat-icon"></i>
                        <h6 class="card-title mb-2">Verified Tickets</h6>
                        <p class="stat-number"><?= number_format($total_tickets) ?></p>
                        <div class="stat-change">
                            <i class="fas fa-check-circle me-1"></i>Total verifications
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card bg-gradient-success text-white">
                    <div class="card-body">
                        <i class="fas fa-users stat-icon"></i>
                        <h6 class="card-title mb-2">Concert Attendees</h6>
                        <p class="stat-number"><?= number_format($total_ticket_count) ?></p>
                        <div class="stat-change">
                            <i class="fas fa-user-friends me-1"></i>Expected attendees
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card bg-gradient-info text-white">
                    <div class="card-body">
                        <i class="fas fa-calendar-day stat-icon"></i>
                        <h6 class="card-title mb-2">Today's Verifications</h6>
                        <p class="stat-number"><?= number_format($today_tickets) ?></p>
                        <div class="stat-change">
                            <i class="fas fa-clock me-1"></i>Verified today
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card stat-card bg-gradient-warning text-white">
                    <div class="card-body">
                        <i class="stat-icon">&#x0DBB;&#x0DD4;</i> <!-- Unicode for රු -->
                        <h6 class="card-title mb-2">Total Revenue</h6>
                        <p class="stat-number">රු <?= number_format($total_revenue, 2) ?></p> <!-- Using 'රු' -->
                        <div class="stat-change">
                            <i class="fas fa-chart-line me-1"></i>Estimated revenue
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4 fade-in">
            <div class="col-lg-8 mb-4">
                <div class="dashboard-card">
                    <div class="card-header">
                        <i class="fas fa-chart-line me-2"></i>Daily Verification Trends (Last 7 Days)
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="dailyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Tickets Table -->
        <div class="dashboard-card fade-in">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list me-2"></i>Recently Verified Tickets</span>
                <div class="d-flex gap-2">
                    <a href="../download.php" class="btn btn-sm btn-outline-success" target="_blank">
                        <i class="fas fa-external-link-alt me-1"></i>Public Download
                    </a>
                    <a href="manage_tickets.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (count($recent_tickets) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>Customer Details</th>
                                <th>Contact Info</th>
                                <th>Attendees</th>
                                <th>Verified Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_tickets as $ticket): ?>
                            <tr>
                                <td><strong>SS<?= date('Y') ?>-<?= str_pad($ticket['id'], 5, "0", STR_PAD_LEFT) ?></strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                            <?= strtoupper(substr(htmlspecialchars($ticket['full_name']), 0, 1)) ?>
                                        </div>
                                        <div class="customer-info">
                                            <div><strong><?= htmlspecialchars($ticket['full_name']) ?></strong></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="customer-details">
                                        <?php if (!empty($ticket['whatsapp_number'])): ?>
                                        <div class="contact-info">
                                            <i class="fab fa-whatsapp text-success"></i>
                                            <span><?= htmlspecialchars($ticket['whatsapp_number']) ?></span>
                                        </div>
                                        <?php endif; ?>
                                        <?php if (!empty($ticket['email'])): ?>
                                        <div class="contact-info">
                                            <i class="fas fa-envelope text-primary"></i>
                                            <span><?= htmlspecialchars($ticket['email']) ?></span>
                                        </div>
                                        <?php endif; ?>
                                        <?php if (empty($ticket['whatsapp_number']) && empty($ticket['email'])): ?>
                                        <span class="text-muted">No contact info</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-user me-1"></i><?= htmlspecialchars($ticket['number_of_tickets']) ?> attendees
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i><?= date('M j, Y g:i A', strtotime($ticket['created_at'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm text-center">
                                        <a href="../download.php?ticket=SS<?= date('Y') ?>-<?= str_pad($ticket['id'], 5, "0", STR_PAD_LEFT) ?>" class="btn btn-outline-success btn-sm" title="Download Ticket" target="_blank">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-music fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No verified tickets found</h5>
                    <p class="text-muted">Start by verifying concert ticket payments from customers.</p>
                    <a href="add_ticket.php" class="btn btn-primary">
                        <i class="fas fa-check-circle me-2"></i>Verify First Ticket
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Prepare chart data
        const dailyData = <?= json_encode($daily_data) ?>;
        const statusData = <?= json_encode($status_data) ?>;

        // Daily trends chart
        const dailyCtx = document.getElementById('dailyChart');
        if (dailyCtx) {
            new Chart(dailyCtx, {
                type: 'line',
                data: {
                    labels: dailyData.length > 0 ? dailyData.map(item => {
                        const date = new Date(item.date);
                        return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
                    }) : ['No Data'],
                    datasets: [{
                        label: 'Daily Verifications',
                        data: dailyData.length > 0 ? dailyData.map(item => parseInt(item.bookings)) : [0],
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#6366f1',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }, {
                        label: 'Daily Attendees',
                        data: dailyData.length > 0 ? dailyData.map(item => parseInt(item.tickets)) : [0],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: {
                                    size: 12,
                                    weight: '500'
                                }
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: '#6366f1',
                            borderWidth: 1,
                            cornerRadius: 8,
                            displayColors: true,
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    return context.dataset.label + ': ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)',
                                drawBorder: false
                            },
                            ticks: {
                                stepSize: 1,
                                font: {
                                    size: 11
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                maxRotation: 45,
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }
    </script>
</body>
</html>
    