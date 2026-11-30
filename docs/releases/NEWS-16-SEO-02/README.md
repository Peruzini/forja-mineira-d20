# NEWS-16 SEO-02 — hotfix implantado (30/11/2026)

## Escopo
Sincronização dos dois arquivos PHP efetivamente alterados em produção: Home B5 1.0.2 e Radar 0.1.5-R5-CANDIDATO. Sem mudança adicional no WordPress. Versões ativas mantidas. A cópia de `forja-radar-dnd.php` nesta pasta é evidência do arquivo ativo, não um plugin instalável completo: a árvore do Radar não estava versionada na main. O arquivo Home ocupa seu caminho canônico. Não implantar esta pasta como plugin.

- Radar: aceita noticias-de-warcraft para consultas e classificação, mas preserva regra de seleção do template single anterior.
- Home: consulta última notícia em noticias-dnd OU noticias-de-warcraft.
- Posts 499 e 470 permaneceram categoria 19, mídia 497/471, HTTP 200, canonical própria e hash de conteúdo inalterado.
- Resultado: Radar 12 (9 notícias/1 playtest/2 regras de mesa), busca Warcraft 6, paginação 6+6 sem repetição, Home aponta para 499, votação presente. Chrome headless 390/1440: sem overflow nas quatro páginas e imagens dos cards carregadas.
- Resumo manual de 499 corrigido na etapa C, corpo inalterado (SHA-256 9427033c48c913c9cffd88ba80a4eb3cc21d6e77f4b7c8803d94a2a9b246182d).

## Hashes dos arquivos sincronizados
| Arquivo | SHA-256 |
|---|---|
| Radar | 17354b2f4a5e2f40ed9e4ec3c824c7debe781bcd11ac8aadd8746874b4496f38 |
| Home | 145d6a01c7cd1206f4cf38c09568839f71cc68d54cc9994dcf7f7462028b6af2 |

Rollback, código original, diffs e QA: [Drive — pacote SEO-02A](https://drive.google.com/file/d/14hBaYiHIvdaEhU0JA52tawE8jFVcaewj/view). Hash do ZIP c4b1d7a9a7b1fafd2e6ea7f901ba92364a62f8dac623a581c91efad2445e899d. Não substituir o plugin completo por este snapshot. Captura do restante do Radar e versionamento de release são pendências de governança, separadas da correção funcional.
