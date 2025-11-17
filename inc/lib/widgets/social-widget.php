<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * Social Button widget
 */
if ( ! class_exists( 'PanageaSocialWidget') ) :
	class PanageaSocialWidget extends WP_Widget {

		public function __construct() {
			$widget_ops = array( 
				'classname' => 'social-widget',
				'description' => esc_html__( 'Show social buttons', 'panagea' ),
			);
			parent::__construct( 'social-widget', esc_html__( 'Panagea: Social Buttons', 'panagea' ), $widget_ops );
		}

		public function widget( $args, $instance ) {

			extract( $args );

			echo wp_kses_post( $before_widget );

			echo do_shortcode( '[social_buttons title="' . $instance['title'] . '" type="' . $instance['type'] . '" extra_class="' . $instance['extra_class'] . '"]' );

			echo wp_kses_post( $after_widget );
		}

		public function update( $new_instance, $old_instance ) {
			// Save widget options
			$instance = $old_instance;
			$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
			$instance['type'] = ( ! empty( $new_instance['type'] ) ) ? strip_tags( $new_instance['type'] ) : '';
			$instance['extra_class'] = ( ! empty( $new_instance['extra_class'] ) ) ? strip_tags( $new_instance['extra_class'] ) : '';
			return $instance;
		}

		public function form( $instance ) {
			// Output admin widget options form
			$defaults = array( 'title' => '', 'type' => '', 'extra_class' => '' );
			$instance = wp_parse_args( (array) $instance, $defaults ); ?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title', 'panagea' ); ?>:</label>
				<input type="text" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $instance['title'] ); ?>" />
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'type' ) ); ?>"><?php esc_html_e( 'Type', 'panagea' ); ?>:</label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'type' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'type' ) ); ?>" >
					<option value="share" <?php echo ( 'share' == $instance['type'] ) ? "selected" : ""; ?> ><?php esc_html_e( 'Share', 'panagea' ); ?></option>
					<option value="follow" <?php echo ( 'follow' == $instance['type'] ) ? "selected" : ""; ?> ><?php esc_html_e( 'Follow', 'panagea' ); ?></option>
				</select>
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'extra_class' ) ); ?>"><?php esc_html_e( 'Custom Class Name', 'panagea' ); ?>:</label>
				<input type="text" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'extra_class' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'extra_class' ) ); ?>" value="<?php echo esc_attr( $instance['extra_class'] ); ?>" />
			</p>
		<?php 
		}
	}
endif;