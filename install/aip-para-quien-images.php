<?php
$pdo = new PDO('mysql:host=mysql-prod;dbname=wontia;charset=utf8mb4', 'wontia', 'Wontia2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("SET @site_id = 1");

$st = $pdo->prepare("SELECT id FROM pages WHERE site_id = @site_id AND slug = 'wontia-aip' LIMIT 1");
$st->execute();
$pageId = (int)$st->fetchColumn();
if (!$pageId) { echo "page not found\n"; exit(1); }

$sel = $pdo->prepare("SELECT id, config FROM sections WHERE page_id = ? AND widget_type = 'features' AND title = 'Para quién' LIMIT 1");
$sel->execute([$pageId]);
$row = $sel->fetch(PDO::FETCH_ASSOC);
if (!$row) { echo "section 'Para quién' not found\n"; exit(1); }

$cfg = json_decode($row['config'], true);
if (!is_array($cfg) || empty($cfg['cards'])) { echo "invalid config\n"; exit(1); }

$images = [
    'Empresas' => '/assets/uploads/aip/para-quien-empresas.jpeg',
    'Agencias de publicidad' => '/assets/uploads/aip/para-quien-agencias.jpeg',
    'Marketeros y publicistas' => '/assets/uploads/aip/para-quien-marketers.jpeg',
    'Creadores digitales' => '/assets/uploads/aip/para-quien-creadores.jpeg',
    'Venta digital' => '/assets/uploads/aip/para-quien-venta-digital.jpeg',
    'Y cualquier negocio' => '/assets/uploads/aip/para-quien-cualquier-negocio.jpeg',
];

$changed = 0;
$titles = [];
foreach ($cfg['cards'] as &$card) {
    $t = (string)($card['title'] ?? '');
    $titles[] = $t;
    if (isset($images[$t])) {
        $card['image'] = $images[$t];
        $changed++;
    } else {
        unset($card['image']);
    }
}
unset($card);

$upd = $pdo->prepare("UPDATE sections SET config = ? WHERE id = ?");
$upd->execute([json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $row['id']]);

echo "section id={$row['id']} page={$pageId} cards=" . count($cfg['cards']) . " images={$changed}\n";
echo "titles: " . implode(' | ', $titles) . "\n";
