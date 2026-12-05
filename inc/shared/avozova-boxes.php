<?php
/**
 * Avozova Theme - Generic Box System
 *
 * File: inc/shared/avozova-boxes.php
 *
 * Box System gives ONLY the structure:
 * - a wrapper and N empty slots (N = MIN_BOXES to MAX_BOXES).
 * - one generic HTML structure, repeated by count.
 * - it knows nothing about title, description, link, radio
 *   cards or icons. Other components fill each slot through
 *   a callback.
 * - reusable in both Customizer and frontend.
 *
 * The wrapper ALWAYS has "avozova-boxes-wrapper" and
 * "avozova-boxes-count-N"; every slot ALWAYS has "avozova-box-item"
 * and "avozova-box-N". Classes passed by a component are ADDED to
 * these, never replace them, so box size and grid stay
 * centralized in avozova-boxes.css.
 *
 * Usage (from any other file):
 *   $boxes = AVOZOVA_Boxes_Manager::get_box_instance( $count );
 *   $boxes->render_empty_boxes( function ( $index ) {
 *       // echo this slot's content ($index starts at 1).
 *   }, array(
 *       'wrapper_class' => 'my-wrapper',  // extra class (optional)
 *       'item_tag'      => 'div',
 *       'item_class'    => 'my-item',     // extra class (optional)
 *   ) );
 *
 * Changing the box limits or default:
 *   Change AVOZOVA_Box_Base::MIN_BOXES, MAX_BOXES or DEFAULT_BOXES.
 *   That is the ONLY place.
 *   No new class and no Manager change is needed. The
 *   Customizer JS reads these values from PHP (wp_localize_script).
 *
 * @package AVOZOVA_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/**
 * =========================================================
 * 1. SANITIZE + HELPER FUNCTIONS
 * =========================================================
 */

if ( ! function_exists( 'avozova_sanitize_boxes_count' ) ) {

    /**
     * Accept a box count between MIN_BOXES and MAX_BOXES.
     * Any invalid value falls back to DEFAULT_BOXES.
     */
    function avozova_sanitize_boxes_count( $value ) {

        $value = absint( $value );

        return (
            $value >= AVOZOVA_Box_Base::MIN_BOXES &&
            $value <= AVOZOVA_Box_Base::MAX_BOXES
        ) ? $value : AVOZOVA_Box_Base::DEFAULT_BOXES;
    }
}


/**
 * =========================================================
 * 2. CORE BOX CLASS
 * =========================================================
 *
 * The single source of the count limits and of the box
 * structure HTML. One class serves every count.
 */

if ( ! class_exists( 'AVOZOVA_Box_Base' ) ) {

    class AVOZOVA_Box_Base {

        /* Count limits and default: the ONLY place they are defined. */
        const MIN_BOXES     = 1;
        const MAX_BOXES     = 20;
        const DEFAULT_BOXES = 4;

        protected $box_count = self::DEFAULT_BOXES;


        /**
         * Set the box count.
         */
        public function __construct( $box_count = self::DEFAULT_BOXES ) {

            $this->box_count = avozova_sanitize_boxes_count( $box_count );
        }


        /**
         * Number of boxes represented by this instance.
         */
        public function get_box_count() {

            return $this->box_count;
        }


        /**
         * Base wrapper classes: wrapper class + count class.
         */
        public function get_wrapper_classes() {

            return 'avozova-boxes-wrapper avozova-boxes-count-' . absint(
                $this->get_box_count()
            );
        }


        /* -----------------------------------------------------
         * Empty Box Rendering (structure only)
         * ----------------------------------------------------- */

        /**
         * Render the wrapper and the empty box slots.
         *
         * This is the ONLY place where the box structure HTML
         * is written. Slot content is supplied by the caller.
         *
         * @param callable|null $callback Called once per slot with
         *                                the 1-based slot index. It
         *                                should echo that slot's
         *                                inner HTML.
         * @param array         $args {
         *     Optional.
         *
         *     @type string $wrapper_class Extra wrapper class, added
         *                                 after the base classes.
         *     @type string $item_tag      Slot tag (div, label, li,
         *                                 span, article, section).
         *                                 Default 'div'.
         *     @type string $item_class    Extra slot class, added
         *                                 after 'avozova-box-item'.
         * }
         */
        public function render_empty_boxes( $callback = null, $args = array() ) {

            $args = wp_parse_args(
                $args,
                array(
                    'wrapper_class' => '',
                    'item_tag'      => 'div',
                    'item_class'    => '',
                )
            );

            $allowed_tags = array(
                'div',
                'label',
                'li',
                'span',
                'article',
                'section',
            );

            $item_tag = in_array( $args['item_tag'], $allowed_tags, true )
                ? $args['item_tag']
                : 'div';

            $count = $this->get_box_count();

            $wrapper_classes = trim(
                $this->get_wrapper_classes() . ' ' . $args['wrapper_class']
            );

            echo '<div class="' . esc_attr( $wrapper_classes ) . '">';

            for ( $i = 1; $i <= $count; $i++ ) {

                $item_classes = trim(
                    'avozova-box-item ' . $args['item_class'] . ' avozova-box-' . $i
                );

                echo '<' . esc_html( $item_tag ) . ' class="' . esc_attr( $item_classes ) . '">';

                if ( is_callable( $callback ) ) {
                    call_user_func( $callback, $i );
                }

                echo '</' . esc_html( $item_tag ) . '>';
            }

            echo '</div>';
        }
    }
}


/**
 * =========================================================
 * 3. BOXES MANAGER
 * =========================================================
 *
 * Single entry point for other files. Returns a Box instance
 * for a count. An invalid count falls back to DEFAULT_BOXES.
 */

if ( ! class_exists( 'AVOZOVA_Boxes_Manager' ) ) {

    class AVOZOVA_Boxes_Manager {

        /**
         * Return a Box instance for a count.
         */
        public static function get_box_instance( $count ) {

            return new AVOZOVA_Box_Base( $count );
        }
    }
}