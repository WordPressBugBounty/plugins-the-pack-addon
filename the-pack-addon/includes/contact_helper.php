<?php
/**
 * Contact form (tp-contact widget) submission handler.
 *
 * The recipient, subject and response messages are never taken from the
 * request. The browser only sends the document ID and the widget's element
 * ID; the handler loads that widget's saved Elementor settings and reads
 * everything that matters from there.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_ajax_tp_process_form', 'thepack_process_contact_form');
add_action('wp_ajax_nopriv_tp_process_form', 'thepack_process_contact_form');

/**
 * Find an element by its ID in a tree of Elementor elements.
 *
 * @param array  $elements Elementor elements data.
 * @param string $id       Element ID.
 * @return array|null
 */
function thepack_find_element_by_id($elements, $id)
{
    if (!is_array($elements)) {
        return null;
    }

    foreach ($elements as $element) {
        if (!is_array($element)) {
            continue;
        }
        if (isset($element['id']) && (string) $element['id'] === $id) {
            return $element;
        }
        if (!empty($element['elements'])) {
            $found = thepack_find_element_by_id($element['elements'], $id);
            if ($found) {
                return $found;
            }
        }
    }

    return null;
}

/**
 * Load the saved elements data of an Elementor document.
 *
 * @param int $post_id Document (post) ID.
 * @return array
 */
function thepack_get_elementor_elements($post_id)
{
    if (class_exists('\Elementor\Plugin')) {
        $document = \Elementor\Plugin::$instance->documents->get($post_id);
        if ($document) {
            $data = $document->get_elements_data();
            return is_array($data) ? $data : [];
        }
    }

    $data = get_post_meta($post_id, '_elementor_data', true);
    if (is_string($data)) {
        $data = json_decode($data, true);
    }

    return is_array($data) ? $data : [];
}

/**
 * Get the saved settings of a tp-contact widget.
 *
 * @param int    $post_id   Document (post) ID.
 * @param string $widget_id Widget element ID.
 * @return array|null Settings, or null when no such published widget exists.
 */
function thepack_get_contact_widget_settings($post_id, $widget_id)
{
    $post = get_post($post_id);
    if (!$post || 'publish' !== $post->post_status || post_password_required($post)) {
        return null;
    }

    $element = thepack_find_element_by_id(thepack_get_elementor_elements($post_id), $widget_id);
    if (!$element) {
        return null;
    }

    // Elementor Pro global widget: the settings live in the global template.
    if (isset($element['widgetType']) && 'global' === $element['widgetType'] && !empty($element['templateID'])) {
        $template_id = absint($element['templateID']);
        $template = get_post($template_id);
        if (!$template || 'publish' !== $template->post_status) {
            return null;
        }
        $global = thepack_get_elementor_elements($template_id);
        $element = isset($global[0]) ? $global[0] : null;
    }

    if (!$element || !isset($element['widgetType']) || 'tp-contact' !== $element['widgetType']) {
        return null;
    }

    return isset($element['settings']) && is_array($element['settings']) ? $element['settings'] : [];
}

/**
 * Basic per-visitor rate limit for form submissions.
 *
 * @return bool True when the visitor may send another message.
 */
