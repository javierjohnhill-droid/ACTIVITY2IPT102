<?php
$json_data = file_get_contents('sub.json');
$data = json_decode($json_data, true);
$schedule = $data['schedule'];
?>
<!DOCTYPE html>
<html>
<head>

</head>
<body>

    <h2> Class Schedule</h2>
    <a href="student.php">← Back to Students</a>

    <table>
        <tr>
            <th>Subject Code</th>
            <th>Subject Name</th>
            <th>Day</th>
            <th>Time</th>
            <th>Room</th>
        </tr>
        <?php foreach ($schedule as $s): ?>
        <tr>
            <td><?= $s['code'] ?></td>
            <td><?= $s['subject'] ?></td>
            <td><?= $s['day'] ?></td>
            <td><?= $s['time'] ?></td>
            <td><?= $s['room'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
