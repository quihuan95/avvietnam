<?php

namespace Botble\Quickquote\Providers;

use Botble\Quickquote\Models\Quickquote;
use Illuminate\Support\ServiceProvider;
use Botble\Quickquote\Repositories\Caches\QuickquoteCacheDecorator;
use Botble\Quickquote\Repositories\Eloquent\QuickquoteRepository;
use Botble\Quickquote\Repositories\Interfaces\QuickquoteInterface;
use Botble\Base\Supports\Helper;
use Event;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Illuminate\Routing\Events\RouteMatched;
use MailVariable;

class QuickquoteServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register()
    {
        $this->app->bind(QuickquoteInterface::class, function () {
            return new QuickquoteCacheDecorator(new QuickquoteRepository(new Quickquote));
        });

        Helper::autoload(__DIR__ . '/../../helpers');
    }

    public function boot()
    {
        $this->setNamespace('plugins/quickquote')
            ->loadAndPublishConfigurations(['permissions'])
            ->loadAndPublishViews()
            ->loadMigrations()
            ->loadAndPublishTranslations()
            ->loadRoutes(['web']);
            
            $this->app->register(HookServiceProvider::class);

        Event::listen(RouteMatched::class, function () {
         /*   if (defined('LANGUAGE_MODULE_SCREEN_NAME')) {
                \Language::registerModule([Quickquote::class]);
            }
            */

            dashboard_menu()->registerItem([
                'id'          => 'cms-plugins-quickquote',
                'priority'    => 5,
                'parent_id'   => null,
                'name'        => 'plugins/quickquote::quickquote.name',
                'icon'        => 'fa fa-list',
                'url'         => route('quickquote.index'),
                'permissions' => ['quickquote.index'],
            ]);
        });
        
         MailVariable::setModule('quickquote')
                    ->setVariableValues([
                        'first_name'   => 'First name'
                    ]);
        
       
    }
}
