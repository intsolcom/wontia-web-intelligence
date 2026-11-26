-- Wontia Medical Care — página interna (site 1, wontia.com)
-- Rollback: DELETE FROM sections WHERE page_id=(LAST_INSERT_ID); DELETE FROM pages WHERE slug='wontia-medical-care' AND site_id=1;

SET @site_id = 1;

INSERT INTO pages (site_id, title, slug, template, meta_title, meta_description, status, sort_order)
VALUES (@site_id, 'Wontia Medical Care', 'wontia-medical-care', 'default',
  'Wontia Medical Care — Tu salud, conectada de forma más inteligente',
  'Wontia Medical Care conecta pacientes con profesionales, agenda citas, teleconsulta, historial protegido y el acompañamiento de TIA.',
  'published', 2);

SET @page_id = LAST_INSERT_ID();

INSERT INTO sections (page_id, type, widget_type, title, config, sort_order, is_active) VALUES
(@page_id, 'hero-evolved', 'hero-evolved', 'Hero', '{"eyebrow":"WONTIA MEDICAL","headline":"Tu salud, conectada de forma <span class=\"gradient-text\">más inteligente</span>","subtitle":"Encuentra profesionales, agenda tu consulta, accede a servicios de bienestar y recibe el apoyo de TIA, todo en un solo lugar.","cta_primary_text":"Conocer la plataforma","cta_primary_url":"https://medical.wontia.com","cta_secondary_text":"Ver demo","cta_secondary_url":"https://medical.wontia.com/demo"}', 0, 1),
(@page_id, 'features', 'features', 'Beneficios', '{"title":"Beneficios","cards":[{"title":"TIA","desc":"Acompañamiento inteligente con límites clínicos: no diagnostica ni receta.","svg_a":"","svg_b":""},{"title":"Agenda sin fricción","desc":"Reserva, reprograma y confirma citas en segundos.","svg_a":"","svg_b":""},{"title":"Teleconsulta desde casa","desc":"Consulta con profesionales desde donde estés.","svg_a":"","svg_b":""},{"title":"Historial bajo tu control","desc":"Tus datos, documentos y consentimientos protegidos.","svg_a":"","svg_b":""},{"title":"Tienda de bienestar","desc":"Productos y servicios para tu día a día.","svg_a":"","svg_b":""},{"title":"Planes flexibles","desc":"Empieza gratis y elige el plan que necesites.","svg_a":"","svg_b":""},{"title":"Profesionales verificados","desc":"Credenciales revisadas antes de publicarse.","svg_a":"","svg_b":""},{"title":"Acceso con roles","desc":"Paciente, profesional y administrador, cada uno con su permiso.","svg_a":"","svg_b":""}]}', 1, 1),
(@page_id, 'howitworks', 'howitworks', 'Cómo funciona', '{"title":"Cómo funciona","subtitle":"De la primera visita al seguimiento, todo en un solo lugar.","steps":[{"title":"Crea tu cuenta","desc":"Regístrate como paciente o profesional en minutos.","image":""},{"title":"Reserva tu consulta","desc":"Elige especialidad, profesional y horario, en línea o presencial.","image":""},{"title":"Habla con TIA","desc":"TIA te acompaña con información general de bienestar y trámites.","image":""},{"title":"Recibe tu plan y seguimiento","desc":"Indicaciones de profesionales habilitados y recordatorios.","image":""}]}', 2, 1),
(@page_id, 'wwi-cta', 'wwi-cta', 'CTA', '{"title":"Tu salud, acompañada por TIA","subtitle":"Wontia Medical es una plataforma de salud digital. TIA no diagnostica ni receta: las decisiones clínicas corresponden a profesionales habilitados.","button":"Conocer la plataforma","button_url":"https://medical.wontia.com","image":""}', 3, 1),
(@page_id, 'footer', 'footer', 'Footer', '{}', 4, 1);

SELECT id, title, slug, status FROM pages WHERE site_id = @site_id;
