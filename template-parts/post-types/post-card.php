<?php
/**
 * Avozova - Post Card (markup only)
 *
 * File: template-parts/post-types/post-card.php
 *
 * The inside of one post card (blog home, archives, search results). This file holds the
 * HTML only. Every value (what to show, in which order, which classes) is decided in
 * inc/render/blog-archive-render.php and passed in $args['sections'].
 *
 * The <article class="avozova-post-card"> wrapper stays in index.php / archive.php / search.php.
 *
 * $args['sections'] is a list. Each section is one of:
 *   array( 'type' => 'image',   'data'   => array )   featured image, outside the content box
 *   array( 'type' => 'content', 'blocks' => array )   blocks wrapped in .avozova-post-content,
 *                                                     each block = array( 'key' => string, 'data' => array )
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$avozova_sections = ( isset( $args['sections'] ) && is_array( $args['sections'] ) ) ? $args['sections'] : array();

foreach ( $avozova_sections as $avozova_section ) :

    // Featured image: sits outside the content box, so it can touch the card edge.
    if ( 'image' === $avozova_section['type'] ) :
        $avozova_image = $avozova_section['data'];
        ?>
        <a class="<?php echo esc_attr( $avozova_image['class'] ); ?>" href="<?php echo esc_url( $avozova_image['url'] ); ?>"<?php echo $avozova_image['placeholder'] ? ' aria-hidden="true" tabindex="-1"' : ''; ?>>
            <?php if ( $avozova_image['placeholder'] ) : ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            <?php else : ?>
                <?php echo $avozova_image['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built by WordPress (get_the_post_thumbnail). ?>
            <?php endif; ?>
        </a>
        <?php
        continue;
    endif;
    ?>

    <div class="avozova-post-content">
        <?php
        foreach ( $avozova_section['blocks'] as $avozova_block ) :
            $avozova_key  = $avozova_block['key'];
            $avozova_data = $avozova_block['data'];
            ?>

            <?php if ( 'categories' === $avozova_key || 'tags' === $avozova_key ) : ?>

                <div class="<?php echo esc_attr( $avozova_data['class'] ); ?>"><?php echo wp_kses_post( $avozova_data['list'] ); ?></div>

            <?php elseif ( 'title' === $avozova_key ) : ?>

                <h2 class="avozova-post-title"><a href="<?php echo esc_url( $avozova_data['url'] ); ?>"><?php echo esc_html( $avozova_data['title'] ); ?></a></h2>

            <?php elseif ( 'post_meta' === $avozova_key ) : ?>

                <div class="avozova-post-meta-simple">
                    <?php foreach ( $avozova_data['items'] as $avozova_index => $avozova_item ) : ?>

                        <?php if ( $avozova_index > 0 && '' !== $avozova_data['divider'] ) : ?>
                            <span class="avozova-meta-separator"><?php echo esc_html( $avozova_data['divider'] ); ?></span>
                        <?php endif; ?>

                        <?php if ( 'author' === $avozova_item['type'] ) : ?>
                            <span class="avozova-meta-author"><?php echo esc_html( $avozova_item['text'] ); ?></span>
                        <?php elseif ( 'date' === $avozova_item['type'] ) : ?>
                            <span class="avozova-meta-date"><?php echo esc_html( $avozova_item['text'] ); ?></span>
                        <?php elseif ( 'comments' === $avozova_item['type'] ) : ?>
                            <span class="avozova-meta-comments"><a href="<?php echo esc_url( $avozova_item['url'] ); ?>"><?php echo esc_html( $avozova_item['text'] ); ?></a></span>
                        <?php elseif ( 'categories' === $avozova_item['type'] ) : ?>
                            <span class="avozova-meta-categories"><?php echo wp_kses_post( $avozova_item['list'] ); ?></span>
                        <?php elseif ( 'tags' === $avozova_item['type'] ) : ?>
                            <span class="avozova-meta-tags"><?php echo wp_kses_post( $avozova_item['list'] ); ?></span>
                        <?php endif; ?>

                    <?php endforeach; ?>
                </div>

            <?php elseif ( 'excerpt' === $avozova_key ) : ?>

                <div class="avozova-post-excerpt"><?php echo $avozova_data['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of the WordPress the_content / the_excerpt filters. ?></div>

            <?php elseif ( 'read_more' === $avozova_key ) : ?>

                <div class="avozova-card-actions">
                    <a href="<?php echo esc_url( $avozova_data['url'] ); ?>" class="<?php echo esc_attr( $avozova_data['class'] ); ?>"<?php echo ! $avozova_data['show_text'] ? ' aria-label="' . esc_attr( $avozova_data['text'] ) . '"' : ''; ?>>
                        <?php if ( $avozova_data['show_icon'] && 'before' === $avozova_data['icon_position'] ) : ?>
                            <span class="avozova-read-more-icon" aria-hidden="true"><?php echo $avozova_data['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted SVG from blog-archive-choices.php. ?></span>
                        <?php endif; ?>

                        <?php if ( $avozova_data['show_text'] ) : ?>
                            <span class="avozova-read-more-text"><?php echo esc_html( $avozova_data['text'] ); ?></span>
                        <?php endif; ?>

                        <?php if ( $avozova_data['show_icon'] && 'before' !== $avozova_data['icon_position'] ) : ?>
                            <span class="avozova-read-more-icon" aria-hidden="true"><?php echo $avozova_data['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted SVG from blog-archive-choices.php. ?></span>
                        <?php endif; ?>
                    </a>
                </div>

            <?php endif; ?>

        <?php endforeach; ?>
    </div>

<?php endforeach; ?>