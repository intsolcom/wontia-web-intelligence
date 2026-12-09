<?php
$pdo = new PDO('mysql:host=mysql-prod;dbname=wontia;charset=utf8mb4', 'wontia', 'Wontia2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("SET @site_id = 1");

$st = $pdo->prepare("SELECT id FROM pages WHERE site_id = @site_id AND slug = 'wontia-aip' LIMIT 1");
$st->execute();
$pageId = (int)$st->fetchColumn();

if (!$pageId) {
    $pdo->exec("INSERT INTO pages (site_id, title, slug, template, meta_title, meta_description, canonical_url, no_index, status, sort_order) VALUES (@site_id, 'Wontia AIP', 'wontia-aip', 'default', 'Wontia AIP | Tu equipo comercial, más inteligente', 'Wontia AIP reúne tus conversaciones de WhatsApp, Messenger e Instagram, organiza a tus clientes y te ayuda a vender más con la asistente TIA. Sin complicaciones técnicas.', 'https://wontia.com/wontia-aip', 0, 'published', 6)");
    $pageId = (int)$pdo->lastInsertId();
}

$pdo->prepare("DELETE FROM sections WHERE page_id = ?")->execute([$pageId]);

// Legacy HTML showcase (no longer used; the aip-showcase widget renders the grid).
$showcase = <<<'HTML'
<style>
.aip-show{max-width:1100px;margin:0 auto;padding:0 20px}
.aip-h{text-align:center;margin-bottom:48px}
.aip-h h2{font-size:clamp(28px,5vw,40px);font-weight:800;color:#1A1A1E;letter-spacing:-0.02em;margin-bottom:12px}
.aip-h p{font-size:15px;color:#6B6B6B;max-width:640px;margin:0 auto}
.aip-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px}
.aip-card{position:relative;background:#FBFBF9;border:1px solid rgba(80,80,80,.07);border-radius:18px;padding:24px 24px 20px;overflow:hidden;transition:transform .35s ease,box-shadow .35s ease;animation:aipFloat 6s ease-in-out infinite}
.aip-card:nth-child(3n+2){animation-delay:-2s}
.aip-card:nth-child(3n+3){animation-delay:-4s}
.aip-card:hover{transform:translateY(-6px) rotate(-.5deg);box-shadow:0 18px 44px rgba(156,140,222,.16)}
.aip-card h3{font-size:15px;font-weight:700;color:#1A1A1E;margin:0 0 4px}
.aip-card p{font-size:12px;color:#6B6B6B;line-height:1.6;margin:0 0 16px}
.aip-ui{position:relative;background:linear-gradient(160deg,#F6F6F3,#EFEAFD);border:1px solid rgba(156,140,222,.18);border-radius:12px;padding:14px;min-height:120px;overflow:hidden}
.aip-ui-row{display:flex;align-items:center;gap:8px;margin-bottom:8px}
.aip-ui-bar{height:8px;border-radius:6px;background:linear-gradient(90deg,#9B8CDE,#B89EFF)}
.aip-ui-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.aip-bubble{display:inline-block;max-width:85%;padding:8px 12px;border-radius:12px 12px 12px 4px;font-size:10px;color:#4A4A4A;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.06);margin-bottom:6px}
.aip-bubble.me{margin-left:auto;display:block;border-radius:12px 12px 4px 12px;background:rgba(155,140,222,.16);color:#5B46A8}
.aip-tia-pulse{animation:aipPulse 2.4s ease-in-out infinite}
.aip-funnel{display:flex;flex-direction:column;gap:6px}
.aip-funnel div{height:16px;border-radius:8px;background:linear-gradient(90deg,#9B8CDE,#B89EFF);opacity:.85}
.aip-stat{font-size:20px;font-weight:800;color:#7C3AED}
.aip-badge-mini{position:absolute;top:10px;right:10px;font-size:8px;font-weight:800;letter-spacing:.08em;color:#7C3AED;background:#EDE9FE;border-radius:99px;padding:3px 8px}
@keyframes aipFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@keyframes aipPulse{0%,100%{opacity:1}50%{opacity:.55}}
@media(prefers-reduced-motion:reduce){.aip-card{animation:none}.aip-tia-pulse{animation:none}}
</style>
<div class="aip-show">
<div class="aip-h"><h2 id="funcionalidades">Todas las funcionalidades de Wontia AIP</h2><p>Diez herramientas que trabajan juntas para que vendas más, en un lenguaje que todos entienden.</p></div>
<div class="aip-grid">
<div class="aip-card reveal"><span class="aip-badge-mini">PANEL</span><h3>Panel principal</h3><p>Ves de un vistazo cómo va tu negocio: ventas, mensajes y tareas del día.</p><div class="aip-ui"><div class="aip-ui-row"><span class="aip-ui-dot" style="background:#9B8CDE"></span><span style="font-size:11px;font-weight:700;color:#2F2F2F">Hoy</span></div><div class="aip-ui-row"><div style="flex:1"><div class="aip-stat">128</div><div style="font-size:9px;color:#6B6B6B">Conversaciones</div></div><div style="flex:1"><div class="aip-stat">34</div><div style="font-size:9px;color:#6B6B6B">Oportunidades</div></div><div style="flex:1"><div class="aip-stat">9</div><div style="font-size:9px;color:#6B6B6B">Cierres</div></div></div><div class="aip-ui-bar" style="width:70%"></div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">VENTAS</span><h3>Embudo de ventas</h3><p>Ordena tus oportunidades por etapa y sabe cuál cerrar primero.</p><div class="aip-ui"><div class="aip-funnel"><div style="width:96%"></div><div style="width:78%"></div><div style="width:58%"></div><div style="width:36%"></div><div style="width:18%;background:linear-gradient(90deg,#00B87D,#66D6AC)"></div></div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">MULTI-CANAL</span><h3>Conversaciones en un solo lugar</h3><p>WhatsApp, Messenger, Instagram y correo llegan a una sola bandeja.</p><div class="aip-ui"><div class="aip-bubble">Hola, ¿tienen disponibilidad?</div><div class="aip-bubble me">¡Claro! Te cuento…</div><div class="aip-ui-row" style="margin-top:8px"><span class="aip-ui-dot" style="background:#25D366"></span><span class="aip-ui-dot" style="background:#0084FF"></span><span class="aip-ui-dot" style="background:#E1306C"></span><span style="font-size:9px;color:#6B6B6B;margin-left:auto">3 canales activos</span></div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">TIA</span><h3>TIA, tu asistente</h3><p>Responde por ti, sugiere acciones y aprende de cada conversación.</p><div class="aip-ui"><div class="aip-ui-row"><span class="aip-ui-dot aip-tia-pulse" style="background:#7C5CFF"></span><span style="font-size:11px;font-weight:700;color:#7C5CFF">TIA</span></div><div class="aip-bubble">Sugerencia: este cliente está listo para cerrar. ¿Envío la propuesta?</div><div class="aip-bubble me">Sí, envíala.</div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">CONTACTOS</span><h3>Contactos inteligentes</h3><p>Fichas completas con interés, tono y contexto de cada cliente.</p><div class="aip-ui"><div class="aip-ui-row"><span class="aip-ui-dot" style="background:#F7E8C8"></span><div><div style="font-size:11px;font-weight:700;color:#2F2F2F">María Restrepo</div><div style="font-size:9px;color:#6B6B6B">Interés: alto · Tono: cercano</div></div></div><div class="aip-ui-bar" style="width:85%;background:linear-gradient(90deg,#F7E8C8,#D4A54A)"></div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">AUTOMATIZACIÓN</span><h3>Campañas y automatizaciones</h3><p>Mensajes que se envían solos cuando tu cliente hace algo.</p><div class="aip-ui"><div class="aip-ui-row"><span style="font-size:10px;font-weight:700;color:#2F2F2F">Bienvenida</span><span style="font-size:9px;color:#6B6B6B">→ WhatsApp</span></div><div class="aip-ui-row"><span style="font-size:10px;font-weight:700;color:#2F2F2F">Seguimiento 48h</span><span style="font-size:9px;color:#6B6B6B">→ email</span></div><div class="aip-ui-row"><span style="font-size:10px;font-weight:700;color:#2F2F2F">Recordatorio</span><span style="font-size:9px;color:#6B6B6B">→ Instagram</span></div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">LLAMADAS</span><h3>Llamadas y softphone</h3><p>Habla con tus clientes sin salir de la plataforma.</p><div class="aip-ui"><div class="aip-ui-row"><span class="aip-ui-dot" style="background:#00B87D"></span><div style="flex:1"><div style="font-size:11px;font-weight:700;color:#2F2F2F">+57 311 602 0005</div><div style="font-size:9px;color:#6B6B6B">En llamada · 04:12</div></div></div><div class="aip-ui-bar" style="width:60%;background:linear-gradient(90deg,#00B87D,#66D6AC)"></div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">EQUIPO</span><h3>Tu equipo conectado</h3><p>Presencia en vivo, departamentos y permisos por rol.</p><div class="aip-ui"><div class="aip-ui-row"><span class="aip-ui-dot" style="background:#4A9E6E"></span><span style="font-size:10px;color:#2F2F2F">Caro · Ventas</span></div><div class="aip-ui-row"><span class="aip-ui-dot" style="background:#4A9E6E"></span><span style="font-size:10px;color:#2F2F2F">Luis · Soporte</span></div><div class="aip-ui-row"><span class="aip-ui-dot" style="background:#9A9A9A"></span><span style="font-size:10px;color:#2F2F2F">Andrés · Marketing</span></div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">REPORTES</span><h3>Reportes claros</h3><p>Métricas de ventas y respuesta, sin hojas de cálculo.</p><div class="aip-ui"><div class="aip-ui-row"><div style="flex:1"><div class="aip-stat">92%</div><div style="font-size:9px;color:#6B6B6B">Respuesta</div></div><div style="flex:1"><div class="aip-stat">2.1x</div><div style="font-size:9px;color:#6B6B6B">Conversión</div></div></div><div class="aip-ui-bar" style="width:92%;background:linear-gradient(90deg,#9B8CDE,#B89EFF)"></div></div></div>
<div class="aip-card reveal"><span class="aip-badge-mini">INTEGRACIONES</span><h3>Canales e integraciones</h3><p>Conecta tus cuentas de Meta y otras herramientas en minutos.</p><div class="aip-ui"><div class="aip-ui-row"><span class="aip-ui-dot" style="background:#25D366"></span><span class="aip-ui-dot" style="background:#0084FF"></span><span class="aip-ui-dot" style="background:#E1306C"></span><span class="aip-ui-dot" style="background:#EA4335"></span><span style="font-size:9px;color:#6B6B6B;margin-left:auto">+ más</span></div><div class="aip-ui-bar" style="width:100%"></div></div></div>
</div>
</div>
HTML;

$aipCards = [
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

$sections = [
    ['hero-evolved', 'hero-evolved', 'Hero', [
        'eyebrow' => 'WONTIA APPS · BUSINESS',
        'headline' => 'Wontia AIP: tu equipo comercial, <span class="gradient-text">más inteligente.</span>',
        'subtitle' => 'Wontia AIP reúne tus conversaciones de WhatsApp, Messenger e Instagram, organiza a tus clientes y te ayuda a vender más — con una asistente inteligente llamada TIA que hace el trabajo pesado por ti. Sin complicaciones técnicas: solo resultados.',
        'cta_primary_text' => 'Probar Wontia AIP',
        'cta_primary_url' => 'https://aip.wontia.com/login',
        'cta_secondary_text' => 'Ver funcionalidades',
        'cta_secondary_url' => '#funcionalidades',
    ]],
    ['features', 'features', 'Qué es Wontia AIP', [
        'title' => '¿Qué es Wontia AIP?',
        'key_prefix' => 'que',
        'cards' => [
            ['title' => 'Todas tus conversaciones en un solo lugar', 'desc' => 'WhatsApp, Messenger, Instagram y correo: tus mensajes llegan a una sola bandeja, sin saltar de app en app.', 'image' => '/assets/uploads/aip/que-conversaciones.jpeg', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Tu asistente TIA', 'desc' => 'TIA responde, organiza y te sugiere el siguiente paso con cada cliente. Tú supervisas; ella ejecuta.', 'image' => '/assets/uploads/aip/que-tia.jpeg', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Vende sin perder el hilo', 'desc' => 'Cada cliente con su historia, su etapa de venta y su próxima acción clara. Nada se queda en el olvido.', 'image' => '/assets/uploads/aip/que-vende.jpeg', 'svg_a' => '', 'svg_b' => ''],
        ],
    ]],
    ['aip-showcase', 'aip-showcase', 'Funcionalidades', [
        'title' => 'Todas las funcionalidades de Wontia AIP',
        'subtitle' => 'Diez herramientas que trabajan juntas para que vendas más. Haz clic en cualquier imagen para verla en grande.',
        'browser_label' => 'aip.wontia.com',
        'note' => 'Capturas del modo demo de Wontia AIP con datos de ejemplo.',
        'anchor' => 'funcionalidades',
        'columns' => '2',
        'cards' => $aipCards,
    ]],
    ['features', 'features', 'Para quién', [
        'title' => 'Para quién es Wontia AIP',
        'key_prefix' => 'quien',
        'cards' => [
            ['title' => 'Empresas', 'desc' => 'Equipos comerciales que quieren vender más con menos caos.', 'image' => '/assets/uploads/aip/para-quien-empresas.jpeg', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Agencias de publicidad', 'desc' => 'Gestiona clientes, campañas y conversaciones desde un solo lugar.', 'image' => '/assets/uploads/aip/para-quien-agencias.jpeg', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Marketeros y publicistas', 'desc' => 'Automatiza seguimientos y mide qué mensaje convierte mejor.', 'image' => '/assets/uploads/aip/para-quien-marketers.jpeg', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Creadores digitales', 'desc' => 'Atiende a tu comunidad y convierte seguidores en clientes.', 'image' => '/assets/uploads/aip/para-quien-creadores.jpeg', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Venta digital', 'desc' => 'Catálogo, pedidos y postventa conectados a tus conversaciones.', 'image' => '/assets/uploads/aip/para-quien-venta-digital.jpeg', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Y cualquier negocio', 'desc' => 'Si vendes conversando, Wontia AIP se adapta a tu nicho.', 'image' => '/assets/uploads/aip/para-quien-cualquier-negocio.jpeg', 'svg_a' => '', 'svg_b' => ''],
        ],
    ]],
    ['features', 'features', 'Por qué Wontia', [
        'title' => 'Por qué elegir Wontia AIP',
        'key_prefix' => 'porque',
        'cards' => [
            ['title' => 'Programa de Resellers', 'desc' => 'Entregamos el 100% del costo total del primer negocio que hagas como reseller, durante su primer año.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Mejoras a tu medida', 'desc' => 'Intsolcom LLC desarrolla las mejoras que los resellers pidan, cuando son relevantes para el mercado natural de Wontia AIP.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Inversión real de StartUp', 'desc' => 'Invertimos en tecnología, infraestructura y talento experto en todo el mundo para hacer de Wontia AIP la app más poderosa de Latinoamérica.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Más que un CRM', 'desc' => 'Se adapta a procesos industriales, corporativos e internos, con las herramientas e integraciones comerciales más conocidas de la región.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Comisiones recurrentes', 'desc' => 'Cada cliente activo que traigas genera comisión mes a mes, no solo en la primera venta.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Tu marca, tu canal', 'desc' => 'Modalidad white-label para que presentes Wontia AIP como tu propio producto.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Soporte y material listo', 'desc' => 'Onboarding guiado, material comercial y canal de soporte prioritario para resellers.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Capacitación certificada', 'desc' => 'Certificación Wontia Partner con entrenamiento continuo en ventas y producto.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Panel de reseller', 'desc' => 'Tus clientes, ingresos y comisiones en tiempo real, en un solo tablero.', 'svg_a' => '', 'svg_b' => ''],
            ['title' => 'Territorios protegidos', 'desc' => 'Zonas y nichos asignados para que no compitas con otros resellers.', 'svg_a' => '', 'svg_b' => ''],
        ],
    ]],
    ['cta', 'cta', 'CTA', [
        'title' => 'Empieza hoy con Wontia AIP',
        'description' => 'Prueba la plataforma y mira cómo TIA y tu equipo convierten conversaciones en ventas. ¿Quieres ser reseller? Escríbenos a customer@intsolcom.com.',
        'button_text' => 'Probar Wontia AIP',
        'button_url' => 'https://aip.wontia.com/login',
    ]],
    ['footer', 'footer', 'Footer', []],
];

$ins = $pdo->prepare("INSERT INTO sections (page_id, type, widget_type, title, config, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
foreach ($sections as $i => $s) {
    $ins->execute([$pageId, $s[0], $s[1], $s[2], json_encode($s[3], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $i]);
}
echo "AIP page id=$pageId with " . count($sections) . " sections\n";
