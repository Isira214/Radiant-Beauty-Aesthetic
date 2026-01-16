<?php
/**
 * Process Newsletter Subscription
 * Radiant Beauty Aesthetic
 */

require_once 'config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(false, 'Invalid request method');
}

// Get and sanitize email
$email = sanitize_input($_POST['email'] ?? '');

// Validation
if (empty($email) || !validate_email($email)) {
    send_json_response(false, 'Please provide a valid email address');
}

try {
    // Check if email already exists
    $check_stmt = $db->prepare("
        SELECT id, status FROM newsletter_subscribers WHERE email = :email
    ");
    $check_stmt->execute([':email' => $email]);
    $existing = $check_stmt->fetch();
    
    if ($existing) {
        if ($existing['status'] === 'active') {
            send_json_response(false, 'This email is already subscribed to our newsletter');
        } else {
            // Reactivate subscription
            $update_stmt = $db->prepare("
                UPDATE newsletter_subscribers 
                SET status = 'active', 
                    subscribed_at = CURRENT_TIMESTAMP,
                    unsubscribed_at = NULL
                WHERE email = :email
            ");
            $update_stmt->execute([':email' => $email]);
            
            send_welcome_email($email);
            send_json_response(true, 'Welcome back! Your subscription has been reactivated.');
        }
    } else {
        // Insert new subscription
        $stmt = $db->prepare("
            INSERT INTO newsletter_subscribers (email, status)
            VALUES (:email, 'active')
        ");
        $stmt->execute([':email' => $email]);
        
        send_welcome_email($email);
        send_json_response(true, 'Thank you for subscribing to our newsletter!');
    }
    
} catch (PDOException $e) {
    error_log("Newsletter Subscription Error: " . $e->getMessage());
    send_json_response(false, 'An error occurred. Please try again later.');
}

function send_welcome_email($to_email) {
    $subject = "Welcome to Radiant Beauty Newsletter!";
    $message = "
        <html>
        <head>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    line-height: 1.6;
                    margin: 0;
                    padding: 0;
                }
                .container { 
                    max-width: 600px; 
                    margin: 0 auto; 
                    background: white;
                }
                .header { 
                    background: linear-gradient(135deg, #d4a574, #8b6f47);
                    color: white; 
                    padding: 40px 20px; 
                    text-align: center; 
                }
                .header h1 {
                    margin: 0;
                    font-size: 28px;
                }
                .content { 
                    padding: 40px 30px; 
                    background: #f8f5f2; 
                }
                .content h2 {
                    color: #d4a574;
                    margin-top: 0;
                }
                .benefits {
                    background: white;
                    padding: 20px;
                    border-radius: 10px;
                    margin: 20px 0;
                }
                .benefits ul {
                    list-style: none;
                    padding: 0;
                }
                .benefits li {
                    padding: 10px 0;
                    border-bottom: 1px solid #eee;
                }
                .benefits li:before {
                    content: '✓';
                    color: #d4a574;
                    font-weight: bold;
                    margin-right: 10px;
                }
                .button { 
                    display: inline-block;
                    padding: 15px 40px;
                    background: #d4a574;
                    color: white !important;
                    text-decoration: none;
                    border-radius: 30px;
                    margin: 20px 0;
                    font-weight: bold;
                }
                .footer { 
                    text-align: center; 
                    padding: 30px 20px; 
                    color: #666; 
                    font-size: 14px;
                    background: #1a1a1a;
                    color: white;
                }
                .social-links {
                    margin: 20px 0;
                }
                .social-links a {
                    display: inline-block;
                    width: 40px;
                    height: 40px;
                    background: rgba(255,255,255,0.1);
                    border-radius: 50%;
                    margin: 0 5px;
                    text-decoration: none;
                    color: white;
                    line-height: 40px;
                }
                .unsubscribe {
                    color: #999;
                    font-size: 12px;
                    margin-top: 20px;
                }
                .unsubscribe a {
                    color: #d4a574;
                    text-decoration: none;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>✨ Welcome to Radiant Beauty! ✨</h1>
                    <p>Thank you for joining our exclusive newsletter</p>
                </div>
                <div class='content'>
                    <h2>You're Now Part of Our Beauty Community!</h2>
                    <p>Welcome to Radiant Beauty Aesthetic! We're thrilled to have you join our community of beauty enthusiasts.</p>
                    
                    <div class='benefits'>
                        <h3 style='color: #d4a574; margin-top: 0;'>As a subscriber, you'll receive:</h3>
                        <ul>
                            <li>Exclusive beauty tips and skincare advice</li>
                            <li>Early access to special promotions</li>
                            <li>Expert insights on the latest aesthetic treatments</li>
                            <li>Seasonal beauty guides and recommendations</li>
                            <li>VIP invitations to exclusive events</li>
                        </ul>
                    </div>
                    
                    <p>Stay tuned for our next newsletter featuring winter skincare essentials and special holiday offers!</p>
                    
                    <center>
                        <a href='" . SITE_URL . "' class='button'>Explore Our Services</a>
                    </center>
                </div>
                <div class='footer'>
                    <div class='social-links'>
                        <a href='#'>f</a>
                        <a href='#'>t</a>
                        <a href='#'>i</a>
                        <a href='#'>y</a>
                    </div>
                    <p><strong>Radiant Beauty Aesthetic</strong><br>
                    456 Wellness Avenue, Beauty City<br>
                    Phone: +1-555-BEAUTY | Email: info@radiantbeauty.com</p>
                    <p>&copy; 2024 Radiant Beauty Aesthetic. All rights reserved.</p>
                    <div class='unsubscribe'>
                        <p>You're receiving this email because you subscribed to our newsletter.<br>
                        <a href='" . SITE_URL . "/unsubscribe.php?email=" . urlencode($to_email) . "'>Unsubscribe</a> from our mailing list.</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_NAME . " <" . SITE_EMAIL . ">" . "\r\n";
    
    // mail($to_email, $subject, $message, $headers);
    // For production, use PHPMailer or similar SMTP library
}
?>