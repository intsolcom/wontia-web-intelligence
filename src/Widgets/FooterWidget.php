<?php
namespace App\Widgets;

class FooterWidget extends Widget
{
    private static function tr(): array
    {
        $es = \App\Core\Lang::current() === 'es';
        return $es
            ? ['solutions' => 'Soluciones', 'powered' => 'Desarrollado por', 'through' => 'A través de', 'by' => 'por', 'admin_office' => 'Oficina Administrativa', 'commercial_office' => 'Oficina Comercial', 'available_title' => 'Disponibles', 'dev_title' => 'En desarrollo', 'future_title' => 'Futuro', 'contact_title' => 'Contacto', 'about' => 'Wontia es un Applied Intelligence System impulsado por TIA. Una plataforma, una inteligencia, múltiples dominios.']
            : ['solutions' => 'Solutions', 'powered' => 'Powered by', 'through' => 'Through', 'by' => 'by', 'admin_office' => 'Administrative Office', 'commercial_office' => 'Commercial Office', 'available_title' => 'Available', 'dev_title' => 'In development', 'future_title' => 'Future', 'contact_title' => 'Contact', 'about' => 'Wontia is an Applied Intelligence System powered by TIA. One platform, one intelligence, multiple domains.'];
    }

    public static function meta(): array { return ['id' => 'footer', 'name' => 'Footer', 'icon' => 'layout-bottom', 'category' => 'footer', 'version' => '1.0.0']; }

    public static function configSchema(): array
    {
        return [
            ['key' => 'brand_name', 'label' => 'Brand', 'type' => 'text', 'default' => 'WONTIA'],
            ['key' => 'powered_by', 'label' => 'Powered By', 'type' => 'text', 'default' => 'Intsolcom, LLC'],
            ['key' => 'copyright', 'label' => 'Copyright', 'type' => 'text', 'default' => 'Intsolcom, LLC. Todos los derechos reservados.'],
            ['key' => 'address_us', 'label' => 'US Address', 'type' => 'text', 'default' => '390 NE 191st St, STE 17284, Miami, FL 33179'],
            ['key' => 'phone_us', 'label' => 'US Phone', 'type' => 'text', 'default' => '+1 (786) 386-1515'],
            ['key' => 'email_us', 'label' => 'US Email', 'type' => 'text', 'default' => 'customer@intsolcom.com'],
            ['key' => 'address_co_admin', 'label' => 'CO Administrative Office (optional)', 'type' => 'text', 'default' => ''],
            ['key' => 'address_co', 'label' => 'CO Commercial Office', 'type' => 'text', 'default' => 'Cra 53 # 80 - 192, Barranquilla, Colombia'],
            ['key' => 'phone_co', 'label' => 'CO Phone', 'type' => 'text', 'default' => '+57 311 602 0005'],
            ['key' => 'email_co', 'label' => 'CO Email', 'type' => 'text', 'default' => 'cliente@intsolcom.com'],
            ['key' => 'solutions', 'label' => 'Solutions (JSON)', 'type' => 'code', 'default' => json_encode([
                ['name' => 'Wontia Business', 'url' => '/#business', 'status' => 'available'],
                ['name' => 'Wontia AIP', 'url' => 'https://app.wontia.com/login', 'status' => 'available', 'child' => true],
                ['name' => 'Wontia Web Intelligence', 'url' => '/#domain-arch', 'status' => 'available', 'child' => true],
                ['name' => 'Wontia IA Annotation Manager', 'url' => '/ia-annotation', 'status' => 'available'],
                ['name' => 'Wontia Medical Care', 'url' => '/wontia-medical-care', 'status' => 'available'],
                ['name' => 'Wontia AIT', 'url' => '/wontia-ait', 'status' => 'development'],
                ['name' => 'Wontia Data Collection', 'url' => '/wontia-data-collection-manager', 'status' => 'development'],
                ['name' => 'Wontia Polaris', 'url' => '/wontia-polaris', 'status' => 'development'],
                ['name' => 'Wontia Food Security', 'url' => '/#food-security', 'status' => 'development'],
                ['name' => 'Wontia Health', 'url' => '/#domain-arch', 'status' => 'future'],
                ['name' => 'Wontia Agriculture', 'url' => '/#domain-arch', 'status' => 'future'],
                ['name' => 'Wontia Industry', 'url' => '/#domain-arch', 'status' => 'future'],
                ['name' => 'Wontia Logistics', 'url' => '/#domain-arch', 'status' => 'future'],
                ['name' => 'Wontia Education', 'url' => '/#domain-arch', 'status' => 'future'],
            ])],
        ];
    }

