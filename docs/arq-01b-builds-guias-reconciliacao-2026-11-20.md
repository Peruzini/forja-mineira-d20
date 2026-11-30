# ARQ-01B — Reconciliação de Builds e Guias (2026-11-20)

**Atualização prevalente — ARQ-01B.5 (30/11/2026 BRT):** os ZIPs de publicação Builds 2.3.33 (FORJA-DUNCAN-08) e Guias 1.2.7 R1 (HUB-08) foram recuperados do Drive e conferidos integralmente com a `main`: **132/132 e 34/34 arquivos**, respectivamente. Sincronização de código resolvida; paridade integral com o diretório ativo do WordPress permanece não demonstrada. PRs #50/#51 encerrados sem merge. Ver seção 8; seções anteriores são histórico.

**Estado:** inventário e auditoria de candidatos concluídos; **HOLD para sincronização de código**, até comparação com a árvore realmente instalada no WordPress.  
**Modo:** somente leitura das fontes; este PR altera exclusivamente a documentação. Não instalar ZIP, não alterar URLs, não efetuar merge/deploy, não habilitar `FMB_DOOM_REVIEW_MODE`.

## 1. Fontes e prevalência

- Fonte operacional do plugin instalado: árvore de arquivos e metadados **da instalação WordPress**, a recuperar/conferir por hash quando o acesso administrativo for liberado.
- Fonte versionada: GitHub `main`, lido diretamente em 20/11/2026.
- Arquivos de comparação: Biblioteca, manifestos e ZIPs do Google Drive. `CANDIDATA` e `TESTE-NAO-PUBLICAR` não significam produção.
- Histórico: `docs/wordpress-production-sync-2026-11-20.md` da branch SYNC-01, relatório de Guias 1.2.6 e documentação B2/DOOM-FINAL-01.

| Componente | WordPress (inventário anterior, **não relido neste bloco**) | GitHub `main` (cabeçalho verificado) | Fontes de comparação | Diagnóstico |
|---|---|---|---|---|
| Builds | 2.3.32-rc.1 | 2.3.28 | ZIP candidato 2.3.32-rc.2-DOOM-FINAL-01 | Divergência; conteúdo instalado completo NÃO conferido |
| Guias/Hub | 1.2.6 (inventário 20/11; documento 13/11 registra 1.2.5) | 1.2.4 | ZIP candidato 1.2.6-TALENTOS | Versão ativa precisa confirmação; candidato NÃO homologado automaticamente |

## 2. Guias 1.2.6 — pacote integral agora localizado

- **Drive / Assets / 09_Hub_Guias:** https://drive.google.com/file/d/1dHhi5NV4b8Y753fbJFlhnmJE-zKd1dW3/view
- Nome: `forja-mineira-guias-v1.2.6-CANDIDATA-TALENTOS.zip`
- Integridade ZIP: PASS; 30 entradas regulares (3 PHP, 2 JS, 2 CSS, 2 JSON, 17 WebP, documentos); SHA-256: `c920fda2c775dfc0736b5c3e941351e63d4e35666fc27b020d2f8f1e242c21ff`.
- Validação local reproduzida: PHP 3/3 PASS, JavaScript 2/2 PASS, JSON 2/2 PASS.
- De 8 arquivos amostrados contra hashes de blobs em `main`, **5 idênticos e 3 divergentes**. Idênticos: `templates/guide-warlock-items.php`, `assets/css/guide-warlock-items.css`, `assets/js/guides-hub.js`, `assets/js/rank-math-integration.js`, `assets/images/feats.webp`. Divergentes: `forja-mineira-guias.php`, `templates/guides-hub.php`, `assets/css/guides-hub.css`.
- Comportamento de candidata analisado: `fmg_get_public_warlock_feats_guide()` exige página WP ID 318 publicada, shortcode `[forja_guia_talentos_bruxo_2024]`, permalink válido e canonical Rank Math compatível; ordem de cards por data de publicação com desempate estável.
- Relatório original (13/11): https://docs.google.com/document/d/11rurO3Mg6Uk0GcG0rq7BXdYNcrgBh7yzOXzPX2om_5Q/edit. Registra **candidata offline NÃO instalada** naquele momento, quando o WP estava em 1.2.5. Já o inventário do SYNC-01 (20/11) diz 1.2.6 ativo. **Resolver esta divergência temporal com hash da instalação atual**; não presumir instalação do ZIP encontrado.
- Gate UX: geometria do quinto card e filtros/estado vazio em staging; verificar página 318 e canonical publicados antes de disponibilizar CTA.

