<?php
session_start();

$amount = $_POST['amount'] ?? 1000;

// SANDBOX credentials
$store_id = "testbox";
$store_passwd = "qwerty";

$tran_id = "IIUC_" . uniqid();

$post_data = [
    'store_id' => $store_id,
    'store_passwd' => $store_passwd,
    'total_amount' => $amount,
    'currency' => "BDT",
    'tran_id' => $tran_id,

    // 🔴 REQUIRED FIELD (FIX)
    'shipping_method' => 'NO',

    'product_name' => 'Course Registration Fee',
    'product_category' => 'Education',
    'product_profile' => 'general',

    'success_url' => "http://localhost/iiuc/success.php",
    'fail_url' => "http://localhost/iiuc/fail.php",
    'cancel_url' => "http://localhost/iiuc/cancel.php",

    'cus_name' => $_SESSION['name'] ?? 'Student',
    'cus_email' => "student@iiuc.ac.bd",
    'cus_phone' => "01700000000",
    'cus_add1' => "IIUC",
    'cus_city' => "Chattogram",
    'cus_country' => "Bangladesh",
];

$api_url = "https://sandbox.sslcommerz.com/gwprocess/v4/api.php";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);

if ($response === false) {
    die("cURL Error: " . curl_error($ch));
}
curl_close($ch);

$result = json_decode($response, true);

if (!empty($result['GatewayPageURL'])) {
    header("Location: " . $result['GatewayPageURL']);
    exit();
} else {
    echo "<pre>";
    print_r($result);
    echo "</pre>";
}
