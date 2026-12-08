<?php
$pdo = new PDO('mysql:host=mysql-prod;dbname=wontia;charset=utf8mb4', 'wontia', 'Wontia2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("SET @site_id = 1");

$showcase = <<<'HTML'
<style>
.aip-show{max-width:1100px;margin:0 auto;padding:0 20px}
.aip-h{text-align:center;margin-bottom:48px}
.aip-h h2{font-size:clamp(28px,5vw,40px);font-weight:800;color:#1A1A1E;letter-spacing:-0.02em;margin-bottom:12px}
.aip-h p{font-size:15px;color:#6B6B6B;max-width:640px;margin:0 auto}
.aip-note{text-align:center;font-size:11px;color:#9A9A9A;margin-top:28px}
.aip-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px}
.aip-card{position:relative;background:#FBFBF9;border:1px solid rgba(80,80,80,.07);border-radius:18px;padding:22px 22px 20px;overflow:hidden;transition:transform .35s ease,box-shadow .35s ease;animation:aipFloat 6s ease-in-out infinite}
.aip-card:nth-child(3n+2){animation-delay:-2s}
.aip-card:nth-child(3n+3){animation-delay:-4s}
.aip-card:hover{transform:translateY(-6px) rotate(-.5deg);box-shadow:0 18px 44px rgba(156,140,222,.16)}
.aip-card h3{font-size:15px;font-weight:700;color:#1A1A1E;margin:0 0 4px}
.aip-card p{font-size:12px;color:#6B6B6B;line-height:1.6;margin:0 0 14px}
.aip-shot{height:190px;border-radius:12px;overflow:hidden;border:1px solid rgba(156,140,222,.2);background:#F3F3EF}
.aip-shot img{width:100%;height:100%;object-fit:cover;object-position:top;display:block;transition:transform .5s ease}
.aip-card:hover .aip-shot img{transform:scale(1.04)}
.aip-badge-mini{position:absolute;top:12px;right:12px;font-size:8px;font-weight:800;letter-spacing:.08em;color:#7C3AED;background:#EDE9FE;border-radius:99px;padding:3px 8px;z-index:2}
@keyframes aipFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@media(prefers-reduced-motion:reduce){.aip-card{animation:none}.aip-shot img{transition:none}}
</style>
<div class="aip-show">
<div class="aip-h"><h2 id="funcionalidades">Todas las funcionalidades de Wontia AIP</h2><p>Diez herramientas que trabajan juntas para que vendas más, en un lenguaje que todos entienden.</p></div>
<div class="aip-grid">
<div class="aip-card reveal"><span class="aip-badge-mini">PANEL</span><h3>Panel principal</h3><p>Ves de un vistazo cómo va tu negocio: ventas, mensajes y tareas del día.</p><div class="aip-shot"><img src="/assets/uploads/aip/dashboard.jpeg" alt="Panel principal de Wontia AIP con métricas del día" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">VENTAS</span><h3>Embudo de ventas</h3><p>Ordena tus oportunidades por etapa y sabe cuál cerrar primero.</p><div class="aip-shot"><img src="/assets/uploads/aip/pipeline.jpeg" alt="Pipeline de ventas de Wontia AIP con etapas" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">MULTI-CANAL</span><h3>Conversaciones en un solo lugar</h3><p>WhatsApp, Messenger, Instagram y correo llegan a una sola bandeja.</p><div class="aip-shot"><img src="/assets/uploads/aip/mensajes.jpeg" alt="Bandeja de mensajes multi-canal de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">TIA</span><h3>TIA, tu asistente</h3><p>Responde por ti, sugiere acciones y aprende de cada conversación.</p><div class="aip-shot"><img src="/assets/uploads/aip/tia.jpeg" alt="Asistente TIA dentro de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">CONTACTOS</span><h3>Contactos inteligentes</h3><p>Fichas completas con interés, tono y contexto de cada cliente.</p><div class="aip-shot"><img src="/assets/uploads/aip/leads.jpeg" alt="Listado de leads de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">AUTOMATIZACIÓN</span><h3>Campañas y automatizaciones</h3><p>Mensajes que se envían solos cuando tu cliente hace algo.</p><div class="aip-shot"><img src="/assets/uploads/aip/campaigns.jpeg" alt="Campañas de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">LLAMADAS</span><h3>Llamadas y softphone</h3><p>Habla con tus clientes sin salir de la plataforma.</p><div class="aip-shot"><img src="/assets/uploads/aip/llamadas.jpeg" alt="Central de llamadas de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">EQUIPO</span><h3>Tu equipo conectado</h3><p>Presencia en vivo, departamentos y permisos por rol.</p><div class="aip-shot"><img src="/assets/uploads/aip/equipo.jpeg" alt="Gestión de usuarios y equipo en Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">CANALES</span><h3>Canales e integraciones</h3><p>Conecta tus cuentas de Meta y otras herramientas en minutos.</p><div class="aip-shot"><img src="/assets/uploads/aip/canales.jpeg" alt="Canales conectados de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">IA</span><h3>Flujos y Agentes IA</h3><p>Automatiza respuestas y procesos con agentes que trabajan 24/7.</p><div class="aip-shot"><img src="/assets/uploads/aip/flujos.jpeg" alt="Flujos y agentes IA de Wontia AIP" loading="lazy" /></div></div>
</div>
<p class="aip-note">Capturas del modo demo de Wontia AIP con datos de ejemplo.</p>
</div>
HTML;

$st = $pdo->prepare("SELECT id FROM pages WHERE site_id = @site_id AND slug = 'wontia-aip' LIMIT 1");
$st->execute();
$pageId = (int)$st->fetchColumn();

$sel = $pdo->prepare("SELECT id FROM sections WHERE page_id = ? AND widget_type = 'codeembed' LIMIT 1");
$sel->execute([$pageId]);
$sid = (int)$sel->fetchColumn();

if ($sid) {
    $upd = $pdo->prepare("UPDATE sections SET config = ? WHERE id = ?");
    $upd->execute([json_encode(['mode' => 'html', 'code' => $showcase], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $sid]);
    echo "codeembed section updated (id=$sid) for page $pageId\n";
} else {
    echo "codeembed section NOT FOUND for page $pageId\n";
}
