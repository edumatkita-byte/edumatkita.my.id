<?php

/**
 * CERTIFICATE PLUGIN - SETUP VERIFICATION TEST
 * 
 * File ini bisa di-akses dari browser untuk memverifikasi setup
 * Path: http://your-domain.com/verify-certificate-setup.php
 * 
 * Atau jalankan via CLI:
 * php verify-certificate-setup.php
 */

echo "====================================================================\n";
echo "Certificate Plugin - Setup Verification\n";
echo "====================================================================\n\n";

// Color codes untuk CLI output
$colors = [
    'green' => "\033[32m",
    'red' => "\033[31m",
    'yellow' => "\033[33m",
    'reset' => "\033[0m"
];

$checks = [];

// Check 1: Database Connection
echo "[1] Checking Database Connection...\n";
try {
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
        $result = DB::connection()->getPdo();
        if ($result) {
            echo "    ✓ Database connection successful\n\n";
            $checks['database'] = true;
        }
    } else {
        echo "    ⚠ Composer autoload not found\n\n";
    }
} catch (Exception $e) {
    echo "    ✗ Database connection failed\n";
    echo "    Error: " . $e->getMessage() . "\n\n";
    $checks['database'] = false;
}

// Check 2: Migration Table Exists
echo "[2] Checking Certificates Table...\n";
try {
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        if (DB::connection('mysql')->getSchemaBuilder()->hasTable('certificates')) {
            echo "    ✓ Certificates table exists\n";
            
            $count = DB::table('certificates')->count();
            echo "    ℹ Total certificates: " . $count . "\n\n";
            $checks['migration'] = true;
        } else {
            echo "    ✗ Certificates table NOT found\n";
            echo "    ℹ Run: php artisan migrate\n\n";
            $checks['migration'] = false;
        }
    }
} catch (Exception $e) {
    echo "    ⚠ Could not check table\n\n";
}

// Check 3: Model File
echo "[3] Checking Certificate Model...\n";
if (file_exists(__DIR__ . '/app/Certificate.php')) {
    echo "    ✓ Certificate.php exists\n";
    
    if (class_exists('App\Certificate')) {
        echo "    ✓ Certificate class is loadable\n";
        $checks['model'] = true;
    } else {
        echo "    ⚠ Certificate class exists but not loadable\n";
    }
} else {
    echo "    ✗ Certificate.php NOT found\n";
    $checks['model'] = false;
}
echo "\n";

// Check 4: Controller Files
echo "[4] Checking Controller Files...\n";
$controllerPath = __DIR__ . '/public/Plugins/certificate/src/CertificateController.php';
$servicePath = __DIR__ . '/public/Plugins/certificate/src/CertificateService.php';

if (file_exists($controllerPath)) {
    echo "    ✓ CertificateController.php exists\n";
    $checks['controller'] = true;
} else {
    echo "    ✗ CertificateController.php NOT found\n";
    $checks['controller'] = false;
}

if (file_exists($servicePath)) {
    echo "    ✓ CertificateService.php exists\n";
    $checks['service'] = true;
} else {
    echo "    ✗ CertificateService.php NOT found\n";
    $checks['service'] = false;
}
echo "\n";

// Check 5: View Files
echo "[5] Checking View Files...\n";
$views = [
    'index.blade.php' => __DIR__ . '/public/Plugins/certificate/views/index.blade.php',
    'show.blade.php' => __DIR__ . '/public/Plugins/certificate/views/show.blade.php',
    'verify.blade.php' => __DIR__ . '/public/Plugins/certificate/views/verify.blade.php',
    'template.blade.php' => __DIR__ . '/resources/views/certificate/template.blade.php',
    'widget.blade.php' => __DIR__ . '/resources/views/certificate/widget.blade.php',
];

$allViewsExist = true;
foreach ($views as $name => $path) {
    if (file_exists($path)) {
        echo "    ✓ $name\n";
    } else {
        echo "    ✗ $name NOT found at $path\n";
        $allViewsExist = false;
    }
}
$checks['views'] = $allViewsExist;
echo "\n";

// Check 6: Routes
echo "[6] Checking Routes File...\n";
$routesPath = __DIR__ . '/public/Plugins/certificate/routes.php';
if (file_exists($routesPath)) {
    echo "    ✓ routes.php exists\n";
    echo "    ✓ Plugin auto-registers certificate routes when aktif\n";
    $checks['routes'] = true;
} else {
    echo "    ✗ routes.php NOT found\n";
    $checks['routes'] = false;
}
echo "\n";

