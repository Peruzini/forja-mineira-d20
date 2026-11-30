Forja Mineira D20 — Guias v1.2.7 — CANDIDATA R1 PARA HOMOLOGAÇÃO OFFLINE (NÃO PUBLICAR)

SHORTCODE DO HUB
[forja_guias_hub]

Página recomendada:
Título: Guias
Slug: guias

A versão 1.2.0 atualiza o Hub de Guias para a estrutura aprovada:
Hero editorial → Guia em Destaque → Busca/Filtros → Todos os Guias → Explore mais na Forja.

REGRAS DO HUB
- O Guia de Invocações é o destaque editorial atual.
- O destaque não é afetado pelos filtros.
- Os filtros são montados automaticamente a partir dos guias publicados no próprio Hub.
- Sistema/Classe só aparecem quando houver mais de uma opção real disponível.
- Sem cards artificiais de conteúdo “em breve”.
- Hero mantém Classes, Spells, Feats, Backgrounds e Itens como legendas editoriais, não como botões.

GUIAS ATUAIS
- Melhores Magias para Bruxo D&D 5e 2024
- Melhores Invocações Místicas para Bruxo
- Melhores Itens para Bruxo nos Níveis 1–5

URLS
O Hub localiza automaticamente a página publicada que contém:
[forja_guia_invocacoes_bruxo_2024]

Guia de itens canônico:
https://forjamineirad20.com.br/melhores-itens-para-bruxo-dnd-5e/

Atributos opcionais:
[forja_guias_hub magias_url="" invocacoes_url="" itens_url="" builds_url="" ferramentas_url=""]

SHORTCODE DO GUIA DE ITENS
[forja_guia_itens_bruxo_1_5]

Página recomendada:
Título: Melhores Itens para Bruxo D&D 5e: Níveis 1–5
Slug: melhores-itens-para-bruxo-dnd-5e

INSTALAÇÃO
1. No WordPress, vá em Plugins → Adicionar plugin → Enviar plugin.
2. Envie o ZIP deste pacote.
3. Se a versão anterior já estiver instalada, confirme a substituição/atualização.
4. Ative o plugin.
5. Na página Guias, mantenha o shortcode [forja_guias_hub].
6. Limpe cache do WordPress/Hostinger/CDN antes da validação visual.

VALIDAÇÃO RECOMENDADA
- Desktop e mobile.
- Hero e ícones.
- CTA do Guia de Invocações.
- CTA do Guia de Itens.
- Busca e filtros.
- “Limpar filtros”.
- Estado vazio.
- Links de Builds/Ferramentas.
- Ausência de H1 duplicado do tema.

Este pacote preserva o shortcode e o Guia de Itens existentes da v1.1.0.

NOVIDADES DA v1.2.1 — RANK MATH
- Integração oficial com a Content Analysis API do Rank Math para a página do Hub.
- O analisador passa a considerar o conteúdo editorial renderizado por [forja_guias_hub].
- Quando o Rank Math está ativo, ele assume título SEO, meta description, canonical, Open Graph e Schema.
- O SEO básico próprio do plugin continua apenas como fallback quando o Rank Math não está ativo.
- Nenhuma alteração visual no Hero, cards, filtros, assets ou layout da v1.2.0.
- Rollback seguro: tag Git v1.2.0 e ZIP v1.2.0 validado.

VALIDAÇÃO DA v1.2.1
1. Instalar/substituir o plugin no WordPress.
2. Abrir a página Guias no editor.
3. Confirmar que o Rank Math reconhece texto, headings e links do Hub além do shortcode.
4. Abrir /guias/ e confirmar que o visual permanece idêntico à v1.2.0.
5. Conferir o código-fonte e garantir uma única saída de meta description/Schema sob controle do Rank Math.


