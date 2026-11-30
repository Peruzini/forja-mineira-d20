# FORJA-SUB-06 — Procedimento técnico de publicação integrada
Status: PREPARADO / HOLD PUBLICAÇÃO. Página 343 em rascunho. Não publicar nesta etapa.
## Baseline técnica
Subclasses 1.0.5 (SUB-03), Clusters 1.0.8-CANDIDATA (SUB-04), Hub 1.2.7 R1 (HUB-08). Pacotes e rollbacks referenciados no manifesto. GitHub deverá espelhar os pacotes já instalados, não representar aprovação editorial nem futura versão.
## Gates externos — receber, não refazer
Base: decisão vigente de fontes Grau C, percepção passiva e redação dos avisos; 18 avaliações do comparador já aprovadas na SUB06 segundo registro R1H. UX/Design: entregáveis aprovados para contraste e avisos, conforme encaminhamentos R1H-01/A11Y-01. QA: aceite da versão final integrada, incluindo A11Y-02 e verificações complementares/performances indicadas; SEO: aceite do snippet/social e plano pós-publicação. Fonte de encaminhamentos: https://docs.google.com/document/d/130mK0jgsKfqQkoAoDgV9qakVyMpL1DgC4BQ0nujXNGc/edit (registros R1F–R1I).
Não assumir que aceite anterior abrange novas correções. Se houver novos entregáveis, integrar exclusivamente os aprovados, incrementar a versão real, registrar diff, recuperar snapshot integral da versão a substituir, validar ZIP e encaminhar ao QA. Não reinstalar por rotina.
## Ordem operacional
1. Receber os aceites das frentes e a autorização explícita do titular para publicação.
2. Conferir página 343, shortcode [forja_guia_subclasses_bruxo], status draft, permalink aprovado e versões ativas. Preservar conteúdo/metadados existentes; arquivar snapshot do estado da página e hashes dos pacotes finais, confirmar rollback recuperável.
3. Se houver atualização de plugin aprovada, instalar apenas o pacote autorizado e conferir ativação; manter página em rascunho até aceite.
4. Publicar somente a página 343. Não criar página duplicada nem acrescentar shortcode de Clusters; contrato interno já integrado.
5. Confirmar HTTP 200 do permalink, renderização do shortcode, Hub com seis cards, um único card Subclasses, matriz Clusters: Magias -> Subclasses/Voldemort/Talentos; Invocações -> Subclasses/Voldemort/Itens; Subclasses -> Magias/Invocações/Talentos. Preservar demais relações. Limpar cache apenas das URLs afetadas se necessário. Se Home exigir novo destaque, consumir pacote aprovado da frente responsável; não inventar alteração.
6. Encaminhar a QA e SEO para os respectivos aceites pós-publicação. Não assumir indexação nem solicitar em nome da frente SEO.
7. Consolidar versão final e evidências no GitHub/Drive, sem alterações alheias.
## Rollback
Se a publicação falhar, retornar a página 343 ao rascunho primeiro, verificar ocultação automática no Hub/Clusters, invalidar cache das páginas afetadas. Se regressão comprovadamente ligada a plugin, restaurar somente o plugin afetado usando ZIP de rollback verificado; preferir snapshot integral da versão imediatamente anterior quando houver substituição. Não rebaixar outros plugins por padrão. Confirmar catálogo de cinco cards e matriz pré-publicação. Não excluir página, votos, dados ou URLs. Registrar incidente.
## Escopo
Não é auditoria QA/UX/SEO/Base. As respectivas liberações ainda devem ser recebidas. Nenhuma publicação, reinstalação ou modificação de conteúdo nesta etapa.
