<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

final class FMC_Relations {
    public static function effective_matrix( $cluster_id ) {
        $cluster_id = sanitize_key( $cluster_id );
        $cluster = FMC_Registry::get_cluster( $cluster_id );
        if ( ! $cluster ) { return array(); }

        $relations = ! empty( $cluster['relations'] ) ? $cluster['relations'] : array();

        // Troca de matriz somente com o destino WP 318 publicado e resolvido.
        // Com a página em rascunho, mantém exatamente a relação original de produção.
        if ( 'bruxo' === $cluster_id && ! empty( $cluster['relations_after_talentos_published'] ) ) {
            $talentos = FMC_Resolver::resolve( 'bruxo', 'talentos' );
            if ( $talentos && true === $talentos['published'] && ! empty( $talentos['url'] )
                 && 318 === (int) $talentos['page_id'] ) {
                $relations = $cluster['relations_after_talentos_published'];
            }
        }

        // Filtro público existente permanece compatível com integrações externas.
        return apply_filters( 'forja_d20_cluster_relations', $relations, $cluster_id );
    }

    public static function related( $cluster_id, $current_node ) {
        $relations = self::effective_matrix( $cluster_id );

        $current_node = sanitize_key( $current_node );
        $targets = isset( $relations[ $current_node ] ) ? (array) $relations[ $current_node ] : array();
        $result = array();

        foreach ( $targets as $target_id ) {
            $target_id = sanitize_key( $target_id );
            if ( $target_id === $current_node ) { continue; }
            $resolved = FMC_Resolver::resolve( $cluster_id, $target_id );
            if ( ! $resolved || empty( $resolved['url'] ) ) { continue; }
            if ( true !== $resolved['published'] ) { continue; }
            $resolved['id'] = $target_id;
            $result[] = $resolved;
        }

        return array_slice( $result, 0, 3 );
    }
}
