<?php
date_default_timezone_set('Asia/Dhaka');
$conn = new mysqli("localhost", "root", "", "campus_db");

if ($conn->connect_error) {
    die("<div class='msg-error'>Database connection failed!</div>");
}

$student_name = $conn->real_escape_string($_POST['student_name']);
$email = $conn->real_escape_string($_POST['email']);
$room_name = $conn->real_escape_string($_POST['room_name']);
$class_time = $conn->real_escape_string($_POST['class_time']);

// Check 10-minute rule
$now = time();
$target_time = strtotime(date('Y-m-d') . ' ' . $class_time);
$diff_minutes = ($target_time - $now) / 60;

if ($diff_minutes > 10) {
    die("<div class='msg-error'>Booking rejected! You can only book within 10 minutes before class starts.</div>");
}
if ($diff_minutes < -5) {
    die("<div class='msg-error'>Invalid time! Selected class time has already passed.</div>");
}

// Check if room is already Pending or Approved
$check = $conn->query("SELECT id FROM room_bookings WHERE room_name='$room_name' AND status IN ('Pending', 'Approved')");
if ($check->num_rows > 0) {
    die("<div class='msg-error'>This room is already booked or pending approval!</div>");
}

$sql = "INSERT INTO room_bookings (student_name, email, room_name, class_time, status) 
        VALUES ('$student_name', '$email', '$room_name', '$class_time', 'Pending')";

if ($conn->query($sql) === TRUE) {
    echo "<div class='msg-success'>Booking requested! Waiting for Admin approval.</div>";
} else {
    echo "<div class='msg-error'>Error saving request!</div>";
}

$conn->close();
?>