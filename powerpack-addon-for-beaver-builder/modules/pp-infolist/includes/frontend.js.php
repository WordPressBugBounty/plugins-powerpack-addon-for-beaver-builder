<?php
/**
 * Frontend JS for PP Info List
 */

$layout            = isset( $settings->layouts ) ? absint( $settings->layouts ) : 1;
$layout_large      = isset( $settings->layouts_large ) ? absint( $settings->layouts_large ) : $layout;
$layout_medium     = isset( $settings->layouts_medium ) ? absint( $settings->layouts_medium ) : $layout_large;
$layout_responsive = isset( $settings->layouts_responsive ) ? absint( $settings->layouts_responsive ) : $layout_medium;
?>

(function($) {

	new PPInfoList( {
		id: '<?php echo $id; ?>',
		layout: {
			desktop: '<?php echo $layout; ?>',
			large: '<?php echo $layout_large; ?>',
			medium: '<?php echo $layout_medium; ?>',
			responsive: '<?php echo $layout_responsive; ?>',
		},
		breakpoints: {
			large: '<?php echo absint( $global_settings->large_breakpoint ); ?>',
			medium: '<?php echo absint( $global_settings->medium_breakpoint ); ?>',
			responsive: '<?php echo absint( $global_settings->responsive_breakpoint ); ?>',
		},
	} );

})(jQuery);
