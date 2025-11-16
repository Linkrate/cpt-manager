<?php

namespace LINKRATE\CPT;

/**
 * Abstract base class for a custom meta field.
 *
 * Concrete field types (e.g. TextField, NumberField, UrlField) extend this class
 * and implement type-specific rendering and default sanitization.
 */
abstract class Field
{
    /** @var string Meta key. */
    public string $key;

    /** @var string Label displayed in the meta box. */
    public string $label;

    /** @var MetaType Meta data type used for register_post_meta(). */
    public MetaType $meta_type;

    /** @var bool Whether register_post_meta() should be called for this field. */
    public bool $register_meta = true;

    /** @var bool Whether this meta field should be exposed in REST. */
    public bool $show_in_rest  = true;

    /** @var array<string,string> HTML attributes for the rendered input element. */
    public array $attributes = [];

    /** @var string Description text shown below the field. */
    public string $description = '';

    /**
     * Custom sanitizer callback.
     *
     * If set, this is used instead of defaultSanitize().
     *
     * @var callable|null
     */
    public $sanitize_callback = null;

    /**
     * Field constructor.
     *
     * Prefer the concrete field classes (TextField, NumberField, etc.)
     * instead of instantiating this base class directly.
     *
     * @param string   $key       Meta key.
     * @param string   $label     Label shown in the UI.
     * @param MetaType $meta_type MetaType used by register_post_meta().
     */
    public function __construct(string $key, string $label, MetaType $meta_type = MetaType::STRING)
    {
        $this->key       = $key;
        $this->label     = $label;
        $this->meta_type = $meta_type;
    }

    /* =========================================================
     *  GENERIC CONFIG / FLUENT API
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
     * Replace all HTML attributes with the given array.
     *
     * @param array<string,string> $attributes
     * @return $this
     */
    public function setAttributes(array $attributes): self
    {
        $this->attributes = $attributes;
        return $this;
    }

    /**
     * Merge additional attributes into the existing HTML attributes.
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
     * @param string $description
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
     * @param callable $callback Receives raw value and must return sanitized value.
     * @return $this
     */
    public function setSanitizer(callable $callback): self
    {
        $this->sanitize_callback = $callback;
        return $this;
    }

    /**
     * Set a simple width in CSS (applies to any field type).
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

    /* =========================================================
     *  RENDERING
     * ======================================================= */

    /**
     * Render only the input element (no label/description wrapper).
     *
     * The Manager will call this to embed the field into its meta box layout.
     *
     * @param string $fieldId HTML id attribute (usually same as key).
     * @param mixed  $value   Current meta value.
     * @return string HTML markup for the input control.
     */
    abstract public function renderInput(string $fieldId, mixed $value): string;

    /**
     * Build the HTML attribute string from $this->attributes.
     *
     * @return string E.g. ' min="0" max="5" style="width:80px;"'
     */
    protected function buildAttributesString(): string
    {
        $html = '';
        foreach ($this->attributes as $name => $value) {
            $html .= sprintf(
                ' %s="%s"',
                esc_attr($name),
                esc_attr($value)
            );
        }
        return $html;
    }

    /* =========================================================
     *  REQUEST HANDLING / SANITIZATION
     * ======================================================= */

    /**
     * Extract the raw value from the request array for this field.
     *
     * Return null if the field is not present and should be ignored on save.
     * Override this in subclasses to handle special cases (e.g. checkbox).
     *
     * @param array<string,mixed> $source Typically $_POST.
     * @return mixed|null Raw value or null to skip this field.
     */
    public function extractRawValueFromRequest(array $source): mixed
    {
        return $source[$this->key] ?? null;
    }

    /**
     * Sanitize a raw value using custom sanitizer (if set) or the defaultSanitize() implementation.
     *
     * @param mixed $raw Raw value from the request.
     * @return mixed Sanitized value ready for update_post_meta().
     */
    public function sanitize(mixed $raw): mixed
    {
        if ($this->sanitize_callback) {
            return call_user_func($this->sanitize_callback, $raw);
        }

        return $this->defaultSanitize($raw);
    }

    /**
     * Default sanitization logic for this field type.
     *
     * Each concrete field class must define how to sanitize values if no custom sanitizer is set.
     *
     * @param mixed $value Raw value.
     * @return mixed Sanitized value.
     */
    abstract protected function defaultSanitize(mixed $value): mixed;
}
