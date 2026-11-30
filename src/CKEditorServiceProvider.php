<?php

namespace LaveroAdmin\Admin\CKEditor;

use Illuminate\Support\ServiceProvider;
use LaveroAdmin\Admin\Admin;
use LaveroAdmin\Admin\Form;

class CKEditorServiceProvider extends ServiceProvider
{
    /**
     * {@inheritdoc}
     */
    public function boot(?CKEditor $extension = null)
    {
        $extension = $extension ?: new CKEditor();

        if (!CKEditor::boot()) {
            return;
        }

        if ($views = $extension->views()) {
            $this->loadViewsFrom($views, 'lavero-admin-ckeditor');
        }

        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'lavero-admin-ckeditor');

        Admin::booting(function () {
            $cdnBase = 'https://cdn.ckeditor.com/ckeditor5/41.4.2/super-build';
            $customJs = CKEditor::config('js_path');
            $jsPath = $customJs ?: "{$cdnBase}/ckeditor.js";
            Admin::js($jsPath, false); // prevent minifying

            if (!$customJs) {
                $locale = strtolower(str_replace('_', '-', app()->getLocale()));
                $langCode = explode('-', $locale)[0];
                if ($langCode && $langCode !== 'en') {
                    Admin::js("{$cdnBase}/translations/{$langCode}.js", false);
                }
            }

            if ($extraJs = CKEditor::config('js')) {
                Admin::js((array) $extraJs);
            }

            if ($extraCss = CKEditor::config('css')) {
                Admin::css((array) $extraCss);
            }

            Form::extend('ckeditor', Editor::class);
        });
    }
}
