<?php
function get_client_ip() {
    $client  = $_SERVER['HTTP_CLIENT_IP'] ?? '';
    $forward = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
    $remote  = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    if (!empty($forward)) {
        $ips = explode(',', $forward);
        $forward = trim($ips[0]);
    }

    if (filter_var($client, FILTER_VALIDATE_IP)) {
        $ip = $client;
    } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
        $ip = $forward;
    } else {
        $ip = $remote;
    }

    if ($ip == '::1') {
        return '127.0.0.1';
    }

    return $ip;
}
?>
