<?php

namespace K6\CPT;

use WP_Post;

if (!defined('ABSPATH')) {
    // In case someone includes this file outside of WordPress.
    exit;
}

/**
 * Manager that connects the configuration and field definitions with WordPress.
 *
 * Responsibilities:
 * - register_post_type()
 * - register_post_meta() for the defined fields
 * - render and save a meta box for the CPT
 * - optionally hide default "Custom Fields" and enforce Classic Editor for the CPT
 */
class Manager
{
    /** @var Config CPT configuration. */
    protected Config $config;

    /** @var Options CPT editor and meta box options. */
    protected Options $options;

    /** @var Field[] List of custom meta fields. */
    protected array $fields = [];

    /**
     * Manager constructor.
     *
     * Registers all necessary WordPress hooks for the given CPT and field set.
     *
     * @param Config  $config  Configuration for the CPT.
     * @param Field[] $fields  List of field definitions.
     * @param Options $options Optional options for the CPT meta box and editor behavior.
     */
    public function __construct(Config $config, array $fields, ?Options $options = null)
    {
        $this->config = $config;
        $this->fields = $fields;

        if ($options === null) {
            $options = new Options();
        }
        if (empty($options->meta_box_id)) {
            $options->meta_box_id = $config->post_type . '_details';
        }
        $this->options = $options;

        add_action('init', [$this, 'register_post_type']);
        add_action('init', [$this, 'register_meta_fields']);
        add_action('add_meta_boxes', [$this, 'add_meta_box']);
        add_action('save_post_' . $this->config->post_type, [$this, 'save_post']);

        if ($this->options->hide_custom_fields_metabox) {
            add_action('add_meta_boxes', [$this, 'remove_custom_fields_metabox'], 99);
        }

        if ($this->options->classic_editor) {
            add_filter('use_block_editor_for_post_type', [$this, 'filter_block_editor_for_post_type'], 10, 2);
        }
    }

    /**
     * Build default labels for the CPT based on singular/plural names and merges custom overrides.
     *
     * @return array Array of labels used in register_post_type().
     */
    protected function build_labels(): array
    {
        $singular = $this->config->singular;
        $plural   = $this->config->plural;

        $labels = [
            'name'               => $plural,
            'singular_name'      => $singular,
            'menu_name'          => $plural,
            'name_admin_bar'     => $singular,
            'add_new'            => 'New',
            'add_new_item'       => 'Add New ' . $singular,
            'edit_item'          => 'Edit ' . $singular,
            'new_item'           => 'New ' . $singular,
            'view_item'          => 'View ' . $singular,
            'search_items'       => 'Search ' . $plural,
            'not_found'          => 'No ' . strtolower($plural) . ' found',
            'not_found_in_trash' => 'No ' . strtolower($plural) . ' found in Trash',
            'all_items'          => 'All ' . $plural,
        ];

        return array_merge($labels, $this->config->labels);
    }

    /**
     * Register the custom post type with WordPress.
     *
     * This method is hooked into the 'init' action.
     *
     * @return void
     */
    public function register_post_type(): void
    {
        $labels = $this->build_labels();

        $default_args = [
            'label'               => $this->config->plural,
            'labels'              => $labels,
            'public'              => true,
            'publicly_queryable'  => false,
            'exclude_from_search' => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'supports'            => $this->config->supports,
            'has_archive'         => false,
            'rewrite'             => false,
            'menu_icon'           => $this->config->menu_icon,
        ];

        $args = array_merge($default_args, $this->config->args);

        register_post_type($this->config->post_type, $args);
    }

    /**
     * Register meta fields using register_post_meta() so they are stored safely and exposed to REST if needed.
     *
     * This method is hooked into the 'init' action.
     *
     * @return void
     */
    public function register_meta_fields(): void
    {
        foreach ($this->fields as $field) {
            if (!$field instanceof Field) {
                continue;
            }
            if (!$field->register_meta) {
                continue;
            }

            $meta_args = [
                'single'       => true,
                'show_in_rest' => $field->show_in_rest,
                'type'         => $field->meta_type->value,
                'auth_callback'=> static function () {
                    return current_user_can('edit_posts');
                },
            ];

            if ($field->sanitize_callback) {
                $meta_args['sanitize_callback'] = $field->sanitize_callback;
            }

            register_post_meta(
                $this->config->post_type,
                $field->key,
                $meta_args
            );
        }
    }

    /**
     * Register the meta box for this CPT in the post editor screen.
     *
     * This method is hooked into 'add_meta_boxes'.
     *
     * @return void
     */
    public function add_meta_box(): void
    {
        add_meta_box(
            $this->options->meta_box_id,
            $this->options->meta_box_title,
            [$this, 'render_meta_box'],
            $this->config->post_type,
            'normal',
            'high'
        );
    }

