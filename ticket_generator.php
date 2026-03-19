<?php
require_once 'includes/db_connection.php'; // assumes $conn = mysqli_connect(...);

if (!isset($_GET['ticket'])) {
    die('Invalid ticket request');
}

$ticket_number = $_GET['ticket'];

// Use prepared statement with MySQLi
$stmt = $conn->prepare("SELECT * FROM tickets WHERE ticket_number = ?");
$stmt->bind_param("s", $ticket_number);
$stmt->execute();
$result = $stmt->get_result();
$ticket = $result->fetch_assoc();

if (!$ticket) {
    die('Ticket not found');
}

// Set headers for HTML download (you can change to PDF headers if needed)
header('Content-Type: text/html');
header('Content-Disposition: inline; filename="ticket-' . $ticket_number . '.html"');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - <?php echo htmlspecialchars($ticket_number); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: clamp(10px, 3vw, 20px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ticket-container {
            background: white;
            border-radius: clamp(10px, 2vw, 20px);
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,0.2);
            max-width: 800px;
            width: 100%;
            position: relative;
            animation: slideIn 0.8s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .ticket-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: clamp(1rem, 4vw, 2.5rem);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .ticket-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 20%, transparent 50%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .ticket-header h1 {
            font-size: clamp(1.5rem, 5vw, 2.5rem);
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 2;
            line-height: 1.2;
        }

        .ticket-header h2 {
            font-size: clamp(0.9rem, 3vw, 1.2rem);
            font-weight: 300;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .musical-notes {
            position: absolute;
            top: clamp(10px, 2vw, 20px);
            right: clamp(10px, 2vw, 20px);
            font-size: clamp(1.5rem, 4vw, 2rem);
            opacity: 0.3;
            z-index: 1;
        }

        .ticket-body {
            padding: clamp(1rem, 4vw, 2.5rem);
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        }

        .ticket-number-section {
            text-align: center;
            margin-bottom: clamp(1rem, 3vw, 2rem);
        }

        .ticket-number {
            display: inline-block;
            font-size: clamp(1.2rem, 4vw, 1.8rem);
            font-weight: 700;
            color: #667eea;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: clamp(0.8rem, 3vw, 1.2rem) clamp(1rem, 4vw, 2rem);
            border: 3px dashed #667eea;
            border-radius: 15px;
            position: relative;
            letter-spacing: clamp(1px, 0.3vw, 2px);
            word-break: break-all;
            max-width: 100%;
        }

        .ticket-number::before,
        .ticket-number::after {
            content: '';
            position: absolute;
            width: clamp(15px, 3vw, 20px);
            height: clamp(15px, 3vw, 20px);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }

        .ticket-number::before {
            left: clamp(-7px, -1.5vw, -10px);
        }

        .ticket-number::after {
            right: clamp(-7px, -1.5vw, -10px);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
            gap: clamp(0.8rem, 2vw, 1.5rem);
            margin-bottom: clamp(1rem, 3vw, 2rem);
        }

        .info-card {
            background: white;
            padding: clamp(1rem, 3vw, 1.5rem);
            border-radius: 15px;
            border-left: 5px solid #667eea;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .info-label {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
            font-size: clamp(0.8rem, 2.5vw, 0.9rem);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-label i {
            margin-right: 0.5rem;
            color: #667eea;
            width: 20px;
            flex-shrink: 0;
        }

        .info-value {
            font-size: clamp(1rem, 3vw, 1.1rem);
            font-weight: 500;
            color: #212529;
            word-break: break-word;
            line-height: 1.4;
        }

        .venue-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: clamp(1.5rem, 4vw, 2rem);
            border-radius: 15px;
            margin: clamp(1rem, 3vw, 2rem) 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .venue-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="music" patternUnits="userSpaceOnUse" width="20" height="20"><path d="M10 5 Q15 2 20 5 Q15 8 10 5 M5 12 Q8 10 10 12 Q8 14 5 12" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23music)"/></svg>') repeat;
            opacity: 0.1;
        }

        .venue-section h3 {
            font-size: clamp(1.2rem, 4vw, 1.5rem);
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }

        .venue-section p {
            font-size: clamp(0.9rem, 3vw, 1.1rem);
            opacity: 0.9;
            position: relative;
            z-index: 2;
            margin: 0.5rem 0;
        }

        .instructions {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 2px solid #f39c12;
            border-radius: 15px;
            padding: clamp(1rem, 4vw, 2rem);
            margin-top: clamp(1rem, 3vw, 2rem);
        }

        .instructions h3 {
            color: #e67e22;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            font-size: clamp(1.1rem, 3.5vw, 1.3rem);
            flex-wrap: wrap;
        }

        .instructions h3 i {
            margin-right: 0.5rem;
            font-size: clamp(1.2rem, 4vw, 1.5rem);
            flex-shrink: 0;
        }

        .instructions ul {
            list-style: none;
            padding: 0;
        }

        .instructions li {
            margin: clamp(0.6rem, 2vw, 0.8rem) 0;
            display: flex;
            align-items: flex-start;
            font-weight: 500;
            color: #8b4513;
            font-size: clamp(0.85rem, 2.5vw, 1rem);
            line-height: 1.4;
        }

        .instructions li i {
            margin-right: 0.8rem;
            margin-top: 0.2rem;
            color: #e67e22;
            width: 20px;
            flex-shrink: 0;
        }

        .footer {
            background: #2c3e50;
            color: white;
            padding: clamp(1rem, 3vw, 1.5rem);
            text-align: center;
            font-size: clamp(0.8rem, 2.5vw, 0.9rem);
        }

        .footer p {
            margin: 0.3rem 0;
            opacity: 0.8;
            line-height: 1.4;
        }

        .qr-placeholder {
            width: clamp(80px, 20vw, 120px);
            height: clamp(80px, 20vw, 120px);
            background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
            border: 2px dashed #6c757d;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1rem auto;
            flex-direction: column;
            color: #6c757d;
        }

        .qr-placeholder i {
            font-size: clamp(1.5rem, 4vw, 2rem);
            margin-bottom: 0.5rem;
        }

        .qr-placeholder span {
            font-size: clamp(0.7rem, 2vw, 0.8rem);
            text-align: center;
            padding: 0 0.5rem;
        }

        .security-features {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin: clamp(1rem, 3vw, 2rem) 0;
            padding: clamp(0.8rem, 2vw, 1rem);
            background: linear-gradient(135deg, #e8f5e8 0%, #f0f8f0 100%);
            border-radius: 10px;
            border: 1px solid #28a745;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .security-item {
            text-align: center;
            color: #155724;
            flex: 1;
            min-width: 80px;
        }

        .security-item i {
            font-size: clamp(1.2rem, 3vw, 1.5rem);
            margin-bottom: 0.5rem;
            display: block;
        }

        .security-item span {
            font-size: clamp(0.7rem, 2vw, 0.8rem);
            font-weight: 600;
        }

        /* Enhanced Mobile Responsiveness */
        @media (max-width: 480px) {
            body {
                padding: 8px;
            }
            
            .ticket-container {
                border-radius: 12px;
            }
            
            .ticket-header {
                padding: 1rem;
            }
            
            .ticket-body {
                padding: 1rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
                gap: 0.8rem;
            }
            
            .security-features {
                flex-direction: column;
                gap: 0.8rem;
                padding: 1rem;
            }
            
            .security-item {
                width: 100%;
                padding: 0.5rem;
            }
            
            .instructions li {
                font-size: 0.85rem;
            }
            
            .venue-section {
                margin: 1rem 0;
                padding: 1.2rem;
            }
        }

        @media (max-width: 360px) {
            .ticket-number {
                font-size: 1rem;
                padding: 0.8rem 1rem;
                letter-spacing: 1px;
            }
            
            .info-card {
                padding: 0.8rem;
            }
            
            .instructions {
                padding: 1rem;
            }
            
            .instructions li {
                font-size: 0.8rem;
            }
        }

        /* Tablet Responsiveness */
        @media (min-width: 481px) and (max-width: 768px) {
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .security-features {
                justify-content: space-evenly;
            }
        }

        /* Large Screen Optimization */
        @media (min-width: 1200px) {
            .ticket-container {
                max-width: 900px;
            }
            
            .info-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media print {
            body { 
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
                padding: 0;
            }
            
            .ticket-container { 
                box-shadow: 0 10px 30px rgba(0,0,0,0.3) !important;
                max-width: none;
                background: white !important;
            }
            
            .ticket-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
                color: white !important;
            }
            
            .ticket-header::before {
                animation: none;
                background: radial-gradient(circle, rgba(255,255,255,0.1) 20%, transparent 50%) !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .venue-section {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
                color: white !important;
            }
            
            .venue-section::before {
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="music" patternUnits="userSpaceOnUse" width="20" height="20"><path d="M10 5 Q15 2 20 5 Q15 8 10 5 M5 12 Q8 10 10 12 Q8 14 5 12" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23music)"/></svg>') repeat !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .instructions {
                background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%) !important;
                border: 2px solid #f39c12 !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .info-card {
                background: white !important;
                border-left: 5px solid #667eea !important;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .security-features {
                background: linear-gradient(135deg, #e8f5e8 0%, #f0f8f0 100%) !important;
                border: 1px solid #28a745 !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .ticket-number {
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
                border: 3px dashed #667eea !important;
                color: #667eea !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .ticket-number::before,
            .ticket-number::after {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .footer {
                background: #2c3e50 !important;
                color: white !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .ticket-body {
                background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%) !important;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .ticket-container::before {
                content: '🎵 SWARGA SWARA CONCERT 2025 🎵';
                position: absolute;
                top: -30px;
                left: 50%;
                transform: translateX(-50%);
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 0.5rem 2rem;
                border-radius: 20px;
                font-weight: bold;
                font-size: 0.9rem;
                z-index: 10;
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        <div class="ticket-header">
            <div class="musical-notes">
                <i class="fas fa-music"></i>
            </div>
            <h1><i class="fas fa-star"></i> SWARGA SWARA CONCERT 2025</h1>
            <h2>OFFICIAL E-TICKET</h2>
        </div>
        
        <div class="ticket-body">
            <div class="ticket-number-section">
                <div class="ticket-number">
                    <?php echo htmlspecialchars($ticket['ticket_number']); ?>
                </div>
            </div>

            <div class="security-features">
                <div class="security-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>SECURE</span>
                </div>
                <div class="security-item">
                    <i class="fas fa-check-circle"></i>
                    <span>VERIFIED</span>
                </div>
                <div class="security-item">
                    <i class="fas fa-lock"></i>
                    <span>AUTHENTIC</span>
                </div>
            </div>
            
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-label">
                        <i class="fas fa-user"></i>
                        Ticket Holder
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['full_name']); ?></div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">
                        <i class="fas fa-users"></i>
                        Number of Attendees
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['number_of_tickets']); ?> Person(s)</div>
                </div>
                
                <div class="info-card">
                    <div class="info-label">
                        <i class="fas fa-calendar-alt"></i>
                        Issue Date
                    </div>
                    <div class="info-value"><?php echo date('F j, Y g:i A', strtotime($ticket['issued_date'])); ?></div>
                </div>
                
                <?php if ($ticket['whatsapp_number']): ?>
                <div class="info-card">
                    <div class="info-label">
                        <i class="fab fa-whatsapp"></i>
                        Contact Number
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['whatsapp_number']); ?></div>
                </div>
                <?php endif; ?>
                
                <?php if ($ticket['remarks']): ?>
                <div class="info-card">
                    <div class="info-label">
                        <i class="fas fa-sticky-note"></i>
                        Remarks
                    </div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['remarks']); ?></div>
                </div>
                <?php endif; ?>
            </div>

            <div class="venue-section">
                <h3><i class="fas fa-map-marker-alt"></i> Event Details</h3>
                <p><strong>Date:</strong> 10th of August 2025</p>
                <p><strong>Time:</strong> 6:00 PM</p>
                <p><strong>Venue:</strong> Calvary Center AOG - Ja-Ela</p>
            </div>
            
            <div class="instructions">
                <h3><i class="fas fa-exclamation-triangle"></i> Important Instructions</h3>
                <ul>
                    <li><i class="fas fa-id-card"></i> Bring this ticket along with your National Identity Card to the venue</li>
                    <li><i class="fas fa-ban"></i> This ticket is non-transferable and non-refundable</li>
                    <li><i class="fas fa-clock"></i> Please arrive at least 30 minutes before the event starts</li>
                    <li><i class="fas fa-building"></i> Entry is subject to venue capacity and safety regulations</li>
                    <li><i class="fas fa-mobile-alt"></i> Keep a digital copy of this ticket on your mobile device</li>
                    <li><i class="fas fa-phone"></i> For inquiries, contact the event organizers</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p><strong><i class="fas fa-computer"></i> This is a computer-generated ticket and does not require a signature</strong></p>
            <p><i class="fas fa-clock"></i> Generated on: <?php echo date('F j, Y g:i A'); ?></p>
            <p><i class="fas fa-heart"></i> Thank you for attending Swarga Swara Concert 2025</p>
            <p><i class="fas fa-code"></i> Suwen Jayathunga | Web - Developer | +94 74 308 3755</p>
        </div>
    </div>
    
    <script>
        // Enhanced user experience with better dialog
        window.onload = function() {
            // Add a slight delay for better visual effect
            setTimeout(() => {
                const userWantsToPrint = confirm(
                    '🎫 Your e-ticket is ready!\n\nWould you like to print or save this ticket now?\n\n💡 Tip: You can also save it as PDF using your browser\'s print dialog.'
                );
                
                if (userWantsToPrint) {
                    window.print();
                }
            }, 500);
        };

        // Remove the print color adjustments that were conflicting
        window.addEventListener('beforeprint', function() {
            // Add print-specific styling if needed
            console.log('Preparing for print...');
        });

        window.addEventListener('afterprint', function() {
            // Reset any temporary changes if needed
            console.log('Print completed...');
        });
    </script>
</body>
</html>