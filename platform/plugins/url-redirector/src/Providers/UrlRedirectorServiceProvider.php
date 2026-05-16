<?php

namespace ArchiElite\UrlRedirector\Providers;

use Botble\Base\Facades\DashboardMenu;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use ArchiElite\UrlRedirector\Repositories\Interfaces\UrlRedirectorInterface;
use ArchiElite\UrlRedirector\Models\UrlRedirector;
use ArchiElite\UrlRedirector\Repositories\Caches\UrlRedirectorCacheDecorator;
use ArchiElite\UrlRedirector\Repositories\Eloquent\UrlRedirectorRepository;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;
use Event;
use Botble\Base\Supports\Helper;
use Exception;

class UrlRedirectorServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register(): void
    {
        $this->app->bind(UrlRedirectorInterface::class, function () {
            return new UrlRedirectorCacheDecorator(new UrlRedirectorRepository(new UrlRedirector()));
        });
        Helper::autoload(__DIR__ . '/../../helpers');
    }

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/url-redirector')
            ->loadAndPublishConfigurations(['permissions'])
            ->loadRoutes()
            ->loadAndPublishViews()
            ->loadAndPublishTranslations()
            ->loadMigrations();

        Event::listen(RouteMatched::class, function () {
            dashboard_menu()->registerItem([
                'id' => 'cms-plugins-url',
                'priority' => 10000,
                'parent_id' => 'cms-core-settings',
                'name' => 'plugins/url-redirector::url-redirector.menu',
                'url' => route('url-redirector.index'),
                'permissions' => ['url-redirector.index'],
            ]);

            try {
                $url = UrlRedirector::query()->where('original', request()->url())->first();

                if ($url) {
                    $url->increment('visits');

                    redirect()->to($url->target, 301)->send();
                    exit;
                }
            } catch (\Exception $error) {
                die($error->getMessage());
            }
        });
    }
}
