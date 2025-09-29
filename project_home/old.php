<?php
$imageSelectionPopup = true; // Change to false to open images in the same window


$convertScript = '/srv/scripts/convert_img_to_png.sh';
$resizeScript  = '/srv/scripts/resize_image_by_height.sh';
$convertOutDir = '/srv/converted';
$resizeOutDir  = '/srv/resized';
$message = "";

// Upload handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uploaded_image']) && isset($_POST['upload_target'])) {
    $targetDir = rtrim($_POST['upload_target'], '/') . '/';
    if (is_dir($targetDir) && is_uploaded_file($_FILES['uploaded_image']['tmp_name'])) {
        $filename = basename($_FILES['uploaded_image']['name']);
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($extension, ['png', 'webp', 'jpg', 'jpeg'])) {
            $destPath = $targetDir . $filename;
            if (move_uploaded_file($_FILES['uploaded_image']['tmp_name'], $destPath)) {
                $message = "✅ Image uploaded to $targetDir";

                // Convert to PNG
                $escapedSrc = escapeshellarg($destPath);
                $escapedDst = escapeshellarg($convertOutDir);
                exec("$convertScript $escapedSrc $escapedDst 2>&1", $out1, $code1);

                if ($code1 === 0) {
                    $message .= "<br>✅ Converted to PNG.";
                    // Use output file path from script if needed
                    $convertedName = basename($destPath, '.' . $extension) . '.png';
                    $convertedPath = "$convertOutDir/$convertedName";

                    // Resize PNG
                    $escapedResizeSrc = escapeshellarg($convertedPath);
                    $escapedResizeDst = escapeshellarg($resizeOutDir);
                    exec("$resizeScript $escapedResizeSrc $escapedResizeDst 2>&1", $out2, $code2);

                    $message .= $code2 === 0 ? "<br>✅ Resized successfully." : "<br>❌ Resize failed.";
                } else {
                    $message .= "<br>❌ Conversion failed.";
                }
            } else {
                $message = "❌ Failed to move uploaded file.";
            }
        } else {
            $message = "❌ Only PNG, JPG, JPEG, and WEBP files are allowed.";
        }
    }
}

function listImages($dir, $label, $imageSelectionPopup) {
    $files = glob("$dir/*.png");
    echo "<h2>$label</h2>";

    echo "<form action='' method='post' enctype='multipart/form-data'>
        <input type='hidden' name='upload_target' value='$dir'>
        <input type='file' name='uploaded_image' accept='image/png' required>
        <button type='submit'>Upload to $label</button>
    </form>";

    echo "<div class='gallery'>";
    foreach ($files as $file) {
        $safePath = htmlspecialchars($file);
        $target = $imageSelectionPopup ? "window.open('$safePath', '_blank', 'height=750'); return false;" : "";
        echo "<a href=\"$safePath\" onclick=\"$target\"><img src=\"$safePath\" alt=\"Image\"></a>";
    }
    echo "</div><hr>";
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uploaded_image']) && isset($_POST['upload_target'])) {
    $targetDir = rtrim($_POST['upload_target'], '/') . '/';
    if (is_dir($targetDir) && is_uploaded_file($_FILES['uploaded_image']['tmp_name'])) {
        $filename = basename($_FILES['uploaded_image']['name']);
        if (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) === 'png') {
            move_uploaded_file($_FILES['uploaded_image']['tmp_name'], $targetDir . $filename);
            echo "<p style='color: green;'>Image uploaded successfully to $targetDir</p>";
        } else {
            echo "<p style='color: red;'>Only PNG files are allowed.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Home Project Images</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h2 {
            border-bottom: 2px solid #ccc;
            padding-bottom: 5px;
        }
        .gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }
        .gallery img {
            max-width: 250px;
            height: auto;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: white;
            padding: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        form {
            margin: 10px 0 20px;
        }
    </style>
</head>
<body>

<h1>🏡 My Home Project - Image Gallery</h1>

<?php
listImages('interior', 'Interior', $imageSelectionPopup);
listImages('exterior', 'Exterior', $imageSelectionPopup);
?>

</body>
</html>
