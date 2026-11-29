# SPELL-06F — Preparação para publicação direta com rollback

**Política do projeto (29/11/2026):** **SEM STAGING**. Testes em branch/Chromium → avaliação do pacote → backup da instalação REAL → publicação direta **somente mediante autorização expressa** → smoke no WordPress publicado → rollback imediato se necessário.

## Versões e origem
- Plugin: `forja-mineira-guia-magias`.
- Baseline GitHub `main` auditada: commit **`6c811b33ae5a6d87cd0d0fcfc5d98c503e7e84d6`**, versão **1.0.9**.
- Candidato: branch `release/spell-06f-guia-magias-1-0-10-20261129`, criada diretamente da `main`. Versão **1.0.10**.
- Somente três ajustes do SPELL-06E.1 são trazidos: `assets/css/guide-spells.css` (grid mobile), `assets/js/guide-spells.js` (ARIA/foco), `templates/guide-spells.php` (semântica dos diálogos). O PHP principal altera **apenas** cabeçalho e constante da versão.
- A cadeia de PRs de trabalho #20/#21/#22/#24/#25/#28 continua isolada, sem merge. **NÃO** importar o exportador de 391 magias e o adaptador experimental para este lançamento.

## Artefatos da CI
O workflow `SPELL-06F release candidate e rollback (SEM DEPLOY)` gera um artefato com:
1. `qa/spell-06f/output/guia-magias-1.0.10-RELEASE-CANDIDATE.zip` — plugin completo candidate, com diretório raiz correto.
2. `qa/spell-06f/output/guia-magias-1.0.9-github-baseline-ROLLBACK.zip` — **somente um snapshot do GitHub**, não é backup verificado da instalação real.
3. `qa/spell-06f/output/manifest.json` e `SHA256SUMS.txt` — commit exato, tamanhos, hashes dos ZIPs, contagens e arquivos permitidos.
4. `qa/spell-06f/index.html` e capturas de Chromium desktop/mobile para conferência.
A CI é **read-only** no GitHub e não possui ações de deploy, credenciais WordPress ou merge.

## Pré-publicação — gates obrigatórios

1. **Inspecionar o plugin realmente instalado no WordPress**: confirmar a versão, localização, arquivos efetivos, eventuais diferenças locais e capacidade de recuperar. A `main` no GitHub **não comprova** que o plugin instalado seja byte a byte igual.
2. **Backup de produção real**: copiar a pasta completa `wp-content/plugins/forja-mineira-guia-magias/` (ou backup completo do site) diretamente do servidor; verificar abertura e integridade, anotar versão, data, local de armazenamento e hash do backup. Sem essa evidência, **NÃO PUBLICAR**.
3. Confirmar acesso com permissão para restaurar arquivos, e registrar a rota de reversão por painel/gerenciador de arquivos. Não usar staging.
4. Revisar `manifest.json`, o SHA da `main`, o resultado do CI, o checksum dos dois ZIPs e as capturas. Se `main` avançar, recalcular todo o pacote contra nova base — o script falha fechado.
5. **Obter autorização explícita** para instalar a versão 1.0.10 em produção.

## Publicação direta — somente após autorização

- Registrar o commit e o backup restaurável em mãos. Se o WP estiver em versão diferente, interromper e reconciliar antes.
- No WordPress, instalar/substituir **somente** o plugin por meio do método suportado pela instalação (p. ex. Plugins → Adicionar plugin → Enviar plugin, aceitar substituição quando oferecida). Alternativa: substituir a pasta **somente por operador autorizado** com backup prévio. Não mexer nos outros plugins.
- Limpar caches da página/assets se necessário.
- Abrir a página real que contém o shortcode `[forja_guia_magias_bruxo_2024]`; confirmar 94 cards (91 Core/3 HoF), busca PT/EN, filtros, reset, detalhe, CSS, imagens e ausência de erro JS/PHP; nas larguras 390 e 360 px conferir botão Filtros inteiro, diálogos ARIA e navegação por teclado.
- Conferir links canônicos de build e itens, outros shortcodes impactados e se a página publicada mantém indexação/canonical previstos.
- Gravar evidências da verificação de produção e o estado final. **Não publicar o catálogo de 391 IDs** neste release.

## Critérios de rollback

**Acionar rollback se:** página sem carregar, shortcode ausente, perda de cards, erro JS/PHP, botão Filtros novamente cortado, regressão de conteúdo, quebra da página em mobile/desktop ou erro severo de acessibilidade.

1. Desfazer a instalação **restaurando a cópia da pasta do plugin obtida do WordPress real**, não presumir que o ZIP da versão 1.0.9 do GitHub seja idêntico ao que estava instalado.
2. Quando e somente quando a equivalência do plugin real com o baseline GitHub tiver sido comprovada, é aceitável usar `guia-magias-1.0.9-github-baseline-ROLLBACK.zip` como plano alternativo de restauração.
3. Esvaziar caches aplicáveis; reabrir a página do shortcode e confirmar 94 cards, 91/3, filtros e links.
4. Registrar incidente, rollback executado, estado restaurado e evidência de verificação.
5. Não desativar o plugin indefinidamente sem necessidade; priorizar restauração segura da versão que funcionava.

## Limitações e liberação
Este bloco não acessa WordPress e não executa backup real de produção. CI, ZIP e prévia **não autorizam** a publicação. Ainda é obrigatório que o responsável confirme o backup live e aprove a instalação. O plugin e o site publicado **não foram alterados** pela criação desta branch.

**Próximo bloco:** SPELL-06G — autorização e publicação direta controlada, somente com comprovação do backup real de WordPress.
