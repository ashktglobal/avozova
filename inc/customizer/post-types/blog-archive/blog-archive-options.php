<?php
/**
 * File: inc/customizer/post-types/blog-archive/blog-archive-options.php
 *
 * Avozova - Blog / Archive Options for Customizer
 *
 * Only registration logic lives here.
 * - Default values : blog-archive-defaults.php
 * - Choices, icons : blog-archive-choices.php
 * - Shared helpers : inc/shared/avozova-helpers.php
 * - Shared sanitize: inc/shared/avozova-sanitize.php
 *
 * Not here on purpose (one source only, no duplicates):
 * - Divider / button / hover / badge colors, Margin, Padding, Border Width, Border Radius : Pro plugin
 *   (their default values stay in blog-archive-defaults.php)
 * - Container width / layout / style : Global > Container
 * - Sidebar style                    : General > Sidebar
 *
 * The radio cards come from the reusable avozova_add_radio_cards()
 * (inc/customizer/controls/avozova-radio-card.php).
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register Blog / Archive Customizer Controls & Settings.
 */
if ( ! function_exists( 'avozova_register_blog_archive_options' ) ) {

    function avozova_register_blog_archive_options( $wp_customize ) {

        // Data files (return arrays, so require, not require_once).
        $defaults = require __DIR__ . '/blog-archive-defaults.php';
        $choices  = require __DIR__ . '/blog-archive-choices.php';

        // 1. Blog / Archive Section.
        $wp_customize->add_section(
            'avozova_blog_archive_section',
            array(
                'title'    => __( 'Blog / Archive', 'avozova' ),
                'priority' => 10,
                'panel'    => 'avozova_post_types_panel',
            )
        );

        // Reusable Tabs Control (GENERAL / DESIGN).
        $wp_customize->add_setting(
            'avozova_blog_archive_tabs_setting',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Tabs_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Tabs_Control(
                    $wp_customize,
                    'avozova_blog_archive_tabs_setting',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'priority' => 1,
                        'tabs'     => array(
                            'general' => __( 'GENERAL', 'avozova' ),
                            'design'  => __( 'DESIGN', 'avozova' ),
                        ),
                    )
                )
            );
        }

        /**
         * Divider Control.
         */
        if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Divider_Control' ) ) {
            class Avozova_Divider_Control extends WP_Customize_Control {

                public function render_content() {
                    echo '<hr class="avozova-section-divider" />';
                }
            }
        }

        /**
         * Custom Heading Control.
         */
        if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Heading_Control' ) ) {
            class Avozova_Heading_Control extends WP_Customize_Control {

                public $type = 'avozova_heading';

                public function render_content() {
                    ?>
                    <div class="avozova-customizer-heading">
                        <?php if ( ! empty( $this->label ) ) : ?>
                            <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php
                }
            }
        }

        /**
         * Custom Number Stepper Control.
         */
        if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'Avozova_Number_Stepper_Control' ) ) {
            class Avozova_Number_Stepper_Control extends WP_Customize_Control {

                public $type = 'avozova_number_stepper';

                public function render_content() {
                    ?>
                    <label>
                        <?php if ( ! empty( $this->label ) ) : ?>
                            <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                        <?php endif; ?>
                        <div class="avozova-stepper-wrapper">
                            <button type="button" class="avozova-stepper-btn avozova-minus">-</button>
                            <input type="number" value="<?php echo esc_attr( $this->value() ); ?>" <?php $this->link(); ?> class="avozova-stepper-input" />
                            <button type="button" class="avozova-stepper-btn avozova-plus">+</button>
                        </div>
                    </label>
                    <?php
                }
            }
        }

        // --- DRAWER FIELD SETTINGS (fields that live inside the gear drawers) ---
        $drawer_fields = $choices['drawer_fields'];

        foreach ( $drawer_fields as $element_key => $fields ) {
            foreach ( $fields as $field_key => $field ) {

                $field_setting_id = 'avozova_blog_' . $element_key . '_' . $field_key;

                // A text field is cleaned as text; every other field must be one of its choices.
                if ( isset( $field['control'] ) && 'text' === $field['control'] ) {
                    $field_sanitizer = avozova_get_text_sanitizer(
                        $defaults[ $field_setting_id ],
                        isset( $field['max_length'] ) ? $field['max_length'] : 60
                    );
                } else {
                    $field_sanitizer = avozova_get_choice_sanitizer(
                        $field['choices'],
                        $defaults[ $field_setting_id ]
                    );
                }

                $wp_customize->add_setting(
                    $field_setting_id,
                    array(
                        'default'           => $defaults[ $field_setting_id ],
                        'sanitize_callback' => $field_sanitizer,
                    )
                );
            }
        }

        // --- CONTROLS REGISTRATION (GENERAL TAB) ---

        /*
         * 1. Enable Blog Posts (main page only).
         *
         * Same convention as the Enable switch of the Top / Bottom Sidebar
         * (inc/customizer/sidebar/common.php): the reusable toggle, saved as a
         * real bool by avozova_sanitize_toggle(), read by the template through
         * avozova_is_blog_posts_enabled(). One setting for one job: it only
         * switches the Blog Posts area of the main page on or off. Category,
         * tag, author and search pages always show their posts.
         */
        $wp_customize->add_setting(
            'avozova_blog_posts_enable',
            array(
                'default'              => $defaults['avozova_blog_posts_enable'],
                'sanitize_callback'    => 'avozova_sanitize_toggle',
                'sanitize_js_callback' => 'avozova_sanitize_toggle',
            )
        );

        $enable_args = array(
            'section'     => 'avozova_blog_archive_section',
            'label'       => __( 'Enable Blog Posts', 'avozova' ),
            'description' => __( 'Main page only. Category, tag and search pages always show their posts.', 'avozova' ),
            'priority'    => 10,
        );

        if ( class_exists( 'Avozova_Toggle_Control' ) ) {

            // Outline style, the same as the sidebar Enable switches.
            $enable_args['input_attrs'] = array(
                'toggle_style' => 'outline',
                'toggle_size'  => 'medium',
            );

            $wp_customize->add_control(
                new Avozova_Toggle_Control(
                    $wp_customize,
                    'avozova_blog_posts_enable',
                    $enable_args
                )
            );

        } else {

            $enable_args['type'] = 'checkbox';

            $wp_customize->add_control( 'avozova_blog_posts_enable', $enable_args );
        }

        // Divider between Enable Blog Posts and Sidebar Layout.
        $wp_customize->add_setting(
            'avozova_blog_posts_enable_divider',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Divider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Divider_Control(
                    $wp_customize,
                    'avozova_blog_posts_enable_divider',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'priority' => 12,
                    )
                )
            );
        }

        // 2. Sidebar Layout Control.
        if ( function_exists( 'avozova_add_radio_cards' ) ) {
            avozova_add_radio_cards(
                $wp_customize,
                'avozova_blog_sidebar_layout',
                array(
                    'section'           => 'avozova_blog_archive_section',
                    'label'             => __( 'Sidebar Layout', 'avozova' ),
                    'default'           => $defaults['avozova_blog_sidebar_layout'],
                    'choices'           => $choices['sidebar_layout'],
                    'priority'          => 14,
                    'sanitize_callback' => avozova_get_choice_sanitizer(
                        $choices['sidebar_layout'],
                        $defaults['avozova_blog_sidebar_layout']
                    ),
                )
            );
        }

        // Divider 4.
        $wp_customize->add_setting(
            'avozova_divider_4',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Divider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Divider_Control(
                    $wp_customize,
                    'avozova_divider_4',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'priority' => 15,
                    )
                )
            );
        }

        // 3. Blog Layout Control.
        if ( function_exists( 'avozova_add_radio_cards' ) ) {
            avozova_add_radio_cards(
                $wp_customize,
                'avozova_blog_layout_style',
                array(
                    'section'           => 'avozova_blog_archive_section',
                    'label'             => __( 'Blog Layout', 'avozova' ),
                    'default'           => $defaults['avozova_blog_layout_style'],
                    'choices'           => $choices['blog_layout'],
                    'priority'          => 18,
                    'sanitize_callback' => avozova_get_choice_sanitizer(
                        $choices['blog_layout'],
                        $defaults['avozova_blog_layout_style']
                    ),
                )
            );
        }

        // Divider 6.
        $wp_customize->add_setting(
            'avozova_divider_6',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Divider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Divider_Control(
                    $wp_customize,
                    'avozova_divider_6',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'priority' => 19,
                    )
                )
            );
        }

        // 4. Post Per Page Control.
        $wp_customize->add_setting(
            'avozova_blog_posts_per_page',
            array(
                'default'           => $defaults['avozova_blog_posts_per_page'],
                'sanitize_callback' => function ( $value ) {
                    return min( 50, max( 1, absint( $value ) ) );
                },
            )
        );

        if ( class_exists( 'Avozova_Number_Stepper_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Number_Stepper_Control(
                    $wp_customize,
                    'avozova_blog_posts_per_page',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'label'    => __( 'Post Per Page', 'avozova' ),
                        'priority' => 20,
                    )
                )
            );
        }

        // Divider 7.
        $wp_customize->add_setting(
            'avozova_divider_7',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Divider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Divider_Control(
                    $wp_customize,
                    'avozova_divider_7',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'priority' => 21,
                    )
                )
            );
        }

        // --- POST STRUCTURE / ELEMENTS HEADING & SECTION ---
        $priority_counter = 24;

        $wp_customize->add_setting(
            'avozova_heading_posts_structure',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Heading_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Heading_Control(
                    $wp_customize,
                    'avozova_heading_posts_structure',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'label'    => __( 'Posts Structure', 'avozova' ),
                        'priority' => $priority_counter++,
                    )
                )
            );
        }

        $wp_customize->add_setting(
            'avozova_heading_post_elements',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Heading_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Heading_Control(
                    $wp_customize,
                    'avozova_heading_post_elements',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'label'    => __( 'Post Elements', 'avozova' ),
                        'priority' => $priority_counter++,
                    )
                )
            );
        }

        $post_elements = array(
            'featured_image' => __( 'Featured Image', 'avozova' ),
            'categories'     => __( 'Categories', 'avozova' ),
            'title'          => __( 'Title', 'avozova' ),
            'post_meta'      => __( 'Post Meta', 'avozova' ),
            'excerpt'        => __( 'Excerpt', 'avozova' ),
            'tags'           => __( 'Tags', 'avozova' ),
            'read_more'      => __( 'Read More', 'avozova' ),
        );

        $elements_items = array();

        foreach ( array_keys( $post_elements ) as $element_key ) {
            $elements_items[ $element_key ] = 'avozova_blog_' . $element_key . '_toggle';
        }

        $wp_customize->add_setting(
            'avozova_blog_elements_order',
            array(
                'default'           => $defaults['avozova_blog_elements_order'],
                'sanitize_callback' => avozova_get_order_sanitizer( array_keys( $post_elements ) ),
            )
        );

        if ( class_exists( 'Avozova_Sortable_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Sortable_Control(
                    $wp_customize,
                    'avozova_blog_elements_order',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'priority' => $priority_counter++,
                        'items'    => $elements_items,
                    )
                )
            );
        }

        foreach ( $post_elements as $key => $label ) {
            $setting_id = 'avozova_blog_' . $key . '_toggle';

            $wp_customize->add_setting(
                $setting_id,
                array(
                    'default'           => $defaults[ $setting_id ],
                    'sanitize_callback' => 'wp_validate_boolean',
                )
            );

            $show_gear  = in_array( $key, array( 'featured_image', 'categories', 'post_meta', 'excerpt', 'tags', 'read_more' ), true );
            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = 'avozova_blog_' . $key . '_' . $field_key;
            }

            if ( class_exists( 'Avozova_Drawer_Control' ) ) {
                $wp_customize->add_control(
                    new Avozova_Drawer_Control(
                        $wp_customize,
                        $setting_id,
                        array(
                            'section'         => 'avozova_blog_archive_section',
                            'label'           => $label,
                            'show_visibility' => true,
                            'show_gear'       => $show_gear,
                            'drawer_target'   => implode( ',', $target_ids ),
                            'priority'        => $priority_counter++,
                        )
                    )
                );
            }

            foreach ( $fields as $field_key => $field ) {
                avozova_add_drawer_field_control(
                    $wp_customize,
                    'avozova_blog_archive_section',
                    'avozova_blog_' . $key . '_' . $field_key,
                    $field,
                    $priority_counter++
                );
            }
        }

        // Divider 9 (Before Meta).
        $wp_customize->add_setting(
            'avozova_divider_9',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Divider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Divider_Control(
                    $wp_customize,
                    'avozova_divider_9',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'priority' => $priority_counter++,
                    )
                )
            );
        }

        $wp_customize->add_setting(
            'avozova_heading_meta',
            array(
                'sanitize_callback' => 'sanitize_text_field',
            )
        );

        if ( class_exists( 'Avozova_Heading_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Heading_Control(
                    $wp_customize,
                    'avozova_heading_meta',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'label'    => __( 'Meta', 'avozova' ),
                        'priority' => $priority_counter++,
                    )
                )
            );
        }

        $meta_elements = array(
            'meta_comments'   => __( 'Comments', 'avozova' ),
            'meta_categories' => __( 'Categories', 'avozova' ),
            'meta_author'     => __( 'Author', 'avozova' ),
            'meta_date'       => __( 'Date', 'avozova' ),
            'meta_tags'       => __( 'Tags', 'avozova' ),
        );

        $meta_items = array();

        foreach ( array_keys( $meta_elements ) as $meta_key ) {
            $meta_items[ $meta_key ] = 'avozova_blog_' . $meta_key . '_toggle';
        }

        $wp_customize->add_setting(
            'avozova_blog_meta_order',
            array(
                'default'           => $defaults['avozova_blog_meta_order'],
                'sanitize_callback' => avozova_get_order_sanitizer( array_keys( $meta_elements ) ),
            )
        );

        if ( class_exists( 'Avozova_Sortable_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Sortable_Control(
                    $wp_customize,
                    'avozova_blog_meta_order',
                    array(
                        'section'  => 'avozova_blog_archive_section',
                        'priority' => $priority_counter++,
                        'items'    => $meta_items,
                    )
                )
            );
        }

        foreach ( $meta_elements as $key => $label ) {
            $setting_id = 'avozova_blog_' . $key . '_toggle';

            $wp_customize->add_setting(
                $setting_id,
                array(
                    'default'           => $defaults[ $setting_id ],
                    'sanitize_callback' => 'wp_validate_boolean',
                )
            );

            $show_gear  = ( 'meta_date' === $key );
            $fields     = isset( $drawer_fields[ $key ] ) ? $drawer_fields[ $key ] : array();
            $target_ids = array();

            foreach ( array_keys( $fields ) as $field_key ) {
                $target_ids[] = 'avozova_blog_' . $key . '_' . $field_key;
            }

            if ( class_exists( 'Avozova_Drawer_Control' ) ) {
                $wp_customize->add_control(
                    new Avozova_Drawer_Control(
                        $wp_customize,
                        $setting_id,
                        array(
                            'section'         => 'avozova_blog_archive_section',
                            'label'           => $label,
                            'show_visibility' => true,
                            'show_gear'       => $show_gear,
                            'drawer_target'   => implode( ',', $target_ids ),
                            'priority'        => $priority_counter++,
                        )
                    )
                );
            }

            foreach ( $fields as $field_key => $field ) {
                avozova_add_drawer_field_control(
                    $wp_customize,
                    'avozova_blog_archive_section',
                    'avozova_blog_' . $key . '_' . $field_key,
                    $field,
                    $priority_counter++
                );
            }
        }

        // --- CONTROLS REGISTRATION (DESIGN TAB) ---
        $design_priority = 100;

        // Basic colors: always the first controls of the Design tab (100-104), in the order of 'design_colors'.
        foreach ( $choices['design_colors'] as $color_key => $color_label ) {
            $color_id = 'avozova_blog_design_color_' . $color_key;

            $wp_customize->add_setting(
                $color_id,
                array(
                    'default'           => $defaults[ $color_id ],
                    'sanitize_callback' => 'avozova_sanitize_color_val',
                )
            );

            if ( class_exists( 'Avozova_Color_Control' ) ) {
                $wp_customize->add_control(
                    new Avozova_Color_Control(
                        $wp_customize,
                        $color_id,
                        array(
                            'section'  => 'avozova_blog_archive_section',
                            'label'    => $color_label,
                            'default'  => $defaults[ $color_id ],
                            'priority' => $design_priority,
                        )
                    )
                );
            }

            $design_priority++;
        }

        // Sizes start at 114: the Pro plugin registers Divider, the Read More button colors and the
        // hover / badge colors at 105-113, right below the basic colors above.
        $design_priority = 114;

        // D1. Post Title Size (Slider).
        $wp_customize->add_setting(
            'avozova_blog_design_title_size',
            array(
                'default'           => $defaults['avozova_blog_design_title_size'],
                'sanitize_callback' => 'absint',
            )
        );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_blog_design_title_size',
                    array(
                        'section'     => 'avozova_blog_archive_section',
                        'label'       => __( 'Post Title Size', 'avozova' ),
                        'priority'    => $design_priority,
                        'input_attrs' => array( 'min' => 10, 'max' => 60, 'step' => 1, 'unit' => 'px' ),
                    )
                )
            );
        }

        $design_priority++;

        // D2. Meta Font Size (Slider).
        $wp_customize->add_setting(
            'avozova_blog_data_meta_font_size',
            array(
                'default'           => $defaults['avozova_blog_data_meta_font_size'],
                'sanitize_callback' => 'absint',
            )
        );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_blog_data_meta_font_size',
                    array(
                        'section'     => 'avozova_blog_archive_section',
                        'label'       => __( 'Meta Font Size', 'avozova' ),
                        'priority'    => $design_priority,
                        'input_attrs' => array( 'min' => 10, 'max' => 40, 'step' => 1, 'unit' => 'px' ),
                    )
                )
            );
        }

        $design_priority++;

        // D3. Taxonomy Font Size (Slider).
        $wp_customize->add_setting(
            'avozova_blog_design_taxonomy_font_size',
            array(
                'default'           => $defaults['avozova_blog_design_taxonomy_font_size'],
                'sanitize_callback' => 'absint',
            )
        );

        if ( class_exists( 'Avozova_Customize_Slider_Control' ) ) {
            $wp_customize->add_control(
                new Avozova_Customize_Slider_Control(
                    $wp_customize,
                    'avozova_blog_design_taxonomy_font_size',
                    array(
                        'section'     => 'avozova_blog_archive_section',
                        'label'       => __( 'Taxonomy Font', 'avozova' ),
                        'priority'    => $design_priority,
                        'input_attrs' => array( 'min' => 10, 'max' => 40, 'step' => 1, 'unit' => 'px' ),
                    )
                )
            );
        }

        // Margin (117), Padding (118), Border Width (119) and Border Radius (120) are the
        // Dimensions controls: they are registered by the Pro plugin
        // (inc/customizer/post-types/blog-archive-options.php), below the colors and sizes.
    }
}

add_action( 'customize_register', 'avozova_register_blog_archive_options' );