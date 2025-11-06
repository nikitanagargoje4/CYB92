<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$dbname = "cybaemtech_contact_form_v2";   // âœ… DB name
$username = "cybaemtech_contact_user_v2"; // âœ… DB user
$password = "Cybaem@2025";                // âœ… DB password

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Read JSON body
$raw = file_get_contents("php://input");
$input = json_decode($raw, true);

if (!$input) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid input"]);
    exit();
}

// Map JSON fields
$name       = $input['name'] ?? '';
$email      = $input['email'] ?? '';
$phone      = $input['phone'] ?? '';
$company    = $input['company'] ?? '';
$service    = $input['service'] ?? '';
$message    = $input['message'] ?? '';
$sourcePage = $input['sourcePage'] ?? '';

// Prepare SQL insert
$stmt = $conn->prepare("INSERT INTO contact_submissions_v2 
    (full_name, email, phone, company, consultation_type, message, source_page) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $name, $email, $phone, $company, $service, $message, $sourcePage);

if ($stmt->execute()) {
    // --- EMAIL HEADERS ---
    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: CybaemTech <no-reply@cybaemtech.com>\r\n";
    $headers .= "Reply-To: info@cybaemtech.com\r\n";

    // --- Admin Notification ---
    $adminEmail   = "sujay.palande@cybaemtech.com";
    $adminSubject = "New Contact Form Submission - Cybaem Tech";
    // --- Admin Notification ---
$adminEmail   = "info@cybaemtech.com";  // changed from sujay.palande@cybaemtech.com
$adminSubject = "🚀 New Contact Form Submission - Cybaem Tech";
$adminMessage = '
<html>
<head>
  <style>
    body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:20px; }
    .container { max-width:600px; margin:auto; background:#ffffff; border-radius:12px; 
                 box-shadow:0 4px 12px rgba(0,0,0,0.08); overflow:hidden; }
    .header { background:#0f172a; padding:20px; text-align:center; }
    .header img { max-width:160px; }
    .content { padding:30px; color:#333333; }
    .content h2 { margin-top:0; color:#0f172a; font-size:22px; }
    table { width:100%; border-collapse:collapse; margin-top:20px; }
    td { padding:12px 15px; border-bottom:1px solid #eaeaea; font-size:15px; }
    td.label { font-weight:600; color:#0f172a; background:#f9fafb; width:30%; }
    td.value { color:#333; }
    .footer { background:#f9fafb; padding:15px; text-align:center; font-size:13px; color:#666; }
    .footer a { color:#0f172a; text-decoration:none; font-weight:600; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <img src="https://www.cybaemtech.com/lovable-uploads/footerlogo.png" alt="Cybaem Tech Logo" width="160" style="max-width:160px;">
    </div>
    <div class="content">
      <h2>New Contact Submission</h2>
      <table>
        <tr><td class="label">Name</td><td class="value">' . htmlspecialchars($name) . '</td></tr>
        <tr><td class="label">Email</td><td class="value">' . htmlspecialchars($email) . '</td></tr>
        <tr><td class="label">Phone</td><td class="value">' . htmlspecialchars($phone) . '</td></tr>
        <tr><td class="label">Company</td><td class="value">' . htmlspecialchars($company) . '</td></tr>
        <tr><td class="label">Service</td><td class="value">' . htmlspecialchars($service) . '</td></tr>
        <tr><td class="label">Message</td><td class="value">' . nl2br(htmlspecialchars($message)) . '</td></tr>
        <tr><td class="label">Source Page</td><td class="value">' . htmlspecialchars($sourcePage) . '</td></tr>
      </table>
    </div>
    <div class="footer">
      © ' . date("Y") . ' <a href="https://www.cybaemtech.com">Cybaem Tech</a> — All Rights Reserved
    </div>
  </div>
</body>
</html>';



    // --- User Thank You ---
    $userSubject = "Thank You for Contacting Cybaem Tech";
    $userMessage = '
    <html>
    <head>
      <style>
        body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:20px; }
        .container { max-width:600px; margin:auto; background:#ffffff; border-radius:12px; 
                     box-shadow:0 4px 12px rgba(0,0,0,0.1); overflow:hidden; }
        .header { background:#0f172a; padding:20px; text-align:center; }
        .header img { max-width:160px; }
        .content { padding:30px; color:#333333; text-align:center; }
        .content h2 { margin-top:0; color:#0f172a; }
        .btn { display:inline-block; margin-top:20px; padding:12px 24px; background:#0f172a; 
               color:#fff; text-decoration:none; border-radius:8px; font-weight:bold; }
        .footer { background:#f1f5f9; padding:15px; text-align:center; font-size:13px; color:#666; }
        .footer a { color:#0f172a; text-decoration:none; font-weight:600; }
      </style>
    </head>
    <body>
      <div class="container">
        <div class="header">
          <img src="https://www.cybaemtech.com/lovable-uploads/footerlogo.png" alt="Cybaem Tech Logo" width="160" style="max-width:160px;">
        </div>
        <div class="content">
          <h2>Thank You, ' . htmlspecialchars($name) . '!</h2>
          <p>We have received your inquiry and our team will get back to you shortly.</p>
          <p>Meanwhile, feel free to explore our website for services & solutions.</p>
          <a href="https://www.cybaemtech.com" class="btn">Visit Our Website</a>
        </div>
        <div class="footer">
          You receiving this email because you reached out to <a href="https://www.cybaemtech.com">Cybaem Tech</a>.<br>
           ' . date("Y") . ' Cybaem Tech. All Rights Reserved.
        </div>
      </div>
    </body>
    </html>';

    // --- Send Emails ---
    @mail($adminEmail, $adminSubject, $adminMessage, $headers); // send to you
    @mail($email, $userSubject, $userMessage, $headers);        // send to user

    echo json_encode(["success" => true, "message" => "Contact saved & styled emails sent"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Database error: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