NOVIDADES DA v1.2.2 — TESTE MAGIAS
- Adiciona “Melhores Magias para Bruxo” em “Todos os Guias”.
- Ordem da biblioteca: Magias → Invocações → Itens.
- Nova arte aprovada da Elyra abrindo um portal, sem texto rasterizado.
- Categoria “Magias” entra automaticamente nos filtros derivados da biblioteca.
- Guia em Destaque permanece Invocações Místicas com Maera, sem alteração.
- Bloco final “Continue na Forja” e seus links permanecem inalterados.
- Integração do Hub com Rank Math passa a considerar também o Guia de Magias.
- Esta é uma candidata de TESTE; não substitui automaticamente a v1.2.1.
- Rollback seguro: forja-mineira-guias-v1.2.1-ROLLBACK.zip.


AJUSTE DE INTERAÇÃO — CANDIDATA v1.2.2
- O banner inteiro de “Guia em Destaque” passa a ser clicável e leva ao Guia de Invocações.
- Cada card de “Todos os Guias” passa a ser um único link acessível para o respectivo guia.
- “Ler guia →” permanece como CTA visual, sem link aninhado.
- Hover/focus do card inteiro reforça a interação com borda, elevação e zoom mínimo da arte.
- Badges e metadados continuam informativos e não viram links independentes.

AJUSTE FINAL DA v1.2.2 — CARDS CLICÁVEIS SEM SUBLINHADO
- Banner inteiro do Guia em Destaque permanece clicável.
- Cards de Magias, Invocações e Itens permanecem clicáveis por inteiro.
- Remove sublinhados herdados do tema WordPress em títulos, descrição, edição, metadados e CTAs internos.
- Mantém hover, foco por teclado, bordas, botões e identidade visual do Hub.
- Nenhuma mudança na v1.2.1 de rollback.

- Hotfix de compatibilidade: remove sublinhado herdado do tema WordPress em todos os links do Hub, preservando cards inteiros clicáveis.


NOVIDADES DA v1.2.3 — CLUSTER NATIVO EM ITENS
- Migra a continuidade do Guia de Itens da ponte temporária do tema para o próprio plugin consumidor.
- Remove o callout estrutural antigo `.fmg-build-callout` do Guia de Itens.
- Remove o footer interno `.fmg-guide-footer`; o fechamento passa a usar apenas o footer global do tema.
- Adiciona o slot nativo `do_action( 'forja_d20_cluster_slot', 'bruxo', 'itens' );` no fechamento do Guia.
- Se o plugin Clusters estiver desativado, o Guia continua funcional e apenas o módulo de continuidade não aparece.
- O shortcode `[forja_guia_itens_bruxo_1_5]`, a URL canônica, o Hub de Guias, o Rank Math e os assets aprovados permanecem inalterados.
- A ponte temporária do tema foi removida após validação da integração nativa; o CSS externo de espaçamento da página foi preservado.
- Rollback imediato: v1.2.2.
- Integração nativa validada estrutural e visualmente antes da promoção para produção/GitHub.


NOVIDADES DA v1.2.4 — HUB / NAVEGAÇÃO GERAL
- Consolida no plugin Guias o padrão visual aprovado para os cards finais Builds, Ferramentas e Guias de Classe.
- O bloco continua sendo navegação geral do Hub e NÃO integra o Cluster semântico de Bruxo.
- A linguagem visual é irmã do Clusters: card creme/dourado, faixa lateral, ícone em moldura, hover/focus e densidade compacta.
- Responsividade: 3 colunas no desktop; 2 + 1 no tablet; 1 coluna compacta no mobile.
- Reduz o padding inferior interno de .fmg-guides-hub__shell de 82 px para 32 px.
- O tema fica responsável apenas pelo espaçamento externo da página /guias/: margem do artigo, parágrafo Gutenberg vazio e distância para o footer global.
- Nenhuma alteração no conteúdo, URLs, Rank Math, shortcode [forja_guias_hub], cards de biblioteca ou integração nativa de Itens.
- Promovida para PRODUÇÃO/GitHub em 04/10/2026 após validação visual do Hub com tema limpo.
- Rollback imediato: v1.2.3.


