<?php

class WPML_PP_Business_Hours extends WPML_Beaver_Builder_Module_With_Items {

	public function &get_items( $settings ) {
		return $settings->business_hours_rows;
	}

	public function get_fields() {
		return array( 'status_text' );
	}

	protected function get_title( $field ) {
		switch( $field ) {
			case 'status_text':
				return esc_html__( 'Business Hours - Status Text', 'bb-powerpack' );

			default:
				return '';
		}
	}

	protected function get_editor_type( $field ) {
		switch( $field ) {
			case 'status_text':
				return 'LINE';

			case 'str_sunday':
				return 'LINE';
			case 'str_monday':
				return 'LINE';
			case 'str_tuesday':
				return 'LINE';
			case 'str_wednesday':
				return 'LINE';
			case 'str_thursday':
				return 'LINE';
			case 'str_friday':
				return 'LINE';
			case 'str_saturday':
				return 'LINE';

			default:
				return '';
		}
	}

}
