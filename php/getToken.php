<?php
$clientId = "AR-fSi9YnishIHfEzxUDNa50FIA2KJDX4KQI1FgLJe7eiizOQBtaPOh5mRiGKWFh6dejQhR84T4cTly1";
$secret = "EA38EqfM8UnQCuw7ZzxVKTQm6wiTNljfSA9f3k0ybTNMgrLyM4zSMn0mlW76TPH-fpC5OaJqlTgl1SMF";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v1/oauth2/token");
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Accept: application/json", "Accept-Language: en_US"]);
curl_setopt($ch, CURLOPT_USERPWD, $clientId . ":" . $secret);
curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);
curl_close($ch);

$data = json_decode($result, true);
echo "Access Token: " . $data["access_token"];
?>
