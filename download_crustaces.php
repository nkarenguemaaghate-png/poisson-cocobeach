<?php
function downloadImage($url, $dest) {
    $opts = [
        'http' => [
            'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) CocobeachApp/1.0\r\n",
            'timeout' => 15
        ]
    ];
    $ctx = stream_context_create($opts);
    $data = @file_get_contents($url, false, $ctx);
    if ($data && strlen($data) > 5000) {
        file_put_contents($dest, $data);
        echo "SUCCESS downloaded " . strlen($data) . " bytes to $dest\n";
        return true;
    }
    echo "FAILED $url\n";
    return false;
}

// Check some top seafood images on Wikimedia:
// Raw fresh prawns / gambas:
downloadImage("https://upload.wikimedia.org/wikipedia/commons/thumb/c/c8/Crevettes_grises_au_march%C3%A9.jpg/800px-Crevettes_grises_au_march%C3%A9.jpg", "storage/app/public/produits/gambas.jpg");

// Raw fresh langouste:
downloadImage("https://upload.wikimedia.org/wikipedia/commons/thumb/7/76/Lobster_--_Auckland_Fish_Market_and_Seafood_School_in_New_Zealand_%2850871669937%29.jpg/800px-Lobster_--_Auckland_Fish_Market_and_Seafood_School_in_New_Zealand_%2850871669937%29.jpg", "storage/app/public/produits/langoustes.jpg");

