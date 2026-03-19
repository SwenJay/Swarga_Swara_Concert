<?php
function generateTicketNumber() {
    global $conn;
    
    // Get the next ticket ID
    $result = $conn->query("SELECT COUNT(*) + 1 as next_id FROM tickets");
    $row = $result->fetch_assoc();
    $nextId = $row['next_id'];
    
    // Format: SS + Year + 5-digit padded number
    return "SS" . date("Y") . "-" . str_pad($nextId, 5, "0", STR_PAD_LEFT);
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php'; // Adjust path if needed

function sendTicketEmail($toEmail, $toName, $ticketDetails) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'suwencj1@gmail.com';         // Your Gmail address for sending
        $mail->Password   = 'tnsj picg hxxy ggez';        // App password (don't change this)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('suwen@gmail.com', 'Swarga Swara Concert'); // Fixed: use same email as username
        $mail->addAddress($toEmail, $toName);

        // Format ticket details properly
        $ticketInfo = "
            <strong>Ticket Number:</strong> " . htmlspecialchars($ticketDetails['ticket_number']) . "<br>
            <strong>Full Name:</strong> " . htmlspecialchars($ticketDetails['full_name']) . "<br>
            <strong>Number of Tickets:</strong> " . htmlspecialchars($ticketDetails['number_of_tickets']) . "<br>";
            
        if (!empty($ticketDetails['whatsapp_number'])) {
            $ticketInfo .= "<strong>WhatsApp Number:</strong> " . htmlspecialchars($ticketDetails['whatsapp_number']) . "<br>";
        }
        
        if (!empty($ticketDetails['remarks'])) {
            $ticketInfo .= "<strong>Remarks:</strong> " . htmlspecialchars($ticketDetails['remarks']) . "<br>";
        }
        
        $ticketInfo .= "<strong>Issued Date:</strong> " . htmlspecialchars($ticketDetails['issued_date']) . "<br>";
        $ticketInfo .= "<strong>Concert Date & Time:</strong> 10th August 2025 at 6:00 PM";

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Swarga Swara Concert Ticket - ' . $ticketDetails['ticket_number'];
        $mail->Body    = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #667eea; text-align: center;'>🎵 Swarga Swara Concert 🎵</h2>
                <h3>Dear " . htmlspecialchars($toName) . ",</h3>
                <p>Thank you for your ticket reservation! Here are your ticket details:</p>
                
                <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    $ticketInfo
                </div>
                
                <p><strong>Important Instructions:</strong></p>
                <ul>
                    <li>Please bring this email with you to the event</li>
                    <li>Arrive at least 30 minutes before the event starts</li>
                    <li>Present your ticket number at the entrance</li>
                    <li>Keep your ticket safe and secure</li>
                </ul>
                
                <p>We look forward to seeing you at the concert!</p>
                
                <br>
                <p style='color: #666;'>Best regards,<br>
                <strong>Swarga Swara Team</strong><br>
                <em>Creating Musical Memories</em></p>
                
                <hr style='border: none; border-top: 1px solid #eee; margin: 20px 0;'>
                <p style='font-size: 12px; color: #999; text-align: center;'>
                    This is an automated email. Please do not reply to this message.
                </p>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email failed to send. Error: {$mail->ErrorInfo}");
        return false;
    }
}

function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function logout() {
    session_start();
    session_unset();
    session_destroy();
    header("Location: login.php"); // or whatever your login page is
    exit();
}
?>
