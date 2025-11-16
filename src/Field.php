<?php

namespace K6\CPT;

/**
 * Definition of a single custom meta field.
 *
 * This class encapsulates:
 * - the meta key
 * - the label shown in the meta box
 * - the field type and meta type (via enums)
 * - REST visibility
 * - sanitization callback
 * - HTML attributes for rendering the input
 * - factory methods for common field types
 */
class Field
{
    /** @var string Meta key. */
    public string $key;

    /** @var string Label displayed next to the field in the meta box. */
    public string $label;

    /** @var FieldType Field type used for rendering and default sanitization. */
    public FieldType $type;

    /** @var MetaType Meta data type for register_post_meta(). */
    public MetaType $meta_type;

    /** @var bool Whether register_post_meta() should be called for this field. */
    public bool $register_meta = true;

    /** @var bool Whether this meta field should be exposed in REST (useful for Gutenberg and builders). */
    public bool $show_in_rest  = true;

    /** @var array<string,string> Associative array of HTML attributes for the field input. */
    public array $attributes = [];

    /** @var string Description text shown below the field. */
    public string $description = '';

    /**
     * Custom sanitizer callback.
     *
     * If provided, this will be used instead of the default sanitization logic.
     *
     * @var callable|null
     */
    public $sanitize_callback = null;

    /**
     * Options for select fields.
     *
     * Keys represent option values, values represent the human-readable labels.
     *
     * @var array<string,string>|null
     */
    public ?array $options = null;

    /** @var string|null Label text for checkbox fields. */
    public ?string $checkbox_label = null;

    /**
     * Field constructor.
     *
     * Normally you should prefer the static factory methods (text(), number(), integer(), etc.),
     * but the constructor stays public for maximum flexibility.
     *
     * @param string    $key       Meta key.
     * @param string    $label     Label displayed in the meta box.
     * @param FieldType $type      Field type (for rendering and default sanitization).
     * @param MetaType  $meta_type Meta value type for register_post_meta().
     */
    public function __construct(
        string $key,
        string $label,
        FieldType $type = FieldType::TEXT,
        MetaType $meta_type = MetaType::STRING
    ) {
        $this->key       = $key;
        $this->label     = $label;
        $this->type      = $type;
        $this->meta_type = $meta_type;
    }

    /* =========================================================
     *  FACTORY METHODS
     * ======================================================= */

    /**
     * Create a simple text field.
     *
     * @param string        $key       Meta key.
     * @param string        $label     Label shown in the UI.
     * @param MetaType|null $metaType  MetaType for the stored value. Defaults to STRING.
     * @return self
     */
    public static function text(string $key, string $label, ?MetaType $metaType = null): self
    {
        return new self($key, $label, FieldType::TEXT, $metaType ?? MetaType::STRING);
    }

    /**
     * Create a textarea field.
     *
     * @param string        $key
     * @param string        $label
     * @param MetaType|null $metaType Defaults to STRING.
     * @return self
     */
    public static function textarea(string $key, string $label, ?MetaType $metaType = null): self
    {
        return new self($key, $label, FieldType::TEXTAREA, $metaType ?? MetaType::STRING);
    }

    /**
     * Create a numeric field (MetaType::NUMBER by default).
     *
     * @param string        $key
     * @param string        $label
     * @param MetaType|null $metaType Defaults to NUMBER.
     * @return self
     */
    public static function number(string $key, string $label, ?MetaType $metaType = null): self
    {
        return new self($key, $label, FieldType::NUMBER, $metaType ?? MetaType::NUMBER);
    }

    /**
     * Create an integer-only numeric field (MetaType::INTEGER).
     *
     * Good for ratings, counts, etc.
     *
     * @param string $key
     * @param string $label
     * @return self
     */
    public static function integer(string $key, string $label): self
    {
        return new self($key, $label, FieldType::NUMBER, MetaType::INTEGER);
    }

    /**
     * Create a date field.
     *
     * @param string        $key
     * @param string        $label
     * @param MetaType|null $metaType Defaults to STRING.
     * @return self
     */
    public static function date(string $key, string $label, ?MetaType $metaType = null): self
    {
        return new self($key, $label, FieldType::DATE, $metaType ?? MetaType::STRING);
    }

    /**
     * Create a URL field.
     *
     * @param string        $key
     * @param string        $label
     * @param MetaType|null $metaType Defaults to STRING.
     * @return self
     */
    public static function url(string $key, string $label, ?MetaType $metaType = null): self
    {
        return new self($key, $label, FieldType::URL, $metaType ?? MetaType::STRING);
    }

    /**
     * Create an email field.
     *
     * @param string        $key
     * @param string        $label
     * @param MetaType|null $metaType Defaults to STRING.
     * @return self
     */
    public static function email(string $key, string $label, ?MetaType $metaType = null): self
    {
        return new self($key, $label, FieldType::EMAIL, $metaType ?? MetaType::STRING);
    }

