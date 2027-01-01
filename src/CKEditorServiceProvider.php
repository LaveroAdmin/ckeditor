<?php

namespace LaveroAdmin\Admin\CKEditor;

use Illuminate\Support\Facades\Route;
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

        $this->registerPublishing($extension);

        if (!CKEditor::boot()) {
            return;
        }

        if ($views = $extension->views()) {
            $this->loadViewsFrom($views, 'lavero-admin-ckeditor');
        }

        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'lavero-admin-ckeditor');

        Route::group([
            'prefix' => config('admin.route.prefix', 'admin'),
            'middleware' => ['web'],
        ], function () {
            Route::get('ckeditor-assets/{path}', [AssetController::class, 'serve'])
                ->where('path', '[a-zA-Z0-9_.\-/]+')
                ->name('lavero-admin-ckeditor.asset');
        });

        Admin::booting(function () {
            $publishedJs = public_path('vendor/lavero-admin-ckeditor/ckeditor5.umd.js');
            $bundledJs = __DIR__.'/../resources/assets/ckeditor5.umd.js';
            $usePublished = is_file($publishedJs) && is_file($bundledJs) && filesize($publishedJs) === filesize($bundledJs);
            $assetUrl = static function (string $relativePath) use ($usePublished): string {
                return $usePublished
                    ? 'vendor/lavero-admin-ckeditor/'.ltrim($relativePath, '/')
                    : admin_url('ckeditor-assets/'.ltrim($relativePath, '/'));
            };

            $customJs = CKEditor::config('js_path');
            $customCss = CKEditor::config('css_path');

            Admin::css($customCss ?: $assetUrl('ckeditor5.css'), false);
            Admin::js($customJs ?: $assetUrl('ckeditor5.umd.js'), false);

            if (!$customJs) {
                $locale = strtolower(str_replace('_', '-', app()->getLocale()));
                $langCode = explode('-', $locale)[0];
                $translationPath = null;

                foreach (array_unique([$locale, $langCode]) as $candidate) {
                    if ($candidate && $candidate !== 'en' && is_file(__DIR__.'/../resources/assets/translations/'.$candidate.'.umd.js')) {
                        $translationPath = 'translations/'.$candidate.'.umd.js';
                        break;
                    }
                }

                if ($translationPath) {
                    Admin::js($assetUrl($translationPath), false);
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

    /**
     * Register publishable resources for safe customization.
     *
     * @param CKEditor $extension Extension instance.
     *
     * @return void
     */
    protected function registerPublishing(CKEditor $extension): void
    {
        $langPath = function_exists('lang_path')
            ? lang_path('vendor/lavero-admin-ckeditor')
            : resource_path('lang/vendor/lavero-admin-ckeditor');

        if ($views = $extension->views()) {
            $this->publishes([
                $views => resource_path('views/vendor/lavero-admin-ckeditor'),
            ], 'lavero-admin-ckeditor-views');
        }

        $this->publishes([
            __DIR__.'/../resources/lang' => $langPath,
        ], 'lavero-admin-ckeditor-lang');

        if ($assets = $extension->assets()) {
            $this->publishes(
                [$assets => public_path('vendor/lavero-admin-ckeditor')],
                ['lavero-admin-ckeditor-assets', 'lavero-admin-ckeditor']
            );
        }
    }
}
