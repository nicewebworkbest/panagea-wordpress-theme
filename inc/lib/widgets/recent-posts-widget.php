<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * Recent posts widget
 */
if ( ! class_exists( 'PanageaRecentPostsWidget') ) :
	class PanageaRecentPostsWidget extends WP_Widget {

		public function __construct() {
			$widget_ops = array( 
				'classname' => 'recent-posts-widget',
				'description' => esc_html__( 'Show recent posts', 'panagea' ),
			);
			parent::__construct( 'rescent-posts-widget', esc_html__( 'Panagea: Recent Posts', 'panagea' ), $widget_ops );
		}

		public function widget( $args, $instance ) {

			extract( $args );

			if ( strpos( $before_widget, 'class' ) === false ) {
				$before_widget = str_replace( '>', 'class="'. 'contact-box' . '"', $before_widget );
			}
			else {
				$before_widget = str_replace( 'class="', 'class="'. 'contact-box' . ' ', $before_widget );
			}

			echo wp_kses_post( $before_widget );

			if ( ! empty( $instance['title'] ) ) {
				echo wp_kses_post( $before_title . apply_filters( 'widget_title', $instance['title'] ) . $after_title );
			}

			// Get the recent posts query.
			$offset = isset( $instance['offset'] ) ? $instance['offset'] : 0;
			$posts_per_page = isset( $instance['limit'] ) ? $instance['limit'] : 5;
			$orderby = isset( $instance['orderby'] ) ? $instance['orderby'] : 'date';
			$order = isset( $instance['order'] ) ? $instance['order'] : 'DESC';
			$thumb = isset( $instance['thumb'] ) ? $instance['thumb'] : true;
			$comment_count = isset( $instance['comment_count'] ) ? $instance['comment_count'] : true;
			$date = isset( $instance['date'] ) ? $instance['date'] : true;

			$query = array(
				'offset'			=> $offset,
				'posts_per_page'	=> $posts_per_page,
				'orderby'			=> $orderby,
				'order'				=> $order
			);

			$posts = new WP_Query( $query );

			if ( $posts->have_posts() ): 
			?>
				<ul class="panagea-recent-posts-list">
					<?php while ( $posts->have_posts() ) : $posts->the_post(); ?>
						<li>
							<?php if ( $thumb ): ?>
								<?php if ( has_post_thumbnail() ): ?>
									<div class="alignleft">
										<a class="recent-posts-thumbnail" href="<?php echo esc_url( get_permalink() ); ?>">
											<?php echo get_the_post_thumbnail(); ?>
										</a>
									</div>
								<?php endif ?>
							<?php endif ?>

							<?php if ( $date ): ?>
								<small><?php echo get_the_date(); ?></small>
							<?php endif ?>

							<h3><a href="<?php echo esc_url( get_permalink() ); ?>" title="<?php echo sprintf( esc_attr__( 'Permalink to %s', 'panagea' ), the_title_attribute( 'echo=0' ) ); ?>" rel="bookmark"><?php echo esc_attr( get_the_title() ); ?></a></h3>
						</li>
					<?php endwhile; ?> 
				</ul>
				<?php 
			endif;

			wp_reset_postdata();

			echo wp_kses_post( $after_widget );
		}

		public function update( $new_instance, $old_instance ) {
			// Save widget options
			$instance = $old_instance;
			$instance['title'] = sanitize_text_field( $new_instance['title'] );
			$instance['limit'] = intval( $new_instance['limit'] );
			$instance['offset'] = intval( $new_instance['offset'] );
			$instance['order'] = stripslashes( $new_instance['order'] );
			$instance['orderby'] = stripslashes( $new_instance['orderby'] );
			$instance['date'] = isset( $new_instance['date'] ) ? (bool) $new_instance['date'] : '';
			$instance['thumb'] = isset( $new_instance['thumb'] ) ? (bool) $new_instance['thumb'] : '';
			return $instance;
		}

		public function form( $instance ) {
			$defaults = array(
				'title'		=> esc_attr__( 'Recent Posts', 'panagea' ),
				'limit'		=> 5,
				'offset'	=> 0,
				'order'		=> 'DESC',
				'orderby'	=> 'date',
				'thumb'		=> true,
				'date'		=> true,
			);

			$instance = wp_parse_args( (array) $instance, $defaults );
			?>

			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
					<?php esc_html_e( 'Title', 'panagea' ); ?>
				</label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $instance['title'] ); ?>" />
			</p>

			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'order' ) ); ?>">
					<?php esc_html_e( 'Order', 'panagea' ); ?>
				</label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'order' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'order' )); ?>" style="width:100%;">
					<option value="DESC" <?php selected( $instance['order'], 'DESC' ); ?>><?php esc_html_e( 'Descending', 'panagea' ) ?></option>
					<option value="ASC" <?php selected( $instance['order'], 'ASC' ); ?>><?php esc_html_e( 'Ascending', 'panagea' ) ?></option>
				</select>
			</p>

			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ) ; ?>">
					<?php esc_html_e( 'Orderby', 'panagea' ); ?>
				</label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'orderby' ) ) ; ?>" name="<?php echo esc_attr( $this->get_field_name( 'orderby' ) ); ?>" style="width:100%;">
					<option value="ID" <?php selected( $instance['orderby'], 'ID' ); ?>><?php esc_html_e( 'ID', 'panagea' ) ?></option>
					<option value="author" <?php selected( $instance['orderby'], 'author' ); ?>><?php esc_html_e( 'Author', 'panagea' ) ?></option>
					<option value="title" <?php selected( $instance['orderby'], 'title' ); ?>><?php esc_html_e( 'Title', 'panagea' ) ?></option>
					<option value="date" <?php selected( $instance['orderby'], 'date' ); ?>><?php esc_html_e( 'Date', 'panagea' ) ?></option>
					<option value="modified" <?php selected( $instance['orderby'], 'modified' ); ?>><?php esc_html_e( 'Modified', 'panagea' ) ?></option>
					<option value="rand" <?php selected( $instance['orderby'], 'rand' ); ?>><?php esc_html_e( 'Random', 'panagea' ) ?></option>
					<option value="comment_count" <?php selected( $instance['orderby'], 'comment_count' ); ?>><?php esc_html_e( 'Comment Count', 'panagea' ) ?></option>
					<option value="menu_order" <?php selected( $instance['orderby'], 'menu_order' ); ?>><?php esc_html_e( 'Menu Order', 'panagea' ) ?></option>
				</select>
			</p>

			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>">
					<?php esc_html_e( 'Number of posts to show', 'panagea' ); ?>
				</label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'limit' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'limit' )); ?>" type="number" step="1" min="-1" value="<?php echo esc_attr( (int)$instance['limit'] ); ?>" />
			</p>

			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'offset' ) ); ?>">
					<?php esc_html_e( 'Offset', 'panagea' ); ?>
				</label>
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'offset' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'offset' ) ); ?>" type="number" step="1" min="0" value="<?php echo esc_attr( (int) $instance['offset'] ); ?>" />
				<small><?php esc_html_e( 'The number of posts to skip', 'panagea' ); ?></small>
			</p>

			<p>
				<input id="<?php echo esc_attr( $this->get_field_id( 'thumb' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'thumb' ) ); ?>" type="checkbox" <?php checked( $instance['thumb'] ); ?> />
				<label for="<?php echo esc_attr( $this->get_field_id( 'thumb' ) ); ?>">
					<?php esc_html_e( 'Display Thumbnail', 'panagea' ); ?>
				</label>
			</p>

			<p>
				<input id="<?php echo esc_attr( $this->get_field_id( 'date' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'date' ) ); ?>" type="checkbox" <?php checked( $instance['date'] ); ?> />
				<label for="<?php echo esc_attr( $this->get_field_id( 'date' ) ); ?>">
					<?php esc_html_e( 'Display Date', 'panagea' ); ?>
				</label>
			</p>
		<?php 
		}
	}
endif;