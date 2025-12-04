<?php
/**
 * Plugin Name: LearnPress Mod
 * Plugin URI: https://codewithmehedi.com
 * Description: Custom modifications for LearnPress - Changes "Read more" button text to "Enroll Now" on course listings.
 * Version: 4.0.0
 * Author: Mehedi Hasan
 * License: GPL-2.0+
 * Requires Plugins: learnpress
 * Require_LP_Version: 4.0.0
 *
 * @package LearnPressMod
 */

defined('ABSPATH') || exit;

/**
 * Enqueue frontend CSS and JS for LearnPress Mod.
 * Loads only on LearnPress course archive and single course pages.
 */
add_action( 'wp_enqueue_scripts', function () {
    // Only run on LearnPress course pages if helper exists.
    if ( function_exists( 'learn_press_is_course' ) ) {
        if ( ! learn_press_is_course() && ! is_post_type_archive( 'lp_course' ) ) {
            return;
        }
    }

    $plugin_url = plugin_dir_url( __FILE__ );
    $version    = '4.0.0';

    // CSS
    wp_enqueue_style(
        'learnpress-mod-style',
        $plugin_url . 'assets/css/learnpress-mod.css',
        [],
        $version
    );

    // JS
    wp_enqueue_script(
        'learnpress-mod-script',
        $plugin_url . 'assets/js/learnpress-mod.js',
        [ 'jquery' ],
        $version,
        true
    );
} );

/**
 * Change "Read more" button text to "Enroll Now"
 */
add_filter(
    'learn-press/layout/list-courses/item/section/bottom/end',
    'invizo_change_course_list_button_text',
    10,
    3
);

function invizo_change_course_list_button_text( $section, $course, $settings ) {

    // Replace button with your own markup but keep structure intact
    $section['btn_read_more'] = sprintf(
        '<div class="course-readmore"><a href="%s">%s</a></div>',
        $course->get_permalink(),
        __( 'Enroll Now', 'learnpress' )
    );

    return $section;
}
// change single product page button text
add_filter(
    'learn-press/course/html-button-purchase',
    function( $section, $courseModel, $userModel ) {

        // Replace Buy Now → Enroll Now (keep same HTML structure)
        $section['btn'] = sprintf(
            '<button class="lp-button button-purchase-course">%s</button>',
            __( 'Enroll Now', 'learnpress' )
        );

        return $section;
    },
    10,
    3
);

// change single product page button text to start learning
add_filter(
    'learn-press/course/html-button-enroll',
    function( $section, $courseModel, $userModel ) {

        // Check if user is logged in
        if ( is_user_logged_in() ) {

            // Replace "Start Now" → "Start Learning"
            $section['btn'] = sprintf(
                '<button type="submit" class="lp-button button-enroll-course">%s</button>',
                __( 'Start Learning', 'learnpress' )
            );
        }

        return $section;
    },
    10,
    3
);

// Add "Recorded class" label on single course page (over course image)
add_filter(
    'learn-press/course/html-image',
    function( $section, $courseModel ) {

        // Prepend a simple label before the course image HTML
        $label_html        = '<span class="lp-recorded-label">Recorded class</span>';
        $section['content'] = $label_html . $section['content'];

        return $section;
    },
    10,
    2
);
