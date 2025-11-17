<?php
if ( ! defined( 'ABSPATH' ) ) { 
	exit; 
}

// Extra Param to "Row" Element
vc_add_param( 'vc_row', array(
	'type'			=>	'dropdown',
	'heading'		=>	esc_html__( 'Wrap as a Container', 'panagea' ),
	'param_name'	=>	'wrap_container',
	'value'			=>	array(
		esc_html__( 'Enable', 'panagea' ) => 'true',
		esc_html__( 'Disable', 'panagea' ) => 'false',
	),
	'std'			=>	'false',
	'group'			=>	esc_html__( 'Container Option', 'panagea' ),
	'admin_label'	=>	true,
) );