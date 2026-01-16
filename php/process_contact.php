<?php
/**
 * Process Contact Form
 * Radiant Beauty Aesthetic
 */

require_once 'config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(false, 'Invalid request method');
}

// Get and sanitize form data
$name = sanitize_input($_POST['name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$phone = sanitize_input($_POST['phone'] ?? '');
$subject = sanitize_input($_POST['subject'] ?? 'General Inquiry');
$message = sanitize_input($_POST['message'] ?? '');

// Validation
$errors = [];

if (empty($name)) {
    $errors[] = 'Name is required';
}

if (empty($email) || !validate_email($email)) {
    $errors[] = 'Valid email is required';
}

if (empty($message)) {
    $errors[] = 'Message is required';
}

if (strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters long';
}

// Check if there are any validation errors
if (!empty($errors)) {
    send_json_response(false, implode(', ', $errors));
}

try {
    // Insert contact message
    $stmt = $db->prepare("
        INSERT INTO contact_messages 
        (name, email, phone, subject, message, status)
        VALUES 
        (:name, :email, :phone, :subject, :message, 'new')
    ");
    
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':subject' => $subject,
        ':message' => $message
    ]);
    
    $message_id = $db->lastInsertId();
    
    // Send confirmation email to user
    send_contact_confirmation_email($email, $name);
    
    // Send notification to admin
    send_admin_contact_notification($name, $email, $phone, $subject, $message);
    
    send_json_response(true, 'Thank you for contacting us! We will get back to you soon.', [
        'message_id' => $message_id
    ]);
    
} catch (PDOException $e) {
    error_log("Contact Form Error: " . $e->getMessage());
    send_json_response(false, 'An error occurred while sending your message. Please try again.');
}

function send_contact_confirmation_email($to_email, $name) {
    $subject = "Message Received - Radiant Beauty Aesthetic";
    $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #d4a574; color: white; padding: 20px; text-align: center; }
                .content { padding: 30px; background: #f8f5f2; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 14px; }
                .button { 
                    display: inline-block;
                    padding: 12px 30px;
                    background: #d4a574;
                    color: white;
                    text-decoration: none;
                    border-radius: 25px;
                    margin-top: 15px;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Thank You for Contacting Us!</h1>
                </div>
                <div class='content'>
                    <p>Dear $name,</p>
                    <p>We have received your message and appreciate you taking the time to contact Radiant Beauty Aesthetic.</p>
                    <p>Our team will review your inquiry and respond to you within 24-48 hours.</p>
                    <p>If you need immediate assistance, please call us at <strong>+1-555-BEAUTY</strong></p>
                    <a href='" . SITE_URL . "' class='button'>Visit Our Website</a>
                </div>
                <div class='footer'>
                    <p><strong>Radiant Beauty Aesthetic</strong><br>
                    456 Wellness Avenue, Beauty City<br>
                    Phone: +1-555-BEAUTY | Email: info@radiantbeauty.com</p>
                    <p>&copy; 2024 Radiant Beauty Aesthetic. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_EMAIL . "\r\n";
    
    // mail($to_email, $subject, $message, $headers);
}

function send_admin_contact_notification($name, $email, $phone, $subject, $user_message) {
    $admin_subject = "New Contact Form Submission - Radiant Beauty";
    $admin_message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .info-row { padding: 10px; border-bottom: 1px solid #eee; }
                .label { font-weight: bold; color: #d4a574; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h2>New Contact Form Submission</h2>
                <div class='info-row'>
                    <span class='label'>Name:</span> $name
                </div>
                <div class='info-row'>
                    <span class='label'>Email:</span> $email
                </div>
                <div class='info-row'>
                    <span class='label'>Phone:</span> $phone
                </div>
                <div class='info-row'>
                    <span class='label'>Subject:</span> $subject
                </div>
                <div class='info-row'>
                    <span class='label'>Message:</span><br>
                    $user_message
                </div>
                <p><em>Sent on: " . date('Y-m-d H:i:s') . "</em></p>
            </div>
        </body>
        </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";
    
    // mail(ADMIN_EMAIL, $admin_subject, $admin_message, $headers);
}
?>