## 3. Builds — candidato de teste integral, NÃO release de produção

- **Drive / Build_Doutor_Destino:** https://drive.google.com/file/d/1LhzY-ByMGLFQPmrPIPUIG5b3r_yZycEE/view
- Nome: `forja-mineira-builds-v2.3.32-rc.2-DOOM-FINAL-01-TESTE-NAO-PUBLICAR.zip`; modificado em 20/11.
- Integridade ZIP: PASS; 129 arquivos (40 PHP, 3 JS, 35 JSON, 5 CSS, 41 WebP, outros); SHA-256: `7ab14d1c926ee731ebb84a089a8033356b850fd27456ce0c5eadc79ad5c7be7f`, idêntico ao publicado no relatório DOOM-FINAL-01.
- Validação local reproduzida: PHP 40/40 PASS, JavaScript 3/3 PASS, JSON 35/35 PASS. Não equivalem a QA do WordPress.
- **Distinção crítica:** apesar de `rc.2` no nome do ZIP, o cabeçalho PHP, `FMB_VERSION` e `Stable tag` ainda declaram **2.3.32-rc.1** (preservação intencional no relatório). Não inferir estado de produção pelo filename ou só pelo número interno.
- 12 arquivos críticos amostrados contra `main`: **6 idênticos, 5 divergentes e 1 ausente em `main`**. Idênticos: `includes/class-build-voting.php`, `templates/voldemort.php`, `templates/home-hero.php`, `templates/home-build-cycle.php`, `templates/home-featured-guide.php`, `assets/js/builds.js`. Divergentes: `forja-mineira-builds.php`, `includes/class-forja-builds.php`, `includes/class-build-shortcode.php`, `templates/builds-hub.php`, `assets/css/builds.css`. Ausente na `main`: `assets/css/home.css`.
- Shortcodes encontrados na candidata: `[forja_build]`, `[forja_builds_hub]`, `[forja_home_hero]`, `[forja_home_build_cycle]`, `[forja_home_featured_guide]`, `[forja_home_featured_build]`, `[forja_home_next_build]`.
- `FMB_DOOM_REVIEW_MODE` continua referido no código (24 ocorrências no conjunto PHP). Níveis 11–20 exigem homologação editorial e QA antes de liberar acesso público.
- Documentação: https://docs.google.com/document/d/1WczJpef5tQw4IAhrNg1qU1snzHpHHrP3/edit e https://docs.google.com/document/d/11sBZ0i1XcM52Q1Vu6gkVvshxdQbvmgY8/edit.
- Home: preservar B3 Hotfix, B4 Vencedor 1.0.1, os filtros e o painel Dunk/Egg; comparar a integração do CSS `home.css` e o CSS do Hub antes de promover. Preservar a URL de Voldemort. Não publicar URL presumida para Doutor Destino.

## 4. Gates para encerrar reconciliação

1. **Snapshot autenticado:** capturar diretórios instalados de Builds e Guias, versão/atividade, checksum por arquivo, shortcodes e ativos; identificar pacote de rollback. Não consumir cota/reserva do WPVibe sem autorização operacional.
2. **Comparação integral:** instalar **nenhum** candidato no WP. Comparar arquivos instalados contra ZIPs e `main` (lista de inclusões, exclusões, alterações e hashes); separar diferenças de Doom em teste das mudanças de produção.
3. **PRs de código independentes (quando houver fonte homologada):** um por plugin; preservar assets, rotas, links, CSS, namespace, dependências e componentes B3/B4 existentes.
4. **Staging:** PHP/JS, regressões de shortcodes, Home, builds (Voldemort e Doutor Destino), Hub, filtros, drafts/publicações, Rank Math, cache, 1440/1024/390/320px, CLS/LCP quando aplicável.
5. **Governança:** revisão + CI + preview + QA + rollback e autorização independente; merge/deploy apenas em bloco posterior aprovado.

