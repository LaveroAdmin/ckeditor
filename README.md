# CKEditor 5 for LaveroAdmin

Integrates local **CKEditor 5** (`v49.1.0`) into LaveroAdmin form fields with Media Manager modal integration, fullscreen mode, and automatic locale translations — without external CDN dependencies.

Repository: [https://github.com/LaveroAdmin/ckeditor](https://github.com/LaveroAdmin/ckeditor)

## Installation

```bash
composer require laveroadmin/ckeditor

php artisan vendor:publish --tag=lavero-admin-ckeditor --force
```

All CKEditor 5 assets (`ckeditor5.umd.js`, `ckeditor5.css`, and `translations/*.umd.js`) are bundled locally in the package. Publishing them to `public/vendor/lavero-admin-ckeditor` lets the web server serve them directly as static files; if not published yet, they are automatically served from the package fallback route.

## Configuration

In `config/admin.php`, add configuration under the `extensions` section. You can specify any CKEditor 5 options either directly or inside a `config` array:

```php
'extensions' => [
    'ckeditor' => [
        // Enable or disable extension
        'enable' => true,

        // Optional custom local JS/CSS paths
        // 'js_path' => 'vendor/ckeditor5/ckeditor5.umd.js',
        // 'css_path' => 'vendor/ckeditor5/ckeditor5.css',

        // Optional extra scripts and styles
        // 'js' => ['path/to/custom-plugin.js'],
        // 'css' => ['path/to/custom.css'],

        // Toggle Media Manager button (default true)
        // 'media_browse' => true,

        // CKEditor 5 options can be set directly at top level:
        'language' => 'ru',

        // Or grouped under 'config' => [...]:
        'config' => [
            'toolbar' => [
                'items' => [
                    'undo', 'redo', '|',
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough', 'removeFormat', '|',
                    'bulletedList', 'numberedList', '|',
                    'link', 'insertTable', 'blockQuote', 'codeBlock', 'sourceEditing',
                ],
                'shouldNotGroupWhenFull' => true,
            ],
        ],
    ]
]
```

## Usage

Use the `ckeditor` field in form definitions:

```php
$form->ckeditor('content');

// Fluent configuration methods
$form->ckeditor('content')
    ->height(500)
    ->language('ru')
    ->toolbar([
        'items' => ['undo', 'redo', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList'],
    ]);

// Pass custom CKEditor 5 options
$form->ckeditor('content')->config(['placeholder' => 'Start writing...']);
$form->ckeditor('content')->options(['height' => 400, 'language' => 'en']);

// Disable Media Manager button if needed
$form->ckeditor('content')->disableMediaBrowse();
```

## Publishing

Publish extension resources safely for customization:

```bash
php artisan admin:publish ckeditor
php artisan vendor:publish --tag=lavero-admin-ckeditor-views
php artisan vendor:publish --tag=lavero-admin-ckeditor-lang
php artisan vendor:publish --tag=lavero-admin-ckeditor-assets
```

## License

Licensed under [The MIT License (MIT)](LICENSE). CKEditor 5 is bundled under GPL-2.0-or-later (`licenseKey: 'GPL'`).

## Thanks

- Special thanks to [open-admin](https://github.com/open-admin-org/open-admin) for open-admin development.
- Special thanks to [z-song](https://github.com/z-song) for original development.
