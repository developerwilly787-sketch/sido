<?php
require_once 'includes/db.php';

try {
    // Tafuta kodi za hivi karibuni
    $stmt = $pdo->query("SELECT username, two_factor_secret FROM users WHERE two_factor_enabled = 1 AND two_factor_secret IS NOT NULL");
    $users = $stmt->fetchAll();

    echo "<html><head><title>SIDO - Emergency Access</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'></head>";
    echo "<body class='p-5 bg-light'><div class='container card shadow p-4' style='max-width: 600px;'>";
    echo "<h3 class='text-danger fw-bold'>SIDO Emergency Access</h3>";
    echo "<p class='text-muted'>Hapa unaweza kuona kodi za siri (OTP) au kuzima ulinzi wa 2FA ili uweze kuingia.</p>";

    if (isset($_GET['disable'])) {
        $pdo->exec("UPDATE users SET two_factor_enabled = 0, two_factor_secret = NULL");
        echo "<div class='alert alert-success'>Ulinzi wa 2FA umezimwa kwa watumiaji wote! Sasa unaweza kuingia kwa kutumia password pekee.</div>";
        echo "<a href='login.php' class='btn btn-primary'>Rudi kwenye Login</a>";
    } else {
        echo "<h5 class='fw-bold mt-4'>Kodi za Siri (OTP) za sasa:</h5>";
        echo "<table class='table border mt-2'><thead><tr><th>Username</th><th>Kodi (OTP)</th></tr></thead><tbody>";
        
        if (empty($users)) {
            echo "<tr><td colspan='2' class='text-center'>Hakuna kodi inayohitaji uhakiki kwa sasa.</td></tr>";
        } else {
            foreach ($users as $u) {
                echo "<tr><td>{$u['username']}</td><td><b class='text-primary' style='font-size: 1.2rem;'>{$u['two_factor_secret']}</b></td></tr>";
            }
        }
        echo "</tbody></table>";

        echo "<div class='d-grid gap-2 mt-4'>";
        echo "<a href='verify_2fa.php' class='btn btn-outline-secondary'>Rudi kwenye Uhakiki</a>";
        echo "<a href='?disable=1' class='btn btn-danger'>ZIMA 2FA KWA WOTE (Emergency)</a>";
        echo "</div>";
    }

    echo "</div></body></html>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
