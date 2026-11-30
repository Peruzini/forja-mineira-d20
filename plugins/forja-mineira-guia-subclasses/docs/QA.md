# EXEC-UX07-PLUGIN-01 — Relatório de QA

**Data:** 11/10/2026  
**Resultado de P3:** **PASS em testes isolados / HOMOLOGAÇÃO WORDPRESS PENDENTE**

## Matriz de testes isolados

| Dimensão | Testes | Resultado |
|---|---:|---|
| 1440 × 900 | 14 | PASS |
| 1280 × 900 | 14 | PASS |
| 1024 × 820 | 14 | PASS |
| 768 × 850 | 14 | PASS |
| 430 × 850 | 14 | PASS |
| 390 × 844 | 14 | PASS |
| 360 × 780 | 14 | PASS |
| 320 × 740 | 14 | PASS |
| **Total** | **112** | **112 PASS** |

**Cobertura:** sintaxe e exceções JavaScript, recursos locais, horizontal overflow, 14 tags de imagem carregadas (as artes CSS também conferidas por arquivo), 6 cards e 6 painéis, 54 avaliações e 9 critérios, seleção manual de cada Patrono, comparador de 6 × 6 opções com impedimento de escolha idêntica, casos Core × Core / Core × suplemento / suplemento × suplemento, formulários e domínios do Vestígio, nav desktop, menu mobile inicialmente fechado e fechamento ao escolher âncora.

**Ambiente:** Chromium 144, `set_content` em ambiente `about:blank` com roteamento isolado para CSS/JS/imagens locais. Para testar a função `pushState` fora de um domínio real, o harness substituiu somente a função de navegação por uma simulação de hash. Isso não equivale a verificação end-to-end do `history.pushState` em servidor WordPress; a R5-E original possui o mesmo código e o mesmo comportamento de navegação.

## Fidelidade visual, baseline R5-E

Comparação rasterizada no mesmo Chromium, com os mesmos viewports e arquivos aprovados:

| Viewport | Dimensões iguais | Diferença média de pixel RGB | Pixels divergentes (limiar 8) |
|---|---|---:|---:|
| 1440 × 900 | Sim | **0.0** | **0%** |
| 390 × 844 | Sim | **0.0** | **0%** |

As capturas são `evidencias/visual-source-{1440,390}.png` e `evidencias/visual-preview-{1440,390}.png`. Evidência válida **apenas na prévia isolada**. O tema WordPress real pode introduzir uma largura de contêiner ou cabeçalho diferente.

## QA estático e PHP

- `php -l` bootstrap e template: **PASS**.
- `node --check` JS: **PASS**.
- CSS por `tinycss2`: **513 regras, nenhuma com escopo vazado, nenhuma falha sintática**.
- 17 arquivos de arte existentes; nenhum URL relativo de imagem ausente.
- HTML e CSS da versão convertida: **nenhum `data:image`/Base64**.
- Comparador: **4 Core + 2 suplementos, 54/54 avaliações, 9 critérios, complexidade e dependência tratadas como custos**.
- Simulação de funções WordPress com PHP 8.4: **PASS**. Shortcode registrado, HTML com seis cards e seis painéis, JSON com 54 avaliações, caminhos de imagem com URL de plugin, enqueue de CSS/JS, bloqueio de duplicação de markup. Esse teste não usa WordPress real.
- PHP em produção do usuário informado 8.3 no diagnóstico anterior; não houve instalação para validar compatibilidade de runtime.

## Pendências de homologação

**P3 ainda não está encerrada em ambiente WordPress.** Necessário realizar testes autenticados em staging com plugin ativado só naquele ambiente: cabeçalho SmartMag/tema efetivo, offset `--ux07-theme-sticky-offset`, barra de administração, ocultação do título nativo sem esconder H1 do Hero, carga da página com shortcode, console, teclado/aria, scroll ancorado, menús e todas as larguras. Confirmar nenhum impacto em páginas de outros plugins.

**Não houve:** ativação, upload, publicação WordPress, merge/push GitHub ou mudança de artes aprovadas.
