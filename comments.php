<?php
/**
 * File: comments.php
 *
 * Avozova Theme
 * Comments Template
 *
 * Shows the comment list and the comment form in a separate card box,
 * directly below the content of a single post.
 *
 * @package Avozova
 */

// Do not show anything here for a password-protected post.
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="avozova-comments-box">

    <?php if ( have_comments() ) : ?>

        <h2 class="avozova-comments-title">
            <?php
            $avozova_comment_count = (int) get_comments_number();

            printf(
                /* translators: %s: number of comments. */
                esc_html( _n( '%s Comment', '%s Comments', $avozova_comment_count, 'avozova' ) ),
                esc_html( number_format_i18n( $avozova_comment_count ) )
            );
            ?>
        </h2>

        <ol class="avozova-comment-list">

            <?php
            wp_list_comments(
                array(
                    'style'       => 'ol',
                    'short_ping'  => true,
                    'avatar_size' => 48,
                )
            );
            ?>

        </ol>

        <?php
        // Comments are closed but older comments still exist.
        if ( ! comments_open() ) :
        ?>
            <p class="avozova-comments-closed">
                <?php esc_html_e( 'Comments are closed.', 'avozova' ); ?>
            </p>
        <?php
        endif;

        the_comments_pagination(
            array(
                'prev_text' => '&larr; ' . esc_html__( 'Older', 'avozova' ),
                'next_text' => esc_html__( 'Newer', 'avozova' ) . ' &rarr;',
            )
        );
        ?>

    <?php endif; ?>


    <?php if ( comments_open() ) : ?>

        <?php
        $avozova_commenter = wp_get_current_commenter();
        $avozova_req       = get_option( 'require_name_email' );
        $avozova_html_req  = ( $avozova_req ? ' required' : '' );

        $avozova_name_label    = __( 'Name *', 'avozova' );
        $avozova_email_label   = __( 'Email *', 'avozova' );
        $avozova_website_label = __( 'Website', 'avozova' );
        $avozova_comment_label = __( 'Write here..', 'avozova' );

        $avozova_fields = array(
            'author' => '<p class="comment-form-author"><input id="author" name="author" type="text" value="' . esc_attr( $avozova_commenter['comment_author'] ) . '" placeholder="' . esc_attr( $avozova_name_label ) . '" aria-label="' . esc_attr( $avozova_name_label ) . '"' . $avozova_html_req . ' /></p>',
            'email'  => '<p class="comment-form-email"><input id="email" name="email" type="email" value="' . esc_attr( $avozova_commenter['comment_author_email'] ) . '" placeholder="' . esc_attr( $avozova_email_label ) . '" aria-label="' . esc_attr( $avozova_email_label ) . '"' . $avozova_html_req . ' /></p>',
            'url'    => '<p class="comment-form-url"><input id="url" name="url" type="url" value="' . esc_attr( $avozova_commenter['comment_author_url'] ) . '" placeholder="' . esc_attr( $avozova_website_label ) . '" aria-label="' . esc_attr( $avozova_website_label ) . '" /></p>',
        );

        comment_form(
            array(
                'title_reply'   => esc_html__( 'Leave a Comment', 'avozova' ),
                'comment_field' => '<p class="comment-form-comment"><textarea id="comment" name="comment" placeholder="' . esc_attr( $avozova_comment_label ) . '" aria-label="' . esc_attr( $avozova_comment_label ) . '" rows="8" required></textarea></p>',
                'fields'        => $avozova_fields,
                'class_submit'  => 'avozova-comment-submit',
                'submit_field'  => '<p class="form-submit">%1$s %2$s</p>',
            )
        );
        ?>

    <?php endif; ?>

</div>