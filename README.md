# 📦 Linkrate CPT Manager

**Linkrate CPT Manager** is a fully object-oriented, extensible,
Composer-installable library for managing **Custom Post Types** and
**Meta Boxes** in WordPress --- without repeating boilerplate code ever
again.

It provides:

-   A **Config** object for CPT definitions\
-   An **Options** object for editor/UI behavior\
-   A **Manager** that registers everything with WordPress\
-   A set of **strongly-typed Field classes** (TextField, NumberField,
    UrlField, CheckboxField, etc.)\
-   Per-field sanitization\
-   Type-safe attribute handling\
-   A clean, fluent API\
-   No loose arrays, no string-based types, no copy/paste clutter

It is ideal for plugins, enterprise systems, theme-integrated CPTs, or
agency workflows.

------------------------------------------------------------------------

## 🚀 Features

### 🎯 1. Strong Typing & Class-Based Field System

Every custom field is a **class**, not an array.

Examples:

-   `TextField`
-   `TextareaField`
-   `NumberField`
-   `IntegerField`
-   `UrlField`
-   `EmailField`
-   `DateField`
-   `CheckboxField`
-   `SelectField`

Each field:

-   knows how to **render** itself\
-   knows how to **sanitize** itself\
-   defines **where** it can be used (`min()` only on NumberFields
    etc.)\
-   cannot misuse incompatible attributes

This prevents UX errors and makes your code safer and cleaner.

------------------------------------------------------------------------

### 🏗️ 2. Zero Boilerplate CPT Registration

You define a post type like:

``` php
$config = (new Config('review', 'Review', 'Reviews'))
    ->setMenuIcon('dashicons-star-filled')
    ->setSupports(['title', 'editor', 'thumbnail']);
```

No label explosion. No copy/paste. No typos.

------------------------------------------------------------------------

### 🧩 3. A Manager that Does Everything for You

The **Manager**:

-   registers the CPT\
-   registers meta fields\
-   registers meta boxes\
-   renders fields\
-   sanitizes fields\
-   saves fields\
-   handles classic editor mode\
-   hides WordPress' default custom fields\
-   exposes fields to REST

And all of that automatically.

------------------------------------------------------------------------

### 📦 4. Composer-Ready Library

Install into any WordPress plugin or theme with:

``` bash
composer require linkrate/cpt-manager
```

Then use:

``` php
use Linkrate\CPT\Manager;
use Linkrate\CPT\Config;
use Linkrate\CPT\Options;
use Linkrate\CPT\Fields\TextField;
use Linkrate\CPT\Fields\IntegerField;
use Linkrate\CPT\Fields\UrlField;
use Linkrate\CPT\Fields\DateField;
```

------------------------------------------------------------------------

### 🧼 5. Automatic Sanitization

Each field class provides its own robust default sanitization:

-   `UrlField` → `esc_url_raw()`\
-   `EmailField` → `sanitize_email()`\
-   `IntegerField` → cast to int with bounds\
-   `TextField` → `sanitize_text_field()`\
-   `TextareaField` → `sanitize_textarea_field()`

Or use:

``` php
->setSanitizer(fn($value) => ...)
```

------------------------------------------------------------------------

### 🔒 6. No More Wrong Attributes

You cannot do:

``` php
UrlField::min(5)
```

Because:

``` php
min() exists only on NumberField / IntegerField
```

This enforces best practices and avoids nonsense HTML.

------------------------------------------------------------------------

### 🛠️ 7. Extendable with Your Own Fields

Creating a custom field type is as easy as:

``` php
class MapLocationField extends Field {
    public function renderInput(...) { ... }
    public function defaultSanitize(...) { ... }
}
```

------------------------------------------------------------------------

## 📁 Project Structure

    src/
    ├─ Config.php
    ├─ Options.php
    ├─ Manager.php
    ├─ MetaType.php
    └─ Field/
       ├─ Field.php (abstract)
       ├─ TextField.php
       ├─ TextareaField.php
       ├─ NumberField.php
       ├─ IntegerField.php
       ├─ UrlField.php
       ├─ EmailField.php
       ├─ DateField.php
       ├─ CheckboxField.php
       └─ SelectField.php

------------------------------------------------------------------------

## 📚 Installation

Require via Composer:

``` bash
composer require linkrate/cpt-manager
```

Ensure your plugin loads Composer's autoloader:

``` php
require __DIR__ . '/vendor/autoload.php';
```

------------------------------------------------------------------------

