# EXEC-UX07-PLUGIN-01 — Relatório de implementação

**Projeto:** Forja Mineira D20  
**Data:** 11/10/2026  
**Status:** **Construção concluída para homologação (P1/P2/P4). Publicação NÃO autorizada.**  
**Plugin:** `forja-mineira-guia-subclasses` versão `1.0.0`  
**Shortcode:** `[forja_guia_subclasses_bruxo]`

## 1. Fontes e governança

- **Baseline aprovado:** UX-07 R5-E E3 — Artes R2 — [HTML original](https://drive.google.com/file/d/1aRNcf1t4B7on1l3Aq2XPSvR43ZjzD8Iw/view) e [ZIP](https://drive.google.com/file/d/1Om3Dn6Iqq0JcKIjinci-9H1NeXDJYDKs/view).
- **SHA-256 do HTML original usado:** `a1c512434cf3a1fe0838cf047301eedd24bdf3ac6d8bc1aef0f3a6f033f5879a` — coincide com a referência do relatório técnico R5-E R2.
- **Fonte de verdade dos ícones:** [manifesto ART-UX07-NAV-01 R2](https://drive.google.com/file/d/1wj_q0gtwa8derStMZoACN7rMg4szXv1Y/view).
- **Base canônica:** [BASE-SUB-01](https://docs.google.com/spreadsheets/d/1vBET86Pzc0TyYRgeIHslj-ED7rxFXt16xDeQjMWCAXk/edit). A aba `05_Comparador` contém 54 linhas de avaliações mais cabeçalho.
- **Status vigente:** [00_STATUS_VIGENTE_UX07](https://drive.google.com/file/d/14A6pcgjlQrAmlLoJEZYzbyrTGcgBe05u/view) promove R5-E R2 após aprovação visual; R5-D permanece rollback histórico.
- **GitHub:** [Peruzini/forja-mineira-d20](https://github.com/Peruzini/forja-mineira-d20). A listagem de `plugins/` na `main` não contém módulo de Subclasses. Nenhuma operação de escrita foi feita.

## 2. Arquitetura implementada

```text
forja-mineira-guia-subclasses/
├── forja-mineira-guia-subclasses.php
├── assets/
│   ├── css/guia-subclasses.css
│   ├── js/guia-subclasses.js
│   └── images/
│       ├── hero/thyra-hero.webp
│       ├── personagens/  (6 artes)
│       ├── patronos/     (6 ícones independentes)
│       └── navegacao/    (3 artes R2 + 1 FAQ aprovada)
├── templates/guia-subclasses.php
├── data/subclasses.json
├── ASSET_MANIFEST.json
├── docs/QA.md
├── README.md
└── CHANGELOG.md
```

O HTML aprovado foi diretamente particionado em template, CSS, JS, imagens e JSON. Não foram reescritos os textos nem as análises, modificadas artes, introduzidos rankings numéricos ou alteradas regras editoriais.

**Imagens:** 17 arquivos (sete planos/ilustrações CSS, seis insígnias individuais e quatro ícones de navegação); extração binária do Base64 com SHA-256 individual no manifesto. Não há carregamento de imagem do Drive em runtime.

**CSS:** 513 regras selecionadas e prefixadas sob `.fm-sub-guide`, com exceção intencional do seletor `body.fmsg-guide-page h1.entry-title/post-title` para evitar título duplicado emitido pelo tema na página com o shortcode. Mantém variáveis, dimensões, efeitos, cores e composição originais. `object-fit: contain` dos ícones R2 é preservado; nenhuma moldura externa foi adicionada.

**JS:** módulos originais concatenados sem dependências externas; a classe `js` é colocada apenas na raiz do guia (não no documento inteiro). Seleção manual, progressão por níveis, Vestígio, comparador e navegação R5-E mantidos.

**JSON:** cópia estrutural de `#base-comparator` do HTML aprovado. São 4 Patronos Core 2024, 2 suplementos 2026, 9 critérios por Patrono e 54 avaliações. `COMPLEXIDADE` e `DEPENDENCIA_RECURSOS` preservam `scaleType=CUSTO_OPERACIONAL` e `higherIsBetter=false`.

**WordPress:** PHP com funções/constantes `fmsg_`/`FMSG_`, shortcode exclusivo, assets enfileirados somente na página que contém o shortcode, `wp_json_encode` seguro e `esc_url` para paths de imagens, sem banco de dados ou efeitos persistentes.

## 3. Peso / carregamento

- HTML original auto-contido da R5-E: cerca de **9,77 MB**.
- HTML da prévia particionada: cerca de **93 KB** (fora CSS, JSON e imagens).
- CSS separado: aproximadamente **53 KB**; JS: aproximadamente **9 KB**; artes aprovadas externas: aproximadamente **7 MB** somadas.
- A separação permite cache por arquivo e lazy loading de imagens existentes, sem recomprimir nem alterar nenhuma arte aprovada.

## 4. Controle de mudanças e reversão

- Nenhum arquivo na Biblioteca, no Google Drive, no GitHub, nos plugins existentes ou no WordPress foi alterado.
- R5-D e R5-E original permanecem intactos.
- O pacote ZIP é um plugin WordPress instalável de **homologação**, não uma autorização para ativação/publicação em produção.
- Não há criação de tabelas, rotas, opções ou migrações. O rollback funcional no staging é desativar e remover o plugin, preservando o HTML R5-E e o pacote ZIP, ou restaurar backup integral se houver alterações externas.

## 5. Gate pendente

**Não foi possível executar homologação dentro do tema WordPress/SmartMag real sem ativar o plugin num staging acessível.** Exigem confirmação independente: cabeçalho sticky, admin bar, título do template, recorte do Hero, acessibilidade e compatibilidade com outros plugins. Detalhes e evidências no relatório de QA. NÃO publicar nem ativar em produção antes desse gate.
