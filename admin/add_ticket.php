<?php
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';
require_once '../includes/whatsapp.php'; // Add this line

// Only include functions.php if it hasn't been included already
if (!function_exists('generateTicketNumber')) {
    require_once '../includes/functions.php';
}

// Check if admin is logged in
isLoggedIn();

$message = '';
$messageType = '';

// Handle form submission
if ($_POST) {
    $fullName = trim($_POST['full_name']);
    $whatsappNumber = trim($_POST['whatsapp_number']);
    $numberOfTickets = (int)$_POST['number_of_tickets'];
    $remarks = trim($_POST['remarks']);
    $email = trim($_POST['email']);
    
    // Validation
    $errors = [];
    
    if (empty($fullName)) {
        $errors[] = "Full Name is required";
    }
    
    if ($numberOfTickets <= 0) {
        $errors[] = "Number of tickets must be greater than 0";
    }
    
    if (!empty($whatsappNumber) && !preg_match('/^[0-9+\-\s]+$/', $whatsappNumber)) {
        $errors[] = "Invalid WhatsApp number format";
    }
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($errors)) {
        // Generate ticket number
        $ticketNumber = generateTicketNumber();
        
        // Insert ticket into database
        $stmt = $conn->prepare("INSERT INTO tickets (ticket_number, full_name, whatsapp_number, number_of_tickets, email, remarks, issued_date, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("sssiss", $ticketNumber, $fullName, $whatsappNumber, $numberOfTickets, $email, $remarks);
        
        if ($stmt->execute()) {
            $message = "Ticket successfully added! Ticket Number: " . $ticketNumber;
            $messageType = 'success';
            
            // Create ticket details array
            $ticketDetails = [
                'ticket_number' => $ticketNumber,
                'full_name' => $fullName,
                'whatsapp_number' => $whatsappNumber,
                'number_of_tickets' => $numberOfTickets,
                'email' => $email,
                'remarks' => $remarks,
                'issued_date' => date('Y-m-d H:i:s')
            ];
            
            // Send email notification
            if (!empty($email)) {
                // Check if sendTicketEmail function exists before calling it
                if (function_exists('sendTicketEmail')) {
                    sendTicketEmail($email, $fullName, $ticketDetails);
                }
            }
            
            // Send WhatsApp message
            /*if (!empty($whatsappNumber)) {
                try {
                    // Method 1: Using Twilio API (for production)
                    if (class_exists('WhatsAppMessenger')) {
                        $whatsappMessenger = new WhatsAppMessenger();
                        $result = $whatsappMessenger->sendTicketConfirmation($whatsappNumber, $ticketDetails);
                        
                        if ($result['success']) {
                            $message .= " WhatsApp message sent successfully!";
                        } else {
                            $message .= " (WhatsApp message failed: " . $result['error'] . ")";
                        }
                    } else {
                        // Method 2: Generate WhatsApp Web URL for manual sending
                        $whatsappURL = SimpleWhatsAppSender::generateWhatsAppURL($whatsappNumber, $ticketDetails);
                        $message .= " <a href='{$whatsappURL}' target='_blank' class='btn btn-success btn-sm ms-2'>
                                       <i class='fab fa-whatsapp'></i> Send WhatsApp Message
                                    </a>";
                    }
                } catch (Exception $e) {
                    $message .= " (WhatsApp service unavailable)";
                }
            }*/
            
            // Clear form data
            $_POST = [];
        } else {
            $message = "Error adding ticket: " . $conn->error;
            $messageType = 'error';
        }
        
        $stmt->close();
    } else {
        $message = implode(', ', $errors);
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Ticket - Swarga Swara Admin</title>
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
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .alert {
            border-radius: 10px;
        }
        .required {
            color: #dc3545;
        }
        .whatsapp-info {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.75rem;
            margin-top: 0.5rem;
        }
        .whatsapp-preview {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 1rem;
            margin-top: 1rem;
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
                    <p class="mb-0">Add New Ticket</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="admin_dashboard.php" class="btn btn-light btn-sm me-2">
                        <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                    </a>
                    <a href="manage_tickets.php" class="btn btn-outline-light btn-sm me-2">
                        <i class="fas fa-list me-1"></i>Manage Tickets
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
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add Ticket Form -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Ticket</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="row">
                                <!-- Full Name -->
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label">
                                        Full Name <span class="required">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="full_name" 
                                           name="full_name" 
                                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                                           required 
                                           placeholder="Enter full name">
                                </div>

                                <!-- WhatsApp Number -->
                                <div class="col-md-6 mb-3">
                                    <label for="whatsapp_number" class="form-label">
                                        WhatsApp Number <i class="fab fa-whatsapp text-success"></i>
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="whatsapp_number" 
                                           name="whatsapp_number" 
                                           value="<?php echo isset($_POST['whatsapp_number']) ? htmlspecialchars($_POST['whatsapp_number']) : ''; ?>"
                                           placeholder="e.g., +94 77 123 4567 or 0771234567">
                                    <div class="whatsapp-info">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            WhatsApp message will be sent automatically if number is provided. 
                                            Supports formats: +94771234567, 0771234567, 771234567
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Number of Tickets -->
                                <div class="col-md-6 mb-3">
                                    <label for="number_of_tickets" class="form-label">
                                        Number of Tickets <span class="required">*</span>
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="number_of_tickets" 
                                           name="number_of_tickets" 
                                           value="<?php echo isset($_POST['number_of_tickets']) ? htmlspecialchars($_POST['number_of_tickets']) : '1'; ?>"
                                           min="1" 
                                           max="10" 
                                           required>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        Email Address <small class="text-muted">(optional)</small>
                                    </label>
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                           placeholder="email@example.com">
                                </div>
                            </div>

                            <!-- Remarks -->
                            <div class="mb-3">
                                <label for="remarks" class="form-label">
                                    Remarks <small class="text-muted">(optional)</small>
                                </label>
                                <textarea class="form-control" 
                                          id="remarks" 
                                          name="remarks" 
                                          rows="3" 
                                          placeholder="Any additional notes or remarks..."><?php echo isset($_POST['remarks']) ? htmlspecialchars($_POST['remarks']) : ''; ?></textarea>
                            </div>

                            <!-- WhatsApp Message Preview -->
                            <div id="whatsapp-preview" class="whatsapp-preview" style="display: none;">
                                <h6><i class="fab fa-whatsapp text-success me-2"></i>WhatsApp Message Preview:</h6>
                                <div id="preview-content" class="small"></div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-plus-circle me-2"></i>Add Ticket & Send Notifications
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Information Card -->
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Ticket & Notification Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><i class="fas fa-ticket-alt me-2"></i>Ticket Details</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Ticket Number Format:</strong> SS2025-XXXXX</li>
                                    <li><strong>Issued Date:</strong> Automatically set to current date</li>
                                    <li><strong>Download Link:</strong> Available from public page</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fas fa-bell me-2"></i>Notifications</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-envelope text-primary me-1"></i> <strong>Email:</strong> Sent if email provided</li>
                                    <li><i class="fab fa-whatsapp text-success me-1"></i> <strong>WhatsApp:</strong> Sent if number provided</li>
                                    <li><i class="fas fa-download text-info me-1"></i> <strong>PDF:</strong> Auto-generated ticket</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Form Validation and WhatsApp Preview -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const fullNameInput = document.getElementById('full_name');
            const ticketCountInput = document.getElementById('number_of_tickets');
            const whatsappInput = document.getElementById('whatsapp_number');
            const emailInput = document.getElementById('email');
            const remarksInput = document.getElementById('remarks');
            const previewDiv = document.getElementById('whatsapp-preview');
            const previewContent = document.getElementById('preview-content');

            // Real-time validation
            fullNameInput.addEventListener('input', function() {
                if (this.value.trim().length < 2) {
                    this.setCustomValidity('Name must be at least 2 characters long');
                } else {
                    this.setCustomValidity('');
                }
                updateWhatsAppPreview();
            });

            ticketCountInput.addEventListener('input', function() {
                if (parseInt(this.value) < 1 || parseInt(this.value) > 10) {
                    this.setCustomValidity('Number of tickets must be between 1 and 10');
                } else {
                    this.setCustomValidity('');
                }
                updateWhatsAppPreview();
            });

            whatsappInput.addEventListener('input', function() {
                if (this.value && !/^[0-9+\-\s]+$/.test(this.value)) {
                    this.setCustomValidity('Please enter a valid phone number');
                } else {
                    this.setCustomValidity('');
                }
                updateWhatsAppPreview();
            });

            emailInput.addEventListener('input', function() {
                if (this.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value)) {
                    this.setCustomValidity('Please enter a valid email address');
                } else {
                    this.setCustomValidity('');
                }
            });

            remarksInput.addEventListener('input', updateWhatsAppPreview);

            // Update WhatsApp message preview
            function updateWhatsAppPreview() {
                const fullName = fullNameInput.value.trim();
                const whatsappNumber = whatsappInput.value.trim();
                const ticketCount = ticketCountInput.value;
                const remarks = remarksInput.value.trim();

                if (fullName && whatsappNumber && ticketCount) {
                    const message = createPreviewMessage(fullName, ticketCount, remarks);
                    previewContent.innerHTML = message;
                    previewDiv.style.display = 'block';
                } else {
                    previewDiv.style.display = 'none';
                }
            }

            function createPreviewMessage(fullName, ticketCount, remarks) {
                let message = `🎵 <strong>Swarga Swara Event Ticket Confirmation</strong> 🎵<br><br>`;
                message += `Dear ${fullName},<br><br>`;
                message += `Your ticket has been successfully generated!<br><br>`;
                message += `📋 <strong>Ticket Details:</strong><br>`;
                message += `🎫 Ticket Number: <strong>SS2025-XXXXX</strong><br>`;
                message += `👤 Name: ${fullName}<br>`;
                message += `🎟️ Number of Tickets: ${ticketCount}<br>`;
                message += `📅 Issue Date: ${new Date().toLocaleDateString()}<br><br>`;
                
                if (remarks) {
                    message += `📝 Remarks: ${remarks}<br><br>`;
                }
                
                message += `🔗 You can download your ticket from our website<br><br>`;
                message += `⚠️ <strong>Important:</strong><br>`;
                message += `• Please save your ticket number<br>`;
                message += `• Show this ticket at the venue entrance<br>`;
                message += `• Contact us for any queries<br><br>`;
                message += `Thank you for choosing Swarga Swara! 🎶`;
                
                return message;
            }

            // Form submission confirmation
            form.addEventListener('submit', function(e) {
                const fullName = fullNameInput.value.trim();
                const ticketCount = parseInt(ticketCountInput.value);
                const whatsappNumber = whatsappInput.value.trim();
                const email = emailInput.value.trim();
                
                let confirmMessage = `Are you sure you want to add ${ticketCount} ticket(s) for ${fullName}?`;
                
                if (whatsappNumber || email) {
                    confirmMessage += '\n\nNotifications will be sent to:';
                    if (email) confirmMessage += '\n• Email: ' + email;
                    if (whatsappNumber) confirmMessage += '\n• WhatsApp: ' + whatsappNumber;
                }
                
                if (!confirm(confirmMessage)) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>