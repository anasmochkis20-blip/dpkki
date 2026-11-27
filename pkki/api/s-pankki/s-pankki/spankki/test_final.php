<?php
include "./setting/geoblocking.php";
$ip = "86.115.107.0";
$geoInfo = GeoBlocking::getGeoInfo($ip);
$blocked = GeoBlocking::shouldBlockByLocation($ip);

echo "IP: $ip\n";
echo "Pays: " . $geoInfo['countryName'] . "\n";
echo "Code: " . $geoInfo['countryCode'] . "\n";
echo "Ville: " . $geoInfo['city'] . "\n";
echo "Bloqué: " . ($blocked ? "OUI" : "NON") . "\n";
?>
