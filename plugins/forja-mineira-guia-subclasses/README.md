# Forja Mineira D20 — Guia de Subclasses de Bruxo

Versão: **1.0.0**, pronta para QA e homologação, **não publicada**.

## Origem

Conversão direta de **UX-07 R5-E E3 / Artes R2**. O conteúdo HTML, comparador e scripts de seleção são extraídos do baseline aprovado. CSS foi prefixado com `.fm-sub-guide` para reduzir conflitos de tema. Imagens Base64 foram extraídas como arquivos binários byte-idênticos (SHA-256 no `ASSET_MANIFEST.json`).

## Instalação em staging

1. Fazer backup do ambiente WordPress de homologação.
2. Plugins → Adicionar novo → Enviar plugin → selecionar o ZIP completo.
3. Ativar **somente no staging**.
4. Criar página de teste com `[forja_guia_subclasses_bruxo]` e conferir os viewports e componentes documentados no QA.
5. **Não publicar a página nem promover a produção sem autorização específica**.

## Dependências

WordPress, PHP 7.4+, navegador moderno com JavaScript habilitado. Nenhum CDN, biblioteca JS ou Google Drive necessário em runtime. 
A navegação sticky respeita `--ux07-theme-sticky-offset` (defina em CSS do tema, se existir cabeçalho fixo), e o offset de admin bar `--wp-admin--admin-bar--height`.

## Compatibilidade e segurança

- Prefixo PHP: `fmsg_` / `FMSG_`; shortcode: `[forja_guia_subclasses_bruxo]`.
- Carregamento dos assets condicionado à presença do shortcode.
- Template inclui `esc_url` para imagens e JSON codificado por `wp_json_encode`.
- Não altera post types, options, rewrites, conteúdo publicado ou qualquer outro plugin.

## Rollback

Desativar e excluir o plugin de homologação. A prévia aprovada R5-E e a versão anterior R5-D permanecem preservadas fora deste pacote. Nenhuma migração no banco é executada.


### Hotfix 1.0.2
Remove os elementos internos de prévia (rodapé duplicado e notas Hero/FAQ) mantendo o layout e as ressalvas mecânicas dos suplementos.

## Candidata 1.0.5
Instalar por substituição da 1.0.3 apenas após autorização. Shortcode original mantido. Não instalar o hotfix independente R5-F. Slot opcional Clusters: forja_d20_cluster_slot(bruxo, subclasses), fora da raiz editorial, sem conteúdo até cadastro aprovado; shortcode manual tem precedência.
