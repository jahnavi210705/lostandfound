<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendLostSubmissionEmail($email, $name, $item, $category, $location, $date, $description) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'lostandfound.college@gmail.com';    // SMTP email
        $mail->Password = 'slco tdgf uhjj jsgd';                 // SMTP app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('lostandfound.college@gmail.com', 'Lost & Found Admin');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Lost Item Submission Confirmation: $item";
        $mail->Body = "
            <p>Dear $name,</p>
            <p>Thank you for reporting your lost item <strong>$item</strong> under category <strong>$category</strong>.</p>
            <p>Location: $location</p>
            <p>Date Lost: $date</p>
            <p>Description: $description</p>
            <p>We will notify you if a match is found.</p>
            <br><p>Regards,<br>Lost & Found Team</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Lost submission email failed: " . $mail->ErrorInfo);
        return false;
    }
}

function sendFoundSubmissionEmailToAdmin($foundData) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'lostandfound.college@gmail.com';
        $mail->Password = 'slco tdgf uhjj jsgd';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('lostandfound.college@gmail.com', 'Lost & Found System');
        $mail->addAddress('ratnapradeepthi@gmail.com', 'Admin'); // Admin email

        $mail->isHTML(true);
        $mail->Subject = "New Found Item Submitted";

        $mail->Body = "
            <h3>New Found Item Reported</h3>
            <p><strong>Name:</strong> {$foundData['name']} ({$foundData['role']})</p>
            <p><strong>Item:</strong> {$foundData['item_name']}</p>
            <p><strong>Location Found:</strong> {$foundData['location']}</p>
            <p><strong>Date Found:</strong> {$foundData['date_found']}</p>
            <p><strong>Description:</strong> {$foundData['description']}</p>
            <p><strong>Contact Email:</strong> {$foundData['email']}</p>
            <p><strong>Phone:</strong> {$foundData['phone']}</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Found submission email to admin failed: " . $mail->ErrorInfo);
        return false;
    }
}

function sendThankYouEmailToFounder($email, $name, $item) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'lostandfound.college@gmail.com';
        $mail->Password = 'slco tdgf uhjj jsgd'; // Use your actual app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('lostandfound.college@gmail.com', 'Lost & Found Team');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Thank You for Reporting a Found Item";
        $mail->Body = "
            <p>Dear <strong>$name</strong>,</p>
            <p>Thank you for reporting the found item: <strong>$item</strong>.</p>
            <p>Your honesty helps others recover their lost belongings. We truly appreciate your kindness!</p>
            <br><p>- Lost & Found Team</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Thank you email to founder failed: " . $mail->ErrorInfo);
        return false;
    }
}

function sendMatchAlertToUser($email, $name, $item, $location, $date, $description, $category) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'lostandfound.college@gmail.com';
        $mail->Password = 'slco tdgf uhjj jsgd'; // Use your actual app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('lostandfound.college@gmail.com', 'Lost & Found Admin');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Match Found for Your Lost Item ($item)";
        $mail->Body = "
            <p>Dear $name,</p>
            <p>We have found a possible match for your lost item:</p>
            <ul>
              <li><strong>Item:</strong> $item</li>
              <li><strong>Location:</strong> $location</li>
              <li><strong>Date:</strong> $date</li>
              <li><strong>Description:</strong> $description</li>
              <li><strong>Category:</strong> $category</li>
            </ul>
            <p>Please collect it from the HOD office.</p>
            <br><p>Regards,<br>Lost & Found Team</p>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Match alert email failed: " . $mail->ErrorInfo);
        return false;
    }
}
