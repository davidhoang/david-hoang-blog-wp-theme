<?php
/**
 * Search form template.
 *
 * @package dh
 */

$search_field_id = wp_unique_id('dh-search-field-');
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($search_field_id); ?>"><?php esc_html_e('Search', 'dh'); ?></label>
    <div class="search-form__inner">
        <input type="search" id="<?php echo esc_attr($search_field_id); ?>" class="search-field" placeholder="<?php esc_attr_e('Search', 'dh'); ?>" value="<?php echo get_search_query(); ?>" name="s">
        <button type="submit" class="search-submit" aria-label="<?php esc_attr_e('Search', 'dh'); ?>">
            <?php echo dh_get_search_icon_svg(); ?>
        </button>
    </div>
</form>
