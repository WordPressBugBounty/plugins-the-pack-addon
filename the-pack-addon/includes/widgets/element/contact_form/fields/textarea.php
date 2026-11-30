<?php
if ($element['required']) {
    $required = 'required="required"';
    $required_icon = '*';
}
$data = [
    'id' => $element['_id'],
    'type' => 'textarea',
    'required' => $element['required'],
];
$icon = $this->generate_icon($element['icon']);

return '<div data-xld =\'' . esc_attr(wp_json_encode($data)) . '\' class="item elementor-repeater-item-' . esc_attr($element['_id']) . '">' . $icon . '<span class="tp-label">' . esc_attr($element['field_label']) . '</span><textarea class="tp-input" name="' . esc_attr($element['field_label']) . '" placeholder="' . esc_attr($element['placeholder']) . '" ></textarea></div>';
