<?php
$imageSelectionPopup = true;
$convertScript = '/srv/scripts/convert_img_to_png.sh';
$resizeScript  = '/srv/scripts/resize_image_by_height.sh';
$convertOutDir = 'interior';
$resizeOutDir  = 'interior';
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
                    $message .= "<br>✅ Converted to PNG $escapedDst";
                    // Use output file path from script if needed
                    $convertedName = basename($destPath, '.' . $extension) . '.png';
                    $convertedPath = "$convertOutDir/$convertedName";

                    // Resize PNG
                    $escapedResizeSrc = escapeshellarg($convertedPath);
                    $escapedResizeDst = escapeshellarg($resizeOutDir);
                    exec("$resizeScript $escapedResizeSrc $escapedResizeDst 2>&1", $out2, $code2);

                    $message .= $code2 === 0 ? "<br>✅ Resized successfully $escapedResizeDst" : "<br>❌ Resize failed ($code2 $out2[0])";
                } else {
                    $message .= "<br>❌ Conversion failed   ($code1 $out1[0])";
                }
            } else {
                $message = "❌ Failed to move uploaded file ($code1)";
            }
        } else {
            $message = "❌ Only PNG, JPG, JPEG, and WEBP files are allowed.";
        }
    }
}

// Image listing
function listImages($dir, $label, $imageSelectionPopup) {
    $files = glob("$dir/*.png");
    echo "<h2>$label</h2>";

    echo "<form action='' method='post' enctype='multipart/form-data'>
        <input type='hidden' name='upload_target' value='$dir'>
        <input type='file' name='uploaded_image' accept='.png,.jpg,.jpeg,.webp' required>
        <button type='submit'>Upload to $label</button>
    </form>";

    echo "<div class='gallery'>";
    foreach ($files as $file) {
        $safePath = htmlspecialchars($file);
        $target = $imageSelectionPopup ? "window.open('$safePath', '_blank', 'height=750'); return false;" : "";
        echo "<img src=\"$safePath\" alt=\"Image\" class=\"gallery-img\" data-full=\"$safePath\">";

    }
    echo "</div><hr>";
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

<?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>

<?php
listImages('interior', 'Interior', $imageSelectionPopup);
listImages('exterior', 'Exterior', $imageSelectionPopup);
?>

<!-- Modal Viewer -->
<div id="imageModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0;
     background: rgba(0,0,0,0.85); justify-content:center; align-items:center; z-index:1000;">
    <img id="modalImg" src="" style="max-height:90%; max-width:90%;">
</div>

<script>
let images = [];
let currentIndex = -1;

document.querySelectorAll('.gallery-img').forEach((img, index) => {
    images.push(img);
    img.addEventListener('click', () => {
        showImage(index);
    });
});

function showImage(index) {
    currentIndex = index;
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImg');
    modalImg.src = images[currentIndex].dataset.full;
    modal.style.display = 'flex';
}

function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
    currentIndex = -1;
}

document.getElementById('imageModal').addEventListener('click', closeModal);

document.addEventListener('keydown', (e) => {
    if (currentIndex === -1) return;

    if (e.key === 'ArrowLeft') {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        showImage(currentIndex);
    } else if (e.key === 'ArrowRight') {
        currentIndex = (currentIndex + 1) % images.length;
        showImage(currentIndex);
    } else if (e.key === 'Escape') {
        closeModal();
    }
});
</script>

</body>
</html>