**Decisão ARQ-01B:** fontes candidatas recuperadas e comparadas; **não é seguro sincronizá-las diretamente**. Não há paridade comprovada com a instalação WordPress ativa, portanto nenhuma mudança de plugin é incluída neste PR.


## 5. Atualização de paridade integral dos candidatos contra a `main` (20/11/2026)

**Escopo correto:** ZIPs do Drive versus árvore GitHub `main`, **não** instalação WordPress. Esta seção substitui a amostragem da seção 2/3 como resultado completo da comparação **somente entre essas duas fontes**.

**Árvore GitHub `main`:** `29f11df46e4ac738941b6928fe2f64ee3c98a4a0`. Subárvores: Builds `34ef034e9a90eca69fe03193b31030f8a5cf9e8e` (44 blobs), Guias `be2cf238f3902bc1d2b7de094c824f0052e0dd74` (23 blobs). Hashes dos arquivos dos ZIPs obtidos por `SHA-1("blob <bytes>\\0" + conteúdo)`, mesma estrutura do blob Git; SHA-256 de cada arquivo adicionalmente calculado.

| Estado | Builds (ZIP 129, main 44) | Guias (ZIP 30, main 23) |
|---|---:|---:|
| Hash idêntico | 37 | 19 |
| Mesmo caminho, bytes diferentes | 7 | 4 |
| Somente no ZIP candidato | 85 | 7 |
| Somente na main | 0 | 0 |

### Builds — 7 arquivos de conteúdo diferente

- `CHANGELOG.txt`
- `assets/css/builds.css`
- `forja-mineira-builds.php`
- `includes/class-build-shortcode.php`
- `includes/class-forja-builds.php`
- `readme.txt`
- `templates/builds-hub.php`

**85 exclusivos do ZIP de teste:** incluem `assets/css/home.css`, `doom-build.css`, `doom-hub.css`, `doom-stage2.css`, artes e conteúdos da build Doutor Destino, scripts, dados editoriais, templates de níveis 2–20, `includes/class-doom-data.php`, `includes/class-doom-proposal.php` e documentação. Esses arquivos **não podem ser promovidos** só por estarem no candidato.

### Guias — 4 arquivos de conteúdo diferente

- `README.txt`
- `assets/css/guides-hub.css`
- `forja-mineira-guias.php`
- `templates/guides-hub.php`

**7 exclusivos do ZIP candidato:** `assets/images/guia-itens-conjuradores-hero-vaeros-aprovada.webp`, `assets/images/guia-talentos-bruxo-hero-rhazek-aprovada.webp`, `docs/CHANGELOG-v1.2.5.md`, `docs/MANIFESTO_ADICAO_TALENTOS_v1.2.6.json`, `docs/MANIFESTO_ASSETS.json`, `docs/QA-e-staging-v1.2.5.md`, `docs/QA-v1.2.6-talentos.md`.

### Impedimento objetivo para comparação com produção

WPVibe confirmou **113/100 chamadas usadas**, **0 restantes** na janela móvel de 24 horas. Há **1 reset reservado, não utilizado**. As buscas no Drive e na Biblioteca não localizaram um **snapshot integral comprovado da instalação ativa** de Builds 2.3.32-rc.1 e Guias em 20/11. **Não foram lidos arquivos do WordPress neste bloco.**

Por isso, a conclusão é **PARIDADE CANDIDATO↔MAIN DOCUMENTADA; PARIDADE WORDPRESS↔FONTES NÃO DEMONSTRADA**. Preservar HOLD de qualquer PR de código até novo snapshot da instalação e comparação byte a byte. Não associar automaticamente o ZIP Builds `rc.2` (que se identifica internamente como `rc.1`) à versão instalada, nem a candidata Guias 1.2.6 à instalação vigente.



## 6. Reabertura da ARQ-01B em 29/11/2026 — instalação real e GitHub atual

