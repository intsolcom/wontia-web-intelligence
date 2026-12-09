<?php
namespace App\Widgets;

class AipShowcaseWidget extends Widget
{
    private static int $instances = 0;

    public static function meta(): array
    {
        return ['id' => 'aip-showcase', 'name' => 'AIP: Funcionalidades', 'icon' => 'image', 'category' => 'content', 'version' => '1.0.0'];
    }

    public static function configSchema(): array
    {
        return [
            ['key' => 'title', 'label' => 'Título de la sección', 'type' => 'text', 'default' => 'Todas las funcionalidades de Wontia AIP'],
            ['key' => 'subtitle', 'label' => 'Subtítulo', 'type' => 'textarea', 'default' => 'Diez herramientas que trabajan juntas para que vendas más. Haz clic en cualquier imagen para verla en grande.'],
            ['key' => 'browser_label', 'label' => 'Texto de la barra del navegador', 'type' => 'text', 'default' => 'aip.wontia.com'],
            ['key' => 'note', 'label' => 'Nota al pie', 'type' => 'text', 'default' => 'Capturas del modo demo de Wontia AIP con datos de ejemplo.'],
            ['key' => 'anchor', 'label' => 'Ancla (id)', 'type' => 'text', 'default' => 'funcionalidades', 'group' => 'advanced', 'hint' => 'Identificador para enlaces #ancla.'],
            ['key' => 'columns', 'label' => 'Columnas', 'type' => 'select', 'options' => ['2' => '2 columnas', '3' => '3 columnas'], 'default' => '2'],
            ['key' => 'cards', 'label' => 'Tarjetas', 'type' => 'repeater', 'fields' => [
                ['key' => 'badge', 'label' => 'Etiqueta (opcional)', 'type' => 'text'],
                ['key' => 'title', 'label' => 'Título', 'type' => 'text'],
                ['key' => 'desc', 'label' => 'Descripción', 'type' => 'textarea'],
                ['key' => 'image', 'label' => 'Imagen', 'type' => 'image'],
                ['key' => 'alt', 'label' => 'Texto alternativo', 'type' => 'text'],
            ], 'default' => [
                ['badge' => '', 'title' => 'Tu negocio de un vistazo', 'desc' => 'Ventas, mensajes y tareas del día, sin abrir mil pestañas.', 'image' => '/assets/uploads/aip/dashboard.jpeg', 'alt' => 'Panel principal de Wontia AIP con métricas del día'],
                ['badge' => '', 'title' => 'Cierra primero lo que importa', 'desc' => 'Cada oportunidad en su etapa, con la próxima acción clara.', 'image' => '/assets/uploads/aip/pipeline.jpeg', 'alt' => 'Embudo de ventas de Wontia AIP con sus etapas'],
                ['badge' => '', 'title' => 'Todos tus canales, una sola bandeja', 'desc' => 'WhatsApp, Messenger, Instagram y correo, juntos y en orden.', 'image' => '/assets/uploads/aip/mensajes.jpeg', 'alt' => 'Bandeja de mensajes multi-canal de Wontia AIP'],
                ['badge' => '', 'title' => 'Tu equipo trabaja 24/7', 'desc' => 'TIA responde, sugiere el siguiente paso y aprende de cada conversación.', 'image' => '/assets/uploads/aip/tia.jpeg', 'alt' => 'Panel del asistente TIA dentro de Wontia AIP'],
                ['badge' => '', 'title' => 'Conoce a cada cliente antes de escribirle', 'desc' => 'Fichas con interés, tono y contexto de cada conversación.', 'image' => '/assets/uploads/aip/leads.jpeg', 'alt' => 'Listado de leads de Wontia AIP'],
                ['badge' => '', 'title' => 'Mensajes que se envían solos', 'desc' => 'Automatiza el seguimiento cuando tu cliente actúa.', 'image' => '/assets/uploads/aip/campaigns.jpeg', 'alt' => 'Campañas de Wontia AIP'],
                ['badge' => '', 'title' => 'Habla sin salir de la app', 'desc' => 'Softphone integrado, con historial de cada llamada.', 'image' => '/assets/uploads/aip/llamadas.jpeg', 'alt' => 'Central de llamadas de Wontia AIP'],
                ['badge' => '', 'title' => 'Todos conectados, cada uno en su rol', 'desc' => 'Presencia en vivo, departamentos y permisos claros.', 'image' => '/assets/uploads/aip/equipo.jpeg', 'alt' => 'Gestión de usuarios y equipo en Wontia AIP'],
                ['badge' => '', 'title' => 'Conecta tus cuentas en minutos', 'desc' => 'Meta y otras herramientas, listas para usar.', 'image' => '/assets/uploads/aip/canales.jpeg', 'alt' => 'Canales conectados de Wontia AIP'],
                ['badge' => '', 'title' => 'Agentes IA que no duermen', 'desc' => 'Flujos que responden y ejecutan solos, con tu supervisión.', 'image' => '/assets/uploads/aip/flujos.jpeg', 'alt' => 'Flujos y agentes IA de Wontia AIP'],
            ]],
        ];
    }

    public static function adminPreview(): string
    {
        return '<div style="background:#F3F3EF;border-radius:12px;padding:24px;text-align:center"><div style="font-size:18px;font-weight:700">AIP: Funcionalidades</div><div style="font-size:11px;color:#6B6B6B;margin-top:4px">Grilla de capturas con lightbox</div></div>';
    }

