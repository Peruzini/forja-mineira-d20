# HOTFIX UX-07 v1.0.2 — Limpeza de marcas de prévia

**Data:** 11/10/2026  
**Baseline:** Plugin v1.0.1, que preserva a UX-07 R5-E com artes R2.  
**Estado:** Aprovado em QA isolado; implantação WordPress real **não executada**.

## Escopo realizado

1. Retirada do rodapé verde interno `<footer class="footer">` duplicado em relação ao rodapé do tema WordPress.
2. Retirada da etiqueta técnica `hero-note` do Hero (identificador de prévia UX).
3. Retirada da nota técnica `end-note` do final do FAQ (identificador da prévia R5-D).
4. Título da prévia local alterado para o título editorial da página.
5. Versão do plugin incrementada de 1.0.1 para 1.0.2 e Changelog atualizado.

**Preservado integralmente:** CSS, JavaScript, JSON, 17 imagens (arquivos byte a byte idênticos), informações editoriais importantes sobre fontes de 2026, seis cards/painéis, comparador, estrutura e shortcode `[forja_guia_subclasses_bruxo]`.

## QA

- PHP `-l` no plugin e template: **PASS**.
- JS `node --check`: **PASS**.
- Integridade de CSS, JS, JSON e 17 imagens em relação à v1.0.1: **PASS**.
- Verificações de interface no Chromium: **48/48 PASS**, em 1800, 1440, 390 e 320 px.
- Sem rodapé duplicado, sem avisos de versão R5-D/R5-E no Hero/FAQ, sem overflow horizontal.
- Seletor manual de Patronos e comparador presentes; sem exceções JavaScript.

## Limites

O QA visual foi feito em uma prévia isolada que simula um cabeçalho e contêiner WordPress. Não foram utilizados credenciais do WordPress nem publicada alteração em produção. WPVibe seguia indisponível por limite de chamadas no momento deste pacote. A ativação/atualização v1.0.2 e verificação do rodapé nativo do SmartMag **ainda precisam acontecer no site**.

## Rollback

A versão v1.0.1 permanece disponível no pacote anterior. Substituir v1.0.2 pela v1.0.1 caso apareça regressão em staging/produção. O tema SmartMag e demais plugins não foram alterados.