**As conclusões históricas das seções anteriores descrevem o estado em 20/11, não a produção atual. Esta seção prevalece para versões e paridade verificadas em 29/11.**

### Fontes e limites do procedimento

- WordPress autenticado em `https://forjamineirad20.com.br/`: `site_info`, `plugin list --format=json`, `list_files(scope=wp-content, directory=plugins/<slug>)` e leitura **somente leitura** com `read_file`. WPVibe 1.21.7, WordPress 7.1.5, usuário administrador.
- GitHub `main` consultado em 29/11: árvore de raiz `6c811b33ae5a6d87cd0d0fcfc5d98c503e7e84d6`; subárvore Builds `a2e2d3a3ac54ccfb7021c7dceb37af4d474bbd97`; subárvore Guias `be2cf238f3902bc1d2b7de094c824f0052e0dd74`.
- Os hashes SHA-256 de fontes legíveis do WPVibe foram calculados após reconstruir as linhas com seus terminadores. **Trechos mascarados pelo WPVibe não permitem confirmar hash dos bytes reais.** As imagens e outros binários não podem ser lidos pelo recurso de `read_file` e permanecem fora desta comprovação.
- ZIPs preservados previamente: Builds `forja-mineira-builds-v2.3.32-rc.2-DOOM-FINAL-01-TESTE-NAO-PUBLICAR.zip` e Guias `forja-mineira-guias-v1.2.6-CANDIDATA-TALENTOS.zip`. O ZIP antigo de Builds **não** é a fonte de versão 2.3.33.

### Inventário de produção verificado

| Plugin | WordPress ativo | GitHub main atual | Fontes WP listadas | Fontes GitHub | Diferenças de caminhos WP ↔ GitHub |
|---|---|---|---:|---:|---|
| Builds | **2.3.33** | **2.3.33** | 87 | 87 | Nenhuma entre arquivos PHP/CSS/JS/JSON/TXT/HTML permitidos |
| Guias | **1.2.6** | **1.2.4** | 10 | 8 | `docs/MANIFESTO_ADICAO_TALENTOS_v1.2.6.json` e `docs/MANIFESTO_ASSETS.json` somente em WP |

GitHub `main` lista **132 arquivos totais** no plugin Builds, incluindo 87 fontes legíveis e 42 imagens WebP; no plugin Guias, **23 arquivos totais**, incluindo 8 fontes legíveis e 15 imagens WebP. Não confundir contagem de fontes legíveis do WPVibe com inventário total, porque imagens e arquivos Markdown não são retornados por esse modo.

### Paridade de conteúdo já demonstrada

**Builds 2.3.33 ↔ GitHub main:** 29 arquivos de texto de produção foram efetivamente lidos e comparados. **27 tiveram SHA-256 idêntico** ao conteúdo correspondente da `main`, abrangendo plugin principal, classes centrais, controladores Dr. Doom, Hub, templates centrais, trechos de níveis e Home, JS de Doom, CSS e documentação de versão. **2 permanecem sem prova byte a byte:**

1. `assets/js/builds.js`: as 543 linhas foram comparadas; 542 são idênticas e a linha 285 foi substituída por `[REDACTED]` na resposta do WPVibe. Os hashes da resposta e do GitHub diferem por causa desse mascaramento, mas **não há divergência funcional comprovada**.
2. `data/doom-release.json`: leitura mascarada, com 2.394 bytes retornados versus 4.205 bytes no GitHub; não é legítimo declarar diferença de arquivo nem paridade byte a byte sem acesso aos bytes originais.

**Guias 1.2.6 ↔ ZIP candidato 1.2.6:** dos 10 arquivos de texto listados no WordPress, **8 tiveram SHA-256 exatamente igual** ao ZIP: `README.txt`, `forja-mineira-guias.php`, `assets/css/guide-warlock-items.css`, `assets/css/guides-hub.css`, `assets/js/guides-hub.js`, `assets/js/rank-math-integration.js`, `templates/guide-warlock-items.php`, `templates/guides-hub.php`. **2 manifestos JSON** retornaram conteúdo mascarado e não são verificáveis byte a byte por este método. As 17 imagens WebP e arquivos Markdown adicionais do candidato ainda não foram confrontados contra a instalação real.

