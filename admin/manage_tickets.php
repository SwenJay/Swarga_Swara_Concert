<?php
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Check if admin is logged in
requireLogin();

$message = '';
$messageType = '';

// Handle actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $ticketId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    switch ($action) {
        case 'delete':
            if ($ticketId > 0) {
                $stmt = $conn->prepare("DELETE FROM tickets WHERE id = ?");
                $stmt->bind_param("i", $ticketId);
                if ($stmt->execute()) {
                    $message = "Ticket deleted successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Error deleting ticket: " . $conn->error;
                    $messageType = 'error';
                }
                $stmt->close();
            }
            break;
            
        case 'resend_email':
            if ($ticketId > 0) {
                $stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ? AND email IS NOT NULL AND email != ''");
                $stmt->bind_param("i", $ticketId);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($ticket = $result->fetch_assoc()) {
                    $ticketDetails = [
                        'ticket_number' => $ticket['ticket_number'],
                        'full_name' => $ticket['full_name'],
                        'whatsapp_number' => $ticket['whatsapp_number'],
                        'number_of_tickets' => $ticket['number_of_tickets'],
                        'email' => $ticket['email'],
                        'remarks' => $ticket['remarks'],
                        'issued_date' => $ticket['issued_date']
                    ];
                    
                    if (sendTicketEmail($ticket['email'], $ticket['full_name'], $ticketDetails)) {
                        $message = "Email resent successfully to " . $ticket['email'];
                        $messageType = 'success';
                    } else {
                        $message = "Failed to resend email. Please check email configuration.";
                        $messageType = 'error';
                    }
                } else {
                    $message = "Ticket not found or no email address available.";
                    $messageType = 'error';
                }
                $stmt->close();
            }
            break;
    }
}

// Handle search and filtering
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$filterBy = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'created_at';
$sortOrder = isset($_GET['order']) && $_GET['order'] === 'asc' ? 'ASC' : 'DESC';

// Build query
$whereClause = "WHERE 1=1";
$params = [];
$types = '';

if (!empty($searchTerm)) {
    $whereClause .= " AND (full_name LIKE ? OR ticket_number LIKE ? OR email LIKE ? OR whatsapp_number LIKE ?)";
    $searchParam = '%' . $searchTerm . '%';
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
    $types .= 'ssss';
}

if ($filterBy !== 'all') {
    switch ($filterBy) {
        case 'today':
            $whereClause .= " AND DATE(created_at) = CURDATE()";
            break;
        case 'week':
            $whereClause .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            break;
        case 'month':
            $whereClause .= " AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
            break;
        case 'has_email':
            $whereClause .= " AND email IS NOT NULL AND email != ''";
            break;
        case 'no_email':
            $whereClause .= " AND (email IS NULL OR email = '')";
            break;
    }
}

