# Estrategia de contenido — Landing interna de Wontia AIP

Fuentes consultadas (2026): screenhance.com, poper.ai, techtippr.com, improvemypage.com,
artone.studio, ui-incubator.com, saasframe.io, shipdesk.dev, suffdigital.com.

## Principios aplicados

1. **Beneficio antes que funcionalidad.** Cada tarjeta abre con el resultado
   ("Cierra primero lo que importa"), no con el nombre técnico. La captura es la prueba.
2. **Una captura = un beneficio.** Cada imagen muestra solo la pantalla que respalda
   su afirmación, recortada al área de contenido (sin sidebar ni chrome).
3. **Marco consistente.** Todas las capturas comparten el mismo tratamiento
   (frame de navegador, esquinas redondeadas, fondo suave) para que se lean como un set.
4. **Lightbox para inspección.** La vista compacta comunica; el clic permite el detalle.
   El texto clave debe leerse sin zoom en móvil.
5. **Datos creíbles y etiquetados.** Modo demo con datos de ejemplo, declarado
   explícitamente al pie del bloque.
6. **Animación ≤30%, respetuosa.** Flotación sutil + hover + reveal escalonado,
   con `prefers-reduced-motion`.
7. **Narrativa de scroll:** héroe (resultado + prueba visual) → qué es (3 beneficios) →
   prueba por pantalla (grilla) → para quién → por qué (programa resellers) → CTA final.

## Estructura de la página

| Bloque | Job | Formato |
|---|---|---|
| Héroe | Nombrar el resultado + CTA principal | Headline ≤12 palabras + subhead + 2 CTAs |
| ¿Qué es? | Traducir el producto a beneficios | 3 tarjetas breves |
| Grilla de funcionalidades | Prueba visual por beneficio | 10 tarjetas: headline-beneficio + captura + caption |
| Para quién | Segmentar audiencias | 6 tarjetas |
| Por qué Wontia | Programa de resellers (4+6 razones) | 10 tarjetas |
| CTA final | Conversión + ruta de reseller | CTA + contacto |

## Reglas de copy

- Lenguaje sencillo: una idea por frase, verbos activos, sin jerga técnica.
- Headline de tarjeta = resultado ("Tu equipo trabaja 24/7").
- Caption = 1–2 líneas que explican cómo se consigue ese resultado.
- Nunca prometer lo que la captura no muestra.

## Mantenimiento

- Capturas: `assets/uploads/aip/*.jpeg` (modo demo). Revisar al cambiar la UI.
- Scripts de regeneración: `install/add-wontia-aip-page.php` (página) y
  `install/aip-showcase-grid.php` (grilla).