**Builds 2.3.33 ↔ ZIP antigo de teste 2.3.32-rc.2:** amostra de 20 fontes: 8 idênticas, 10 com hashes diferentes e 2 presentes apenas na instalação atual — `includes/class-doom-release.php` e `data/doom-release.json`. Essa divergência é **esperada e não significa regressão**, pois a fonte correta a comparar com produção é a `main` 2.3.33.

### Decisão de governança e restante do gate

- **Builds:** versão 2.3.33 em WordPress e GitHub; paridade de caminhos das 87 fontes e 27 hashes verificados **PASS parcial**. Restam fontes não lidas, dois arquivos com mascaramento e recursos binários; **paridade integral ainda NÃO demonstrada**. Dr. Doom foi declarado resolvido pelo responsável em 20/11; **não reabrir desenvolvimento, ativar flags ou reconstruir o plugin** nesta auditoria.
- **Guias:** paridade do **código de funcionamento** instalado contra candidato 1.2.6 demonstrada em 8/8 arquivos; faltam os 2 manifestos mascarados, imagens e documentação. A `main` permanece em 1.2.4; **não criar PR de código 1.2.6 antes de comprovar pacote integral da instalação**.
- **WPVibe:** nesta retomada, a conta saiu de 13/100 para aproximadamente 99/100 chamadas; **nenhum reset reservado foi consumido** (saldo de 2). Não forçar novas leituras enquanto a cota estiver esgotando.
- **Próximo gate:** obter um export/backup confiável dos diretórios instalados ou relatório de hashes calculado diretamente na hospedagem, incluindo binários e arquivos não permitidos no WPVibe; confrontar com `main` e ZIPs. Somente depois encerrar ARQ-01B e discutir PRs de código faltantes, sem publicar ou fazer merge automático.

## 7. ARQ-01B.4 — Consolidação arquitetural e encerramento controlado (29/11/2026 BRT)

Esta seção prevalece sobre diagnósticos históricos de versão ou ações das seções anteriores. A atualização HUB-08 realizada em outra frente já incorporou a correção textual e a expansão condicional de Subclasses. Não promover novamente os candidatos antigos.

### Inventário vigente

| Componente | WordPress: evidência disponível | GitHub main (revisão e148f5a1d3c82c65de7c13277e07fe98f8377846) | Estado |
|---|---|---|---|
| Builds | 2.3.33, última leitura autenticada de 29/11 | 2.3.33, 132 arquivos | Versão alinhada, 87/87 caminhos de fonte e 27/29 hashes da amostra confirmados; paridade integral pendente |
| Guias | 1.2.7 R1, publicação autorizada documentada em HUB-08 | 1.2.7, 34 arquivos | Sincronização do release comprovada contra ZIP; QA público documentado; três PHP instalados não comparados por hash nesta versão |

