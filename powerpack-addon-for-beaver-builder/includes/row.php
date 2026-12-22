<?php

function pp_row_settings_init() {

    require_once BB_POWERPACK_DIR . 'includes/row-settings.php';
    require_once BB_POWERPACK_DIR . 'includes/row-css.php';

    $extensions = BB_PowerPack_Admin_Settings::get_enabled_extensions();

    pp_row_register_settings( $extensions );
    pp_row_render_css( $extensions );

    if ( array_key_exists( 'separators', $extensions['row'] ) || in_array( 'separators', $extensions['row'] ) ) {
        add_action( 'fl_builder_before_render_row_bg', 'pp_output_before_row_bg' );
    }
}

function pp_row_separator_html( $type, $position, $color, $height, $shadow ) {
    $type     = esc_attr( $type );
    $position = esc_attr( $position );
    $color    = esc_attr( pp_get_color_value( $color ) );
    $height   = esc_attr( $height );
    $shadow   = esc_attr( pp_get_color_value( $shadow ) );

    ob_start();
    ?>
    <div class="pp-row-separator pp-row-separator-<?php echo $position; ?> pp-separator-<?php echo $type; ?>" style="color: <?php echo $color; ?>">
        <?php
		switch( $type ) :
			case 'triangle':
			case 'triangle_shadow':
			case 'triangle_left':
			case 'triangle_right':
			case 'triangle_small':
			case 'tilt_left':
			case 'tilt_right':
			case 'curve':
			case 'twin_curves':
			case 'curve_layers':
			case 'wave':
			case 'cloud':
			case 'slit':
			case 'water':
			case 'mountains':
                include BB_POWERPACK_DIR . 'includes/shapes/' . $type . '.svg.php';
				break;
            case 'box':
                echo '<div class="pp-box"></div>';
            	break;
            case 'pyramid':
                echo '<div class="pp-pyramid"></div>';
            	break;
            case 'zigzag':
                echo '<div class="pp-zigzag"></div>';
            	break;
            default:
				break;
        endswitch;
		?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Output for Rows
 */
function pp_output_before_row_bg( $row ) {

    if ( 'yes' == $row->settings->enable_separator && 'none' != $row->settings->separator_type ) {
        $type       = $row->settings->separator_type;
        $position   = 'top';
        $color      = $row->settings->separator_color;
        $height     = $row->settings->separator_height;
        $shadow     = 'triangle_shadow' == $type ? $row->settings->separator_shadow : '';
        echo pp_row_separator_html( $type, $position, $color, $height, $shadow );
    }

    if ( 'yes' == $row->settings->enable_separator && isset( $row->settings->separator_type_bottom ) && 'none' != $row->settings->separator_type_bottom ) {
        $type       = $row->settings->separator_type_bottom;
        $position   = 'bottom';
        $color      = $row->settings->separator_color_bottom;
        $height     = $row->settings->separator_height_bottom;
        $shadow     = 'triangle_shadow' == $type ? $row->settings->separator_shadow_bottom : '';
        echo pp_row_separator_html( $type, $position, $color, $height, $shadow );
    }
}

pp_row_settings_init();