function thepack_contact_rate_limit_ok()
{
    $limit = (int) apply_filters('thepack_contact_rate_limit', 5);
    $window = (int) apply_filters('thepack_contact_rate_window', 10 * MINUTE_IN_SECONDS);
    if ($limit <= 0) {
        return true;
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
    $key = 'tp_contact_' . md5(wp_hash($ip));
    $count = (int) get_transient($key);
    if ($count >= $limit) {
        return false;
    }
    set_transient($key, $count + 1, $window);

    return true;
}

function thepack_process_contact_form()
{
    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'ajax-nonce')) {
        wp_send_json(['fail' => esc_html__('Security check failed. Please reload the page and try again.', 'the-pack-addon')]);
    }

    $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;
    $widget_id = isset($_POST['widget_id']) ? sanitize_key(wp_unslash($_POST['widget_id'])) : '';
    $settings = ($post_id && $widget_id) ? thepack_get_contact_widget_settings($post_id, $widget_id) : null;

    if (null === $settings) {
        wp_send_json(['fail' => esc_html__('Something went wrong. Please try again.', 'the-pack-addon')]);
    }

    $success_msg = isset($settings['success']) ? $settings['success'] : esc_html__('Thank you for contacting us, we will get back to you shortly.', 'the-pack-addon');
    $fail_msg = isset($settings['fail']) ? $settings['fail'] : esc_html__('Something went wrong.Please try again', 'the-pack-addon');
    $error_msg = isset($settings['error']) ? $settings['error'] : esc_html__('Please enter correct information.', 'the-pack-addon');

    // Visitor values keyed by the field's repeater ID.
    $submitted = [];
    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each value is sanitized below.
    $raw = isset($_POST['data']) && is_array($_POST['data']) ? wp_unslash($_POST['data']) : [];
    foreach ($raw as $item) {
        if (is_array($item) && isset($item['id'], $item['value']) && is_scalar($item['id']) && is_scalar($item['value'])) {
            $submitted[sanitize_key($item['id'])] = sanitize_textarea_field((string) $item['value']);
        }
    }

    // Build the message from the fields the site owner configured.
    $data_mess = [];
    $has_error = false;
    $body_msg = '';
    $fields = isset($settings['form_fields']) && is_array($settings['form_fields']) ? $settings['form_fields'] : [];
    foreach ($fields as $field) {
        $field_id = isset($field['_id']) ? sanitize_key($field['_id']) : '';
        if ('' === $field_id) {
            continue;
        }
        $type = isset($field['field_type']) ? $field['field_type'] : 'text';
        $value = isset($submitted[$field_id]) ? $submitted[$field_id] : '';
        $invalid = (!empty($field['required']) && '' === trim($value))
            || ('email' === $type && '' !== $value && !is_email($value));

        // A select answer must be one of the configured options. The first
        // option is the placeholder and is printed with an empty value.
        if ('select' === $type && '' !== $value) {
            $options = isset($field['field_options']) ? explode('|', (string) $field['field_options']) : [];
            $options = array_map('trim', array_map('sanitize_textarea_field', array_slice($options, 1)));
            if (!in_array(trim($value), $options, true)) {
                $invalid = true;
            }
        }

        if ($invalid) {
            $has_error = true;
            $data_mess[] = ['id' => $field_id, 'required' => 'yes'];
        }

        $label = '';
        if (!empty($field['placeholder'])) {
            $label = $field['placeholder'];
        } elseif (!empty($field['field_label'])) {
            $label = $field['field_label'];
        }

        $body_msg .= '<p><b>' . esc_html(wp_strip_all_tags($label)) . '</b>: ' . nl2br(esc_html($value)) . '</p>';
    }

    if ($has_error || !$fields) {
        $data_mess['error'] = esc_html($error_msg);
        wp_send_json($data_mess);
    }

    $to = [];
    $emailto = isset($settings['emailto']) ? $settings['emailto'] : '';
    foreach (explode(',', $emailto) as $address) {
        $address = sanitize_email(trim($address));
        if (is_email($address)) {
            $to[] = $address;
        }
    }
    if (!$to) {
        $to[] = get_option('admin_email');
    }

    $subject = isset($settings['emailsub']) && '' !== trim($settings['emailsub'])
        ? $settings['emailsub']
        : esc_html__('Contact from my site', 'the-pack-addon');
    $subject = sanitize_text_field($subject);

    if (!thepack_contact_rate_limit_ok()) {
        $data_mess['fail'] = esc_html__('Too many messages. Please try again later.', 'the-pack-addon');
        wp_send_json($data_mess);
    }

    $headers = ['Content-Type: text/html; charset=UTF-8'];
    if (wp_mail($to, $subject, $body_msg, $headers)) {
        $data_mess['success'] = esc_html($success_msg);
    } else {
        $data_mess['fail'] = esc_html($fail_msg);
    }

    wp_send_json($data_mess);
}
