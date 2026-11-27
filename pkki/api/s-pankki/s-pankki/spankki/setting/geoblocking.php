<?php
/**
 * Système de géoblocage amélioré
 * Autorise uniquement la Finlande (FI) et le Maroc (MA)
 */

class GeoBlocking {
    private static $allowedCountries = ['FI', 'MA'];
    
    /**
     * Vérifie si le pays est autorisé
     */
    public static function isCountryAllowed($countryCode) {
        return in_array(strtoupper(trim($countryCode)), self::$allowedCountries, true);
    }
    
    /**
     * Obtient les informations de localisation avec fallback sécurisé
     */
    public static function getGeoInfo($ip) {
        $geoInfo = [
            'countryCode' => null,
            'countryName' => null,
            'city' => null,
            'status' => 'failed'
        ];
        
        // Utiliser uniquement IP-API.com (plus fiable)
        try {
            $geo_url = "http://ip-api.com/json/{$ip}?fields=status,country,countryCode,city";
            $context = stream_context_create([
                'http' => [
                    'timeout' => 5,
                    'user_agent' => 'Mozilla/5.0 (compatible; GeoBlocking/1.0)'
                ]
            ]);
            
            $geo_response = @file_get_contents($geo_url, false, $context);
            
            if ($geo_response !== false) {
                $geo_data = json_decode($geo_response, true);
                
                if (isset($geo_data['status']) && $geo_data['status'] === 'success') {
                    $geoInfo['countryCode'] = strtoupper(trim($geo_data['countryCode']));
                    $geoInfo['countryName'] = $geo_data['country'];
                    $geoInfo['city'] = $geo_data['city'];
                    $geoInfo['status'] = 'success';
                }
            }
        } catch (Exception $e) {
            error_log("IP-API error: " . $e->getMessage());
        }
        
        return $geoInfo;
    }
    
    /**
     * Vérifie si l'IP doit être bloquée selon la localisation
     */
    public static function shouldBlockByLocation($ip) {
        // Autoriser localhost
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return false;
        }
        
        $geoInfo = self::getGeoInfo($ip);
        
        // Bloquer si impossible de déterminer le pays
        if ($geoInfo['status'] !== 'success' || empty($geoInfo['countryCode'])) {
            return true;
        }
        
        // Bloquer si le pays n'est pas dans la liste autorisée
        return !self::isCountryAllowed($geoInfo['countryCode']);
    }
    
    /**
     * Redirige l'utilisateur si bloqué
     */
    public static function enforceBlocking($ip) {
        if (self::shouldBlockByLocation($ip)) {
            header("HTTP/1.1 403 Forbidden");
            header("Location: https://www.superhonda.com/");
            exit();
        }
    }
}
?>
