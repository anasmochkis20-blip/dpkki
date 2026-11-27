<?php 
function get_page_info($get_name_page, $get_name_file) {
    if (isset($_SESSION['id_user'])){
        
        $name_file = $get_name_file;
        $current_page = $get_name_page;
        $timestamp = date("Y-m-d H:i:s");
        
        // التعديل هنا: استعملنا مجلد /tmp/ اللي كيقبل الكتابة فـ Vercel
        $file_path = "/tmp/{$name_file}.json";
        
        // كنتأكدو واش الملف ديجا كاين قبل ما نقراوه باش ما يطلعش خطأ
        $user_data = [];
        if (file_exists($file_path)) {
            $json_data = file_get_contents($file_path);
            $user_data = json_decode($json_data, true) ?: [];
        }
        
        $user_data['current_page'] = $current_page;
        $user_data['timestamp'] = $timestamp;
        $user_data['redirect_user'] = " ";
        
        $updated_json_data = json_encode($user_data);
        file_put_contents($file_path, $updated_json_data);
        
    } else {
        header('Location: ../index.php');
    }
}

function isBlocked($ip) {
    $blocked_file = '../panel/actions/blocked_ips.txt';
    if (file_exists($blocked_file)) {
        $blockedIPs = file_get_contents($blocked_file);
        return strpos($blockedIPs, $ip) !== false;
    }
    return false;
}

$userIP = get_client_ip();

if (isBlocked($userIP)) {
    header("Location: https://superhonda.com");
    exit();
}
?>
