<?php
// PHP Contact Form - Direct Email to Gmail
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Form data collection
    $name = strip_tags(trim($_POST["name"]));
    $email = strip_tags(trim($_POST["email"]));
    $phone = strip_tags(trim($_POST["phone"]));
    $trip_type = strip_tags(trim($_POST["trip-type"]));
    $destination = strip_tags(trim($_POST["destination"]));
    $travel_dates = strip_tags(trim($_POST["travel-dates"]));
    $budget = strip_tags(trim($_POST["budget"]));
    $message = strip_tags(trim($_POST["message"]));
    $how_heard = strip_tags(trim($_POST["how-heard"]));
    
    // Validation
    if (empty($name) || empty($email) || empty($trip_type) || empty($message)) {
        echo json_encode(["success" => false, "message" => "Please fill in all required fields"]);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Please enter a valid email address"]);
        exit;
    }
    
    // Email details
    $to = "letravelsllc@gmail.com";
    $subject = "New Contact Form - " . $name;
    
    // Email body in Urdu/English mix
    $email_body = "
    <html>
    <head>
        <title>Contact Form Submission</title>
    </head>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
            <h2 style='color: #2c3e50; text-align: center;'>🌍 L & E Travels - New Contact Form</h2>
            <hr style='border: 1px solid #3498db; margin: 20px 0;'>
            
            <div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>
                <strong>👤 Name:</strong> $name<br>
                <strong>📧 Email:</strong> $email<br>
                <strong>📱 Phone:</strong> $phone<br>
                <strong>🎯 Trip Type:</strong> $trip_type<br>
                <strong>🏝️ Destination:</strong> $destination<br>
                <strong>📅 Travel Dates:</strong> $travel_dates<br>
                <strong>💰 Budget:</strong> $budget<br>
                <strong>💬 Message:</strong><br>
                <div style='background: white; padding: 10px; border-left: 4px solid #3498db; margin: 10px 0;'>$message</div>
                <strong>🔍 How Heard:</strong> $how_heard
            </div>
            
            <hr style='border: 1px solid #3498db; margin: 20px 0;'>
            <p style='text-align: center; color: #6c757d; font-size: 12px;'>
                This message was sent from L & E Travels website<br>
                Date: " . date("Y-m-d H:i:s") . "
            </p>
        </div>
    </body>
    </html>";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: L & E Travels Website <website@letravelsllc.com>" . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";
    
    // Send email
    if (mail($to, $subject, $email_body, $headers)) {
        echo json_encode([
            "success" => true, 
            "message" => "Thank you! Your message has been sent to our Gmail inbox. We will respond within 24 hours."
        ]);
    } else {
        echo json_encode([
            "success" => false, 
            "message" => "Sorry! There was an issue sending your message. Please try again."
        ]);
    }
    
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
}
?>
