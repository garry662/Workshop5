<?php require 'header.php'; ?>

<h2>Students List</h2>

<?php
$filename = __DIR__ . "/students.txt";

if (file_exists($filename)) {

    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!empty($lines)) {
        echo "<table border='1' cellpadding='8'>";
        echo "<tr>
                <th>Name</th>
                <th>Email</th>
                <th>Skills</th>
              </tr>";

        foreach ($lines as $line) {

            list($name, $email, $skills) = explode(",", $line);
            $skillsArray = explode("|", $skills);

            echo "<tr>";
            echo "<td>" . htmlspecialchars($name) . "</td>";
            echo "<td>" . htmlspecialchars($email) . "</td>";
            echo "<td><pre>";
            print_r($skillsArray);
            echo "</pre></td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No students found.</p>";
    }

} else {
    echo "<p>students.txt file not found.</p>";
}
?>

<?php require 'footer.php'; ?>
