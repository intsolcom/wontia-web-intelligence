-- Wontia AIT - pagina interna (site 1, wontia.com)
-- Aditivo: NO toca la home (page 4). Rollback:
--   SET @site_id = 1;
--   SET @ait_id = (SELECT id FROM pages WHERE site_id=@site_id AND slug='wontia-ait' LIMIT 1);
--   DELETE FROM sections WHERE page_id=@ait_id;
--   DELETE FROM pages WHERE id=@ait_id AND site_id=@site_id;
--
-- Estado: published. Aplicar esta pagina ANTES de desplegar el enlace del menu
-- para no dejar un 404. Si necesitas revision previa, cambia status a 'draft'
-- y publica despues. Si se re-ejecuta, reemplaza las secciones de esta pagina.
--
-- Footer: si settings.brick_config_footer contiene 'solutions', agregar tambien
-- Wontia AIT alli; el default del widget no sobrescribe un JSON persistido.
--
-- Assets: copiar terminal.png, terminal-intel.png, quant-lab.png,
-- quant-lab-4x3.png y terminal-audit.png a public/assets/uploads/ait/
-- (o al volumen de produccion).

SET NAMES utf8mb4;
SET @site_id = 1;

INSERT INTO pages
  (site_id, title, slug, template, meta_title, meta_description, meta_keywords, og_image, canonical_url, no_index, status, sort_order)
VALUES
  (@site_id, 'Wontia AIT', 'wontia-ait', 'default',
   'Wontia AIT | Terminal de investigación chart-first y paper trading',
   'Investigación chart-first, evidencia vela a vela, backtests reproducibles y un Risk Manager fail-closed. Solo datos DEMO y paper trading. Sin broker, sin custodia.',
   'Wontia AIT, terminal de trading, paper trading, Candle Intelligence, backtesting, Risk Manager, investigación de mercado',
   'https://wontia.com/assets/uploads/ait/terminal.png',
   'https://wontia.com/wontia-ait',
   0,
   'published',
   3)
ON DUPLICATE KEY UPDATE
  id = LAST_INSERT_ID(id),
  title = VALUES(title),
  template = VALUES(template),
  meta_title = VALUES(meta_title),
  meta_description = VALUES(meta_description),
  meta_keywords = VALUES(meta_keywords),
  og_image = VALUES(og_image),
  canonical_url = VALUES(canonical_url),
  no_index = VALUES(no_index),
  status = VALUES(status),
  sort_order = VALUES(sort_order);

SET @ait_id = LAST_INSERT_ID();

DELETE FROM sections WHERE page_id = @ait_id;

