# FORJA-GUIAS-1.2.5 — Relatório técnico, auditoria e QA

**Data de referência:** 13/10/2026  
**Status:** candidato para STAGING, **não homologado no WordPress e não publicado**.

## Fontes recuperadas
- Planejamento e retificação canônicos (Drive): https://drive.google.com/file/d/1X_Qn0w4u_K9DtxblKzpYn2SBrDIH90vY/view
- Plugin inteiro da branch main do GitHub: https://github.com/Peruzini/forja-mineira-d20/tree/main/plugins/forja-mineira-guias
- Prévia R1 aprovada (Drive): https://drive.google.com/file/d/1Ho3eX1tH6ICTZiMG5QnCmXq6g4WaArCE/view
- Relatório R1: https://drive.google.com/file/d/1judWlRpcpVP2n3XykYVG-zb_SVb17xyS/view
- Vaeros aprovado: https://drive.google.com/file/d/1Qmwhp7VS5UoaD8D_gv_PVG4hrNrNUojb/view
- Página pública do Hub: https://forjamineirad20.com.br/guias/

## Insumos e rastreabilidade
- **23 arquivos originais recuperados e conferidos por Git blob SHA-1** (8 textuais + 15 imagens WebP).
- As **15 WebPs existentes não foram alteradas byte a byte**. As duas artes alternativas da prévia R1 não foram incorporadas ao plugin.
- Adição exclusiva da imagem Vaeros na pasta `assets/images`.
- Ajustes mínimos realizados nos quatro arquivos registrados no changelog.
- O plugin independente de destino `forja-mineira-guia-itens-conjuradores` e sua base de dados foram mantidos fora do escopo.

## Regras implementadas
1. Página WordPress 334 precisa existir, ser `page`, ter status `publish`, conter `[forja_itens_conjuradores_2024]`, ter permalink verdadeiro HTTP(S) e não possuir canonical Rank Math customizado divergente. Caso contrário, quarto card ausente. **Não monta URL com o slug do rascunho.**
2. Data de publicação dos três guias existentes consultada pelo `url_to_postid` e `get_post_time` do WordPress. Ordenação decrescente, com índice de origem para desempate. Em caso de URL não resolvida, timestamp 0 (sem inventar data).
3. Filtros existentes recebem o novo card por seus atributos, mantendo reset e vazio. Com apenas três guias continuam funcionais.
4. Guia em Destaque é estático, mesmo que o catálogo seja ordenado de novo.
5. Rank Math: análise editorial do quarto guia somente se estiver publicado; nenhum novo title, canonical, meta description ou Schema foi adicionado.

## Resultados de QA — offline
| Ensaio | Resultado | Evidência |
|---|---|---|
| Sintaxe PHP: principal e templates | PASS (offline) | `php -l` |
| Sintaxe JavaScript do Hub | PASS (offline) | `node --check` |
| WordPress simulado, 16 assertivas (draft, publish, shortcode, canonical, datas, shortcodes, Rank Math) | PASS (mock, não WordPress) | Harness PHP local |
| CSS e cards no navegador Chromium | PASS (HTML stand-alone) | Screenshots e `browser_qa.json` |
| Viewports pedidos | PASS (offline) | 1440, 1280, 1024, 768, 430, 390, 360, 320 px |
| Grade 2×2 em 1440/1280 | PASS (offline) | CSS grid computado + capturas |
| 3 guias quando destino está em draft | PASS (mock/browser) | `rascunho-3-cards.html` |
| Busca por Vaeros e estado vazio | PASS (browser local) | Chromium / JS real |
| Filtros, chips, limpar filtros | PASS (browser local) | Chromium / JS real |
| Ausência de rolagem horizontal e de erro JS | PASS (offline) | Todos os oito viewports |
| Integridade ZIP + imagens originais | PASS (ZIP local) | CRC + hashes Git e SHA256 |
| Página WP 334: status atual | **PENDENTE** | Conector WPVibe limitado por franquia diária em 13/10/2026; auditoria 10/10 registrava `draft` |
| SmartMag, WordPress, Rank Math real, editor autenticado, cache | **PENDENTE** | Apenas staging real consegue validar |
| Status canônico e links após publicação da página 334 | **PENDENTE** | Depende de WordPress real |

## Observações da UX
A prévia editorial de 4 cards contém Vaeros, com rosto e orbe visíveis, mas o quarto card não é um link ativo na prévia estática: assim não finge URL pública existente. A prévia separada de 3 cards reproduz o comportamento esperado no rascunho.

## Procedimento staging (NÃO PRODUÇÃO)
1. Fazer backup do staging (banco, arquivos e plugin original 1.2.4).
2. WordPress → Plugins → Adicionar novo → Enviar plugin → `forja-mineira-guias-v1.2.5-CANDIDATA.zip`. Confirmar substituição **da mesma pasta** `forja-mineira-guias/`, não instalação paralela.
3. Conferir versão 1.2.5 e funcionamento de `[forja_guias_hub]` e `[forja_guia_itens_bruxo_1_5]`.
4. Anônimo: enquanto página 334 for rascunho, catálogo deve conter exatamente três guias. Conferir os três links/arts originais.
5. No painel WordPress conferir ID 334 e SEO (status, shortcode, permalink, canonical). Não publicar rascunho só para testar.
6. Se posteriormente for publicada com canonical validada, validar quarto card, ordenação real e link resolvido. Não presumir slug.
7. Repetir testes 1440/1280/1024/768/430/390/360/320, SmartMag, Rank Math analisador, URL canônica, cache/CDN, responsividade, busca, filtros, estado vazio, chips e Limpar filtros.
8. Exigir aceite explícito antes de eventual promoção a produção.

## Rollback seguro 1.2.4 (STAGING)
1. Restaurar `forja-mineira-guias-v1.2.4-ROLLBACK.zip` (integral, extraído dos 23 arquivos hash-conferidos do GitHub).
2. Substituir a pasta inteira `forja-mineira-guias/` e reativar, se necessário.
3. Limpar todos os caches e repetir teste dos dois shortcodes, três cards e links.
4. A página 334, seu plugin independente, suas recomendações e suas URLs não são alterados por este rollback.

## Pendências impeditivas de publicação
**Não homologar para produção sem acesso WordPress staging, validação status/página 334, teste SmartMag/Rank Math real, links e permalinks, cache, editor/autenticado e confirmação explícita de aceite.** Nenhum push, merge ou ação em WordPress de produção foi realizado.
