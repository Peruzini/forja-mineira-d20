# HUB-05A — Candidata v1.2.7 R1 — 29/11/2026 BRT

**QA offline PASS. NÃO PUBLICAR sem homologação e autorização. Sem staging.**

- Base: HUB-04C, SHA-256 785a351af26d5f16422c2bd3d6fcd59cc1888dc16992987c081d43138e1f75ab. O ZIP 1.2.6 do Drive tem paridade funcional 8/8 documentada na auditoria ARQ-01B; a paridade integral da instalação continua pendente.
- Correção pontual em assets/js/guides-hub.js: construção dos chips ativos via createElement/textContent, aria-label e listeners. Abrange busca, seletores e estilos. Não há interpolação dinâmica em chip.innerHTML; os usos restantes de innerHTML são strings constantes.
- PHP 3/3 e JS 2/2: sintaxe PASS; 79/79 assertivas PHP simuladas de elegibilidade, ordenação, renderização e Rank Math PASS. Não equivalem a testes em WordPress real.
- Chromium: 55/55 testes principais com imagens originais restauradas no harness, 12/12 complementares, 26/26 novos testes de texto literal, estrutura dos chips, remoção por teclado e categoria/estilo (harness mobile com placeholders), mais 8/8 comparações SHA-256 das capturas originais de HUB-05. Total 101/101. Sem erros JS registrados.
- Oito capturas (5/6 cards, desktop 1440/mobile 390, catálogo/filtros) idênticas byte a byte a HUB-05. Oito larguras verificadas em cada cenário, de 320 a 1440 px. Nenhuma mudança de PHP, CSS, template ou arte em relação à candidata anterior. Prévia de seis guias continua simulação sem link para a página rascunho.
- Versão interna mantida 1.2.7, pois ainda não instalada; revisão R1 distinguida pelo nome e manifesto. README atualizado para refletir a diretriz sem staging. Relatórios anteriores preservados como histórico.
- Pendências antes de atualização real: aceite visual/editorial, confirmar shortcode/permalink/canonical da página 343, recuperar ou comprovar integralmente a baseline e rollback, autorização de instalação. Depois: smoke no WordPress real com guia publicado/rascunho conforme autorização e cache; não publicar Subclasses por este módulo. Nenhuma alteração no WP ou GitHub.