    public static function adminPreview(): string
    {
        return '<div style="background:#FBFBF8;border-radius:12px;padding:24px;text-align:center"><div style="font-size:18px;font-weight:700">Footer</div><div style="font-size:11px;color:#6B6B6B">Dual address footer</div></div>';
    }

    public function render(array $config = []): string
    {
        $c = $this->mergeConfig($config);
        $year = date('Y');
        $tr = self::tr();
        $solutions = $this->safeJson($c['solutions']);
        $coAdmin = trim((string)($c['address_co_admin'] ?? ''));
        $solDot = ['available' => '#4A9E6E', 'development' => '#D4A54A', 'future' => '#7C3AED'];
        $grp = ['available' => [], 'development' => [], 'future' => []];
        foreach ($solutions as $s) {
            $k = in_array((string)($s['status'] ?? ''), ['available', 'development', 'future'], true) ? (string)$s['status'] : 'future';
            $grp[$k][] = $s;
        }
        $col = function (array $items, string $key) use ($solDot) {
            $html = '';
            foreach ($items as $s) {
                $isChild = !empty($s['child']);
                $html .= '<a href="' . $this->esc($s['url'] ?? '#domain-arch') . '" style="display:flex;align-items:center;gap:7px;font-size:' . ($isChild ? '11px' : '12px') . ';color:#4A4A4A;text-decoration:none;font-weight:' . ($isChild ? '400' : '600') . ';' . ($isChild ? 'padding-left:14px' : '') . ';padding:3px 0"><span style="width:6px;height:6px;border-radius:50%;background:' . $solDot[$key] . ';flex-shrink:0"></span>' . $this->esc($s['name']) . '</a>';
            }
            return $html;
        };
        $colTitle = '<div style="font-size:10px;font-weight:700;color:#9A9A9A;text-transform:uppercase;letter-spacing:.08em;margin-bottom:10px">';
        return '
<footer class="footer">
  <div style="max-width:1100px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
      <div style="width:24px;height:24px;border-radius:8px;background:linear-gradient(135deg,#9B8CDE,#B89EFF);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#fff">W</div>
      <span style="font-size:12px;font-weight:600;color:#2F2F2F">' . $this->esc($c['brand_name']) . '</span>
      <span style="font-size:10px;color:#DCCFFF">|</span>
      <span style="font-size:11px;color:#9A9A9A">' . $this->esc($tr['powered']) . ' <strong style="color:#2F2F2F">' . $this->esc($c['powered_by']) . '</strong></span>
      <span style="font-size:10px;color:#DCCFFF">|</span>
      <span style="font-size:11px;color:#9A9A9A">' . $this->esc($tr['through']) . ' <strong style="color:#2F2F2F">Nearshore Dev MarcasBPO</strong></span>
    </div>
    <div style="font-size:11px;color:#9A9A9A">&copy; ' . $year . ' | ' . $this->esc($c['copyright']) . '</div>
  </div>
</footer>
<div style="padding:40px 40px 32px;background:#F3F3EF;border-top:1px solid rgba(80,80,80,0.04)">
  <div style="max-width:1100px;margin:0 auto;display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:28px">
    <div style="display:flex;flex-direction:column;gap:10px;min-width:210px;flex:1.3">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="width:38px;height:38px;border-radius:11px;background:#ffffff;border:1px solid rgba(156,140,222,.35);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:19px;background-image:linear-gradient(135deg,#9B8CDE,#B89EFF);-webkit-background-clip:text;background-clip:text;color:transparent">W</div>
        <span style="font-size:15px;font-weight:700;color:#2F2F2F;letter-spacing:-0.02em">' . $this->esc($c['brand_name']) . '</span>
      </div>
      <p style="font-size:12px;color:#6B6B6B;line-height:1.7;max-width:260px;margin:0">' . $this->esc($tr['about']) . '</p>
    </div>
    <div style="display:flex;flex-direction:column;gap:2px;min-width:170px;flex:1">
      ' . $colTitle . $this->esc($tr['available_title']) . '</div>' . $col($grp['available'], 'available') . '
    </div>
    <div style="display:flex;flex-direction:column;gap:2px;min-width:170px;flex:1">
      ' . $colTitle . $this->esc($tr['dev_title']) . '</div>' . $col($grp['development'], 'development') . '
    </div>
    <div style="display:flex;flex-direction:column;gap:2px;min-width:170px;flex:1">
      ' . $colTitle . $this->esc($tr['future_title']) . '</div>' . $col($grp['future'], 'future') . '
    </div>
    <div style="display:flex;flex-direction:column;gap:14px;min-width:230px;flex:1.2">
      <div style="display:flex;flex-direction:column;gap:6px">
        <div style="font-size:10px;font-weight:700;color:#9A9A9A;text-transform:uppercase;letter-spacing:.08em">&#x1f1fa;&#x1f1f8; Intsolcom, LLC</div>
        <div style="font-size:12px;color:#4A4A4A">&#x1f4cd; ' . $this->esc($c['address_us']) . '</div>
        <div style="font-size:12px;color:#4A4A4A">&#x1f4de; <a href="tel:' . $this->esc($c['phone_us']) . '" style="color:#4A4A4A;text-decoration:none">' . $this->esc($c['phone_us']) . '</a></div>
        <div style="font-size:12px;color:#4A4A4A">&#x2709; <a href="mailto:' . $this->esc($c['email_us']) . '" style="color:#4A4A4A;text-decoration:none">' . $this->esc($c['email_us']) . '</a></div>
      </div>
      <div style="display:flex;flex-direction:column;gap:6px">
        <div style="font-size:10px;font-weight:700;color:#9A9A9A;text-transform:uppercase;letter-spacing:.08em">&#x1f1e8;&#x1f1f4; Intsolcom SAS</div>
        ' . ($coAdmin !== '' ? '<div style="font-size:12px;color:#4A4A4A;line-height:1.5">&#x1f3db;&#xfe0f; <strong style="color:#2F2F2F">' . $this->esc($tr['admin_office']) . '</strong><br>' . $this->esc($coAdmin) . '</div>' : '') . '
        <div style="font-size:12px;color:#4A4A4A;line-height:1.5">' . ($coAdmin !== '' ? '&#x1f3e2; <strong style="color:#2F2F2F">' . $this->esc($tr['commercial_office']) . '</strong><br>' : '&#x1f4cd; ') . $this->esc($c['address_co']) . '</div>
        <div style="font-size:12px;color:#4A4A4A">&#x1f4de; <a href="tel:' . $this->esc($c['phone_co']) . '" style="color:#4A4A4A;text-decoration:none">' . $this->esc($c['phone_co']) . '</a></div>
        <div style="font-size:12px;color:#4A4A4A">&#x2709; <a href="mailto:' . $this->esc($c['email_co']) . '" style="color:#4A4A4A;text-decoration:none">' . $this->esc($c['email_co']) . '</a></div>
      </div>
    </div>
  </div>
</div>';
    }
}
