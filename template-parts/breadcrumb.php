<?php
/**
 * File: template-parts/breadcrumb.php
 *
 * Breadcrumb markup template.
 *
 * @package Avozova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$avozova_position_class = $args['position_class'] ?? '';
$avozova_use_bar        = $args['use_bar'] ?? false;
$avozova_external       = $args['external'] ?? '';
$avozova_items          = $args['items'] ?? array();
$avozova_separator      = $args['separator'] ?? '»';
?>

<?php if ( $avozova_use_bar ) : ?>
    <div class="avozova-breadcrumb-bar"><div class="avozova-container">
<?php endif; ?>

<?php if ( '' !== $avozova_external ) : ?>

    <div class="avozova-breadcrumb avozova-breadcrumb--<?php echo esc_attr( $avozova_position_class ); ?> avozova-breadcrumb--external">
        <?php echo $avozova_external; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </div>

<?php else : ?>

    <nav class="avozova-breadcrumb avozova-breadcrumb--<?php echo esc_attr( $avozova_position_class ); ?>" aria-label="<?php esc_attr_e( 'Breadcrumb', 'avozova' ); ?>">
        <?php
        $avozova_last_index = count( $avozova_items ) - 1;

        foreach ( $avozova_items as $avozova_index => $avozova_item ) :
            if ( $avozova_index === $avozova_last_index || empty( $avozova_item['url'] ) ) :
                ?>
                <span class="avozova-breadcrumb-current" aria-current="page"><?php echo esc_html( $avozova_item['label'] ); ?></span>
                <?php
            else :
                ?>
                <a href="<?php echo esc_url( $avozova_item['url'] ); ?>"><?php echo esc_html( $avozova_item['label'] ); ?></a>
                <span class="avozova-breadcrumb-separator" aria-hidden="true"><?php echo esc_html( $avozova_separator ); ?></span>
                <?php
            endif;
        endforeach;
        ?>
    </nav>

<?php endif; ?>

<?php if ( $avozova_use_bar ) : ?>
    </div></div>
<?php endif; ?>