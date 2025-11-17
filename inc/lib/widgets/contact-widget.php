<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * Social Button widget
 */
if ( ! class_exists( 'PanageaContactWidget') ) :
	class PanageaContactWidget extends WP_Widget {

		public function __construct() {
			$widget_ops = array( 
				'classname' => 'contact-widget',
				'description' => esc_html__( 'Show contact information', 'panagea' ),
			);
			parent::__construct( 'contact-widget', esc_html__( 'Panagea: Contacts', 'panagea' ), $widget_ops );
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

			$phone = str_replace( ' ', '', panagea_get_opt( 'phone_no' ) );
			$phone = str_replace( '-', '', $phone );
			$phone = str_replace( '(', '', $phone );
			$phone = str_replace( ')', '', $phone );
			$phone = str_replace( '+', '', $phone );
			?>

			<ul class="contacts">
				<?php if ( ! empty( $phone ) ) : ?>
					<li><a href="tel://<?php echo esc_attr( $phone ); ?>"><i class="ti-mobile"></i> <?php echo esc_html( panagea_get_opt( 'phone_no' ) ); ?></a></li>
				<?php endif; ?>

				<?php if ( ! empty( panagea_get_opt( 'email' ) ) ) : ?>
					<li><a href="mailto:<?php echo esc_attr( panagea_get_opt( 'email' ) ); ?>"><i class="ti-email"></i> <?php echo esc_html( panagea_get_opt( 'email' ) ); ?></a></li>
				<?php endif; ?>
			</ul>

			<?php

			echo wp_kses_post( $after_widget );
		}

		public function update( $new_instance, $old_instance ) {
			// Save widget options
			$instance = $old_instance;
			$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
			return $instance;
		}

		public function form( $instance ) {
			// Output admin widget options form
			$defaults = array( 'title' => '' );
			$instance = wp_parse_args( (array) $instance, $defaults ); ?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title', 'panagea' ); ?>:</label>
				<input type="text" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $instance['title'] ); ?>" />
			</p>
		<?php 
		}
	}
endif;