    /**
     * Render the HTML for the CPT meta box in the post editor.
     *
     * @param WP_Post $post Current post object being edited.
     * @return void
     */
    public function render_meta_box(WP_Post $post): void
    {
        wp_nonce_field(
            $this->options->meta_box_id . '_save',
            $this->options->meta_box_id . '_nonce'
        );

        echo '<div class="k6-generic-cpt-fields">';

        foreach ($this->fields as $field) {
            if (!$field instanceof Field) {
                continue;
            }

            $key   = $field->key;
            $value = get_post_meta($post->ID, $key, true);

            echo '<p style="margin-bottom:16px;">';
            echo '<label for="' . esc_attr($key) . '"><strong>' . esc_html($field->label) . '</strong></label><br>';

            $attr_html = '';
            foreach ($field->attributes as $attr_key => $attr_value) {
                $attr_html .= sprintf(
                    ' %s="%s"',
                    esc_attr($attr_key),
                    esc_attr($attr_value)
                );
            }

            switch ($field->type) {
                case FieldType::TEXTAREA:
                    printf(
                        '<textarea id="%1$s" name="%1$s" rows="4" style="width:100%%;"%3$s>%2$s</textarea>',
                        esc_attr($key),
                        esc_textarea($value),
                        $attr_html
                    );
                    break;

                case FieldType::NUMBER:
                case FieldType::DATE:
                case FieldType::URL:
                case FieldType::EMAIL:
                case FieldType::TEXT:
                    printf(
                        '<input type="%4$s" id="%1$s" name="%1$s" value="%2$s" style="width:100%%;"%3$s>',
                        esc_attr($key),
                        esc_attr($value),
                        $attr_html,
                        esc_attr($field->type->value)
                    );
                    break;

                case FieldType::SELECT:
                    echo '<select id="' . esc_attr($key) . '" name="' . esc_attr($key) . '"' . $attr_html . '>';
                    if (is_array($field->options)) {
                        foreach ($field->options as $opt_value => $opt_label) {
                            printf(
                                '<option value="%s"%s>%s</option>',
                                esc_attr($opt_value),
                                selected($value, $opt_value, false),
                                esc_html($opt_label)
                            );
                        }
                    }
                    echo '</select>';
                    break;

                case FieldType::CHECKBOX:
                    printf(
                        '<label><input type="checkbox" id="%1$s" name="%1$s" value="1"%2$s %3$s> %4$s</label>',
                        esc_attr($key),
                        checked($value, '1', false),
                        $attr_html,
                        esc_html($field->checkbox_label ?? '')
                    );
                    break;
            }

            if ($field->description) {
                echo '<br><small>' . esc_html($field->description) . '</small>';
            }

            echo '</p>';
        }

        echo '</div>';
    }

    /**
     * Save meta field values when the CPT post is saved.
     *
     * This method is hooked into 'save_post_{post_type}'.
     *
     * @param int $post_id ID of the post being saved.
     * @return void
     */
    public function save_post(int $post_id): void
    {
        if (
            !isset($_POST[$this->options->meta_box_id . '_nonce']) ||
            !wp_verify_nonce(
                $_POST[$this->options->meta_box_id . '_nonce'],
                $this->options->meta_box_id . '_save'
            )
        ) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        foreach ($this->fields as $field) {
            if (!$field instanceof Field) {
                continue;
            }

            $key = $field->key;

            if ($field->type === FieldType::CHECKBOX) {
                $raw_value = isset($_POST[$key]) ? '1' : '0';
            } else {
                if (!isset($_POST[$key])) {
                    continue;
                }
                $raw_value = $_POST[$key];
            }

            if ($field->sanitize_callback) {
                $sanitized = call_user_func($field->sanitize_callback, $raw_value);
            } else {
                $sanitized = $this->default_sanitize($raw_value, $field->type);
            }

            update_post_meta($post_id, $key, $sanitized);
        }
    }

    /**
     * Default sanitization logic used when no custom sanitizer is defined on a field.
     *
     * @param mixed     $value Raw value from $_POST.
     * @param FieldType $type  Field type to determine sanitization strategy.
     * @return mixed Sanitized value.
     */
    protected function default_sanitize(mixed $value, FieldType $type): mixed
    {
        return match ($type) {
            FieldType::EMAIL    => sanitize_email($value),
            FieldType::URL      => esc_url_raw($value),
            FieldType::NUMBER   => is_numeric($value) ? $value + 0 : 0,
            FieldType::TEXTAREA => sanitize_textarea_field($value),
            FieldType::DATE,
            FieldType::TEXT     => sanitize_text_field($value),
            FieldType::SELECT,
            FieldType::CHECKBOX => sanitize_text_field($value),
        };
    }

    /**
     * Remove the default "Custom Fields" meta box for this CPT.
     *
     * This method is hooked into 'add_meta_boxes' when hide_custom_fields_metabox is enabled.
     *
     * @return void
     */
    public function remove_custom_fields_metabox(): void
    {
        remove_meta_box('postcustom', $this->config->post_type, 'normal');
    }

    /**
     * Filter to disable the Block Editor (Gutenberg) for this CPT and force the Classic Editor.
     *
     * This method is hooked into 'use_block_editor_for_post_type'.
     *
     * @param bool   $use_block_editor Whether the Block Editor is enabled.
     * @param string $post_type        Current post type being checked.
     * @return bool  True if Gutenberg should be used, false otherwise.
     */
    public function filter_block_editor_for_post_type(bool $use_block_editor, string $post_type): bool
    {
        if ($post_type === $this->config->post_type) {
            return false;
        }
        return $use_block_editor;
    }
}
