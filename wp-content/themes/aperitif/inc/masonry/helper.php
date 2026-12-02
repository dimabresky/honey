<?php

if ( ! function_exists( 'aperitif_include_masonry_scripts' ) ) {
	/**
	 * Function that include modules 3rd party scripts
	 */
	function aperitif_include_masonry_scripts() {
		wp_enqueue_script( 'isotope', APERITIF_INC_ROOT . '/masonry/assets/js/plugins/isotope.pkgd.min.js', array( 'jquery' ), false, true );
		wp_enqueue_script( 'packery', APERITIF_INC_ROOT . '/masonry/assets/js/plugins/packery-mode.pkgd.min.js', array( 'jquery' ), false, true );
	}
}

if ( ! function_exists( 'aperitif_theme_include_masonry_scripts' ) ) {
    /**
     * Function that include modules 3rd party scripts
     */
    function aperitif_theme_include_masonry_scripts() {
        wp_enqueue_script( 'isotope' );
        wp_enqueue_script( 'packery' );
    }
}

if ( ! function_exists( 'aperitif_enqueue_masonry_scripts_for_templates' ) ) {
	/**
	 * Function that enqueue modules 3rd party scripts for templates
	 */
	function aperitif_enqueue_masonry_scripts_for_templates() {
		$post_type = apply_filters( 'aperitif_filter_allowed_post_type_to_enqueue_masonry_scripts', '' );
		
		if ( ! empty( $post_type ) && is_singular( $post_type ) ) {
			aperitif_include_masonry_scripts();
		}
	}
	
	add_action( 'aperitif_action_before_main_js', 'aperitif_enqueue_masonry_scripts_for_templates' );
}

if ( ! function_exists( 'aperitif_enqueue_masonry_scripts_for_shortcodes' ) ) {
	/**
	 * Function that enqueue modules 3rd party scripts for shortcodes
	 *
	 * @param $atts array
	 */
	function aperitif_enqueue_masonry_scripts_for_shortcodes( $atts ) {
		
		if ( isset( $atts['behavior'] ) && $atts['behavior'] == 'masonry' ) {
			aperitif_include_masonry_scripts();
		}
	}
	
	add_action( 'aperitif_core_action_list_shortcodes_load_assets', 'aperitif_enqueue_masonry_scripts_for_shortcodes' );
}

if ( ! function_exists( 'aperitif_theme_register_masonry_scripts_for_list_shortcodes' ) ) {
    /**
     * Function that add masonry scripts to array
     *
     * @param array $scripts
     *
     * @return array
     */
    function aperitif_theme_register_masonry_scripts_for_list_shortcodes( $scripts ) {
        $scripts['isotope'] = array(
            'registered'    => true
        );
        $scripts['packery'] = array(
            'registered'    => true
        );
        return $scripts;
    }
    add_filter( 'aperitif_core_filter_registered_list_scripts', 'aperitif_theme_register_masonry_scripts_for_list_shortcodes' );
}