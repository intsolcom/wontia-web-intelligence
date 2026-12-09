<?php
$pdo = new PDO('mysql:host=mysql-prod;dbname=wontia;charset=utf8mb4', 'wontia', 'Wontia2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("SET @site_id = 1");

$st = $pdo->prepare("SELECT id FROM pages WHERE site_id = @site_id AND slug = 'wontia-aip' LIMIT 1");
$st->execute();
$pageId = (int)$st->fetchColumn();

$grid = <<<'HTML'
<style>
.aip-show{max-width:1100px;margin:0 auto;padding:0 20px 40px}
.aip-h{text-align:center;margin-bottom:44px}
.aip-h h2{font-size:clamp(28px,5vw,40px);font-weight:800;color:#1A1A1E;letter-spacing:-0.02em;margin-bottom:12px}
#funcionalidades{scroll-margin-top:96px}
.aip-h p{font-size:15px;color:#6B6B6B;max-width:660px;margin:0 auto}
.aip-note{text-align:center;font-size:11px;color:#9A9A9A;margin-top:26px}
.aip-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(420px,1fr));gap:22px}
.aip-card{position:relative;background:#FBFBF9;border:1px solid rgba(80,80,80,.07);border-radius:18px;padding:20px 20px 18px;overflow:hidden;transition:transform .35s ease,box-shadow .35s ease;animation:aipFloat 6s ease-in-out infinite}
.aip-card:nth-child(3n+2){animation-delay:-2s}
.aip-card:nth-child(3n+3){animation-delay:-4s}
.aip-card:hover{transform:translateY(-6px);box-shadow:0 18px 44px rgba(156,140,222,.16)}
.aip-card h3{font-size:15px;font-weight:800;color:#1A1A1E;margin:0 0 3px}
.aip-card p{font-size:12px;color:#6B6B6B;line-height:1.6;margin:0 0 13px}
.aip-shot{border-radius:12px;overflow:hidden;border:1px solid rgba(156,140,222,.22);background:#F3F3EF;cursor:zoom-in}
.aip-bar{display:flex;align-items:center;gap:5px;padding:7px 10px;background:#F1EEFA;border-bottom:1px solid rgba(156,140,222,.16)}
.aip-bar i{width:8px;height:8px;border-radius:50%;display:block}
.aip-bar span{font-size:9px;color:#8b86a3;background:#fff;border:1px solid rgba(156,140,222,.2);border-radius:6px;padding:2px 10px;margin-left:8px}
.aip-shot img{width:100%;height:auto;aspect-ratio:1401/852;object-fit:cover;object-position:top left;display:block;transition:transform .45s ease}
.aip-card:hover .aip-shot img{transform:scale(1.03)}
.aip-lb{position:fixed;inset:0;background:rgba(15,15,20,.9);display:none;align-items:center;justify-content:center;z-index:99999;padding:24px;cursor:zoom-out}
.aip-lb.on{display:flex}
.aip-lb img{max-width:94vw;max-height:90vh;border-radius:12px;box-shadow:0 30px 90px rgba(0,0,0,.55);cursor:default}
.aip-lb button{position:absolute;top:16px;right:24px;background:none;border:none;color:#fff;font-size:36px;line-height:1;cursor:pointer}
@keyframes aipFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@media(prefers-reduced-motion:reduce){.aip-card{animation:none}.aip-shot img{transition:none}}
</style>
<div class="aip-show">
<div class="aip-h"><h2 id="funcionalidades">Todas las funcionalidades de Wontia AIP</h2><p>Diez herramientas que trabajan juntas para que vendas más. Haz clic en cualquier imagen para verla en grande.</p></div>
<div class="aip-grid">
<div class="aip-card reveal"><h3>Tu negocio de un vistazo</h3><p>Ventas, mensajes y tareas del día, sin abrir mil pestañas.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/dashboard.jpeg?v=20261209" alt="Panel principal de Wontia AIP con métricas del día" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Cierra primero lo que importa</h3><p>Cada oportunidad en su etapa, con la próxima acción clara.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/pipeline.jpeg?v=20261209" alt="Embudo de ventas de Wontia AIP con sus etapas" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Todos tus canales, una sola bandeja</h3><p>WhatsApp, Messenger, Instagram y correo, juntos y en orden.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/mensajes.jpeg?v=20261209" alt="Bandeja de mensajes multi-canal de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Tu equipo trabaja 24/7</h3><p>TIA responde, sugiere el siguiente paso y aprende de cada conversación.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/tia.jpeg?v=20261209" alt="Panel del asistente TIA dentro de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Conoce a cada cliente antes de escribirle</h3><p>Fichas con interés, tono y contexto de cada conversación.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/leads.jpeg?v=20261209" alt="Listado de leads de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Mensajes que se envían solos</h3><p>Automatiza el seguimiento cuando tu cliente actúa.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/campaigns.jpeg?v=20261209" alt="Campañas de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Habla sin salir de la app</h3><p>Softphone integrado, con historial de cada llamada.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/llamadas.jpeg?v=20261209" alt="Central de llamadas de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Todos conectados, cada uno en su rol</h3><p>Presencia en vivo, departamentos y permisos claros.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/equipo.jpeg?v=20261209" alt="Gestión de usuarios y equipo en Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Conecta tus cuentas en minutos</h3><p>Meta y otras herramientas, listas para usar.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/canales.jpeg?v=20261209" alt="Canales conectados de Wontia AIP" loading="lazy" /></div></div>
<div class="aip-card reveal"><h3>Agentes IA que no duermen</h3><p>Flujos que responden y ejecutan solos, con tu supervisión.</p><div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>aip.wontia.com</span></div><img src="/assets/uploads/aip/flujos.jpeg?v=20261209" alt="Flujos y agentes IA de Wontia AIP" loading="lazy" /></div></div>
</div>
<p class="aip-note">Capturas del modo demo de Wontia AIP con datos de ejemplo.</p>
</div>
<div class="aip-lb" role="dialog" aria-label="Imagen ampliada" id="aipLb"><img alt="" /><button type="button" aria-label="Cerrar">&times;</button></div>
<script>
(function(){
var lb=document.getElementById('aipLb'),img=lb.querySelector('img');
document.querySelectorAll('.aip-shot img').forEach(function(im){
im.addEventListener('click',function(){img.src=im.src;img.alt=im.alt||'';lb.classList.add('on');document.body.style.overflow='hidden'});
});
lb.addEventListener('click',function(e){if(e.target!==img){lb.classList.remove('on');document.body.style.overflow=''}});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){lb.classList.remove('on');document.body.style.overflow=''}});
})();
</script>
HTML;

$sel = $pdo->prepare("SELECT id, sort_order FROM sections WHERE page_id = ? AND widget_type = 'codeembed' LIMIT 1");
$sel->execute([$pageId]);
$ce = $sel->fetch();

$del = $pdo->prepare("DELETE FROM sections WHERE page_id = ? AND widget_type = 'media-slider'");
$del->execute([$pageId]);

if ($ce) {
    $upd = $pdo->prepare("UPDATE sections SET config = ? WHERE id = ?");
    $upd->execute([json_encode(['mode' => 'html', 'code' => $grid], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $ce['id']]);
    echo "grilla restaurada en codeembed id=" . $ce['id'] . " (slider eliminado)\n";
} else {
    echo "codeembed no encontrado\n";
}
