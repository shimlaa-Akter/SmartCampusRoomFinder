<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$conn = new mysqli("localhost", "root", "", "campus_db");

$id = (int)$_POST['id'];
$action = $conn->real_escape_string($_POST['action']);

$res = $conn->query("SELECT * FROM room_bookings WHERE id=$id");
$booking = $res->fetch_assoc();

$conn->query("UPDATE room_bookings SET status='$action' WHERE id=$id");

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'Shimla.a@uttarauniversity.edu.bd';
    $mail->Password   = 'mopxrroetpdmczue';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('Shimla.a@uttarauniversity.edu.bd', 'SmartCampusRoomFinder Admin');
    $mail->addAddress($booking['email'], $booking['student_name']);

    $mail->isHTML(true);
    if ($action === 'Approved') {
        $mail->Subject = 'Room Booking Approved - ' . $booking['room_name'];
        $mail->Body    = "Hello <b>{$booking['student_name']}</b>,<br>Admin has <b>APPROVED</b> your booking for <b>{$booking['room_name']}</b> at <b>{$booking['class_time']}</b>. Please start your class on time.";
    } else {
        $mail->Subject = 'Room Booking Cancelled - ' . $booking['room_name'];
        $mail->Body    = "Hello <b>{$booking['student_name']}</b>,<br>Your booking for <b>{$booking['room_name']}</b> was <b>CANCELLED</b> by Admin (No-Show / Unavailable).";
    }

    $mail->send();
    echo "<div class='msg-success'>Booking marked as $action & email sent!</div>";
} catch (Exception $e) {
    echo "<div class='msg-success'>Booking marked as $action (Email failed: {$mail->ErrorInfo})</div>";
}

$conn->close();
?>