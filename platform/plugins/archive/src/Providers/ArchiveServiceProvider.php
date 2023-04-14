<?php

namespace Botble\Archive\Providers;

use Botble\Archive\Models\Archive;
use Illuminate\Support\ServiceProvider;
use Botble\Archive\Repositories\Caches\ArchiveCacheDecorator;
use Botble\Archive\Repositories\Eloquent\ArchiveRepository;
use Botble\Archive\Repositories\Interfaces\ArchiveInterface;
use Botble\Base\Supports\Helper;
use Event;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Illuminate\Routing\Events\RouteMatched;

class ArchiveServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register()
    {
        $this->app->bind(ArchiveInterface::class, function () {
            return new ArchiveCacheDecorator(new ArchiveRepository(new Archive));
        });

        Helper::autoload(__DIR__ . '/../../helpers');
    }

    public function boot()
    {
        $this->setNamespace('plugins/archive')
            ->loadAndPublishConfigurations(['permissions'])
            ->loadMigrations()
            ->loadAndPublishTranslations()
            ->loadRoutes(['web']);

        Event::listen(RouteMatched::class, function () {
            if (defined('LANGUAGE_MODULE_SCREEN_NAME')) {
                \Language::registerModule([Archive::class]);
            }

          /*  dashboard_menu()->registerItem([
                'id'          => 'cms-plugins-archive',
                'priority'    => 5,
                'parent_id'   => null,
                'name'        => 'plugins/archive::archive.name',
                'icon'        => 'fa fa-list',
                'url'         => route('archive.index'),
                'permissions' => ['archive.index'],
            ]);
            */
        });
    }
}
