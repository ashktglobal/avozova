<?php
/**
 * Avozova Theme - Notice Control
 *
 * File: inc/customizer/controls/avozova-notice.php
 *
 * Reusable notice control for WordPress Customizer.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the Avozova Notice Control.
 */
if (
    class_exists( 'WP_Customize_Control' ) &&
    ! class_exists( 'Avozova_Notice_Control' )
) {

    class Avozova_Notice_Control extends WP_Customize_Control {

        /**
         * Customizer control type.
         *
         * @var string
         */
        public $type = 'avozova-notice';

        /**
         * Render notice content.
         *
         * @return void
         */
        public function render_content() {

            if ( empty( $this->description ) ) {
                return;
            }
            ?>

            <div class="avozova-notice-control" role="note">
                <?php echo esc_html( $this->description ); ?>
            </div>

            <?php
        }
    }
}