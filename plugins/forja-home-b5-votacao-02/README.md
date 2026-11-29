# Forja Mineira D20 — Home B5 R8.1 | Plugin WordPress v1.0.1

Este é o **plugin funcional**, distinto das prévias HTML autossuficientes. Instala-se sobre o WordPress atual, **sem modificar o tema, cabeçalho, footer, guias, URL canônica, B3, B4 ou o plugin principal de Builds**.

## Escopo aprovado

- Bloco `[forja_home_build_cycle]` na Home: Duncan, o Alto (nova build, esquerda), Dr. Destino (build anterior, direita); paridade de cards; enquadramento da arte de Duncan em 5% no desktop e top no mobile.
- Votação 02 real, Link × Sauron × Percy Jackson; sem resultado público durante a votação. Registros em tabela dedicada `wp_forja_b5_votes_02` (prefixo conforme a instalação). Votação 01 permanece separada.
- Radar D&D abaixo da votação, arte aprovada, chamada editorial e **última notícia dinâmica**, selecionada pela categoria `noticias-dnd`.
- Separação entre Radar e guia por CSS, sem grandes vazios.
- Header, menu principal, footer e renderização das demais seções continuam de responsabilidade do tema e dos plugins existentes.

## Pré-requisito obrigatório — build de Duncan

Quando o pacote foi criado, a página de Duncan **não estava publicada** no WordPress. Por segurança, o plugin não altera visualmente o ciclo enquanto não existir um ID de página de Duncan publicado e vinculado.

Após instalar/ativar o plugin:

1. Publique e teste a página definitiva de Duncan com seu conteúdo e URL canônica.
2. Acesse **Forja Mineira → Rodada 02 — Home B5** no painel WordPress.
3. Preencha o **ID da página de Duncan** (o ID WordPress, não uma URL fictícia) e confira “Aceitar votos”.
4. Salve. A partir daí, o shortcode exibe B5; antes disso, B3/B4 continuam inalterados.
5. Teste a Home em desktop e celular, o link de Duncan, o Radar e um voto real controlado. Confira o contador privado e feche a rodada ao final.
6. Limpe o cache LiteSpeed após a implantação.

## Segurança e limitações da votação

- POST validado no servidor, candidato restrito a três opções e rodada fixa `2`.
- Registro único por identificador do navegador, gravado como hash com salt WordPress; limita até 20 registros por rede em 24 horas. Não armazena IP bruto no banco.
- A votação anônima **não garante um voto por pessoa** entre dispositivos/navegadores diferentes. Não usar os números como eleição auditada.
- Administradores consultam contadores privados e podem encerrar/reabrir a rodada. Não há reset automático e o histórico da votação 01 não é tocado.
- `GET /wp-json/forja-home-b5/v1/vote` retorna somente status/participação; não publica contagens.

## Rollback

Desative **Forja Mineira D20 — Home B5 (Votação 02)**. O shortcode volta à apresentação anterior B3+B4; nenhuma alteração ao tema, footer, páginas ou outros plugins precisa ser revertida. Os votos da Rodada 02 permanecem no banco para auditoria.

## Testes locais

- PHP 8.4: arquivos PHP passaram `php -l`.
- JavaScript: passou `node --check`.
- Artes: 6 WebP extraídos sem modificação dos originais e verificados por SHA256 quando disponível no manifesto.
- Prévia do componente: desktop 1440 e móvel 390; sem overflow horizontal; submissão simulada do endpoint passou. **Teste real de WordPress/backend ainda depende da instalação.**

## 1.0.1
- Ajuste de contraste exclusivo do CTA de Doutor Destino. Sem alteração da lógica de votação.

## 1.0.2
- Register the admin submenu after the Builds parent menu. Frontend and voting unchanged.
