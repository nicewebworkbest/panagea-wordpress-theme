<?php 
if ( ! defined( 'ABSPATH' ) ) { 
    exit; 
}

global $post_id, $review, $reviews, $review_count;

$star_base_count = array( 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0 );
foreach ( $reviews as $key => $r ) {
	$reviews[$key]['review_rating'] = $r['review_rating'] / 2;
	$star_base_count[round( $reviews[$key]['review_rating'] )]++;
}
$max = max( $star_base_count );
if ( $max == 0 ) {
	$max = 1;
}

?>

<h2><?php echo esc_html__( 'Reviews', 'panagea' ); ?></h2>
<div class="reviews-container">
	<div class="row">
		<div class="col-lg-3">
			<div id="review_summary">
				<strong><?php echo esc_html( $review ); ?></strong>
				<em><?php echo esc_html( panagea_get_review_based_text( $review ) ); ?></em>
				<small><?php echo esc_html__( 'Based on', 'panagea' ) . ' ' . $review_count . ' ' . esc_html__( 'reviews', 'panagea' ); ?></small>
			</div>
		</div>
		<div class="col-lg-9">
			<div class="row">
				<div class="col-lg-10 col-9">
					<div class="progress">
						<div class="progress-bar" role="progressbar" style="width: <?php echo round( $star_base_count[5] * 100 / $max ); ?>%"></div>
					</div>
				</div>
				<div class="col-lg-2 col-3"><small><strong>5 <?php echo esc_html__( 'stars', 'panagea' ); ?></strong></small></div>
			</div>
			<!-- /row -->
			<div class="row">
				<div class="col-lg-10 col-9">
					<div class="progress">
						<div class="progress-bar" role="progressbar" style="width: <?php echo round( $star_base_count[4] * 100 / $max ); ?>%"></div>
					</div>
				</div>
				<div class="col-lg-2 col-3"><small><strong>4 <?php echo esc_html__( 'stars', 'panagea' ); ?></strong></small></div>
			</div>
			<!-- /row -->
			<div class="row">
				<div class="col-lg-10 col-9">
					<div class="progress">
						<div class="progress-bar" role="progressbar" style="width: <?php echo round( $star_base_count[3] * 100 / $max ); ?>%"></div>
					</div>
				</div>
				<div class="col-lg-2 col-3"><small><strong>3 <?php echo esc_html__( 'stars', 'panagea' ); ?></strong></small></div>
			</div>
			<!-- /row -->
			<div class="row">
				<div class="col-lg-10 col-9">
					<div class="progress">
						<div class="progress-bar" role="progressbar" style="width: <?php echo round( $star_base_count[2] * 100 / $max ); ?>%"></div>
					</div>
				</div>
				<div class="col-lg-2 col-3"><small><strong>2 <?php echo esc_html__( 'stars', 'panagea' ); ?></strong></small></div>
			</div>
			<!-- /row -->
			<div class="row">
				<div class="col-lg-10 col-9">
					<div class="progress">
						<div class="progress-bar" role="progressbar" style="width: <?php echo round( $star_base_count[1] * 100 / $max ); ?>%"></div>
					</div>
				</div>
				<div class="col-lg-2 col-3"><small><strong>1 <?php echo esc_html__( 'stars', 'panagea' ); ?></strong></small></div>
			</div>
			<!-- /row -->
		</div>
	</div>
	<!-- /row -->
</div>

<?php if ( ! empty( $reviews ) ) : ?>
	<hr>

	<div class="reviews-container">

		<?php foreach ( $reviews as $key => $r ) : ?>
			<div class="review-box clearfix">
				<figure class="rev-thumb">
					<?php echo panagea_get_avatar( array( 'id' => $r['user_id'], 'email' => $r['reviewer_email'], 'size' => 80 ) ); ?>
				</figure>
				<div class="rev-content">
					<div class="five-stars-container"><span class="five-stars" style="width: <?php echo round( $r['review_rating'] ) * 20; ?>%" title="9.0"></span></div>
					<div class="rev-info">
						<?php
							$date = date_create( $r['date'] );
							echo esc_html( $r['reviewer_name'] ) . ' - ' . esc_html( date_format( $date, "F d Y") ) . ':';
						?>
					</div>
					<div class="rev-text">
						<p>
							<?php echo esc_html( $r['review_text'] ); ?>
						</p>
					</div>
				</div>
			</div>
			<!-- /review-box -->
		<?php endforeach; ?>

	</div>
	<!-- /review-container -->
<?php endif; ?>