## 🧪 Quick Start Example

Your WordPress plugin:

``` php
use Linkrate\CPT\Config;
use Linkrate\CPT\Options;
use Linkrate\CPT\Manager;
use Linkrate\CPT\MetaType;
use Linkrate\CPT\Field\DateField;
use Linkrate\CPT\Field\UrlField;
use Linkrate\CPT\Field\IntegerField;

add_action('plugins_loaded', function () {
    $config = (new Config('review', 'Review', 'Reviews'))
        ->setSupports(['title', 'editor', 'thumbnail'])
        ->setMenuIcon('dashicons-star-filled');

    $fields = [
        (new DateField('review_date', 'Review Date'))
            ->setDescription('When the review was made.'),

        (new UrlField('review_url', 'Direct Link'))
            ->setDescription('Link to the reviewed product.'),

        (new IntegerField('review_rating', 'Rating'))
            ->min(0)
            ->max(5)
            ->step(1)
            ->width('80px')
            ->setDescription('Rating from 0 to 5 stars.'),
    ];

    $options = new Options(
        null,
        'Review Details',
        true,
        true
    );

    new Manager($config, $fields, $options);
});
```

------------------------------------------------------------------------

## 🧱 Defining a CPT

``` php
$config = (new Config('book', 'Book', 'Books'))
    ->setMenuIcon('dashicons-book-alt')
    ->setSupports(['title', 'editor', 'thumbnail'])
    ->setArgs(['public' => true]);
```

### Labels are generated automatically

You get:

-   Book / Books\
-   Add New Book\
-   Edit Book\
-   View Book\
-   Search Books

Override only what you need:

``` php
$config->setLabels(['add_new_item' => 'Add New Awesome Book']);
```

------------------------------------------------------------------------

## 📝 Adding Fields

### Text Field

``` php
new TextField('author_name', 'Author Name');
```

### Textarea Field

``` php
(new TextareaField('description', 'Short Description'))
    ->rows(6);
```

### Number Field

``` php
(new NumberField('score', 'Score'))
    ->min(0)
    ->max(100)
    ->step(0.5);
```

### Integer Field

``` php
(new IntegerField('rating', 'Rating'))
    ->min(1)
    ->max(10);
```

### URL Field

``` php
new UrlField('website', 'Official Website');
```

### Checkbox Field

``` php
(new CheckboxField('featured', 'Featured on Homepage'))
    ->setCheckboxLabel('Mark as Featured');
```

### Select Field

``` php
(new SelectField('genre', 'Genre', [
    'fiction' => 'Fiction',
    'sci-fi'  => 'Sci-Fi',
    'fantasy' => 'Fantasy'
]));
```

------------------------------------------------------------------------

## 🔐 Sanitization

Every field sanitizes automatically.

Override:

``` php
$field->setSanitizer(function ($raw) {
    return strtoupper($raw);
});
```

------------------------------------------------------------------------

## 🎛️ Options (UI & Editor Behavior)

`Options` lets you configure:

-   Meta Box ID\
-   Meta Box Title\
-   Force Classic Editor\
-   Hide WordPress "Custom Fields"

Example:

``` php
$options = new Options(
    'book_meta',
    'Book Details',
    true,
    true
);
```

------------------------------------------------------------------------

## 🧰 Creating Your Own Field Types

Example: Creating a color picker

``` php
class ColorField extends Field
{
    public function renderInput(string $fieldId, mixed $value): string
    {
        return sprintf(
            '<input type="color" id="%1$s" name="%1$s" value="%2$s"%3$s>',
            esc_attr($fieldId),
            esc_attr((string) $value),
            $this->buildAttributesString()
        );
    }

    protected function defaultSanitize(mixed $value): mixed
    {
        return sanitize_hex_color($value) ?: '#000000';
    }
}
```

------------------------------------------------------------------------

## 🏁 Why Linkrate CPT Manager?

Because it:

-   Removes tedious boilerplate\
-   Enforces clean architecture\
-   Eliminates stringly-typed bugs\
-   Gives better IDE autocomplete\
-   Makes CPT creation fast and safe\
-   Allows full extensibility\
-   Works with any theme or plugin\
-   Is fully Composer-ready\
-   Respects WordPress standards

------------------------------------------------------------------------

## 📄 License

MIT License --- free to use in commercial and private projects.

------------------------------------------------------------------------

## 💬 Questions? Feature Requests?

Just ask --- happy to help improve the library further!
