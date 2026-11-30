# B4 v1.0.1 — Correção da arte Dunk & Egg

**Correção pontual:** a versão 1.0.0 continha PHP escapado como texto no atributo `src` da imagem. A versão 1.0.1 gera corretamente o URL de `assets/images/duncan-art-home-01-vitoria-duncan-egg.webp`, preservando todos os outros componentes.

Instale o ZIP por **Plugins → Adicionar plugin → Enviar plugin** e escolha **Substituir pelo enviado** quando WordPress detectar que a versão 1.0.0 já está instalada. Mantenha **Home B3 Hotfix** e **Forja Mineira — Builds** ativos. Após instalação, limpe o cache LiteSpeed e recarregue a Home.

**Rollback:** desativar **Home B4 Vencedor** restaura a votação anterior sem alterar B3, tema, guias nem conteúdos.

---

# FORJA HOME B4 — Dunk vencedor (hotfix v1.0.1)

**Objetivo:** substituir apenas a votação na página inicial pelo painel aprovado da vitória de **Dunk com Egg**. Todo o restante da Home B3 é preservado.

## Instalação
1. Confirmar o plugin `Forja Mineira D20 — Home B3 Hotfix` ativo e fazer backup do WordPress.
2. WordPress → **Plugins → Adicionar plugin → Enviar plugin**, instalar o ZIP e ativar **Home B4 Vencedor** como plugin separado. Não desativar o B3.
3. Limpar cache LiteSpeed. Conferir a Home em desktop e em 390 px: Dunk + Egg, texto de vencedor, sem opções de voto ou botão de votar.
4. Confirmar que na mesma Home permanecem Na Forja Agora, Dr. Destino, Voldemort, os três banners de guias e todos os links publicados.
5. Para reverter, **desativar somente Home B4 Vencedor** e purgar cache; o antigo bloco de votação B3 reaparece, sem alterações no plugin Builds.

## Implementação
- Filtro `do_shortcode_tag` a **80** após o hotfix B3 (20), somente em `is_front_page()` para `[forja_home_build_cycle]`.
- Substituição isolada do `<aside id="votacao-proxima-build">`, mantendo essa âncora no painel vencedor.
- CSS versionado, enfileirado apenas na Home; sem CSS global.
- A imagem WebP aprovada foi incorporada ao plugin (arte original preservada na Biblioteca/Drive, sem recriação).
- Não altera o tema WordPress, Guias, páginas, configurações e dados/endpoint da votação. Não altera o GitHub.
- Nenhum percentual de voto ou número de votos foi inventado; nenhuma URL de build de Duncan foi fabricada.

## Limites
- Plugin temporário até consolidação futura no `forja-mineira-builds` com autorização específica. Este ZIP **não altera sozinho** o WordPress: precisa ser instalado/ativado.
- Exige a marcação HTML atual do plugin Builds/B3; se o template original mudar, a substituição falha sem modificar a saída.
- O preview HTML é separado do plugin e inclui um controle de comparação que **não** vai para produção.
