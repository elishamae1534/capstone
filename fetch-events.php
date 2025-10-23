<?php
require_once 'db.php';

$sql = "SELECT id, title, note, start, end, reminder_minutes FROM events";
$result = $conn->query($sql);

$events = [];
while ($row = $result->fetch_assoc()) {
    $eventClass = strpos($row['title'], 'Appointment:') === 0 ? 'appointment' : '';
    $events[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'start' => $row['start'],
        'end'   => $row['end'],
        'allDay' => false,
        'className' => $eventClass,
        'extendedProps' => [
            'note' => $row['note'],
            'reminder_minutes' => $row['reminder_minutes']
        ]
    ];
}

header('Content-Type: application/json');
echo json_encode($events);