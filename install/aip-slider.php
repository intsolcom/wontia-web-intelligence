<?php
$pdo = new PDO('mysql:host=mysql-prod;dbname=wontia;charset=utf8mb4', 'wontia', 'Wontia2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("SET @site_id = 1");

$st = $pdo->prepare("SELECT id FROM pages WHERE site_id = @site_id AND slug = 'wontia-aip' LIMIT 1");
$st->execute();
$pageId = (int)$st->fetchColumn();

$heading = <<<'HTML'
<div style="text-align:center;padding:64px 20px 0"><h2 id="funcionalidades" style="font-size:clamp(28px,5vw,40px);font-weight:800;color:#1A1A1E;letter-spacing:-0.02em;margin-bottom:12px">Todas las funcionalidades de Wontia AIP</h2><p style="font-size:15px;color:#6B6B6B;max-width:640px;margin:0 auto">Diez herramientas que trabajan juntas para que vendas más. Haz clic en cualquier imagen para verla en grande.</p></div>
HTML;

$sel = $pdo->prepare("SELECT id, sort_order FROM sections WHERE page_id = ? AND widget_type = 'codeembed' LIMIT 1");
$sel->execute([$pageId]);
$ce = $sel->fetch();
if (!$ce) { echo "codeembed no encontrado\n"; exit; }

$upd = $pdo->prepare("UPDATE sections SET config = ? WHERE id = ?");
$upd->execute([json_encode(['mode' => 'html', 'code' => $heading], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $ce['id']]);

$slides = [
    ['url' => '/assets/uploads/aip/dashboard.jpeg', 'title' => 'Panel principal', 'text' => 'Ves de un vistazo cómo va tu negocio: ventas, mensajes y tareas del día.', 'alt' => 'Panel principal de Wontia AIP con métricas del día'],
    ['url' => '/assets/uploads/aip/pipeline.jpeg', 'title' => 'Embudo de ventas', 'text' => 'Ordena tus oportunidades por etapa y sabe cuál cerrar primero.', 'alt' => 'Pipeline de ventas de Wontia AIP con sus etapas'],
    ['url' => '/assets/uploads/aip/mensajes.jpeg', 'title' => 'Conversaciones en un solo lugar', 'text' => 'WhatsApp, Messenger, Instagram y correo llegan a una sola bandeja.', 'alt' => 'Bandeja de mensajes multi-canal de Wontia AIP'],
    ['url' => '/assets/uploads/aip/tia.jpeg', 'title' => 'TIA, tu asistente', 'text' => 'Responde por ti, sugiere acciones y aprende de cada conversación.', 'alt' => 'Panel del asistente TIA dentro de Wontia AIP'],
    ['url' => '/assets/uploads/aip/leads.jpeg', 'title' => 'Contactos inteligentes', 'text' => 'Fichas completas con interés, tono y contexto de cada cliente.', 'alt' => 'Listado de leads de Wontia AIP'],
    ['url' => '/assets/uploads/aip/campaigns.jpeg', 'title' => 'Campañas y automatizaciones', 'text' => 'Mensajes que se envían solos cuando tu cliente hace algo.', 'alt' => 'Campañas de Wontia AIP'],
    ['url' => '/assets/uploads/aip/llamadas.jpeg', 'title' => 'Llamadas y softphone', 'text' => 'Habla con tus clientes sin salir de la plataforma.', 'alt' => 'Central de llamadas de Wontia AIP'],
    ['url' => '/assets/uploads/aip/equipo.jpeg', 'title' => 'Tu equipo conectado', 'text' => 'Presencia en vivo, departamentos y permisos por rol.', 'alt' => 'Gestión de usuarios y equipo en Wontia AIP'],
    ['url' => '/assets/uploads/aip/canales.jpeg', 'title' => 'Canales e integraciones', 'text' => 'Conecta tus cuentas de Meta y otras herramientas en minutos.', 'alt' => 'Canales conectados de Wontia AIP'],
    ['url' => '/assets/uploads/aip/flujos.jpeg', 'title' => 'Flujos y Agentes IA', 'text' => 'Automatiza respuestas y procesos con agentes que trabajan 24/7.', 'alt' => 'Flujos y agentes IA de Wontia AIP'],
];

$sliderConfig = [
    'width' => '100',
    'align' => 'center',
    'aspect' => 'auto',
    'max_height' => '640',
    'pad' => '40',
    'radius' => '18',
    'transition' => 'slide',
    'kenburns' => '1',
    'thumb_style' => 'thumbs',
    'thumb_count' => '10',
    'autoplay_ms' => '0',
    'loop' => '1',
    'overlay' => '1',
    'caption_pos' => 'bottom',
    'lightbox' => '1',
    'fullscreen' => '1',
    'copy_link' => '0',
    'video_autoplay' => '1',
    'controls_autohide' => '1',
    'label' => 'Capturas del modo demo de Wontia AIP',
    'slides' => array_map(function ($s) { return ['type' => 'image', 'url' => $s['url'], 'title' => $s['title'], 'text' => $s['text'], 'alt' => $s['alt']]; }, $slides),
];

$ins = $pdo->prepare("INSERT INTO sections (page_id, type, widget_type, title, config, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
$ins->execute([$pageId, 'media-slider', 'media-slider', 'Capturas de producto', json_encode($sliderConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $ce['sort_order'] + 1]);

$pdo->prepare("UPDATE sections SET sort_order = sort_order + 1 WHERE page_id = ? AND sort_order > ?")->execute([$pageId, $ce['sort_order'] + 1]);

echo "slider insertado y orden ajustado en page $pageId\n";
