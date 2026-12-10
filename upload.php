<?php

header("Content-Type: application/json;charset=utf-8");

// 回傳 JSON
function response(bool $success, string $message, array $files = []): void
{
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'files' => $files
    ]);

    exit;
}

// // 確認 HTTP Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    response(false, '不允許的請求方式');
}

// 確認是否有檔案
if (!isset($_FILES['images'])) {
    response(false, '沒有收到檔案');
}

// 設定
$uploadDir = __DIR__ . '/storage/uploads/';
$maxSize = 5 * 1024 * 1024;

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

// 建立目錄
if(!is_dir($uploadDir)){
    mkdir($uploadDir,0755,true);
}

// MIME Type 驗證工具
$finfo = new finfo(FILEINFO_MIME_TYPE);

$files = $_FILES['images'];

$savedFiles = [];

// 逐一處理檔案
foreach($files['name'] as $index => $originalName){
    $tmpPath = $files['tmp_name'][$index];
    $error = $files['error'][$index];
    $size = $files['size'][$index];

    // 上傳錯誤
    if($error !== UPLOAD_ERR_OK){
        response(false, "檔案 {$originalName} 上傳失敗，錯誤代碼：{$error}");
    }

    // 檔案大小
    if($size > $maxSize){
        response(false, "檔案 {$originalName} 超過 5MB");
    }

    // 確認是否為合法上傳檔案
    if(!is_uploaded_file($tmpPath)){
        response(false, '無效的上傳檔案');
    }

    // 取得實際 MIME Type
    $mimeType = $finfo->file($tmpPath);

    if(!isset($allowedTypes[$mimeType])){
        response(false, "不允許的檔案類型：{$originalName}");
    }

    // 確認圖片能被解碼
    if(getimagesize($tmpPath) === false){
        response(false, "圖片格式無效：{$originalName}");
    }

    // 產生隨機檔名
    $extension = $allowedTypes[$mimeType];

    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

    $destination = $uploadDir . $fileName;

    // 儲存檔案
    if(!move_uploaded_file($tmpPath,$destination)){
        response(false, "檔案儲存失敗：{$originalName}");
    }

    $savedFiles[] = [
        'original_name' => $originalName,
        'filename' => $fileName,
        'size' => $size,
        'mime_type' => $mimeType
    ];
}

// 全部成功
response(true, '所有檔案上傳成功', $savedFiles);