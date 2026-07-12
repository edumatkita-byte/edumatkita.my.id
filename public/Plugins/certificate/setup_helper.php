<?php

/**
 * Setup Helper Script
 * Jalankan helper ini untuk mempercepat setup
 */

echo "========================================\n";
echo "Certificate Plugin - Setup Helper\n";
echo "========================================\n\n";

// Check 1: Database Migration
echo "1. Checking Database Migration...\n";
if (file_exists(database_path('migrations/2026_05_27_create_certificates_table.php'))) {
    echo "   ✓ Migration file exists\n";
    echo "   ℹ Run: php artisan migrate\n\n";
} else {
    echo "   ✗ Migration file not found\n\n";
}

// Check 2: Model
echo "2. Checking Certificate Model...\n";
if (file_exists(app_path('Certificate.php'))) {
    echo "   ✓ Certificate model exists\n\n";
} else {
    echo "   ✗ Certificate model not found\n\n";
}

// Check 3: Plugin Files
echo "3. Checking Plugin Files...\n";
$pluginFiles = [
    'public/Plugins/certificate/src/CertificateController.php',
    'public/Plugins/certificate/src/CertificateService.php',
    'public/Plugins/certificate/views/index.blade.php',
    'public/Plugins/certificate/views/show.blade.php',
    'public/Plugins/certificate/views/verify.blade.php',
];

$allExists = true;
foreach ($pluginFiles as $file) {
    if (file_exists(base_path($file))) {
        echo "   ✓ " . basename($file) . "\n";
    } else {
        echo "   ✗ " . $file . " - NOT FOUND\n";
        $allExists = false;
    }
}
echo "\n";

// Check 4: User Model Certificate Relationship
echo "4. Checking User Model Relationship...\n";
$userModelContent = file_get_contents(app_path('User.php'));
if (strpos($userModelContent, 'certificates()') !== false) {
    echo "   ✓ Certificate relationship exists in User model\n\n";
} else {
    echo "   ⚠ Certificate relationship NOT FOUND in User model\n";
    echo "   ℹ Add this to app/User.php:\n";
    echo "   \$this->hasMany(Certificate::class);\n\n";
}

// Check 5: Storage Directory
echo "5. Checking Storage Directory...\n";
$storageDir = storage_path('app/public/certificates');
if (is_dir($storageDir)) {
    echo "   ✓ Storage directory exists\n";
    if (is_writable($storageDir)) {
        echo "   ✓ Directory is writable\n\n";
    } else {
        echo "   ⚠ Directory is NOT writable\n";
        echo "   ℹ Run: chmod -R 755 " . $storageDir . "\n\n";
    }
} else {
    echo "   ⚠ Storage directory NOT found\n";
    echo "   ℹ Run: mkdir -p " . $storageDir . "\n";
    echo "   ℹ Run: php artisan storage:link\n\n";
}

// Check 6: DomPDF Package
echo "6. Checking barryvdh/laravel-dompdf Package...\n";
if (class_exists('Barryvdh\DomPDF\Facade')) {
    echo "   ✓ DomPDF package is installed\n\n";
} else {
    echo "   ⚠ DomPDF package NOT found\n";
    echo "   ℹ Install: composer require barryvdh/laravel-dompdf\n\n";
}

// Summary
echo "========================================\n";
echo "Setup Summary\n";
echo "========================================\n";

if ($allExists) {
    echo "✓ All plugin files found\n";
    echo "\nNext Steps:\n";
    echo "1. php artisan migrate\n";
    echo "2. Update app/User.php (add certificates relationship)\n";
    echo "3. Update routes/web.php (add certificate routes)\n";
    echo "4. Update app/Http/Controllers/CourseController.php\n";
    echo "5. composer dump-autoload\n";
    echo "6. php artisan cache:clear && php artisan route:clear\n";
} else {
    echo "✗ Some plugin files are missing\n";
    echo "\nPlease ensure all files are in place.\n";
}

echo "\nFor more help, read: public/Plugins/certificate/README.md\n";
echo "========================================\n";

?>
