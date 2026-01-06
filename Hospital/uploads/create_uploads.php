$folders = ['patient_photos', 'medical_reports', 'prescriptions'];
foreach ($folders as $folder) {
    $path = __DIR__ . "/uploads/$folder";
    if (!file_exists($path)) {
        mkdir($path, 0775, true);
        echo "Created folder: $folder<br>";
    }
}
