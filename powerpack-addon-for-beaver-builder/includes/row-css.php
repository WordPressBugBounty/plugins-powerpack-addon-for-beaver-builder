<?php

function pp_row_render_css( $extensions ) {

    if ( array_key_exists( 'separators', $extensions['row'] ) || in_array( 'separators', $extensions['row'] ) ) {
        add_filter( 'fl_builder_render_css_row', 'pp_row_separators_css', 10, 3 );
    }
    
}

function pp_row_separators_css( $css, $row, $settings ) {
    $global_settings = FLBuilderModel::get_global_settings( false );
    ob_start();
    ?>

    .fl-builder-row-settings #fl-field-separator_position {
        display: none !important;
    }
    <?php if ( 'none' != $row->settings->separator_type || 'none' != $row->settings->separator_type_bottom ) { ?>

        .fl-node-<?php echo $row->node; ?> .pp-row-separator {
            position: absolute;
            left: 0;
            width: 100%;
            z-index: 1;
        }
        .pp-previewing .fl-node-<?php echo $row->node; ?> .pp-row-separator {
            z-index: 2001;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator svg {
            position: absolute;
            left: 0;
            width: 100%;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top {
            margin-top: -1px;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg {
            top: 0;
            bottom: auto;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom {
            margin-bottom: -1px;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg {
            top: auto;
            bottom: 0;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-big-triangle,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-big-triangle-shadow,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg.pp-big-triangle-left,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg.pp-big-triangle-right,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-small-triangle,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg.pp-tilt-right,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-tilt-right,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-curve,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-twin-curves,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-wave,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg.pp-cloud,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-slit,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-water-separator {
            transform: scaleY(-1);
        }
        
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-big-triangle-right,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg.pp-tilt-right {
            transform: scaleX(-1);
        }

        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg.pp-tilt-left {
            transform: scale(-1);
        }

        <?php if ( 'zigzag' == $row->settings->separator_type || 'zigzag' == $row->settings->separator_type_bottom ) { ?>
        .fl-node-<?php echo $row->node; ?> .pp-row-separator .pp-zigzag:before,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator .pp-zigzag:after {
            content: '';
            pointer-events: none;
            position: absolute;
            right: 0;
            left: 0;
            z-index: 1;
            display: block;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top .pp-zigzag:before,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top .pp-zigzag:after {
            height: <?php echo $row->settings->separator_height; ?>px;
            background-size: <?php echo $row->settings->separator_height; ?>px 100%;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom .pp-zigzag:before,
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom .pp-zigzag:after {
            height: <?php echo $row->settings->separator_height_bottom; ?>px;
            background-size: <?php echo $row->settings->separator_height_bottom; ?>px 100%;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator .pp-zigzag:after {
            top: 100%;
            background-position: 50%;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-top .pp-zigzag:after {
            background-image: -webkit-gradient(linear, 0 0, 300% 100%, color-stop(0.25, <?php echo pp_get_color_value( $row->settings->separator_color ); ?>), color-stop(0.25, <?php echo pp_get_color_value( $row->settings->separator_color ); ?>));
            background-image: linear-gradient(135deg, <?php echo pp_get_color_value( $row->settings->separator_color ); ?> 25%, transparent 25%), linear-gradient(225deg, <?php echo pp_get_color_value( $row->settings->separator_color ); ?> 25%, transparent 25%);
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom .pp-zigzag:after {
            background-image: -webkit-gradient(linear, 0 0, 300% 100%, color-stop(0.25, <?php echo pp_get_color_value( $row->settings->separator_color_bottom ); ?>), color-stop(0.25, <?php echo pp_get_color_value( $row->settings->separator_color_bottom ); ?>));
            background-image: linear-gradient(135deg, <?php echo pp_get_color_value( $row->settings->separator_color_bottom ); ?> 25%, transparent 25%), linear-gradient(225deg, <?php echo pp_get_color_value( $row->settings->separator_color_bottom ); ?> 25%, transparent 25%);
        }
        <?php } ?>

        <?php if ( 'mountains' == $row->settings->separator_type || 'mountains' == $row->settings->separator_type_bottom ) { ?>
            .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains {
                position: absolute;
                left: 0;
                right: 0;
                width: 100%;
                height: 200px;
                z-index: 2;
            }
            .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains.pp-row-separator-top {
                height: <?php echo $row->settings->separator_height; ?>px;
                transform: rotate(180deg) translateZ(0);
            }
            .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains.pp-row-separator-bottom {
                height: <?php echo $row->settings->separator_height_bottom; ?>px;
                transform: translateZ(0);
            }
            .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains svg {
                height: 100% !important;
                width: 100%;
                left: 0;
                bottom: -1px;
                position: absolute;
            }
            .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains svg path:first-child {
                opacity: 0.1;
            }
            .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains svg path:nth-child(2) {
                opacity: 0.12;
            }
            .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains svg path:nth-child(3) {
                opacity: 0.13;
            }
            .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains svg path:nth-child(4) {
                opacity: 0.33;
            }
        <?php } ?>

        <?php if ( 'curve_layers' == $row->settings->separator_type || 'curve_layers' == $row->settings->separator_type_bottom ) { ?>
        .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers {
            position: absolute;
            left: 0;
            right: 0;
            width: 100%;
            height: 150px;
            z-index: 2;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers.pp-row-separator-top {
            top: -1px;
            bottom: auto;
            height: <?php echo $row->settings->separator_height; ?>px;
            transform: rotate(180deg);
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers.pp-row-separator-bottom {
            height: <?php echo $row->settings->separator_height_bottom; ?>px;
            transform: translateZ(0);
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers svg {
            width: 100%;
            left: 0;
            bottom: -1px;
            height: 100%;
            position: absolute;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers svg path:nth-child(1) {
            opacity: 0.15;
        }
        .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers svg path:nth-child(2) {
            opacity: 0.3;
        }
        <?php } ?>

        <?php if ( isset( $row->settings->separator_large, $row->settings->separator_large_bottom ) ) { ?>
        @media only screen and (max-width: <?php echo $global_settings->large_breakpoint; ?>px) {
            <?php if ( 'no' == $row->settings->separator_large ) { ?>
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-top {
                display: none;
            }
            <?php } ?>
            <?php if ( 'no' == $row->settings->separator_large_bottom ) { ?>
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom {
                display: none;
            }
            <?php } ?>
            <?php if ( 'yes' == $row->settings->separator_large && $row->settings->separator_height_large > 0 ) { ?>
                .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg {
                    height: <?php echo $row->settings->separator_height_large; ?>px;
                }
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains.pp-row-separator-top,
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers.pp-row-separator-top {
                    height: <?php echo $row->settings->separator_height_large; ?>px;
                }
            <?php } ?>
            <?php if ( 'yes' == $row->settings->separator_large_bottom && $row->settings->separator_height_large_bottom > 0 ) { ?>
                .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg {
                    height: <?php echo $row->settings->separator_height_large_bottom; ?>px;
                }
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains.pp-row-separator-bottom,
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers.pp-row-separator-bottom {
                    height: <?php echo $row->settings->separator_height_large_bottom; ?>px;
                }
            <?php } ?>
        }
        <?php } ?>
        @media only screen and (max-width: <?php echo $global_settings->medium_breakpoint; ?>px) {
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-top,
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom {
                display: block;
            }
            <?php if ( 'no' == $row->settings->separator_tablet ) { ?>
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-top {
                display: none;
            }
            <?php } ?>
            <?php if ( 'no' == $row->settings->separator_tablet_bottom ) { ?>
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom {
                display: none;
            }
            <?php } ?>
            <?php if ( 'yes' == $row->settings->separator_tablet && $row->settings->separator_height_tablet > 0 ) { ?>
                .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg {
                    height: <?php echo $row->settings->separator_height_tablet; ?>px;
                }
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains.pp-row-separator-top,
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers.pp-row-separator-top {
                    height: <?php echo $row->settings->separator_height_tablet; ?>px;
                }
            <?php } ?>
            <?php if ( 'yes' == $row->settings->separator_tablet_bottom && $row->settings->separator_height_tablet_bottom > 0 ) { ?>
                .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg {
                    height: <?php echo $row->settings->separator_height_tablet_bottom; ?>px;
                }
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains.pp-row-separator-bottom,
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers.pp-row-separator-bottom {
                    height: <?php echo $row->settings->separator_height_tablet_bottom; ?>px;
                }
            <?php } ?>
        }
        @media only screen and (max-width: <?php echo $global_settings->responsive_breakpoint; ?>px) {
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-top,
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom {
                display: block;
            }
            <?php if ( 'no' == $row->settings->separator_mobile ) { ?>
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-top {
                display: none;
            }
            <?php } ?>
            <?php if ( 'no' == $row->settings->separator_mobile_bottom ) { ?>
            .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom {
                display: none;
            }
            <?php } ?>
            <?php if ( 'yes' == $row->settings->separator_mobile && $row->settings->separator_height_mobile > 0 ) { ?>
                .fl-node-<?php echo $row->node; ?> .pp-row-separator-top svg {
                    height: <?php echo $row->settings->separator_height_mobile; ?>px;
                }
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains.pp-row-separator-top,
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers.pp-row-separator-top {
                    height: <?php echo $row->settings->separator_height_mobile; ?>px;
                }
            <?php } ?>
            <?php if ( 'yes' == $row->settings->separator_mobile_bottom && $row->settings->separator_height_mobile_bottom > 0 ) { ?>
                .fl-node-<?php echo $row->node; ?> .pp-row-separator-bottom svg {
                    height: <?php echo $row->settings->separator_height_mobile_bottom; ?>px;
                }
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-mountains.pp-row-separator-bottom,
                .fl-node-<?php echo $row->node; ?> .pp-row-separator.pp-separator-curve_layers.pp-row-separator-bottom {
                    height: <?php echo $row->settings->separator_height_mobile_bottom; ?>px;
                }
            <?php } ?>
        }
    <?php } ?>

    <?php
    $css .= ob_get_clean();

    return $css;
}