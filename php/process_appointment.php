<?php
/**
 * Process Appointment Form
 * Radiant Beauty Aesthetic
 */

require_once 'config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(false, 'Invalid request method');
}

// Get and sanitize form data
$full_name = sanitize_input($_POST['full_name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$phone = sanitize_input($_POST['phone'] ?? '');
$preferred_date = sanitize_input($_POST['preferred_date'] ?? '');
$preferred_time = sanitize_input($_POST['preferred_time'] ?? '');
$service = sanitize_input($_POST['service'] ?? '');
$doctor = sanitize_input($_POST['doctor'] ?? null);
$additional_notes = sanitize_input($_POST['additional_notes'] ?? '');

// Validation
$errors = [];

if (empty($full_name)) {
    $errors[] = 'Full name is required';
}

if (empty($email) || !validate_email($email)) {
    $errors[] = 'Valid email is required';
}

if (empty($phone)) {
    $errors[] = 'Phone number is required';
}

if (empty($preferred_date)) {
    $errors[] = 'Preferred date is required';
}

if (empty($preferred_time)) {
    $errors[] = 'Preferred time is required';
}

if (empty($service)) {
    $errors[] = 'Service selection is required';
}

// Check if there are any validation errors
if (!empty($errors)) {
    send_json_response(false, implode(', ', $errors));
}

// Validate date is not in the past
$selected_date = strtotime($preferred_date);
$today = strtotime(date('Y-m-d'));

if ($selected_date < $today) {
    send_json_response(false, 'Please select a future date');
}

try {
    // Check if appointment slot is available
    $check_stmt = $db->prepare("
        SELECT COUNT(*) as count 
        FROM appointments 
        WHERE preferred_date = :date 
        AND preferred_time = :time 
        AND status NOT IN ('cancelled')
    ");
    
    $check_stmt->execute([
        ':date' => $preferred_date,
        ':time' => $preferred_time
    ]);
    
    $result = $check_stmt->fetch();
    
    if ($result['count'] >= 3) { // Max 3 appointments per time slot
        send_json_response(false, 'This time slot is fully booked. Please select another time.');
    }
    
    // Insert appointment
    $stmt = $db->prepare("
        INSERT INTO appointments 
        (full_name, email, phone, preferred_date, preferred_time, service, doctor, additional_notes, status)
        VALUES 
        (:full_name, :email, :phone, :preferred_date, :preferred_time, :service, :doctor, :additional_notes, 'pending')
    ");
    
    $stmt->execute([
        ':full_name' => $full_name,
        ':email' => $email,
        ':phone' => $phone,
        ':preferred_date' => $preferred_date,
        ':preferred_time' => $preferred_time,
        ':service' => $service,
        ':doctor' => $doctor,
        ':additional_notes' => $additional_notes
    ]);
    
    $appointment_id = $db->lastInsertId();
    
    // Send confirmation email (you'll need to implement email functionality)
    // send_appointment_confirmation_email($email, $full_name, $appointment_id);
    
    // Send admin notification
    // send_admin_notification($appointment_id);
    
    send_json_response(true, 'Appointment booked successfully! We will contact you shortly to confirm.', [
        'appointment_id' => $appointment_id
    ]);
    
} catch (PDOException $e) {
    error_log("Appointment Error: " . $e->getMessage());
    send_json_response(false, 'An error occurred while booking your appointment. Please try again.');
}

// Email function example (requires mail library like PHPMailer)
function send_appointment_confirmation_email($to_email, $name, $appointment_id) {
    $subject = "Appointment Confirmation - Radiant Beauty Aesthetic";
    $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #d4a574; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f8f5f2; }
                .footer { text-align: center; padding: 20px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Appointment Confirmation</h1>
                </div>
                <div class='content'>
                    <p>Dear $name,</p>
                    <p>Thank you for booking an appointment with Radiant Beauty Aesthetic!</p>
                    <p>Your appointment ID is: <strong>$appointment_id</strong></p>
                    <p>We will contact you shortly to confirm your appointment details.</p>
                    <p>If you have any questions, please don't hesitate to contact us.</p>
                </div>
                <div class='footer'>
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
    // For production, use PHPMailer or similar library
}
?>