<?php

namespace Botble\Quickquote\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Quickquote\Http\Requests\QuickquoteRequest;
use Botble\Quickquote\Repositories\Interfaces\QuickquoteInterface;
use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Exception;
use Botble\Quickquote\Tables\QuickquoteTable;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Quickquote\Forms\QuickquoteForm;
use Botble\Base\Forms\FormBuilder;

class QuickquoteController extends BaseController
{
    /**
     * @var QuickquoteInterface
     */
    protected $quickquoteRepository;

    /**
     * @param QuickquoteInterface $quickquoteRepository
     */
    public function __construct(QuickquoteInterface $quickquoteRepository)
    {
        $this->quickquoteRepository = $quickquoteRepository;
    }

    /**
     * @param QuickquoteTable $dataTable
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * @throws \Throwable
     */
    public function index(QuickquoteTable $table)
    {
        page_title()->setTitle(trans('plugins/quickquote::quickquote.name'));

        return $table->renderTable();
    }

    /**
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function create(FormBuilder $formBuilder)
    {
        page_title()->setTitle(trans('plugins/quickquote::quickquote.create'));

        return $formBuilder->create(QuickquoteForm::class)->renderForm();
    }

    /**
     * @param QuickquoteRequest $request
     * @return BaseHttpResponse
     */
    public function store(QuickquoteRequest $request, BaseHttpResponse $response)
    {
        $quickquote = $this->quickquoteRepository->createOrUpdate($request->input());

        event(new CreatedContentEvent(QUICKQUOTE_MODULE_SCREEN_NAME, $request, $quickquote));

        return $response
            ->setPreviousUrl(route('quickquote.index'))
            ->setNextUrl(route('quickquote.edit', $quickquote->id))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    /**
     * @param $id
     * @param Request $request
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function edit($id, FormBuilder $formBuilder, Request $request)
    {
        $quickquote = $this->quickquoteRepository->findOrFail($id);

        event(new BeforeEditContentEvent($request, $quickquote));

        page_title()->setTitle(trans('plugins/quickquote::quickquote.edit') . ' "' . $quickquote->name . '"');

        return $formBuilder->create(QuickquoteForm::class, ['model' => $quickquote])->renderForm();
    }

    /**
     * @param $id
     * @param QuickquoteRequest $request
     * @return BaseHttpResponse
     */
    public function update($id, QuickquoteRequest $request, BaseHttpResponse $response)
    {
        $quickquote = $this->quickquoteRepository->findOrFail($id);

        $quickquote->fill($request->input());

        $this->quickquoteRepository->createOrUpdate($quickquote);

        event(new UpdatedContentEvent(QUICKQUOTE_MODULE_SCREEN_NAME, $request, $quickquote));

        return $response
            ->setPreviousUrl(route('quickquote.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return BaseHttpResponse
     */
    public function destroy(Request $request, $id, BaseHttpResponse $response)
    {
        try {
            $quickquote = $this->quickquoteRepository->findOrFail($id);

            $this->quickquoteRepository->delete($quickquote);

            event(new DeletedContentEvent(QUICKQUOTE_MODULE_SCREEN_NAME, $request, $quickquote));

            return $response->setMessage(trans('core/base::notices.delete_success_message'));
        } catch (Exception $exception) {
            return $response
                ->setError()
                ->setMessage(trans('core/base::notices.cannot_delete'));
        }
    }

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     * @throws Exception
     */
    public function deletes(Request $request, BaseHttpResponse $response)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return $response
                ->setError()
                ->setMessage(trans('core/base::notices.no_select'));
        }

        foreach ($ids as $id) {
            $quickquote = $this->quickquoteRepository->findOrFail($id);
            $this->quickquoteRepository->delete($quickquote);
            event(new DeletedContentEvent(QUICKQUOTE_MODULE_SCREEN_NAME, $request, $quickquote));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }
}
