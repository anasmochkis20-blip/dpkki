<?php
/**
 * Script de test pour le géoblocage
 * À utiliser uniquement pour les tests - à supprimer en production
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "./setting/geoblocking.php";
include "./libraries/geoplugin.class.php";

// IPs de test pour différents pays
$testIPs = [
    '194.142.12.10', // Finlande (FI)
    '154.119.60.10', // Maroc (MA) 
    '8.8.8.8',       // USA (bloqué)
    '1.1.1.1',       // Australie (bloqué)
    '127.0.0.1',     // Localhost (autorisé)
];

echo "<h2>🧪 Test du système de géoblocage</h2>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>IP</th><th>Pays</th><th>Code</th><th>Ville</th><th>Statut</th><th>Action</th></tr>";

foreach ($testIPs as $ip) {
    echo "<tr>";
    echo "<td>{$ip}</td>";
    
    $geoInfo = GeoBlocking::getGeoInfo($ip);
    
    echo "<td>" . ($geoInfo['countryName'] ?? 'Inconnu') . "</td>";
    echo "<td>" . ($geoInfo['countryCode'] ?? 'N/A') . "</td>";
    echo "<td>" . ($geoInfo['city'] ?? 'Inconnue') . "</td>";
    echo "<td>" . $geoInfo['status'] . "</td>";
    
    $shouldBeBlocked = GeoBlocking::shouldBlockByLocation($ip);
    $status = $shouldBeBlocked ? "🚫 BLOQUÉ" : "✅ AUTORISÉ";
    $color = $shouldBeBlocked ? "red" : "green";
    
    echo "<td style='color: {$color}; font-weight: bold;'>{$status}</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>📋 Résumé des règles actives</h3>";
echo "<ul>";
echo "<li>✅ Pays autorisés : Finlande (FI), Maroc (MA)</li>";
echo "<li>✅ Localhost autorisé pour les tests</li>";
echo "<li>🚫 Tous les autres pays bloqués</li>";
echo "<li>🔄 Fallback automatique vers ip-api.com si geoplugin échoue</li>";
echo "</ul>";

echo "<h3>🔍 Vérification des pays autorisés</h3>";
$allowedCountries = ['FI', 'MA'];
foreach ($allowedCountries as $code) {
    echo "<li>✅ {$code} : " . GeoBlocking::isCountryAllowed($code) . "</li>";
}
?>
