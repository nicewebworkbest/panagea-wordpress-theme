<?php 
if ( ! defined( 'ABSPATH' ) ) { 
    exit; 
}

global $post_id;
?>

<h5><?php echo esc_html__( 'Leave a Review', 'panagea' ); ?></h5>
<div class="review-form-wrapper">
	<div class="popup-message"></div>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ) ?>" name="review" id="review-form">
		<?php wp_nonce_field( 'post-' . $post_id, '_wpnonce', false ); ?>
		<input type="hidden" name="post_id" value="<?php echo esc_attr( $post_id ); ?>">
        <input type="hidden" name="action" value="submit_review">

		<div class="row">
			<div class="form-group col-md-6">
				<label for="reviewer_name"><?php echo esc_html__( 'Name *', 'panagea' ); ?></label>
				<input type="text" name="reviewer_name" id="reviewer_name" class="form-control" required>
			</div>
			<div class="form-group col-md-6">
				<label for="reviewer_email"><?php echo esc_html__( 'Email *', 'panagea' ); ?></label>
				<input type="email" name="reviewer_email" id="reviewer_email" class="form-control" required>
			</div>
			<div class="form-group col-md-6">
				<label><?php echo esc_html__( 'Rating', 'panagea' ); ?></label>
				<div class="custom-select-form">
					<select name="review_rating" id="review_rating" class="wide">
						<option value="1">1 (<?php echo panagea_get_review_based_text( 1 ); ?>)</option>
						<option value="2">2 (<?php echo panagea_get_review_based_text( 2 ); ?>)</option>
						<option value="3">3 (<?php echo panagea_get_review_based_text( 3 ); ?>)</option>
						<option value="4">4 (<?php echo panagea_get_review_based_text( 4 ); ?>)</option>
						<option value="5" selected>5 (<?php echo panagea_get_review_based_text( 5 ); ?>)</option>
						<option value="6">6 (<?php echo panagea_get_review_based_text( 6 ); ?>)</option>
						<option value="7">7 (<?php echo panagea_get_review_based_text( 7 ); ?>)</option>
						<option value="8">8 (<?php echo panagea_get_review_based_text( 8 ); ?>)</option>
						<option value="9">9 (<?php echo panagea_get_review_based_text( 9 ); ?>)</option>
						<option value="10">10 (<?php echo panagea_get_review_based_text( 10 ); ?>)</option>
					</select>
				</div>
			</div>
			<div class="form-group col-md-12">
				<label><?php echo esc_html__( 'Your Review', 'panagea' ); ?></label>
				<textarea name="review_text" id="review_text" class="form-control" style="height:130px;"></textarea>
			</div>
			<div class="form-group col-md-12 add_top_20">
				<input type="submit" value="<?php esc_attr_e( 'Submit', 'panagea' ); ?>" class="btn_1" id="submit-review">
			</div>
		</div>
	</form>
</div>	