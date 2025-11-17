<?php
/**
 * The template for displaying comments
 */
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

if ( post_password_required() ) {
	return;
}
?>

<?php if ( have_comments() ) : ?>

	<div id="comments">
		<h2><?php esc_html_e( 'Comments', 'panagea' ); ?></h2>
		<ul><?php wp_list_comments( 'callback=panagea_comment' ); ?></ul>
	</div>

	<?php paginate_comments_links( array( 'type' => 'list' ) ); ?>

<?php else : // this is displayed if there are no comments so far ?>

	<?php if ( comments_open() ) : ?>
		<!-- If comments are open, but there are no comments. -->

	 <?php else : // comments are closed ?>
		<!-- If comments are closed. -->
		<p class="no-comments"><?php echo esc_html__( 'Comments are closed.', 'panagea' ); ?></p>

	<?php endif; ?>

<?php endif; ?>

<hr>

<?php if ( comments_open() ) : ?>

	<div class="post-comment block">
		<div class="panagea-box">
			<?php
			$args = array(  
				'comment_field'			=> '<div class="form-group"> <textarea name="comment" class="form-control" rows="6" placeholder="' . esc_attr__( 'Comment', 'panagea' ) . '"></textarea> </div>',
				'title_reply'			=> esc_html__( 'Leave a Comment', 'panagea' ),
				'comment_notes_before'	=> '<p class="comment-notes">' . esc_html__( 'Your email address will not be published. All fields are required.', 'panagea' ) . '</p>',
				'id_submit'				=> 'comment-submit',
				'class_submit'			=> 'btn_1 rounded add_bottom_30',
				'fields'				=> array(
							'author'		=> '<div class="form-group"><input class="form-control" type="text" name="author" placeholder="' . esc_attr__( 'Name', 'panagea' ) . '"></div>',
							'email'			=> '<div class="form-group"><input class="form-control" type="text" name="email" placeholder="' . esc_attr__( 'Email', 'panagea' ) . '"></div>',
				),
			);
			
			comment_form($args); 
			?>
		</div>
	</div>
	
<?php endif;