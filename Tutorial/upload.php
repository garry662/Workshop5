<?php include "header.php"; ?>

<?php

function uploadPortfolioFile($file) {

    $allowedTypes = ["application/pdf", "image/png", "image/jpeg"];
    $maxSize = 2 * 1024 * 1024;
    $uploadDir = __DIR__ . "/uploads/";

    if ($file["error"] !== 0) {
        return "File upload error";
    }

    if (!in_array($file["type"], $allowedTypes)) {
        return "Invalid file format";
    }

    if ($file["size"] > $maxSize) {
        return "File size exceeds 2MB";
    }

    if (!is_dir($uploadDir)) {
        return "Upload directory not found";
    }

    $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $newName = "portfolio_" . time();
    $newName = str_replace(" ", "_", $newName);
    $newFileName = $newName . "." . $extension;

    $destination = $uploadDir . $newFileName;

    if (move_uploaded_file($file["tmp_name"], $destination)) {
        return $newFileName;
    }

    return "Unable to save file";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["upload"])) {

    if (!isset($_FILES["portfoliofile"])) {
        echo "No file selected";
    } else {
        $result = uploadPortfolioFile($_FILES["portfoliofile"]);

        if (str_contains($result, ".")) {
            echo "<h3>File uploaded successfully: $result</h3>";
        } else {
            echo "<h3 style='color:red;'>$result</h3>";
        }
    }
}
?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="portfoliofile" accept=".png,.jpg,.pdf" required>
    <button type="submit" name="upload">Upload</button>
</form>

<?php include "footer.php"; ?>
