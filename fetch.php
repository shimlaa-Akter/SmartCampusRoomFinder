<?php
$conn = new mysqli("localhost", "root", "", "campus_db");
$type = $_GET['type'] ?? 'rooms';

if ($type === 'rooms') {
    $all_rooms = [
        "Room 301 (CSE Lab)",
        "Room 405 (Seminar Hall)",
        "Room 202 (Smart Classroom)",
        "Room 501 (AI & IoT Lab)"
    ];

    foreach ($all_rooms as $room) {
        $res = $conn->query("SELECT status, class_time FROM room_bookings WHERE room_name='$room' AND status IN ('Pending', 'Approved') ORDER BY id DESC LIMIT 1");
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            if ($row['status'] === 'Approved') {
                echo "<div class='room-card'><h3>$room</h3><span class='badge-booked'>Booked ({$row['class_time']})</span></div>";
            } else {
                echo "<div class='room-card'><h3>$room</h3><span class='badge-pending'>Pending Approval</span></div>";
            }
        } else {
            echo "<div class='room-card'><h3>$room</h3><span class='badge-free'>Available (Free)</span></div>";
        }
    }
} else {
    $res = $conn->query("SELECT * FROM room_bookings ORDER BY id DESC");
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $id = $row['id'];
            $status = $row['status'];
            $badge = $status === 'Approved' ? 'badge-booked' : ($status === 'Pending' ? 'badge-pending' : 'badge-free');
            
            $actions = "";
            if ($status === 'Pending') {
                $actions = "<button class='btn-approve' onclick='adminAction($id, \"Approved\")'>Approve</button>
                            <button class='btn-cancel' onclick='adminAction($id, \"Cancelled\")'>Cancel</button>";
            } elseif ($status === 'Approved') {
                $actions = "<button class='btn-cancel' onclick='adminAction($id, \"Cancelled\")'>Cancel (No-Show)</button>";
            } else {
                $actions = "<span style='color:#64748b; font-size:12px;'>Closed</span>";
            }

            echo "<tr>
                    <td>{$row['student_name']}<br><small style='color:#64748b;'>{$row['email']}</small></td>
                    <td>{$row['room_name']}</td>
                    <td>{$row['class_time']}</td>
                    <td><span class='$badge'>$status</span></td>
                    <td>$actions</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5' style='text-align:center; color:#64748b;'>No booking requests yet</td></tr>";
    }
}
$conn->close();
?>