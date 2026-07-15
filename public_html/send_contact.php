<?php
// GoDaddy SMTP Contact Form Handler
// Prevents direct access to this file
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit;
}

// Configuration - REPLACE WITH YOUR ACTUAL EMAIL
$to_email = "immanuel@immanuelmanohar.com"; // Your email address
$from_name = "Dr. Immanuelle Manohar Website"; // Name that appears as sender

// Sanitize and validate input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Get form data
$name = clean_input($_POST['name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$organization = clean_input($_POST['organization'] ?? 'N/A');
$subject_type = clean_input($_POST['subject'] ?? 'General Inquiry');
$timeline = clean_input($_POST['timeline'] ?? 'N/A');
$message = clean_input($_POST['message'] ?? '');

// Validate required fields
$errors = [];

if (empty($name)) {
    $errors[] = "Name is required";
}

if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if (empty($message)) {
    $errors[] = "Message is required";
}

// If there are validation errors
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'errors' => $errors
    ]);
    exit;
}

// Convert subject type to readable format
$subject_map = [
    'research' => 'Research Collaboration',
    'consulting' => 'Consulting Inquiry',
    'development' => 'Technology Development',
    'teaching' => 'Teaching/Academic',
    'student' => 'Student Inquiry',
    'other' => 'General Inquiry'
];
$subject_readable = $subject_map[$subject_type] ?? $subject_type;

// Email subject
$email_subject = "Contact Form: $subject_readable - From $name";

// Email body
$email_body = "You have received a new message from your website contact form.\n\n";
$email_body .= "Contact Details:\n";
$email_body .= "================\n";
$email_body .= "Name: $name\n";
$email_body .= "Email: $email\n";
$email_body .= "Organization: $organization\n";
$email_body .= "Subject: $subject_readable\n";
$email_body .= "Response Timeline: $timeline\n\n";
$email_body .= "Message:\n";
$email_body .= "================\n";
$email_body .= "$message\n\n";
$email_body .= "================\n";
$email_body .= "Sent from: " . $_SERVER['HTTP_HOST'] . "\n";
$email_body .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";
$email_body .= "Timestamp: " . date('Y-m-d H:i:s') . "\n";

// Email headers for GoDaddy
$headers = [];
$headers[] = "From: $from_name <$to_email>"; // Use your domain email
$headers[] = "Reply-To: $name <$email>"; // Reply goes to the person who filled the form
$headers[] = "X-Mailer: PHP/" . phpversion();
$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-Type: text/plain; charset=UTF-8";

// GoDaddy mail() function (uses their SMTP automatically)
$mail_sent = mail($to_email, $email_subject, $email_body, implode("\r\n", $headers));

// Return JSON response
header('Content-Type: application/json');

if ($mail_sent) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! Dr. Immanuelle will get back to you as soon as possible.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, there was an error sending your message. Please try again or contact directly via email.'
    ]);
}
?>
