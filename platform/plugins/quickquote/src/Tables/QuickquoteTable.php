<?php

namespace Botble\Quickquote\Tables;

use Auth;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Quickquote\Repositories\Interfaces\QuickquoteInterface;
use Botble\Table\Abstracts\TableAbstract;
use Illuminate\Contracts\Routing\UrlGenerator;
use Yajra\DataTables\DataTables;
use Botble\Quickquote\Models\Quickquote;

class QuickquoteTable extends TableAbstract
{

    /**
     * @var bool
     */
    protected $hasActions = true;

    /**
     * @var bool
     */
    protected $hasFilter = true;

    /**
     * QuickquoteTable constructor.
     * @param DataTables $table
     * @param UrlGenerator $urlGenerator
     * @param QuickquoteInterface $quickquoteRepository
     */
    public function __construct(DataTables $table, UrlGenerator $urlGenerator, QuickquoteInterface $quickquoteRepository)
    {
        $this->repository = $quickquoteRepository;
        $this->setOption('id', 'table-plugins-quickquote');
        parent::__construct($table, $urlGenerator);

        if (!Auth::user()->hasAnyPermission(['quickquote.edit', 'quickquote.destroy'])) {
            $this->hasOperations = false;
            $this->hasActions = false;
        }
    }

    /**
     * {@inheritDoc}
     */
    public function ajax()
    {
        $data = $this->table
            ->eloquent($this->query())
           /* ->editColumn('name', function ($item) {
                if (!Auth::user()->hasPermission('quickquote.edit')) {
                    return $item->name;
                }
                return anchor_link(route('quickquote.edit', $item->id), $item->name);
            })*/
            ->editColumn('checkbox', function ($item) {
                return table_checkbox($item->id);
            })
            ->editColumn('created_at', function ($item) {
                return date_from_database($item->created_at, config('core.base.general.date_format.date'));
            })
            ->editColumn('status', function ($item) {
                return $item->status->toHtml();
            });

        return apply_filters(BASE_FILTER_GET_LIST_DATA, $data, $this->repository->getModel())
            ->addColumn('operations', function ($item) {
                return table_actions('quickquote.edit', 'quickquote.destroy', $item);
            })
            ->escapeColumns([])
            ->make(true);
    }

    /**
     * {@inheritDoc}
     */
    public function query()
    {
        $model = $this->repository->getModel();
        $query = $model->select([
            'quickquotes.id',
            'quickquotes.first_name',
            'quickquotes.email',
            'quickquotes.phone',
            'quickquotes.created_at',
            'quickquotes.status',
        ]);

        return $this->applyScopes(apply_filters(BASE_FILTER_TABLE_QUERY, $query, $model));
    }

    /**
     * {@inheritDoc}
     */
    public function columns()
    {
        return [
            'id' => [
                'name'  => 'quickquotes.id',
                'title' => trans('core/base::tables.id'),
                'width' => '20px',
            ],
            'first_name' => [
                'name'  => 'quickquotes.first_name',
                'title' => 'First Name',
                'class' => 'text-left',
            ],
            'email' => [
                'name'  => 'quickquotes.email',
                'title' => 'Email',
                'class' => 'text-left',
            ],
            'phone' => [
                'name'  => 'quickquotes.phone',
                'title' => 'Phone',
                'class' => 'text-left',
            ],
            'created_at' => [
                'name'  => 'quickquotes.created_at',
                'title' => trans('core/base::tables.created_at'),
                'width' => '100px',
            ],
            'status' => [
                'name'  => 'quickquotes.status',
                'title' => trans('core/base::tables.status'),
                'width' => '100px',
            ],
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function buttons()
    {
        $buttons = $this->addCreateButton(route('quickquote.create'), 'quickquote.create');

        return apply_filters(BASE_FILTER_TABLE_BUTTONS, $buttons, Quickquote::class);
    }

    /**
     * {@inheritDoc}
     */
    public function bulkActions(): array
    {
        return $this->addDeleteAction(route('quickquote.deletes'), 'quickquote.destroy', parent::bulkActions());
    }

    /**
     * {@inheritDoc}
     */
    public function getBulkChanges(): array
    {
        return [
            'quickquotes.name' => [
                'title'    => trans('core/base::tables.name'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
            'quickquotes.status' => [
                'title'    => trans('core/base::tables.status'),
                'type'     => 'select',
                'choices'  => BaseStatusEnum::labels(),
                'validate' => 'required|in:' . implode(',', BaseStatusEnum::values()),
            ],
            'quickquotes.created_at' => [
                'title' => trans('core/base::tables.created_at'),
                'type'  => 'date',
            ],
        ];
    }
}
