# HUB-04C — QA offline 1.2.7 (29/11/2026)
Baseline: ZIP 1.2.6 SHA-256 c920fda2c775dfc0736b5c3e941351e63d4e35666fc27b020d2f8f1e242c21ff. ARQ-01B confirma 8/8 fontes funcionais da instalação; imagens, manifestos e documentação não integralmente comparados. CANDIDATA NÃO PUBLICAR.
- PHP lint 3/3, JS syntax 2/2 PASS.
- 79 assertivas PHP com contratos WordPress simulados PASS (resolver, renderização do Hub, Rank Math, cardinalidade, ordenação e CTA); não é teste em WordPress real.
- Renderização do cenário draft: igualdade textual com v1.2.6 após normalizar exclusivamente ?ver=1.2.6 para ?ver=1.2.7.
- 27/30 arquivos originais preservados byte a byte; 3 modificados: PHP principal, template Hub e README. Arte original validada por SHA-256, sem recodificação. Manifestos históricos preservados.
- Prévia gerada do PHP candidato com dados simulados, CSS/JS originais e imagens embutidas; cenário 6 guias não cria link para rascunho. URLs simuladas removidas; links conhecidos reaproveitados da prévia aprovada.
- QA Chromium no ambiente atual: BLOQUEADO (ERR_BLOCKED_BY_ADMINISTRATOR na navegação local). Não declarar PASS de filtros interativos, layout ou screenshots. Homologar no navegador real e staging.
- Gate: confirmar página 343, shortcode, canonical, backup integral e paridade completa; cache/invalidação e regressões WordPress; autorização independente antes da produção.
