<?php
namespace App\Widgets;

class WwiCtaWidget extends Widget
{
    public static function meta(): array
    {
        return ['id' => 'wwi-cta', 'name' => 'WWI: CTA', 'icon' => 'arrow-right', 'category' => 'footer', 'version' => '1.0.0'];
    }

    public static function configSchema(): array
    {
        return [
            ['key' => 'title', 'label' => 'Titulo', 'type' => 'text', 'inline' => true, 'default' => 'Tu negocio merece estar en Internet'],
            ['key' => 'subtitle', 'label' => 'Subtitulo', 'type' => 'textarea', 'inline' => true, 'default' => 'Compra. Cuéntanos quién eres. TIA construye tu sitio web.'],
            ['key' => 'button', 'label' => 'Botón', 'type' => 'text', 'inline' => true, 'default' => 'Crear mi sitio ahora'],
            ['key' => 'button_url', 'label' => 'URL', 'type' => 'link', 'default' => '#empezar'],
            ['key' => 'image', 'label' => 'Imagen (opcional)', 'type' => 'image', 'default' => ''],
        ];
    }

    public function render(array $config = []): string
    {
        $c = $this->mergeConfig($config);
        $html = '<section id="wwi-cta-final" style="padding:110px 0">';
        $html .= '<div class="wrap" style="text-align:center">';
        $html .= '<div class="panel reveal" style="max-width:760px;margin:0 auto;padding:56px 34px;background:linear-gradient(160deg,var(--panel) 0%,rgba(139,92,246,.08) 100%);border-color:rgba(34,211,238,.35)">';
        if (!empty($c['image'])) $html .= '<img src="' . $this->esc($c['image']) . '" alt="" style="max-width:100%;border-radius:12px;margin-bottom:20px"/>';
        $html .= '<h2 data-editable="title" style="font-size:30px;font-weight:800;letter-spacing:-.02em;margin-bottom:12px">' . $this->esc($this->translate('wwicta_title', (string)$c['title'])) . '</h2>';
        $html .= '<p data-editable="subtitle" style="color:var(--muted);font-size:14px;max-width:480px;margin:0 auto 26px;line-height:1.7">' . $this->esc($this->translate('wwicta_subtitle', (string)$c['subtitle'])) . '</p>';
        $html .= '<a class="btn btn-primary" data-editable="button" style="padding:13px 30px;font-size:14px" href="' . $this->esc($c['button_url']) . '">' . $this->esc($this->translate('wwicta_button', (string)$c['button'])) . '</a>';
        $html .= '</div></div></section>';
        return $html;
    }
}