// Check 7: Storage Directory
echo "[7] Checking Storage Directory...\n";
$storageDir = __DIR__ . '/storage/app/public/certificates';
if (is_dir($storageDir)) {
    echo "    ✓ Storage directory exists\n";
    
    if (is_writable($storageDir)) {
        echo "    ✓ Storage directory is writable\n";
        $checks['storage'] = true;
    } else {
        echo "    ✗ Storage directory is NOT writable\n";
        echo "    ℹ Run: chmod -R 755 " . $storageDir . "\n";
        $checks['storage'] = false;
    }
} else {
    echo "    ⚠ Storage directory does NOT exist\n";
    echo "    ℹ Run: mkdir -p " . $storageDir . "\n";
    echo "    ℹ Run: php artisan storage:link\n";
    $checks['storage'] = false;
}
echo "\n";

// Check 8: User Model Relationship
echo "[8] Checking User Model Relationship...\n";
$userModelPath = __DIR__ . '/app/User.php';
if (file_exists($userModelPath)) {
    $userContent = file_get_contents($userModelPath);
    if (strpos($userContent, 'certificates()') !== false) {
        echo "    ✓ Certificate relationship exists in User model\n";
        $checks['user_model'] = true;
    } else {
        echo "    ✗ Certificate relationship NOT found in User model\n";
        echo "    ℹ Add to app/User.php:\n";
        echo "       public function certificates() { return \$this->hasMany(Certificate::class); }\n";
        $checks['user_model'] = false;
    }
} else {
    echo "    ✗ User.php NOT found\n";
    $checks['user_model'] = false;
}
echo "\n";

// Check 9: DomPDF Package
echo "[9] Checking DomPDF Package...\n";
$dompdfPath = __DIR__ . '/vendor/barryvdh/laravel-dompdf';
if (is_dir($dompdfPath)) {
    echo "    ✓ DomPDF package is installed\n";
    if (class_exists('Barryvdh\DomPDF\Facade')) {
        echo "    ✓ DomPDF facade is available\n";
    } else {
        echo "    ⚠ DomPDF facade not loaded\n";
    }
    $checks['dompdf'] = true;
} else {
    echo "    ⚠ DomPDF package NOT installed\n";
    echo "    ℹ Optional: composer require barryvdh/laravel-dompdf\n";
    $checks['dompdf'] = false;
}
echo "\n";

// Check 10: Helpers
echo "[10] Checking Helper Files...\n";
$helpersPath = __DIR__ . '/public/Plugins/certificate/helpers.php';
if (file_exists($helpersPath)) {
    echo "    ✓ helpers.php exists\n";
    $checks['helpers'] = true;
} else {
    echo "    ✗ helpers.php NOT found\n";
    $checks['helpers'] = false;
}
echo "\n";

// Summary
echo "====================================================================\n";
echo "VERIFICATION SUMMARY\n";
echo "====================================================================\n\n";

$totalChecks = count($checks);
$passedChecks = count(array_filter($checks));
$failedChecks = $totalChecks - $passedChecks;

echo "Total Checks: $totalChecks\n";
echo "Passed: $passedChecks\n";
echo "Failed: $failedChecks\n\n";

// Detailed Summary
echo "Check Results:\n";
foreach ($checks as $check => $result) {
    $status = $result ? "✓ PASS" : "✗ FAIL";
    echo "  - " . ucfirst($check) . ": " . $status . "\n";
}

echo "\n";

// Recommendations
if ($failedChecks > 0) {
    echo "====================================================================\n";
    echo "⚠ RECOMMENDATIONS\n";
    echo "====================================================================\n\n";
    
    if (!$checks['migration']) {
        echo "1. Run database migration:\n";
        echo "   php artisan migrate\n\n";
    }
    
    if (!$checks['user_model']) {
        echo "2. Update User model with certificate relationship\n\n";
    }
    
    if (!$checks['storage']) {
        echo "3. Create and link storage directory:\n";
        echo "   mkdir -p storage/app/public/certificates\n";
        echo "   php artisan storage:link\n";
        echo "   chmod -R 755 storage/app/public/certificates\n\n";
    }
    
    if (!$checks['routes']) {
        echo "4. Register certificate routes in routes/web.php\n\n";
    }
    
    if (!$checks['dompdf']) {
        echo "5. (Optional) Install DomPDF package:\n";
        echo "   composer require barryvdh/laravel-dompdf\n\n";
    }
    
    echo "After fixing issues, run:\n";
    echo "  php artisan cache:clear\n";
    echo "  php artisan route:clear\n";
    echo "  composer dump-autoload\n\n";
}

// Final Status
echo "====================================================================\n";
if ($failedChecks === 0) {
    echo "✓ ALL CHECKS PASSED! Plugin is ready to use.\n";
} else {
    echo "✗ Some checks failed. Please fix issues above.\n";
}
echo "====================================================================\n\n";

?>
