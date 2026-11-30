# Changelog — Forja Mineira D20 — Guias v1.2.5 CANDIDATA

Data: 13/10/2026. Estado: **somente candidata / sem autorização para produção**.

## Funcionalidade
- Preparado o quarto card, “10 Melhores Itens Mágicos para Conjuradores no D&D 5e 2024: Níveis 1–5”, com Vaeros aprovado.
- Card só entra no catálogo público quando a página WordPress ID 334 for `publish`, estiver com o shortcode correto e o permalink real não conflitar com um canonical customizado. Rascunhos nunca aparecem.
- Metadados transversais de Conjuradores sem rotular como conteúdo exclusivo do Bruxo; imagem de classe e categoria Itens.
- Ordenação do catálogo por `post_date_gmt`/timestamp de publicação do WordPress, decrescente e com empate estável. Não mexe no Destaque (Invocações).
- Grade 2×2 na largura de desktop >= 1180 px quando houver quatro guias; três guias mantêm estilo original; responsividade do Hub preservada.
- Análise editorial do Rank Math reflete quarto guia somente se estiver publicado, sem inserir novas tags `canonical`, `title` ou Schema.

## Inalterado
- 15 WebPs originais, sem qualquer reamostragem nem substituição; apenas adição da arte canônica de Vaeros.
- `[forja_guias_hub]`, `[forja_guia_itens_bruxo_1_5]`, JS de filtros, SEO/fallback, URL de Itens para Bruxo, estrutura da página e integrações anteriores.
- Nenhum plugin complementar foi instalado ou utilizado.

## Arquivos afetados
- `forja-mineira-guias.php`
- `templates/guides-hub.php`
- `assets/css/guides-hub.css`
- `README.txt`
- Novo `assets/images/guia-itens-conjuradores-hero-vaeros-aprovada.webp`
- Documentos em `docs/` (distribuição, rollback, manifesto e QA).

## QA
Sintaxe PHP, JS, testes de fluxo WordPress simulados, preview HTML e navegador desktop/tablet/mobile: aprovados OFFLINE. **Staging WordPress / SmartMag / Rank Math real / cache / status atual da página 334: pendentes.**
