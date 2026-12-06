<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
        }
        td {
            border: 1px solid #000;
            padding: 8px;
        }
    </style>
</head>
<body>
    <?php
        $name = "Muhammad Faizzudin bin Fariq";
        $matric_number = "AI240090";
        $course = "Bachelor of Computer Science (Software Engineering) with Honours";
        $year_of_study = "Year 3";
        $address = "Parit Raja, Batu Pahat, Johor";
    ?>

    <table>
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo htmlspecialchars($name); ?></td>
        </tr>
        <tr>
            <td><strong>Matric number</strong></td>
            <td><?php echo htmlspecialchars($matric_number); ?></td>
        </tr>
        <tr>
            <td><strong>Course</strong></td>
            <td><?php echo htmlspecialchars($course); ?></td>
        </tr>
        <tr>
            <td><strong>Year of study</strong></td>
            <td><?php echo htmlspecialchars($year_of_study); ?></td>
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo htmlspecialchars($address); ?></td>
        </tr>
    </table>
</body>
</html>