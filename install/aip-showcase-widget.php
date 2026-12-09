<?php
$pdo = new PDO('mysql:host=mysql-prod;dbname=wontia;charset=utf8mb4', 'wontia', 'Wontia2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("SET @site_id = 1");

$st = $pdo->prepare("SELECT id FROM pages WHERE site_id = @site_id AND slug = 'wontia-aip' LIMIT 1");
$st->execute();
$pageId = (int)$st->fetchColumn();
if (!$pageId) { echo "page not found\n"; exit(1); }

$cards = [
    ['badge' => '', 'title' => 'Tu negocio de un vistazo', 'desc' => 'Ventas, mensajes y tareas del día, sin abrir mil pestañas.', 'image' => '/assets/uploads/aip/dashboard.jpeg?v=20261209', 'alt' => 'Panel principal de Wontia AIP con métricas del día'],
    ['badge' => '', 'title' => 'Cierra primero lo que importa', 'desc' => 'Cada oportunidad en su etapa, con la próxima acción clara.', 'image' => '/assets/uploads/aip/pipeline.jpeg?v=20261209', 'alt' => 'Embudo de ventas de Wontia AIP con sus etapas'],
    ['badge' => '', 'title' => 'Todos tus canales, una sola bandeja', 'desc' => 'WhatsApp, Messenger, Instagram y correo, juntos y en orden.', 'image' => '/assets/uploads/aip/mensajes.jpeg?v=20261209', 'alt' => 'Bandeja de mensajes multi-canal de Wontia AIP'],
    ['badge' => '', 'title' => 'Tu equipo trabaja 24/7', 'desc' => 'TIA responde, sugiere el siguiente paso y aprende de cada conversación.', 'image' => '/assets/uploads/aip/tia.jpeg?v=20261209', 'alt' => 'Panel del asistente TIA dentro de Wontia AIP'],
    ['badge' => '', 'title' => 'Conoce a cada cliente antes de escribirle', 'desc' => 'Fichas con interés, tono y contexto de cada conversación.', 'image' => '/assets/uploads/aip/leads.jpeg?v=20261209', 'alt' => 'Listado de leads de Wontia AIP'],
    ['badge' => '', 'title' => 'Mensajes que se envían solos', 'desc' => 'Automatiza el seguimiento cuando tu cliente actúa.', 'image' => '/assets/uploads/aip/campaigns.jpeg?v=20261209', 'alt' => 'Campañas de Wontia AIP'],
    ['badge' => '', 'title' => 'Habla sin salir de la app', 'desc' => 'Softphone integrado, con historial de cada llamada.', 'image' => '/assets/uploads/aip/llamadas.jpeg?v=20261209', 'alt' => 'Central de llamadas de Wontia AIP'],
    ['badge' => '', 'title' => 'Todos conectados, cada uno en su rol', 'desc' => 'Presencia en vivo, departamentos y permisos claros.', 'image' => '/assets/uploads/aip/equipo.jpeg?v=20261209', 'alt' => 'Gestión de usuarios y equipo en Wontia AIP'],
    ['badge' => '', 'title' => 'Conecta tus cuentas en minutos', 'desc' => 'Meta y otras herramientas, listas para usar.', 'image' => '/assets/uploads/aip/canales.jpeg?v=20261209', 'alt' => 'Canales conectados de Wontia AIP'],
    ['badge' => '', 'title' => 'Agentes IA que no duermen', 'desc' => 'Flujos que responden y ejecutan solos, con tu supervisión.', 'image' => '/assets/uploads/aip/flujos.jpeg?v=20261209', 'alt' => 'Flujos y agentes IA de Wontia AIP'],
];

$config = [
    'title' => 'Todas las funcionalidades de Wontia AIP',
    'subtitle' => 'Diez herramientas que trabajan juntas para que vendas más. Haz clic en cualquier imagen para verla en grande.',
    'browser_label' => 'aip.wontia.com',
    'note' => 'Capturas del modo demo de Wontia AIP con datos de ejemplo.',
    'anchor' => 'funcionalidades',
    'columns' => '2',
    'cards' => $cards,
];
$json = json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$sel = $pdo->prepare("SELECT id, sort_order FROM sections WHERE page_id = ? AND widget_type = 'codeembed' LIMIT 1");
$sel->execute([$pageId]);
$row = $sel->fetch(PDO::FETCH_ASSOC);

if ($row) {
    $upd = $pdo->prepare("UPDATE sections SET type = 'aip-showcase', widget_type = 'aip-showcase', title = 'Funcionalidades', config = ? WHERE id = ?");
    $upd->execute([$json, $row['id']]);
    echo "section id={$row['id']} converted to aip-showcase (sort_order={$row['sort_order']})\n";
} else {
    $ord = (int)$pdo->query("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM sections WHERE page_id = " . $pageId)->fetchColumn();
    $ins = $pdo->prepare("INSERT INTO sections (page_id, type, widget_type, title, config, sort_order, is_active) VALUES (?, 'aip-showcase', 'aip-showcase', 'Funcionalidades', ?, ?, 1)");
    $ins->execute([$pageId, $json, $ord]);
    echo "aip-showcase section inserted at sort_order={$ord}\n";
}
