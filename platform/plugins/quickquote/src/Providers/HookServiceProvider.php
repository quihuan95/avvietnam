<?php

namespace Botble\Quickquote\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class HookServiceProvider extends ServiceProvider
{
    /**
     * @throws \Throwable
     */
    public function boot()
    {
     
        if (function_exists('add_shortcode')) {
            add_shortcode('quickquote-form', 'Quick Quote', 'Add Quickquote', [$this, 'render']);
           /* shortcode()
                ->setAdminConfig('contact-form', view('plugins/contact::partials.short-code-admin-config')->render());*/
        }
    }

    

    /**
     * @return string
     * @throws \Throwable
     */
    public function render($shortcode)
    {
	   
        $view = 'plugins/quickquote::form';

        if ($shortcode->view && view()->exists($shortcode->view)) {
            $view = $shortcode->view;
        }
        return view($view, ['header' => $shortcode->header])->render();
    }

   
}
