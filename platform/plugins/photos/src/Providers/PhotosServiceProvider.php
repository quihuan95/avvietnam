<?php

namespace Botble\Photos\Providers;

use Botble\Photos\Models\Photos;
use Illuminate\Support\ServiceProvider;
use Botble\Photos\Repositories\Caches\PhotosCacheDecorator;
use Botble\Photos\Repositories\Eloquent\PhotosRepository;
use Botble\Photos\Repositories\Interfaces\PhotosInterface;
use Botble\Base\Supports\Helper;
use Event;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Illuminate\Routing\Events\RouteMatched;

class PhotosServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register()
    {
        $this->app->bind(PhotosInterface::class, function () {
            return new PhotosCacheDecorator(new PhotosRepository(new Photos));
        });

        Helper::autoload(__DIR__ . '/../../helpers');
    }

    public function boot()
    {
        $this->setNamespace('plugins/photos')
            ->loadAndPublishConfigurations(['permissions'])
            ->loadMigrations()
            ->loadAndPublishTranslations()
            ->loadRoutes(['web']);
            
        \Gallery::registerModule([Photos::class]);    

        Event::listen(RouteMatched::class, function () {
            if (defined('LANGUAGE_MODULE_SCREEN_NAME')) {
                \Language::registerModule([Photos::class]);
            }

            dashboard_menu()->registerItem([
                'id'          => 'cms-plugins-photos',
                'priority'    => 5,
                'parent_id'   => null,
                'name'        => 'plugins/photos::photos.name',
                'icon'        => 'fa fa-list',
                'url'         => route('photos.index'),
                'permissions' => ['photos.index'],
            ]);
        });
    }
}
