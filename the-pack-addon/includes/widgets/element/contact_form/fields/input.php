<?php

switch ($element['field_type']) {
    case 'number':
        $field_tyle = 'number';
        break;
    case 'tel':
        $field_tyle = 'tel';
        break;
    case 'text':
        $field_tyle = 'text';
        break;
    case 'email':
        $field_tyle = 'email';
        break;
    case 'url':
        $field_tyle = 'url';
        break;
    case 'password':
        $field_tyle = 'password';
        break;
    case 'file':
        $field_tyle = 'password';
        break;
    case 'hidden':
        $field_tyle = 'hidden';
        break;
    case 'date':
        $field_tyle = 'date';
        break;
    case 'time':
        $field_tyle = 'time';
        break;
    case 'upload':
        $field_tyle = 'file';
        break;
    case 'search':
}

$data = [
    'id' => $element['_id'],
    'type' => $field_tyle,
    'required' => $element['required'],
];

$icon = $this->generate_icon($element['icon']);

$output = '
   <div data-xld =\'' . esc_attr(wp_json_encode($data)) . '\' class="item elementor-repeater-item-' . esc_attr($element['_id']) . '">' . $icon . '<span class="tp-label">' . esc_attr($element['field_label']) . '</span><input class="tp-input" name="' . esc_attr($element['field_label']) . '" type="' . $field_tyle . '"  placeholder="' . esc_attr($element['placeholder']) . '" ></div>';

return $output; 
