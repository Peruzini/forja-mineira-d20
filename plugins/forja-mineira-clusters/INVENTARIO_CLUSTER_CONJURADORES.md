# Inventário — Cluster Conjuradores (FORJA-CLUSTER-EXP-02)

**Pacote:** forja-mineira-clusters v1.0.6-TESTE, preparado a partir de v1.0.5-PRODUCAO.
**Estado:** candidata instalável para QA, não homologada em produção.

| Nó | Tipo | WP page ID | Condição | Destinos estruturais |
| --- | --- | --- | --- | --- |
| `itens_conjuradores` | `guide` | 334 | Só resolver como link quando `publish` | Nenhum |
| `doutor_destino` | `build` | 351 | Só resolver como link quando `publish` | `itens_conjuradores` (1 card se publicado) |

A inclusão dos nós no Registry não publica páginas e não injeta conteúdo automaticamente.
O componente do Doom deve chamar **um** dos mecanismos existentes:

`[forja_cluster cluster="conjuradores" atual="doutor_destino"]`

ou, via PHP:

`do_action( 'forja_d20_cluster_slot', 'conjuradores', 'doutor_destino' );`

Não usar os dois simultaneamente. O guia de Itens continua sem card estrutural de saída; um eventual link contextual para Doom depende de validação SEO posterior.

**Integridade:** `clusters/bruxo.php` e todos os arquivos WebP devem permanecer idênticos à versão 1.0.5-PRODUCAO. Os cards de Bruxo não podem ser reordenados nem substituídos aqui.

**Referência:** Biblioteca `PLANEJAMENTO_PLUGIN_CLUSTERS.md` §39 e `DECISOES_CONSOLIDADAS.md` §39.
