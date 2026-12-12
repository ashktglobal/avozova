<?php
/**
 * Avozova - Reusable Tabs Control
 * 
 *  File: inc/customizer/controls/avozova-tabs.php
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( class_exists( 'WP_Customize_Control' ) ) :

    /**
     * Class Avozova_Tabs_Control
     */
    class Avozova_Tabs_Control extends WP_Customize_Control {

        /**
         * Control type.
         *
         * @var string
         */
        public $type = 'avozova_tabs';

        /**
         * Tabs list.
         *
         * @var array
         */
        public $tabs = array();

        /**
         * Constructor.
         */
        public function __construct( $manager, $id, $args = array() ) {
            parent::__construct( $manager, $id, $args );

            if ( ! empty( $args['tabs'] ) && is_array( $args['tabs'] ) ) {
                $this->tabs = $args['tabs'];
            }
        }

        /**
         * Render content for the control.
         */
        public function render_content() {

            if ( empty( $this->tabs ) ) {
                return;
            }
            ?>
            <div class="avozova-customizer-tabs-wrapper">
                <div class="avozova-tabs-navigation">
                    <?php
                    $is_first = true;

                    foreach ( $this->tabs as $tab_id => $tab_label ) {

                        $active_class = $is_first ? 'active' : '';

                        printf(
                            '<button type="button" class="avozova-tab-btn %s" data-tab="%s">%s</button>',
                            esc_attr( $active_class ),
                            esc_attr( $tab_id ),
                            esc_html( $tab_label )
                        );

                        $is_first = false;
                    }
                    ?>
                </div>
            </div>
            <?php
        }
    }

endif;