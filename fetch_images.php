<?php
function search($query) {
    $url = 'https://commons.wikimedia.org/w/api.php?action=query&format=json&generator=search&gsrnamespace=6&gsrlimit=10&gsrsearch=' . urlencode($query . ' filetype:bitmap') . '&prop=imageinfo&iiprop=url|size|mime';
    $opts = ['http' => ['header' => "User-Agent: CocobeachFishApp/1.0\r\n"]];
    $ctx = stream_context_create($opts);
    $res = @file_get_contents($url, false, $ctx);
    if (!$res) return;
    $data = json_decode($res, true);
    if (!isset($data['query']['pages'])) return;
    foreach ($data['query']['pages'] as $p) {
        if (!empty($p['imageinfo'][0]['url']) && str_starts_with($p['imageinfo'][0]['mime'] ?? '', 'image/')) {
            echo $p['title'] . "\n" . $p['imageinfo'][0]['url'] . "\n---\n";
        }
    }
}
echo "=== GAMBAS ===\n";
search('Penaeus monodon prawns market');
echo "=== LANGOUSTES ===\n";
search('Panulirus regius lobster');