    /**
     * Create a select field with given options.
     *
     * @param string              $key
     * @param string              $label
     * @param array<string,string> $options
     * @param MetaType|null       $metaType Defaults to STRING.
     * @return self
     */
    public static function select(string $key, string $label, array $options, ?MetaType $metaType = null): self
    {
        $field         = new self($key, $label, FieldType::SELECT, $metaType ?? MetaType::STRING);
        $field->options = $options;
        return $field;
    }

    /**
     * Create a checkbox field.
     *
     * The stored value will be "1" for checked and "0" for unchecked (MetaType::BOOLEAN by default).
     *
     * @param string        $key
     * @param string        $label Checkbox label (shown to the user).
     * @param MetaType|null $metaType Defaults to BOOLEAN.
     * @return self
     */
    public static function checkbox(string $key, string $label, ?MetaType $metaType = null): self
    {
        $field                = new self($key, $label, FieldType::CHECKBOX, $metaType ?? MetaType::BOOLEAN);
        $field->checkbox_label = $label;
        return $field;
    }

    /* =========================================================
     *  CONFIG CHAINING
     * ======================================================= */

    /**
     * Enable or disable registration of this field via register_post_meta().
     *
     * @param bool $bool True to register meta, false to skip.
     * @return $this
     */
    public function setRegisterMeta(bool $bool): self
    {
        $this->register_meta = $bool;
        return $this;
    }

    /**
     * Set whether the field should be available via the REST API.
     *
     * @param bool $bool True to show in REST, false otherwise.
     * @return $this
     */
    public function setShowInRest(bool $bool): self
    {
        $this->show_in_rest = $bool;
        return $this;
    }

    /**
     * Set custom HTML attributes for the rendered input element.
     *
     * @param array<string,string> $attributes Array of attributes, e.g. ['min' => '0', 'max' => '5'].
     * @return $this
     */
    public function setAttributes(array $attributes): self
    {
        $this->attributes = $attributes;
        return $this;
    }

    /**
     * Merge one or more HTML attributes into the existing attributes.
     *
     * @param array<string,string> $attributes
     * @return $this
     */
    public function addAttributes(array $attributes): self
    {
        $this->attributes = array_merge($this->attributes, $attributes);
        return $this;
    }

    /**
     * Set descriptive text that appears below the field in the meta box.
     *
     * @param string $description Description text.
     * @return $this
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    /**
     * Set a custom sanitization callback for this field.
     *
     * @param callable $callback Callback that receives the raw value and returns a sanitized value.
     * @return $this
     */
    public function setSanitizer(callable $callback): self
    {
        $this->sanitize_callback = $callback;
        return $this;
    }

    /**
     * Set the options for a SELECT field.
     *
     * @param array<string,string> $options Key/value pairs for select options.
     * @return $this
     */
    public function setOptions(array $options): self
    {
        $this->options = $options;
        return $this;
    }

    /**
     * Alias for setOptions() to keep fluent style.
     *
     * @param array<string,string> $options
     * @return $this
     */
    public function options(array $options): self
    {
        return $this->setOptions($options);
    }

    /**
     * Set the label text used for checkbox fields.
     *
     * @param string $label Checkbox label.
     * @return $this
     */
    public function setCheckboxLabel(string $label): self
    {
        $this->checkbox_label = $label;
        return $this;
    }

    /**
     * Alias for setCheckboxLabel() to keep fluent style.
     *
     * @param string $label
     * @return $this
     */
    public function checkboxLabel(string $label): self
    {
        return $this->setCheckboxLabel($label);
    }

    /* =========================================================
     *  CONVENIENCE HELPERS (min / max / step / width / rows)
     * ======================================================= */

    /**
     * Set the "min" HTML attribute (useful for numeric fields).
     *
     * @param int|float|string $min
     * @return $this
     */
    public function min(int|float|string $min): self
    {
        $this->attributes['min'] = (string) $min;
        return $this;
    }

    /**
     * Set the "max" HTML attribute (useful for numeric fields).
     *
     * @param int|float|string $max
     * @return $this
     */
    public function max(int|float|string $max): self
    {
        $this->attributes['max'] = (string) $max;
        return $this;
    }

    /**
     * Set the "step" HTML attribute (useful for numeric fields).
     *
     * @param int|float|string $step
     * @return $this
     */
    public function step(int|float|string $step): self
    {
        $this->attributes['step'] = (string) $step;
        return $this;
    }

    /**
     * Set the style height/rows for textarea fields via "rows" attribute.
     *
     * @param int $rows Number of rows.
     * @return $this
     */
    public function rows(int $rows): self
    {
        $this->attributes['rows'] = (string) $rows;
        return $this;
    }

    /**
     * Set a simple width in CSS (will be merged into the "style" attribute).
     *
     * @param string $width E.g. "80px" or "100%".
     * @return $this
     */
    public function width(string $width): self
    {
        $current = $this->attributes['style'] ?? '';
        $current = trim($current);

        if ($current !== '' && !str_ends_with($current, ';')) {
            $current .= ';';
        }

        $current .= ' width:' . $width . ';';
        $this->attributes['style'] = $current;

        return $this;
    }
}
