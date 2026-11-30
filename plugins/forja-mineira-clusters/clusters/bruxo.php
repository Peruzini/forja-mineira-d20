<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

return array(
    'label' => 'Bruxo (Warlock)',
    'system' => 'D&D 5e 2024',
    'nodes' => array(
        'magias' => array(
            'title' => 'Melhores Magias para Bruxo',
            'label' => 'Magias',
            'role' => 'guide',
            'variant' => 'guide',
            'eyebrow' => 'GUIA DE MAGIAS',
            'description' => 'Escolhas por nível, função e uso prático para aproveitar melhor seus espaços de Magia de Pacto.',
            'cta' => 'Ver guia de magias →',
            'icon' => 'spells.webp',
            'shortcode' => 'forja_guia_magias_bruxo_2024',
            'fallback_path' => '/melhores-magias-para-bruxo-dd-5e-2024/',
        ),
        'invocacoes' => array(
            'title' => 'Melhores Invocações Místicas para Bruxo',
            'label' => 'Invocações',
            'role' => 'guide',
            'variant' => 'guide',
            'eyebrow' => 'GUIA DE INVOCAÇÕES',
            'description' => 'Compare Invocações Místicas (Eldritch Invocations) por nível, função e estilo de jogo.',
            'cta' => 'Ver guia de invocações →',
            'icon' => 'bruxo-warlock.webp',
            'shortcode' => 'forja_guia_invocacoes_bruxo_2024',
            'fallback_query' => 'Invocações Místicas Bruxo',
        ),
        'itens' => array(
            'title' => 'Melhores Itens para Bruxo',
            'label' => 'Itens',
            'role' => 'guide',
            'variant' => 'guide',
            'eyebrow' => 'GUIA COMPLEMENTAR',
            'description' => 'Defesa, foco arcano e equipamentos que complementam suas escolhas e sua build.',
            'cta' => 'Ver guia de itens →',
            'icon' => 'itens.webp',
            'fallback_path' => '/melhores-itens-para-bruxo-dnd-5e/',
        ),
        'voldemort' => array(
            'title' => 'Voldemort — Bruxo 1–20',
            'label' => 'Build',
            'role' => 'build',
            'variant' => 'build',
            'eyebrow' => 'BUILD COMPLETA',
            'description' => 'Veja essas decisões aplicadas em uma progressão completa, nível a nível.',
            'cta' => 'Explorar build →',
            'icon' => 'builds.webp',
            'fallback_path' => '/voldemort-dnd-5e-build-bruxo/',
        ),
        'talentos' => array(
            'title' => 'Melhores Talentos para Bruxo D&D 5e 2024',
            'label' => 'Talentos',
            'role' => 'guide',
            'variant' => 'guide',
            'eyebrow' => 'GUIA DE TALENTOS',
            'description' => 'Compare talentos Core 2024 e suplementos por nível, pré-requisitos e sinergia com sua build.',
            'cta' => 'Explorar guia de talentos →',
            'icon' => 'bruxo-warlock.webp',
            // Sem fallback de busca ou URL não aprovada. Page ID 318 define a identidade.
            'page_id' => 318,
        ),
        'subclasses' => array(
            'title' => 'Melhores Subclasses de Bruxo D&D 2024',
            'label' => 'Subclasses',
            'role' => 'guide',
            'variant' => 'guide',
            'eyebrow' => 'GUIA DE SUBCLASSES',
            'description' => 'Compare Patronos por estilo de jogo, progressão e sinergias com suas escolhas de Bruxo.',
            'cta' => 'Comparar Patronos →',
            'icon' => 'ux07-r5e-nav-patronos-r2-192.webp',
            // Identidade fixa; sem fallback especulativo.
            'page_id' => 343,
            'require_canonical' => true,
        ),
        'guias' => array(
            'title' => 'Mais Guias da Forja',
            'label' => 'Guias',
            'role' => 'navigation',
            'variant' => 'library',
            'eyebrow' => 'BIBLIOTECA DE GUIAS',
            'description' => 'Continue por Magias, Invocações, Itens, Classes e outros conteúdos publicados.',
            'cta' => 'Abrir Guias →',
            'icon' => 'forja-bussola-institucional.webp',
            'fallback_path' => '/guias/',
        ),
    ),
    'relations' => array(
        // Build no centro quando faz parte do trio: replica a hierarquia visual aprovada no Guia de Magias.
        'magias' => array( 'invocacoes', 'voldemort', 'itens' ),
        'invocacoes' => array( 'magias', 'voldemort', 'itens' ),
        'itens' => array( 'magias', 'voldemort', 'invocacoes' ),
        'voldemort' => array( 'magias', 'invocacoes', 'itens' ),
    ),
    // Após a publicação de Talentos (WP 318), ativar exatamente a matriz homologada em 10/10.
    // Enquanto Talentos estiver draft/privado, a matriz de produção acima não deve mudar.
    'relations_after_talentos_published' => array(
        'magias' => array( 'invocacoes', 'voldemort', 'talentos' ),
        'invocacoes' => array( 'magias', 'voldemort', 'itens' ),
        'itens' => array( 'magias', 'voldemort', 'invocacoes' ),
        'voldemort' => array( 'magias', 'talentos', 'itens' ),
        'talentos' => array( 'magias', 'voldemort', 'invocacoes' ),
    ),
    // FORJA-SUB-01B: matrizes diferenciais independentes de Talentos e Subclasses.
    'relations_after_subclasses_published' => array(
        'magias' => array( 'subclasses', 'voldemort', 'itens' ),
        'invocacoes' => array( 'subclasses', 'voldemort', 'itens' ),
        'subclasses' => array( 'magias', 'voldemort', 'invocacoes' ),
    ),
    'relations_after_subclasses_and_talentos_published' => array(
        'magias' => array( 'subclasses', 'voldemort', 'talentos' ),
        'invocacoes' => array( 'subclasses', 'voldemort', 'itens' ),
        'subclasses' => array( 'magias', 'invocacoes', 'talentos' ),
    ),
);