INSERT INTO sections (page_id, type, widget_type, title, config, sort_order, is_active) VALUES
(@ait_id, 'ais-hero', 'ais-hero', 'Hero', '{"eyebrow":"WONTIA AIT · BETA PRIVADA","headline":"Entiende el mercado<br><span class=\"gradient-text\">antes de arriesgar capital.</span>","subtitle":"Una terminal de investigación chart-first con evidencia vela a vela, backtests reproducibles y un Risk Manager que bloquea. Solo datos DEMO y paper trading: sin broker, sin custodia.","cta_primary_text":"Solicitar una demo","cta_primary_url":"mailto:customer@intsolcom.com?subject=WONTIA%20AIT%20-%20Solicitud%20de%20demo","cta_secondary_text":"Ver el flujo","cta_secondary_url":"#funciona"}', 0, 1),
(@ait_id, 'media-slider', 'media-slider', 'Product screenshots', '{"aspect":"4:3","autoplay_ms":"0","thumb_style":"thumbs","max_height":"720","label":"Capturas de producto de Wontia AIT","slides":[{"type":"image","url":"/assets/uploads/ait/terminal.png","title":"Terminal chart-first","text":"El gráfico manda. Los rieles se pliegan, el pin fija y el modo foco mantiene el workspace limpio.","alt":"Terminal de Wontia AIT con gráfico de velas dominante, Market Pulse y rieles colapsables."},{"type":"image","url":"/assets/uploads/ait/terminal-intel.png","title":"Candle Intelligence","text":"Evidencia, confianza y limitaciones explícitas para la vela seleccionada.","alt":"Panel de Candle Intelligence con métricas observadas, confianza y chips de evidencia."},{"type":"image","url":"/assets/uploads/ait/quant-lab-4x3.png","title":"Quant Lab","text":"Comisiones, slippage, métricas in-sample y out-of-sample, y un hash reproducible.","alt":"Quant Lab con curva de equity, métricas y comparación out-of-sample."},{"type":"image","url":"/assets/uploads/ait/terminal-audit.png","title":"Auditoría","text":"Login, reporte, orden, decisión de riesgo y fill en una sola línea de tiempo.","alt":"Panel de auditoría con eventos append-only de login, reporte de vela y reset DEMO."}]}', 1, 1),
(@ait_id, 'features', 'features', 'Features', '{"title":"Diseñado para evidencia, no para ruido.","cards":[{"title":"Workspace chart-first","desc":"El gráfico manda. Los paneles se apartan. Rieles colapsables, pin, modo foco y un dock que no estorba."},{"title":"Candle Intelligence","desc":"Un reporte point-in-time por vela. Separa lo observado, lo interpretado, lo no confirmado y lo que no se puede saber."},{"title":"Quant Lab","desc":"Backtests deterministas con comisiones, slippage, in-sample y out-of-sample. Mismos inputs, mismo hash. Sin teatro de curve-fitting."},{"title":"Risk Manager","desc":"Los límites se verifican antes de que exista la orden. Si los datos o la exposición no se pueden verificar, la orden se bloquea."},{"title":"Auditoría","desc":"Eventos append-only de login, reporte de vela, intención de orden, decisión de riesgo y fill paper. Reconstruye cada decisión."},{"title":"Local-first y honesto","desc":"Datos DEMO, paper trading y ninguna clave de broker en el navegador. Los datos reales requieren licencia y no están conectados."}]}', 2, 1),
(@ait_id, 'howitworks', 'howitworks', 'How it works', '{"title":"Del contexto a la ejecución paper.","subtitle":"Tres pasos. Sin caja negra.","steps":[{"title":"Lee el contexto","desc":"Selecciona una vela e inspecciona la evidencia, la confianza y las limitaciones. Sin noticias inventadas ni causalidad asumida.","image":""},{"title":"Prueba la hipótesis","desc":"Ejecuta un backtest reproducible con costes y validación out-of-sample antes de confiar en la idea.","image":""},{"title":"Haz paper trading con límites","desc":"Envía una orden paper. El Risk Manager aprueba o bloquea; la auditoría registra ambos.","image":""}]}', 3, 1),
(@ait_id, 'features', 'features', 'Who it is for', '{"title":"Un workspace, tres formas de usarlo.","cards":[{"title":"Traders discrecionales","desc":"Contexto antes de decidir. Lee la vela, la tendencia y el riesgo sin añadir otra docena de indicadores."},{"title":"Traders sistemáticos","desc":"Un backtest que muestra costes, comportamiento out-of-sample y un hash reproducible."},{"title":"Riesgo y portafolio","desc":"Límites antes de la ejecución. Una decisión fail-closed y una auditoría completa."}]}', 4, 1),
(@ait_id, 'trust', 'trust', 'Risk & control', '{"headline":"El Risk Manager decide antes de la orden.","subtitle":"Fail-closed por diseño. Si los datos, los límites o la exposición no se pueden verificar, Wontia AIT bloquea. Cada decisión deja rastro.","flow_steps":[{"step":"OBSERVA","desc":"Los datos de la vela, el estado del feed y el contexto se leen con su timestamp. Los datos stale o faltantes se marcan."},{"step":"DECIDE","desc":"El tamaño de la orden, la posición, la pérdida diaria y los límites de notional se verifican antes de aceptar la orden."},{"step":"AUDITA","desc":"La intención, la decisión, el fill y el reporte se añaden a la auditoría. Solo paper."}],"pillars":[{"title":"Fail-closed","desc":"Sin datos o sin límites verificados no hay ejecución.","icon":"&#x1F6E1;","bg":"#EDE9FE"},{"title":"Auditoría append-only","desc":"Cada decisión es trazable y reconstruible.","icon":"&#x1F4CB;","bg":"#E6F5EC"},{"title":"Sin custodia","desc":"Sin fondos, sin broker, sin superficie de retirada.","icon":"&#x1F512;","bg":"#E8F2FE"},{"title":"Aislamiento por tenant","desc":"Workspace y datos separados por tenant.","icon":"&#x1F310;","bg":"#FEF3C7"}]}', 5, 1),
(@ait_id, 'features', 'features', 'Roadmap', '{"title":"Roadmap, claramente etiquetado.","cards":[{"title":"Market Universe 3D","desc":"ROADMAP — NO DISPONIBLE. Una futura vista opt-in de activos, liquidez y régimen. No reemplazará la terminal 2D."},{"title":"Time Dimension 4D","desc":"ROADMAP — NO DISPONIBLE. Una futura capa de replay con tiempo, eventos y velocidad. Sin look-ahead."},{"title":"Market Nervous System","desc":"ROADMAP — NO DISPONIBLE. Una futura metáfora impulsada por métricas reales, nunca datos decorativos."}]}', 6, 1),
(@ait_id, 'features', 'features', 'FAQ', '{"title":"Preguntas antes de empezar.","cards":[{"title":"¿Es trading real?","desc":"No. Wontia AIT es una DEMO con datos simulados y paper trading. No hay conexión con broker ni custodia de fondos."},{"title":"¿La IA predice el mercado?","desc":"No. Candle Intelligence es determinista y basada en reglas. No hay IA generativa instalada ni predicción de precios."},{"title":"¿De dónde salen los datos?","desc":"Los datos actuales se generan localmente para la DEMO. Los datos reales requieren licencia de display/almacenamiento y no están conectados."},{"title":"¿Puedo conectar mi broker?","desc":"Todavía no. La ejecución real está bloqueada hasta completar licencias de datos, sandbox de broker, revisión legal y gates de seguridad de producción."},{"title":"¿Cuándo estarán 3D/4D?","desc":"Fase B, después de consolidar la terminal 2D. No están implementados y no se presentan como disponibles."},{"title":"¿Mis datos están seguros?","desc":"El slice es local-first con auth local, cookies HttpOnly, CSRF y sesiones revocables. SSO/MFA, PostgreSQL/RLS y observabilidad de producción siguen pendientes."}]}', 7, 1),
(@ait_id, 'cta', 'cta', 'CTA', '{"title":"Empieza por entender. Después decide.","description":"Solicita una DEMO guiada y recorre el flujo completo: contexto de la vela, backtest, decisión de riesgo, orden paper y auditoría. Wontia AIT es una demo de investigación y paper trading; no ejecuta órdenes reales, no custodia fondos y no ofrece asesoría de inversión.","button_text":"Solicitar una demo","button_url":"mailto:customer@intsolcom.com?subject=WONTIA%20AIT%20-%20Solicitud%20de%20demo"}', 8, 1),
(@ait_id, 'footer', 'footer', 'Footer', '{}', 9, 1);

SELECT id, title, slug, status FROM pages WHERE site_id = @site_id AND slug = 'wontia-ait';
