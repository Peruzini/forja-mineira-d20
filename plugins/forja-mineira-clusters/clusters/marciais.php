<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * CLUSTER-DUNCAN-01 — nó inerte.
 * Não tem page_id nem fallback: a URL/ID só podem ser adicionados após
 * conferir a página canônica publicada. Não existem relações/editoriais ainda.
 */
return array(
    'label' => 'Combatentes Marciais',
    'system' => 'D&D 5e 2024',
    'default_title' => 'Continue explorando o combate marcial.',
    'subtitle' => 'Builds e guias práticos de combate, quando estiverem publicados.',
    'nodes' => array(
        'duncan' => array(
            'title' => 'Duncan, o Alto — Guerreiro 1–20',
            'label' => 'Duncan',
            'role' => 'build',
            'variant' => 'build',
            'eyebrow' => 'BUILD DE GUERREIRO',
            'description' => 'Guerreiro (Fighter) Mestre de Batalha (Battle Master), com espada, escudo e proteção tática.',
            'cta' => 'Explorar build →',
            'icon' => 'builds.webp',
            // Sem page_id, shortcode ou fallback até a homologação da URL de Duncan.
        ),
    ),
    'relations' => array(),
);
