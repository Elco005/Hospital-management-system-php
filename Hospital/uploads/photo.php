$targetDir = "uploads/patient_photos/";
$targetFile = $targetDir . basename($_FILES["photo"]["name"]);

if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
    echo "Profile picture uploaded successfully!";
} else {
    echo "Upload failed!";
}
