# HOTFIX-UX07-NAV-01 — 1.0.3

**Projeto:** Forja Mineira D20  
**Escopo:** navegação editorial Patronos / Estilos / Comparador / FAQ da R5-E R2  
**Data:** 11/10/2026  
**Origem:** plugin v1.0.2 homologação  
**Status:** PASS em prévia isolada; **não implantado no WordPress**.

## Falha reproduzida

Na versão 1.0.2, clicar FAQ rola até sua seção, mas o item ativo permanece **Comparador**. Confirmado em Chromium com viewport 1440×900 (FAQ a 274px do topo) e 390×844 (FAQ a 171px do topo).

A implementação antiga marcava seções apenas quando a borda superior passava um corte fixo ao topo (nav inferior +30px desktop, 30px mobile). FAQ perto do fim do documento não conseguia cruzar esse limite pela restrição de rolagem máxima.

## Correção

1. O script calcula linha de leitura com `max(limite inferior da barra + offset, 42% da altura da janela)` para acompanhar as seções efetivamente visíveis.
2. A manipulação de URL com `history.pushState` usa recuperação segura quando executada em prévias sem origem válida; falhas no histórico não interrompem `scrollIntoView()`.
3. Sem alterações em cores, CSS, arte, textos, dados mecânicos, ranking, estrutura de menus ou tema SmartMag.
4. Versão PHP e changelog atualizados para 1.0.3.

## QA Chromium

**112 de 112 testes PASS**, abrangendo 1440, 1280, 1024, 768, 430, 390, 360 e 320 px. A bateria inclui cliques e marcação por rolagem dos quatro destinos, ativação do FAQ no fundo da página, menu mobile, ausência de rolagem horizontal, ausência de exceções JS, seis cards e 54 avaliações preservadas.

Também comparados checksums de todos os arquivos da versão anterior: somente `assets/js/guia-subclasses.js`, `forja-mineira-guia-subclasses.php` e `CHANGELOG.md` diferem, além deste novo relatório.

O QA é de uma prévia em Chromium com os arquivos extraídos do plugin. **Não é teste dentro do WordPress/SmartMag real**.

## Instalação e rollback

O plugin tem pasta raiz `forja-mineira-guia-subclasses` e shortcode `[forja_guia_subclasses_bruxo]`. Antes de substituir uma instalação existente, fazer backup da pasta completa e registrar a versão atual; instalar/atualizar 1.0.3 apenas com a aprovação vigente e acesso administrativo. Limpar caches, validar desktop e mobile na URL efetiva; caso ocorra regressão, restaurar a pasta completa do backup (v1.0.2 ou a versão realmente instalada).

**Nenhuma operação realizada em WordPress ou GitHub.**
