<?php
$json_data = file_get_contents('sub.json');
$data = json_decode($json_data, true);
$students = $data['students'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
</head>
<body>

    <h2> Student Records</h2>
    <a href="sched.php"> View Class Schedule →</a>

    <table>
        <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Year Level</th>
        </tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= $s['name'] ?></td>
            <td><?= $s['course'] ?></td>
            <td><?= $s['year'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