**Guias — referência vigente e recuperação**
- Release: [HUB-08](https://github.com/Peruzini/forja-mineira-d20/blob/main/docs/releases/HUB-08/README.md). [ZIP 1.2.7 R1](https://drive.google.com/file/d/1Y4SnCU-nOtfQ_a-5wcI4RrSI7P87dSe-/view), SHA-256 `1fdde514304dab16cd88ced58381c1725f8e5d3dd81293243c02efda79d9bbb1`. O nome histórico CANDIDATA-R1-NAO-PUBLICAR é preservado; a promoção posterior é registrada pelo HUB-08.
- [Backup integral 1.2.6 do hPanel](https://drive.google.com/file/d/19YEzU2du3uPZMjqrx51xc8z6ryHFkepi/view), SHA-256 `291d0c8d7623bf78b737977a24525a130e31de1257b6383765494692190e8827`, 30/30 arquivos iguais ao ZIP 1.2.6 de referência. Manifesto: `docs/releases/HUB-08/HUB-08-backup-manifest.json`.
- Evidências da ARQ-01B.3B: 34/34 arquivos do ZIP R1 iguais à main então examinada; recuperação isolada R1 → 1.2.6 → R1 aprovada. Não foi executado rollback WordPress real.
- HUB-08 documenta 135/135 verificações Chromium, 31/31 arquivos não PHP via HTTP, cinco destinos HTTP 200, canonical do Hub e proteção da página 343 (Subclasses, rascunho naquela verificação). Não afirmar que o sexto card continua oculto sem nova verificação da página, nem publicar por esta auditoria.
- Shortcodes `[forja_guias_hub]` e `[forja_guia_itens_bruxo_1_5]` preservados; publicação de Subclasses segue fluxo editorial independente.

### Encerramento dos PRs superados

| PR | Head preservado | Resultado confirmado |
|---|---|---|
| #51 | `78c2c3ebd5602696c93b0a10ae6250c23289af91` | CLOSED, merged=false; correção isolada superada pela R1 |
| #50 | `eb4479214d053b94951ae75a54f3a5ecca0d5cf0` | CLOSED, merged=false; snapshot 1.2.6 preservado |
| #14 | branch documental existente | Mantido Draft, inventário atualizado, sem merge |

Branches `fix/arq-01b3a-guias-127-20261129` e `sync/wp-prod-guias-126-20261129` não excluídas. Comentários de encerramento: #51 `7266527009`, #50 `7266528178`. Nenhuma alteração na main, nos plugins ou no WordPress nesta etapa.

### Gates residuais

- Guias: paridade byte a byte dos três PHP da instalação R1 e teste integrado real de staging/rollback/Rank Math editor/Clusters/Builds não demonstrados. QA público e recuperação de arquivos não substituem esse teste.
- Builds: obter backup ou manifesto íntegro dos arquivos instalados 2.3.33 e comparar com main; não reabrir Dr. Doom. O release DOOM-PROD-01 2.3.32 é histórico, não o pacote atual 2.3.33.
- O WPVibe estava sem cota na ARQ-01B.3B; nenhum reset utilizado nesta etapa e nenhuma nova leitura autenticada. Não confundir a documentação de produção HUB-08 com uma leitura administrativa atual.
- ARQ-01B.4 concluída quanto ao encerramento e inventário documental. ARQ-01B global mantém ressalva de paridade integral; manter gate antes de novos PRs de sincronização de código. Próxima ação: ARQ-01B.5 — reconciliar evidências residuais, prioritariamente Builds 2.3.33, sem reinstalar plugins.

## 8. ARQ-01B.5 — Reconciliação residual (30/11/2026 BRT)

**Resultado: PASS para paridade ZIP de publicação × GitHub; HOLD para paridade integral da instalação WordPress.** Não há justificativa para nova sincronização ou reinstalação destes dois plugins.

### Método e evidência reexecutada nesta rodada
- Revisão GitHub main `e148f5a1d3c82c65de7c13277e07fe98f8377846`, árvore recursiva completa, não truncada.
- Arquivos ZIP baixados do Drive e lidos localmente: SHA-256 de cada pacote, CRC de todas as entradas, contagem de arquivos e SHA-1 de blob Git de cada arquivo (prefixo blob + comprimento + NUL + bytes originais). Ordenação lexicográfica de caminhos relativos e serialização UTF-8 de linhas caminho + TAB + blob SHA-1 + LF; SHA-256 do manifesto resultante comparado com a árvore remota. Mesma contagem e mesmo hash de manifesto demonstram correspondência integral de caminhos e conteúdo para ambos os pacotes.
- Não usar contagens históricas de comparação de candidatos antigos como prova da instalação atual.

| Componente | Pacote publicado, SHA-256 validado | Arquivos ZIP × main | SHA-256 do manifesto de blobs (ZIP = main) |
|---|---|---:|---|
| Builds 2.3.33 | `f098aee73a1c6e8ae2385202eb69bdc8cfde5536318261c9764786e8315d492a` | **132/132** | `0aca935e58d817de350e1d783d5bc471f3a7a9cf1a332e101eba502e37b4198b` |
| Guias 1.2.7 R1 | `1fdde514304dab16cd88ced58381c1725f8e5d3dd81293243c02efda79d9bbb1` | **34/34** | `373fdc8041745aa25c7aa29aa3807b38b6011440c774aa5d13502b582a5f2794` |

### Builds: fonte recuperada, sem reconstrução
- [ZIP 2.3.33 utilizado no FORJA-DUNCAN-08](https://drive.google.com/file/d/169xVCTwdJwgEkBTk2Sdt_Rhdo5O6GZ6N/view), 11.513.609 bytes, CRC PASS. Nome histórico CANDIDATA preservado; publicação documentada em `docs/releases/FORJA-DUNCAN-08/release-manifest.json`.
- 132 arquivos: 41 PHP, 36 JSON, 5 CSS, 3 JS, 2 TXT, 2 MD, 42 WebP, 1 PNG.
- Release documenta 21/21 casos browser, 32/32 navegação, 11/11 SEO público; relatório 08C registra Hub/Duncan/Doom/Voldemort HTTP 200. A leitura autenticada de 29/11 identificou 2.3.33 ativa. Amostra prévia de 27/29 hashes WordPress = GitHub; 2 mascarados, 87/87 caminhos de fonte. Estes números são evidência anterior, não nova leitura.
- O README FORJA-DUNCAN-08 informa expressamente ausência de backup integral novo do servidor, por decisão do responsável. A pasta de release contém pacote de instalação e rollback 2.3.32, não snapshot da pasta instalada 2.3.33. Não declarar 132/132 WordPress com base no pacote de instalação.
- Dr. Doom resolvido; não reabrir desenvolvimento. Fonte de recuperação atual: ZIP 2.3.33 acima; rollback histórico [2.3.32 DOOM-PROD-01](https://drive.google.com/file/d/1lKrBvbBZcybBBs9TfFX7m18t2cx4-GCi/view). Nenhum rollback executado.

### Guias: três PHP ainda não comprovados no diretório ativo
O HUB-08 documenta 31/31 arquivos não PHP iguais via HTTP e 135/135 testes Chromium. O pacote R1 e main são integralmente iguais. Hashes SHA-256 esperados dos PHP (calculados dos bytes do ZIP agora, não da instalação):
| Caminho relativo | SHA-256 esperado |
|---|---|
| forja-mineira-guias.php | `1c2dd1a8a168d880aaef907ea8ed2d5651e3c6ccf25be008115c7fdeeebe9c6d` |
| templates/guide-warlock-items.php | `99e8b01ae5a531436414395d875388ed38fbb52ac563311993d8ddce94e7c11c` |
| templates/guides-hub.php | `f3951cf6af2cffed6e1b814662d168e48cdc1ccf3672d52cc0c04b877af9e8b0` |

O backup integral 1.2.6 do hPanel permanece referência histórica. Não confundir PHP da versão anterior com R1. Não abrir URLs PHP para tentar obter código-fonte: utilizar apenas leitura administrativa autorizada ou export de arquivos da hospedagem.

### Gate residual objetivo
- WPVibe retornou 121/100, 0 disponíveis, dois resets preservados. Não foi realizada nova leitura de arquivos do WordPress nem consumido reset. Ferramentas da ponte diagnóstica disponível não expõem leitura de arquivos.
- Sem novo snapshot integral localizado nas pastas de publicação/biblioteca consultadas. Obter, via hPanel Gerenciador de arquivos, export ZIP dos dois diretórios `wp-content/plugins/forja-mineira-builds` e `wp-content/plugins/forja-mineira-guias`, ou manifesto SHA-256 computado diretamente na hospedagem por acesso autorizado. Somente leitura; não reinstalar nem publicar. Comparar caminhos/hashes e arquivos extras/ausentes. Não precisa de banco, credenciais de terceiros ou backup completo do site.
- Reconciliar quaisquer divergências reais antes de considerar paridade integral PASS. Teste integrado staging e rollback WordPress real também permanecem não executados, separadamente da auditoria de arquivos.
- ARQ-01B.5: **PASS de sincronização dos 166 arquivos de release; HOLD da prova de paridade integral da instalação.** Nenhum PR de código, merge, deploy ou alteração WordPress/main nesta rodada. PR #14 segue documental Draft.
