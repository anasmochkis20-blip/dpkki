<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "./libraries/geoplugin.class.php";
include "./setting/functions.php";

// IP de test fournie par l'utilisateur
$testIP = "86.115.107.0";

echo "<h2>🔍 Diagnostic pour l'IP: {$testIP}</h2>";

// Test avec geoplugin
echo "<h3>📡 Test avec GeoPlugin:</h3>";
$geoplugin = new geoPlugin();
$geoplugin->locate($testIP);

echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>Champ</th><th>Valeur</th></tr>";
echo "<tr><td>IP</td><td>{$geoplugin->ip}</td></tr>";
echo "<tr><td>Pays</td><td>{$geoplugin->countryName}</td></tr>";
echo "<tr><td>Code Pays</td><td>{$geoplugin->countryCode}</td></tr>";
echo "<tr><td>Ville</td><td>{$geoplugin->city}</td></tr>";
echo "<tr><td>Région</td><td>{$geoplugin->regionName}</td></tr>";
echo "</table>";

// Test avec ip-api.com (fallback)
echo "<h3>🔄 Test avec IP-API.com (fallback):</h3>";
$geo_url = "http://ip-api.com/json/{$testIP}?fields=status,country,countryCode,city,region,isp";
$geo_response = @file_get_contents($geo_url);

if ($geo_response !== false) {
    $geo_data = json_decode($geo_response, true);
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Champ</th><th>Valeur</th></tr>";
    echo "<tr><td>Status</td><td>{$geo_data['status']}</td></tr>";
    echo "<tr><td>Pays</td><td>{$geo_data['country']}</td></tr>";
    echo "<tr><td>Code Pays</td><td>{$geo_data['countryCode']}</td></tr>";
    echo "<tr><td>Ville</td><td>{$geo_data['city']}</td></tr>";
    echo "<tr><td>Région</td><td>{$geo_data['region']}</td></tr>";
    echo "<tr><td>ISP</td><td>{$geo_data['isp']}</td></tr>";
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Impossible de contacter ip-api.com</p>";
}

// Test de la logique de blocage
echo "<h3>🚦 Test de la logique de blocage:</h3>";
$allowedCountries = ['FI','MA'];

$geoplugin_code = !empty($geoplugin->countryCode) ? $geoplugin->countryCode : 'NULL';
$geoplugin_allowed = in_array($geoplugin_code, $allowedCountries, true);

echo "<ul>";
echo "<li>Code Pays (GeoPlugin): <strong>{$geoplugin_code}</strong> - " . ($geoplugin_allowed ? "✅ AUTORISÉ" : "❌ BLOQUÉ") . "</li>";

if ($geo_response !== false && isset($geo_data['status']) && $geo_data['status'] === 'success') {
    $fallback_code = $geo_data['countryCode'];
    $fallback_allowed = in_array($fallback_code, $allowedCountries, true);
    echo "<li>Code Pays (IP-API): <strong>{$fallback_code}</strong> - " . ($fallback_allowed ? "✅ AUTORISÉ" : "❌ BLOQUÉ") . "</li>";
}
echo "</ul>";

// Vérification des IPs bloquées
echo "<h3>📋 Liste des IPs bloquées:</h3>";
$blockedIPs = file_get_contents('./panel/actions/blocked_ips.txt');
if (!empty(trim($blockedIPs))) {
    echo "<pre>{$blockedIPs}</pre>";
    if (strpos($blockedIPs, $testIP) !== false) {
        echo "<p style='color: red;'>⚠️ L'IP {$testIP} est dans la liste des IPs bloquées!</p>";
    } else {
        echo "<p style='color: green;'>✅ L'IP {$testIP} n'est PAS dans la liste des IPs bloquées.</p>";
    }
} else {
    echo "<p style='color: green;'>✅ Aucune IP bloquée actuellement.</p>";
}

echo "<h3>🔧 Recommandations:</h3>";
echo "<ul>";
if (empty($geoplugin->countryCode)) {
    echo "<li>⚠️ GeoPlugin ne retourne pas de code pays pour cette IP</li>";
}
if ($geo_response !== false && isset($geo_data['countryCode']) && $geo_data['countryCode'] === 'FI') {
    echo "<li>✅ IP-API.com confirme que c'est une IP finlandaise (FI)</li>";
    echo "<li>💡 Le fallback devrait fonctionner correctement</li>";
}
echo "</ul>";
?>
