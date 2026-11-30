<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php
        $name = "NurulHuda Afiqah Binti Elmy";
        $matric = "CI250050";
        $course = "Bachelor of Computer Science (Web Technology) with Honours";
        $yearOfStudy = "Year 2";
        $address = "Kuala Lumpur, Malaysia";
    ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo htmlspecialchars($name); ?></td>
        </tr>
        <tr>
            <td><strong>Matric Number</strong></td>
            <td><?php echo htmlspecialchars($matric); ?></td>
        </tr>
        <tr>
            <td><strong>Course</strong></td>
            <td><?php echo htmlspecialchars($course); ?></td>
        </tr>
        <tr>
            <td><strong>Year of Study</strong></td>
            <td><?php echo htmlspecialchars($yearOfStudy); ?></td>
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo htmlspecialchars($address); ?></td>
        </tr>
    </table>
</body>
</html>