// Valid sort columns
$validSortColumns = ['created_at', 'ticket_number', 'full_name', 'number_of_tickets', 'issued_date'];
if (!in_array($sortBy, $validSortColumns)) {
    $sortBy = 'created_at';
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM tickets $whereClause";
if (!empty($params)) {
    $countStmt = $conn->prepare($countQuery);
    $countStmt->bind_param($types, ...$params);
    $countStmt->execute();
    $totalTickets = $countStmt->get_result()->fetch_assoc()['total'];
    $countStmt->close();
} else {
    $totalTickets = $conn->query($countQuery)->fetch_assoc()['total'];
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;
$totalPages = ceil($totalTickets / $limit);

// Get tickets
$query = "SELECT * FROM tickets $whereClause ORDER BY $sortBy $sortOrder LIMIT $limit OFFSET $offset";
if (!empty($params)) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $tickets = $stmt->get_result();
    $stmt->close();
} else {
    $tickets = $conn->query($query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tickets - Swarga Swara Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            margin-bottom: 2rem;
        }
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .table th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
        }
        .ticket-actions {
            white-space: nowrap;
        }
        .ticket-number {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #667eea;
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
        }
        .filter-section {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .pagination .page-link {
            color: #667eea;
        }
        .pagination .page-item.active .page-link {
            background-color: #667eea;
            border-color: #667eea;
        }
        .sort-link {
            color: inherit;
            text-decoration: none;
        }
        .sort-link:hover {
            color: #667eea;
        }
        .badge-success {
            background-color: #28a745;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2><i class="fas fa-music me-2"></i>Swarga Swara - Admin Panel</h2>
                    <p class="mb-0">Manage Tickets</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="admin_dashboard.php" class="btn btn-light btn-sm me-2">
                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                    </a>
                    <a href="add_ticket.php" class="btn btn-outline-light btn-sm me-2">
                        <i class="fas fa-plus me-1"></i>Add Ticket
                    </a>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Success/Error Messages -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Card -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card p-3 text-center">
                    <h3 class="mb-1"><?php echo $totalTickets; ?></h3>
                    <p class="mb-0">Total Tickets</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card p-3 text-center">
                    <?php
                    $todayCount = $conn->query("SELECT COUNT(*) as count FROM tickets WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];
                    ?>
                    <h3 class="mb-1"><?php echo $todayCount; ?></h3>
                    <p class="mb-0">Today's Tickets</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card p-3 text-center">
                    <?php
                    $totalTicketsSold = $conn->query("SELECT SUM(number_of_tickets) as total FROM tickets")->fetch_assoc()['total'] ?? 0;
                    ?>
                    <h3 class="mb-1"><?php echo $totalTicketsSold; ?></h3>
                    <p class="mb-0">Tickets Sold</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card p-3 text-center">
                    <?php
                    $emailCount = $conn->query("SELECT COUNT(*) as count FROM tickets WHERE email IS NOT NULL AND email != ''")->fetch_assoc()['count'];
                    ?>
                    <h3 class="mb-1"><?php echo $emailCount; ?></h3>
                    <p class="mb-0">With Email</p>
                </div>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="filter-section">
            <form method="GET" action="" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search Tickets</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo htmlspecialchars($searchTerm); ?>" 
                           placeholder="Name, ticket number, email...">
                </div>
                <div class="col-md-3">
                    <label for="filter" class="form-label">Filter By</label>
                    <select class="form-select" id="filter" name="filter">
                        <option value="all" <?php echo $filterBy === 'all' ? 'selected' : ''; ?>>All Tickets</option>
                        <option value="today" <?php echo $filterBy === 'today' ? 'selected' : ''; ?>>Today</option>
                        <option value="week" <?php echo $filterBy === 'week' ? 'selected' : ''; ?>>This Week</option>
                        <option value="month" <?php echo $filterBy === 'month' ? 'selected' : ''; ?>>This Month</option>
                        <option value="has_email" <?php echo $filterBy === 'has_email' ? 'selected' : ''; ?>>Has Email</option>
                        <option value="no_email" <?php echo $filterBy === 'no_email' ? 'selected' : ''; ?>>No Email</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="sort" class="form-label">Sort By</label>
                    <select class="form-select" id="sort" name="sort">
                        <option value="created_at" <?php echo $sortBy === 'created_at' ? 'selected' : ''; ?>>Date Created</option>
                        <option value="ticket_number" <?php echo $sortBy === 'ticket_number' ? 'selected' : ''; ?>>Ticket Number</option>
                        <option value="full_name" <?php echo $sortBy === 'full_name' ? 'selected' : ''; ?>>Name</option>
                        <option value="number_of_tickets" <?php echo $sortBy === 'number_of_tickets' ? 'selected' : ''; ?>>Ticket Count</option>
                        <option value="issued_date" <?php echo $sortBy === 'issued_date' ? 'selected' : ''; ?>>Issue Date</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i>Search
                    </button>
                </div>
            </form>
            
            <?php if (!empty($searchTerm) || $filterBy !== 'all'): ?>
                <div class="mt-3">
                    <a href="manage_tickets.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times me-1"></i>Clear Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tickets Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-ticket-alt me-2"></i>Tickets 
                    (<?php echo $totalTickets; ?> found)
                </h5>
                <div class="btn-group btn-group-sm">
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['order' => $sortOrder === 'ASC' ? 'desc' : 'asc'])); ?>" 
                       class="btn btn-outline-primary">
                        <i class="fas fa-sort me-1"></i>
                        <?php echo $sortOrder === 'ASC' ? 'Desc' : 'Asc'; ?>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if ($tickets->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Ticket Number</th>
                                    <th>Full Name</th>
                                    <th>Contact</th>
                                    <th>Tickets</th>
                                    <th>Email Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($ticket = $tickets->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <span class="ticket-number"><?php echo htmlspecialchars($ticket['ticket_number']); ?></span>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($ticket['full_name']); ?></strong>
                                            <?php if (!empty($ticket['remarks'])): ?>
                                                <br><small class="text-muted"><?php echo htmlspecialchars(substr($ticket['remarks'], 0, 30)) . (strlen($ticket['remarks']) > 30 ? '...' : ''); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($ticket['whatsapp_number'])): ?>
                                                <i class="fab fa-whatsapp text-success me-1"></i>
                                                <?php echo htmlspecialchars($ticket['whatsapp_number']); ?>
                                            <?php else: ?>
                                                <span class="text-muted">No WhatsApp</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $ticket['number_of_tickets']; ?></span>
                                        </td>
                                        <td>
                                            <?php if (!empty($ticket['email'])): ?>
                                                <span class="badge badge-success">
                                                    <i class="fas fa-envelope me-1"></i>Has Email
                                                </span>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($ticket['email']); ?></small>
                                            <?php else: ?>
                                                <span class="badge badge-warning">No Email</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small>
                                                <?php echo date('M j, Y', strtotime($ticket['created_at'])); ?><br>
                                                <?php echo date('g:i A', strtotime($ticket['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td class="ticket-actions">
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-info btn-sm" 
                                                        onclick="viewTicket(<?php echo $ticket['id']; ?>)" 
                                                        data-bs-toggle="tooltip" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if (!empty($ticket['email'])): ?>
                                                    <a href="?action=resend_email&id=<?php echo $ticket['id']; ?>" 
                                                       class="btn btn-outline-success btn-sm"
                                                       onclick="return confirm('Resend email to <?php echo htmlspecialchars($ticket['email']); ?>?')"
                                                       data-bs-toggle="tooltip" title="Resend Email">
                                                        <i class="fas fa-paper-plane"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="?action=delete&id=<?php echo $ticket['id']; ?>" 
                                                   class="btn btn-outline-danger btn-sm"
                                                   onclick="return confirm('Are you sure you want to delete this ticket?')"
                                                   data-bs-toggle="tooltip" title="Delete Ticket">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No tickets found</h5>
                        <p class="text-muted">No tickets match your search criteria.</p>
                        <a href="add_ticket.php" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Add First Ticket
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Tickets pagination">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>

    <!-- Ticket Details Modal -->
    <div class="modal fade" id="ticketModal" tabindex="-1" aria-labelledby="ticketModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ticketModalLabel">Ticket Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="ticketDetails">
                    <!-- Ticket details will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // View ticket details
        function viewTicket(ticketId) {
            // In a real implementation, you would fetch ticket details via AJAX
            // For now, we'll show a placeholder
            document.getElementById('ticketDetails').innerHTML = `
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Loading ticket details...</p>
                </div>
            `;
            
            // Show the modal
            var modal = new bootstrap.Modal(document.getElementById('ticketModal'));
            modal.show();
            
            // Simulate loading (replace with actual AJAX call)
            setTimeout(() => {
                document.getElementById('ticketDetails').innerHTML = `
                    <p>Ticket details for ID: ${ticketId}</p>
                    <p>This would show full ticket information including:</p>
                    <ul>
                        <li>Complete ticket details</li>
                        <li>Payment information</li>
                        <li>Email history</li>
                        <li>Download options</li>
                    </ul>
                `;
            }, 1000);
        }

        // Auto-refresh every 30 seconds for real-time updates
        setInterval(function() {
            // Only refresh if no modal is open
            if (!document.querySelector('.modal.show')) {
                // You can implement auto-refresh here if needed
                // location.reload();
            }
        }, 30000);
    </script>
</body>
</html>