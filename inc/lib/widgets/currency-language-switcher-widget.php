<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/*
 * Currency Switcher widget
 */
if ( ! class_exists( 'PanageaCurrencyLanguageSwitcherWidget') ) :
	class PanageaCurrencyLanguageSwitcherWidget extends WP_Widget {

		public function __construct() {
			$widget_ops = array( 
				'classname' => 'currency-language-switcher-widget',
				'description' => esc_html__( 'Show currency & language switcher', 'panagea' ),
			);
			parent::__construct( 'currency-language-switcher-widget', esc_html__( 'Panagea: Currency & Language Switcher', 'panagea' ), $widget_ops );
		}

		public function widget( $args, $instance ) {

			extract( $args );

			if ( strpos( $before_widget, 'class' ) === false ) {
				$before_widget = str_replace( '>', 'class="'. 'currency-language-switcher-box' . '"', $before_widget );
			}
			else {
				$before_widget = str_replace( 'class="', 'class="'. 'currency-language-switcher-box' . ' ', $before_widget );
			}

			echo wp_kses_post( $before_widget );

			if ( ! empty( $instance['title'] ) ) {
				echo wp_kses_post( $before_title . apply_filters( 'widget_title', $instance['title'] ) . $after_title );
			}
			?>
			<ul id="footer-selector">
				
			<?php
			if ( panagea_get_lang_count() > 1 ) { 
				?>
				<li>
					<div class="styled-select" id="lang-selector">
						<select class="cl-switcher" name="lang" id="lang">
							<?php
							$languages = icl_get_languages( 'skip_missing=1' );
							foreach ( $languages as $l ) {
								$selected = ( $l['active'] ) ? 'selected' : '';
								echo '<option ' . $selected . ' data-url="' . esc_url( $l['url'] ) . '">' . esc_html( $l['translated_name'] ) . '</option>';
							} ?>
						</select>
					</div>
				</li>

				<?php 
			}

			if ( panagea_is_multi_currency() ) { 
				?>
				<li>
					<div class="styled-select" id="currency-selector">
						<select class="cl-switcher" name="currency" id="currency">
							<?php
								$all_currencies = panagea_get_all_available_currencies();
								foreach ( array_filter( panagea_get_opt( 'site_currencies' ) ) as $key => $content ) {
									$selected = ( panagea_get_user_currency() == $key ) ? 'selected' : '';
									$params = $_GET;
									$params['selected_currency'] = $key;
									$paramString = http_build_query( $params, '', '&amp;' );
									echo '<option ' . $selected . ' data-url="' . esc_url( strtok( filter_input( INPUT_SERVER, 'REQUEST_URI' ), '?' ) . '?' . $paramString ) . '">' . esc_html( strtoupper( $key ) ) . '</option>';
								}
							?>
						</select>
					</div>
				</li>
				<?php 
			}

			if ( ! empty( $instance['img_url'] ) ) {
			?>
				<li><img src="<?php echo esc_url( $instance['img_url'] ); ?>"></li>
			<?php	
			}
			
			?>
			</ul>
			<?php
			echo wp_kses_post( $after_widget );
		}

		public function update( $new_instance, $old_instance ) {
			// Save widget options
			$instance = $old_instance;
			$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
			$instance['img_url'] = ( ! empty( $new_instance['img_url'] ) ) ? strip_tags( $new_instance['img_url'] ) : '';
			return $instance;
		}

		public function form( $instance ) {
			// Output admin widget options form
			$defaults = array( 'title' => '', 'img_url' => '' );
			$instance = wp_parse_args( (array) $instance, $defaults ); ?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title', 'panagea' ); ?>:</label>
				<input type="text" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $instance['title'] ); ?>" />
			</p>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( 'img_url' ) ); ?>"><?php esc_html_e( 'Image Url', 'panagea' ); ?>:</label>
				<input type="text" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'img_url' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'img_url' ) ); ?>" value="<?php echo esc_attr( $instance['img_url'] ); ?>" />
			</p>
		<?php 
		}
	}
endif;