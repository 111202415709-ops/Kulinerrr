<?php

if (!function_exists('format_rating')) {
    function format_rating($rating)
    {
        return number_format($rating, 1) . ' / 5.0';
    }
}

if (!function_exists('format_price')) {
    function format_price($price_range)
    {
        if (empty($price_range)) return 'N/A';
        return $price_range;
    }
}

if (!function_exists('get_place_photo')) {
    function get_place_photo($filename)
    {
        if (empty($filename)) {
            return base_url('assets/img/default-place.jpg');
        }
        return base_url('uploads/places/' . $filename);
    }
}
