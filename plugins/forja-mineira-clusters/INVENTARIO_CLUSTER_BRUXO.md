# Inventário inicial — Cluster Bruxo

Data: 02/10/2026
Status: etapa 1 concluída antes da integração do plugin.

## Magias

Bloco estrutural atual: `Continue na Forja` com três cards:
- Melhores Itens para Bruxo;
- Voldemort — Bruxo 1–20;
- Mais Guias da Forja.

Decisão para integração:
- substituir o bloco estrutural inteiro pelo slot central;
- novo conjunto: Invocações → Itens → Voldemort;
- `Mais Guias da Forja` sai do slot do cluster porque `/guias/` é navegação geral, não relação principal do cluster;
- links contextuais dentro do conteúdo permanecem manuais.

## Invocações

Bloco estrutural atual: `Continue na Forja` com dois cards:
- Voldemort — Bruxo 1–20;
- Melhores Itens para Bruxo.

Decisão para integração:
- substituir o bloco inteiro pelo slot central;
- novo conjunto: Magias → Itens → Voldemort;
- links de fonte/referência externa permanecem fora do cluster.

## Itens

Bloco estrutural atual:
- callout único `Quer ver isso em uma build completa?` apontando para Voldemort.

Decisão para integração:
- substituir o callout estrutural pelo slot central;
- novo conjunto: Magias → Invocações → Voldemort;
- FAQ e conteúdo editorial permanecem inalterados.

## Voldemort

Estado atual:
- a build termina no conteúdo do nível 20;
- não existe um bloco estrutural final de continuidade do cluster.

Decisão para integração:
- adicionar slot após o conteúdo final da build, antes do fechamento do componente;
- conjunto: Magias → Invocações → Itens;
- não alterar links contextuais ou referências dentro dos níveis.

## Resultado da auditoria inicial

- Magias: possui continuidade estrutural, mas não aponta diretamente para Invocações.
- Invocações: possui continuidade estrutural, mas não aponta para Magias.
- Itens: possui apenas um destino estrutural (Voldemort).
- Voldemort: não possui bloco final de continuidade estrutural.

Conclusão: o cluster central resolve uma inconsistência real e substitui blocos redundantes em vez de adicionar mais um bloco às páginas.


## CLUSTER-TALENTOS-DUNCAN-01 | 1.0.7-CANDIDATA (13/11/2026)

- Nó `talentos` / `guide`, WP ID 318, sem fallback adivinhado. Em 13/11 a página ainda estava `draft`; slug cadastrado `melhores-talentos-para-bruxo-dnd-2024`.
- Matriz histórica permanece em `relations` até `published=true` da página 318. Depois a matriz aprovada em 10/10 é usada por `FMC_Relations::effective_matrix()`.
- Após publicação: `magias → invocacoes, voldemort, talentos`; `invocacoes → magias, voldemort, itens`; `itens → magias, voldemort, invocacoes`; `voldemort → magias, talentos, itens`; `talentos → magias, voldemort, invocacoes`.
- Duncan: nó inerte em cluster separado `marciais`, sem relações, URLs ou page_id. Não criar cards até decisão editorial futura.
- O plugin Guia de Talentos 1.2.1 ativo não contém slot na última parte do template inspecionada; `forja_cluster` deve ser inserido uma única vez no final da página 318 após autorização da publicação.
- Candidata gerada de ZIP v1.0.6-TESTE homologado; NÃO instalada, NÃO publicada.

## FORJA-SUB-01B — candidata 1.0.8
Matriz aprovada em 29/11/2026. Subclasses (343) indisponível: matriz 1.0.7 intacta. Subclasses e Talentos elegíveis: Magias → Subclasses/Voldemort/Talentos; Invocações → Subclasses/Voldemort/Itens; Subclasses → Magias/Invocações/Talentos. Só Subclasses elegível: Magias e Invocações → Subclasses/Voldemort/Itens; Subclasses → Magias/Voldemort/Invocações. Demais origens preservadas. Slot real e QA WordPress pendentes.
