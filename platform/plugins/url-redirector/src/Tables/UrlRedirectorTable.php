<?php

namespace ArchiElite\UrlRedirector\Tables;

use Auth;
use ArchiElite\UrlRedirector\Repositories\Interfaces\UrlRedirectorInterface;
use Botble\Table\Abstracts\TableAbstract;
use Illuminate\Contracts\Routing\UrlGenerator;
use Yajra\DataTables\DataTables;
use ArchiElite\UrlRedirector\Models\UrlRedirector;

class UrlRedirectorTable extends TableAbstract
{
    protected $hasActions = true;
    protected $hasFilter = true;

    public function __construct(DataTables $table, UrlGenerator $urlGenerator, UrlRedirectorInterface $urlRedirectorRepository)
    {
        $this->repository = $urlRedirectorRepository;
        $this->setOption('id', 'table-plugins-url-redirector');

        parent::__construct($table, $urlGenerator);

        if (!Auth::user()->hasAnyPermission(['url-redirector.edit', 'url-redirector.destroy'])) {
            $this->hasOperations = false;
            $this->hasActions = false;
        }
    }

    public function ajax()
    {
        $data = $this->table
            ->eloquent($this->query())
            ->editColumn('checkbox', function ($item) {
                return table_checkbox($item->id);
            })
            ->editColumn('created_at', function ($item) {
                return date_from_database($item->created_at, config('core.base.general.date_format.date'));
            });

        return apply_filters(BASE_FILTER_GET_LIST_DATA, $data, $this->repository->getModel())
            ->addColumn('operations', function ($item) {
                return table_actions('url-redirector.edit', 'url-redirector.destroy', $item);
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function query()
    {
        $model = $this->repository->getModel();
        $query = $model->select([
            'url_redirector.id',
            'url_redirector.original',
            'url_redirector.target',
            'url_redirector.visits',
            'url_redirector.created_at',
        ]);

        return $this->applyScopes(apply_filters(BASE_FILTER_TABLE_QUERY, $query, $model));
    }

    public function columns()
    {
        return [
            'id' => [
                'name'  => 'url_redirector.id',
                'title' => trans('core/base::tables.id'),
                'width' => '20px',
            ],
            'original' => [
                'name'  => 'url_redirector.original',
                'title' => trans('plugins/url-redirector::url-redirector.original'),
                'class' => 'text-left',
            ],
            'target' => [
                'name'  => 'url_redirector.target',
                'title' => trans('plugins/url-redirector::url-redirector.target'),
                'class' => 'text-left',
            ],
            'visits' => [
                'name'  => 'url_redirector.visits',
                'title' => trans('plugins/url-redirector::url-redirector.visits'),
                'class' => 'text-left',
            ],
            'created_at' => [
                'name'  => 'url_redirector.created_at',
                'title' => trans('core/base::tables.created_at'),
                'width' => '100px',
            ],
        ];
    }

    public function buttons()
    {
        $buttons = $this->addCreateButton(route('url-redirector.create'), 'url-redirector.create');
        return apply_filters(BASE_FILTER_TABLE_BUTTONS, $buttons, UrlRedirector::class);
    }

    public function bulkActions(): array
    {
        return $this->addDeleteAction(route('url-redirector.deletes'), 'url-redirector.destroy', parent::bulkActions());
    }

    public function getBulkChanges(): array
    {
        return [
            'url_redirector.original' => [
                'title'    => trans('plugins/url-redirector::url-redirector.original'),
                'type'     => 'text',
                'validate' => 'required|max:255',
            ],
            'url_redirector.target' => [
                'title'    => trans('plugins/url-redirector::url-redirector.target'),
                'type'     => 'text',
                'validate' => 'required|max:255',
            ],
            'url_redirector.created_at' => [
                'title' => trans('core/base::tables.created_at'),
                'type'  => 'date',
            ],
        ];
    }
}
