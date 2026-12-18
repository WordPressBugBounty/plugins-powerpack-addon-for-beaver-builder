<div class="pp-cf7-content">
	<h3 class="pp-cf7-form-title">
	<?php if ( $settings->custom_title ) {
	 	echo wp_kses_post( $settings->custom_title );
	} ?>
	</h3>
	<p class="pp-cf7-form-description">
	<?php if ( $settings->custom_description ) {
		echo wp_kses_post( $settings->custom_description );
	} ?>
	</p>
    <?php
    if ( $settings->select_form_field ) {
		$form_html = do_shortcode(
			'[contact-form-7 id=' . absint( $settings->select_form_field ) . ' ajax=true]'
		);

		// Escape square brackets to prevent them from being interpreted as shortcodes in the output
		echo strtr(
			$form_html,
			array(
				'[' => '&#091;',
				']' => '&#093;',
			)
		);
	}
    ?>
</div>