NOVIDADES DA v1.2.5 — CANDIDATA / HUB DE GUIAS (13/10/2026)
- Atualiza o plugin principal completo, preservando os 15 WebPs originais da v1.2.4.
- Adiciona a arte canônica Vaeros e o quarto card de Itens Mágicos para Conjuradores.
- Exibe o novo card SOMENTE se a página ID 334 estiver publish, contiver
  [forja_itens_conjuradores_2024], possuir permalink HTTP(S) válido e não tiver
  canonical customizado divergente. Rascunhos nunca entram no catálogo público.
- Ordena os guias pela data real de publicação (mais recente primeiro), com desempate
  estável pela ordem anterior. Sem datas artificiais.
- Grade 2x2 no desktop largo com quatro guias; mantém o layout aprovado com três.
- Rótulo transversal Conjuradores, sem classificá-lo como exclusivamente Bruxo.
- Mantém busca, filtros, estado vazio, Limpar filtros, Invocações em destaque,
  Rank Math (sem meta/canonical/Schema duplicados) e os dois shortcodes anteriores.
- O conteúdo editorial do analisador Rank Math inclui Conjuradores apenas se público.

INSTALAÇÃO SOMENTE EM STAGING
1. Fazer cópia dos arquivos e banco do staging, mantendo a v1.2.4 intacta.
2. Substituir via Plugins → Adicionar novo → Enviar plugin (substituir existente).
3. Confirmar versão 1.2.5 e que a única pasta raiz é forja-mineira-guias/.
4. Validar como anônimo e como editor a /guias/, busca, filtros e links.
5. Checar a página 334. Enquanto draft, devem aparecer apenas três guias.
6. Após publish + canonical validado, conferir data, quarto card e URL verdadeira.
7. Conferir Rank Math, cache e SmartMag antes de solicitar promoção a produção.

ROLLBACK PARA v1.2.4
1. Desativar a candidata no staging se necessário.
2. Restaurar o ZIP integral de v1.2.4 (ou checkout do estado original no GitHub)
   por substituição de plugin, sem mexer no plugin independente de Conjuradores.
3. Limpar cache e validar [forja_guias_hub] e [forja_guia_itens_bruxo_1_5].
4. Confirmar que os três cards e todos os assets originais permanecem intactos.

GATE: desenvolvimento candidato; NÃO há PASS de WordPress nem autorização de publicação.


NOVIDADES DA v1.2.6 — GUIA DE TALENTOS (FEATS)
- Mantém a v1.2.5 como baseline, inclusive o card Conjuradores/Vaeros e as quatro imagens de cards anteriores.
- Novo card: Melhores Talentos para Bruxo D&D 5e 2024. Imagem Rhazek aprovada na Biblioteca, cópia local própria no Hub.
- Gate: WordPress page ID 318 precisa estar publish, possuir shortcode [forja_guia_talentos_bruxo_2024], permalink HTTP(S) válido e canonical customizado compatível. Rascunho = nenhum card Talentos.
- Ordenação existente por publicação real, filtros e Rank Math preservados. O HTML do Hub/JS/CSS NÃO foram modificados nesta candidata.
- Grade existente da v1.2.5 com >=4 cards continua em duas colunas no desktop largo. Com 5 guias, a última linha terá um card; ajustes geométricos só após aprovação visual.
- Não altera o Guia de Talentos (plugin separado), o Cluster Bruxo, shortcode existente ou WordPress.
- Ver docs/QA-v1.2.6-talentos.md antes de qualquer homologação.


HUB-04C / 1.2.7 — Subclasses: página 343, shortcode forja_guia_subclasses_bruxo. Card e Rank Math condicionais; arte Thyra original; sem publicação. Baseline 1.2.6: 8 fontes funcionais idênticas à instalação segundo ARQ-01B de 29/11; paridade integral de binários/manifestos ainda pendente. NÃO INSTALAR antes de homologação e rollback integral verificado.

HUB-05A — Revisão R1: chips de filtros construídos via DOM/textContent; sem staging. Instalação somente após homologação, backup e autorização independente.
