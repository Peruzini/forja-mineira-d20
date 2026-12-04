# DIMENSIONAMENTO-06 — Forja Dimensional B+C v1.0.0

Plugin autônomo, opt-in para post 532 (NEWS-18, B) e page 419 (Relógios de Tensão, C). Os IDs e seletores correspondem à inspeção pública de 04/12/2026. Nenhum post, script, shortcode, opção, template ou plugin existente é regravado. Outros IDs não carregam a folha CSS. Os tokens incluem ambos os perfis para futura integração. Não é uma migração completa.

B: shell 1440, leitura 780, índice 260, gap 32, ferramenta 1200. C: shell 1600, leitura 800, índice 280, gap 36, ferramenta 1400. Com índice B aberto a largura funcional máxima é 1100 (1440−48−260−32). O índice usa details nativo; fechado, passa acima do conteúdo e libera a coluna. Em mobile preservam-se os breakpoints da matéria e da ferramenta. Hero e arte intactos.

Instalação: compactar exclusivamente o diretório forja-dimensional e instalar como plugin em preview/staging. Não ativar no site público antes de aprovação da prévia de integração. Rollback: desativar o plugin; não há migração de dados nem alteração dos posts.

Próximos adaptadores após aprovação do piloto: Home/Radar/hubs; builds; guias; ferramentas; Magias e Talentos por último (1760px atuais preservados). Não usar CSS genérico em .wrap/.article. Não reduzir largura de catálogos por override global.

Limite: CSS integrado em código, ainda não executado no WordPress real. A inspeção REST dos Relógios é conteúdo renderizado, não backup raw. Nenhum reset WPVibe utilizado. A checagem final deve verificar desktop/mobile, navegação e scripts em uma única prévia, sem reabrir estudos.
