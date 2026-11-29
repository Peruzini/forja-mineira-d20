# FORJA-GUIAS-1.2.6 — Talentos (Feats)

**Estado:** candidata isolada; NÃO INSTALAR em produção; WordPress preservado.

## Base
- Hub `forja-mineira-guias` v1.2.5 ativo em produção em 13/11/2026.
- WordPress Hub ID 12 `publish`, shortcode `[forja_guias_hub]`.
- WordPress Talentos ID 318 `draft` com slug `melhores-talentos-para-bruxo-dnd-2024` e shortcode `[forja_guia_talentos_bruxo_2024]`.
- Guia de Talentos plugin v1.2.1 ativo.
- Conjuradores ID 334 `publish`.

## Mudanças
- Novo gate estrito `fmg_get_public_warlock_feats_guide()` reutiliza padrão de Conjuradores.
- Novo card `Talentos`, Bruxo (Warlock), regras 2024; arte aprovada Rhazek da Biblioteca, icon `feats.webp`, filtro de nível/estilo, ordenação por publicação real.
- Rank Math Content Analysis reconhece novo guia apenas quando publicado.
- Mantidos `[forja_guias_hub]` e `[forja_guia_itens_bruxo_1_5]`, todo CSS/JS e demais cards.

## Critérios
1. Draft, private ou trash: nenhum card Talentos; todos os quatro cards antigos mantidos.
2. Publish + shortcode + permalink real e canonical compatível: card aparece.
3. Publish sem shortcode, canonical divergente ou permalink inválido: card oculto.
4. Ordenação por timestamp real; sem data fabricada.
5. Filtros: buscar 'talentos', categoria Talentos, classe Bruxo, nível e Limpar filtros.
6. Testar 1440/1280/1024/768/430/390/360/320 px e ausências de rolagem horizontal.
7. Verificar sem regressão 4 cards (estado atual) e 5 cards (estado futuro), destaque Invocações, seo, links, textos e imagens.
8. Submeter a staging + aceite visual antes de promover para produção.

## Riscos e notas
- A página 318 ainda está em rascunho: NÃO publicar para forçar teste.
- A candidata usa como base o ZIP completo v1.2.5 auditado; diferenças do PHP em produção frente a esse ZIP não foram comparadas byte a byte. Antes de instalar, reconciliar a v1.2.5 ativa e manter rollback fiel.
- `has-four-guides` permanece como nome de classe legado para grades com 4 ou mais cards. Não renomear sem revisão.
- Com 5 cards, linha final terá um único card no desktop; decidir visual depois do preview.

## Fonte e nomenclatura
- Documento SEO: `FORJA-SEO-CATALOGO-01` (12/11/2026).
- Documento de Guias: `GUIAS_V1_2_5_PLANEJAMENTO_E_CORRECAO.md`.
- Arte aprovada: https://drive.google.com/file/d/1RrSauUx34szaqQ1ymxmnrg1Hk1FsK2Dg/view

Nenhum push, instalação ou publicação WordPress executado.
