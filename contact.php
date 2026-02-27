<?php
/**
 * Cookie Auto Electrical - Contact Form Handler
 * This script handles both Quote Requests and Performance Consultations.
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Configuration
    $to_email = "kelvin@cookieautoelectrical.com"; // Replace with business owner's actual email
    $subject_prefix = "[Cookie Auto Electrical Website]";
    
    // Sanitization
    $name = strip_tags(trim($_POST["name"]));
    $phone = strip_tags(trim($_POST["phone"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $form_type = isset($_POST["vehicle_make"]) ? "Quote Request" : "Performance Consultation";
    
    // Build Email Body
    $message_body = "You have received a new $form_type from your website.\n\n";
    $message_body .= "Name: $name\n";
    $message_body .= "Phone: $phone\n";
    $message_body .= "Email: " . ($email ?: "Not provided") . "\n";
    
    if ($form_type == "Quote Request") {
        $make = strip_tags(trim($_POST["make"]));
        $model = strip_tags(trim($_POST["model"]));
        $year = strip_tags(trim($_POST["year"]));
        $service = strip_tags(trim($_POST["service"]));
        $desc = strip_tags(trim($_POST["description"]));
        
        $subject = "$subject_prefix New Quote Request from $name";
        $message_body .= "Vehicle: $year $make $model\n";
        $message_body .= "Service Required: $service\n";
        $message_body .= "Description: $desc\n";
    } else {
        $vehicle = strip_tags(trim($_POST["vehicle"]));
        $goals = strip_tags(trim($_POST["goals"]));
        $date = strip_tags(trim($_POST["date"]));
        
        $subject = "$subject_prefix New Performance Consultation from $name";
        $message_body .= "Vehicle: $vehicle\n";
        $message_body .= "Performance Goals: $goals\n";
        $message_body .= "Preferred Date: $date\n";
    }
    
    // Headers
    $headers = "From: webmaster@cookieautoelectrical.com\r\n";
    $headers .= "Reply-To: " . ($email ?: $phone) . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Send Email
    if (mail($to_email, $subject, $message_body, $headers)) {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Request sent successfully."]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Oops! Something went wrong and we couldn't send your message."]);
    }
} else {
    http_response_code(403);
    echo "There was a problem with your submission, please try again.";
}
?>
