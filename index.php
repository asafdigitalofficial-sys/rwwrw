<?php

$apiKey = 'a738c39d05883bdbacb7';
$apiSecret = 'afdda27a4b9ff92dfd0a';

$statusMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $countryCode = $_POST['country_code'] ?? '';
    $phoneNumber = $_POST['phone_number'] ?? '';
    $actionType  = $_POST['action_type'] ?? '';
    $messageText = $_POST['message_text'] ?? '';

    $fullNumber = trim($countryCode) . ltrim(trim($phoneNumber), '0');

    if (!empty($phoneNumber) && !empty($messageText)) {
        if ($actionType === 'call') {
            $apiUrl = 'https://api.zadarma.com/v1/call/callback/';
            $params = [
                'from'      => $fullNumber,
                'to'        => $fullNumber,
                'tts_text'  => $messageText,
                'tts_voice' => 'female'
            ];
            $endpoint = '/v1/call/callback/';
        } else {
            $apiUrl = 'https://api.zadarma.com/v1/sms/send_sms/';
            $params = [
                'message' => $messageText,
                'number'  => $fullNumber
            ];
            $endpoint = '/v1/sms/send_sms/';
        }

        ksort($params);
        $queryString = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        $signString = $endpoint . $queryString . md5($queryString);
        $signature = base64_encode(hash_hmac('sha1', $signString, $apiSecret));

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $queryString);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: ' . $apiKey . ':' . $signature,
            'Content-Type: application/x-www-form-urlencoded'
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (isset($result['status']) && $result['status'] === 'success') {
            $statusMessage = '<div class="alert success">İşlem başarıyla başlatıldı.</div>';
        } else {
            $statusMessage = '<div class="alert error">Hata: ' . ($result['message'] ?? 'Zadarma API hatası.') . '</div>';
        }
    } else {
        $statusMessage = '<div class="alert error">Lütfen tüm alanları doldurun.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim Paneli</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        body {
            background-color: #ffffff;
            color: #111111;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            width: 100%;
            max-width: 440px;
            padding: 40px 20px;
        }
        h2 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 24px;
            letter-spacing: -0.5px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #555555;
        }
        .phone-container {
            display: flex;
            gap: 10px;
        }
        select, input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            background-color: #ffffff;
            color: #111111;
            outline: none;
            transition: border-color 0.2s;
        }
        select:focus, input[type="text"]:focus, textarea:focus {
            border-color: #111111;
        }
        select {
            width: 120px;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }
        .radio-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            cursor: pointer;
            color: #111111;
        }
        .radio-label input {
            accent-color: #111111;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        button {
            width: 100%;
            padding: 14px;
            background-color: #111111;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        button:hover {
            background-color: #222222;
        }
        .alert {
            padding: 12px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .success {
            background-color: #f4fbf7;
            border: 1px solid #caeed8;
            color: #1bc47d;
        }
        .error {
            background-color: #fdf5f5;
            border: 1px solid #f9dbdb;
            color: #e05353;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>İletişim Gönderim Sistemi</h2>
    
    <?php echo $statusMessage; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label>Telefon Numarası</label>
            <div class="phone-container">
                <select name="country_code">
                    <option value="+90">Türkiye (+90)</option>
                    <option value="+1">ABD (+1)</option>
                    <option value="+44">İngiltere (+44)</option>
                    <option value="+49">Almanya (+49)</option>
                    <option value="+33">Fransa (+33)</option>
                    <option value="+31">Hollanda (+31)</option>
                </select>
                <input type="text" name="phone_number" placeholder="5551234567" required>
            </div>
        </div>

        <div class="form-group">
            <label>İşlem Türü</label>
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="action_type" value="call" checked> Sesli Arama (TTS)
                </label>
                <label class="radio-label">
                    <input type="radio" name="action_type" value="sms"> SMS Gönder
                </label>
            </div>
        </div>

        <div class="form-group">
            <label>Metin / Mesaj İçeriği</label>
            <textarea name="message_text" placeholder="Okunacak veya SMS iletilecek metni buraya yazın..." required></textarea>
        </div>

        <button type="submit">İşlemi Başlat</button>
    </form>
</div>

</body>
</html>
