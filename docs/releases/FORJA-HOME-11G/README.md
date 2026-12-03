# FORJA-HOME-11G — Registro definitivo de produção

Publicação direta autorizada e executada em 03/12/2026 (11F): PASS operacional. A Home canônica usa o plugin existente `forja-home-b5-votacao-02`, nome Forja Mineira D20 — Home, versão **2.0.0-rc.2**. A denominação candidata do ZIP é histórica; não renomear a versão ou reconstruir o pacote. Página inicial estática ID 10, tema Forja 0.1.0.

## Artefato e código
- Commit homologado: c5f72a1025f10da6910b7b9e0775bdf8e6136a4c
- Branch: feature/home-11e-homologation; integração: [PR #56](https://github.com/Peruzini/forja-mineira-d20/pull/56).
- [CI 11E](https://github.com/Peruzini/forja-mineira-d20/actions/runs/47163230087) SUCCESS; [runtime isolado](https://github.com/Peruzini/forja-mineira-d20/actions/runs/47164490418) SUCCESS. Não repetir homologação 11E.
- [ZIP exato](https://drive.google.com/file/d/1H7ueT5JB-bglWFiNIsYc-16sFgtJxVDX/view), 5.865.181 bytes, 32 arquivos, SHA-256 `41262516aaa1c58eb39896dce7c7c4cac1bc89ad80bce21cbb843598437f3944`. Comparação binária 11G: 32/32 arquivos iguais ao commit homologado, sem faltantes ou excedentes.
- [Backup integral dos seis plugins](https://drive.google.com/file/d/1m7STtmdZvqLziCh80dUF7_WLaJSKZw3B/view), SHA-256 `17208b96a1981a760aa5d0bfe208aadd2b25b5e2542cc581a2182e2a4de425bf`, CRC PASS. Não é backup integral do banco/tema.
- Main antes da integração: 4513a6d354e65131cd647e7a76007c9d31fc15cb; mudanças paralelas exclusivamente docs/releases/NEWS-18-DOC-01 (2 arquivos), sem sobreposição.

## Inventário e responsabilidades
Home consolidada ativa, mantém shortcodes existentes e dependência Builds 2.3.33; Guia Hub 1.2.8, Ferramentas, Radar, Duncan e demais plugins preservados. Aposentados em produção, sem exclusão: forja-home-b3-hotfix 1.0.0, forja-home-b4-vencedor 1.0.1, forja-home-correcao 1.0.0, forja-home-v2 0.9.0-rc.1. Código legado preservado no GitHub exclusivamente como histórico/rollback. Home e Hub têm catálogos distintos: cinco guias na Home e três ferramentas, sem exigir atualização editorial do Hub por esta entrega.

## Evidência de produção 11F
[Relatório JSON](https://drive.google.com/file/d/16tAqRV6Q-IxyIGH5jLoCr9ZnvzOboqns/view) e [capturas/HTML/GET](https://drive.google.com/drive/folders/1l2ndmSHyM46cFlwiu3G-bWTRPUTdGgbh). Home canônica HTTP200 cache HIT, CSS/JS 2/2 idênticos ao ZIP, seis blocos únicos, três itens Na Forja Agora, cinco guias, três ferramentas, três opções de voto; Radar dinâmico Warlord no momento da validação. Chromium 1440/390, zero overflow/erros JS, filtros 5→1→5, menu responsivo; mobile recebeu HTTP304 com DOM carregado, não HTTP200 independente. Sete páginas internas HTTP200 sem CSS/JS Home. GET votação antes/depois idêntico: poll_id=2, open=true, has_voted=false. Zero POST; contagens privadas não foram verificadas. Cache renovado automaticamente, sem purge global. PHP novo comprovado pelo HTML versionado e assets, não por inspeção interna de OPcache. Acesso independente Hostinger não revalidado em 11F; WPVibe limitou chamadas, WPZOOM/painel permitiram publicação. Sem regressão crítica observada, sem rollback. Nenhuma alteração de SEO/GA4, tema ou banco executada.

## Rollback
Restaurar B5 1.0.2 do backup verificado, diretório completo, sem sobreposição; reativar os quatro complementos preservados, mantendo Builds ativo; limpar apenas cache da Home e verificar os blocos originais, páginas internas e GET da votação. Não desinstalar, excluir tabelas/votos, resetar rodada ou restaurar banco integral. Se necessário, acesso independente autorizado; não testar rollback destrutivamente em produção. [Procedimento oficial](https://docs.google.com/document/d/1TIqlTw-pfZG26ahPRstM9NDKNlPTP0IDXl5DtLwg4TM/edit).

11G é documentação e sincronização de código, não uma nova implantação. SEO e GA4 permanecem fora do escopo.
