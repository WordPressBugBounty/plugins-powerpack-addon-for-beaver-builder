.fl-node-<?php echo $id; ?> .fl-module-content {
	<?php if ( isset( $settings->alignment ) ) { ?>
	text-align: <?php echo pp_esc_align( $settings->alignment ); ?>;
	<?php } ?>
}