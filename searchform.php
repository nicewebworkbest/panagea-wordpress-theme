<form method="get" class="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<div class="form-group">
		<input type="text" class="form-control" placeholder="<?php echo esc_attr__( 'Search...', 'panagea' ) ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	</div>
	<button class="btn_1 rounded" type="submit"><?php echo esc_html__( 'Search', 'panagea' ); ?></button>
</form>