    public function render(array $config = []): string
    {
        $c = $this->mergeConfig($config);
        $cards = $this->safeJson($c['cards'] ?? []);
        if (!is_array($cards)) $cards = [];

        $title = (string)($c['title'] ?? '');
        $subtitle = (string)($c['subtitle'] ?? '');
        $browser = trim((string)($c['browser_label'] ?? '')) ?: 'aip.wontia.com';
        $note = (string)($c['note'] ?? '');
        $anchor = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($c['anchor'] ?? 'funcionalidades'));
        if ($anchor === '') $anchor = 'funcionalidades';
        $min = ((string)($c['columns'] ?? '2') === '3') ? '300px' : '420px';

        $n = ++self::$instances;
        $rootId = 'aipShow' . $n;
        $lbId = 'aipLb' . $n;

        $css = <<<'CSS'
<style>
.aip-show{max-width:1100px;margin:0 auto;padding:0 20px 40px}
.aip-h{text-align:center;margin-bottom:44px}
.aip-h h2{font-size:clamp(28px,5vw,40px);font-weight:800;color:#1A1A1E;letter-spacing:-0.02em;margin-bottom:12px;scroll-margin-top:96px}
.aip-h p{font-size:15px;color:#6B6B6B;max-width:660px;margin:0 auto}
.aip-note{text-align:center;font-size:11px;color:#9A9A9A;margin-top:26px}
.aip-grid{display:grid;gap:22px}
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
.aip-shot-empty{aspect-ratio:1401/852;display:flex;align-items:center;justify-content:center;color:#9A9A9A;font-size:12px}
.aip-card:hover .aip-shot img{transform:scale(1.03)}
.aip-badge-mini{position:absolute;top:12px;right:12px;font-size:8px;font-weight:800;letter-spacing:.08em;color:#7C3AED;background:#EDE9FE;border-radius:99px;padding:3px 8px;z-index:2}
.aip-lb{position:fixed;inset:0;background:rgba(15,15,20,.9);display:none;align-items:center;justify-content:center;z-index:99999;padding:24px;cursor:zoom-out}
.aip-lb.on{display:flex}
.aip-lb img{max-width:94vw;max-height:90vh;border-radius:12px;box-shadow:0 30px 90px rgba(0,0,0,.55);cursor:default}
.aip-lb button{position:absolute;top:16px;right:24px;background:none;border:none;color:#fff;font-size:36px;line-height:1;cursor:pointer}
@keyframes aipFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
@media(prefers-reduced-motion:reduce){.aip-card{animation:none}.aip-shot img{transition:none}}
</style>
CSS;

        $html = $css . '<div class="aip-show" id="' . $rootId . '">';
        if ($title !== '' || $subtitle !== '') {
            $html .= '<div class="aip-h">';
            if ($title !== '') $html .= '<h2 id="' . $this->esc($anchor) . '">' . $this->esc($title) . '</h2>';
            if ($subtitle !== '') $html .= '<p>' . $this->esc($subtitle) . '</p>';
            $html .= '</div>';
        }

        if (!$cards) {
            $html .= '<p class="aip-note">Sin tarjetas configuradas.</p></div>';
            return $html;
        }

        $html .= '<div class="aip-grid" style="grid-template-columns:repeat(auto-fit,minmax(' . $min . ',1fr))">';
        foreach ($cards as $card) {
            if (!is_array($card)) continue;
            $badge = trim((string)($card['badge'] ?? ''));
            $cardTitle = (string)($card['title'] ?? '');
            $cardDesc = (string)($card['desc'] ?? '');
            $image = trim((string)($card['image'] ?? ''));
            $alt = trim((string)($card['alt'] ?? '')) ?: $cardTitle;

            $html .= '<div class="aip-card reveal">';
            if ($badge !== '') $html .= '<span class="aip-badge-mini">' . $this->esc($badge) . '</span>';
            $html .= '<h3>' . $this->esc($cardTitle) . '</h3><p>' . $this->esc($cardDesc) . '</p>';
            $html .= '<div class="aip-shot"><div class="aip-bar"><i style="background:#f26d6d"></i><i style="background:#f2c94c"></i><i style="background:#6fcf97"></i><span>' . $this->esc($browser) . '</span></div>';
            if ($image !== '') {
                $html .= '<img src="' . $this->esc($image) . '" alt="' . $this->esc($alt) . '" loading="lazy" />';
            } else {
                $html .= '<div class="aip-shot-empty">Sin imagen</div>';
            }
            $html .= '</div></div>';
        }
        $html .= '</div>';
        if ($note !== '') $html .= '<p class="aip-note">' . $this->esc($note) . '</p>';
        $html .= '</div>';

        $html .= '<div class="aip-lb" role="dialog" aria-label="Imagen ampliada" id="' . $lbId . '"><img alt="" /><button type="button" aria-label="Cerrar">&times;</button></div>';
        $html .= '<script>(function(){var root=document.getElementById("' . $rootId . '"),lb=document.getElementById("' . $lbId . '");if(!root||!lb)return;var img=lb.querySelector("img");root.querySelectorAll(".aip-shot img").forEach(function(im){im.addEventListener("click",function(){img.src=im.currentSrc||im.src;img.alt=im.alt||"";lb.classList.add("on");document.body.style.overflow="hidden"})});lb.addEventListener("click",function(e){if(e.target!==img){lb.classList.remove("on");document.body.style.overflow=""}});document.addEventListener("keydown",function(e){if(e.key==="Escape"){lb.classList.remove("on");document.body.style.overflow=""}})})();</script>';

        return $html;
    }
}
