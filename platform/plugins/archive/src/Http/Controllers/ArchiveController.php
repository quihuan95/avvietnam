<?php

namespace Botble\Archive\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Archive\Http\Requests\ArchiveRequest;
use Botble\Archive\Repositories\Interfaces\ArchiveInterface;
use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Exception;
use Botble\Archive\Tables\ArchiveTable;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Archive\Forms\ArchiveForm;
use Botble\Base\Forms\FormBuilder;

class ArchiveController extends BaseController
{
    /**
     * @var ArchiveInterface
     */
    protected $archiveRepository;

    /**
     * @param ArchiveInterface $archiveRepository
     */
    public function __construct(ArchiveInterface $archiveRepository)
    {
        $this->archiveRepository = $archiveRepository;
    }

    /**
     * @param ArchiveTable $dataTable
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * @throws \Throwable
     */
    public function index(ArchiveTable $table)
    {
        page_title()->setTitle(trans('plugins/archive::archive.name'));

        return $table->renderTable();
    }

    /**
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function create(FormBuilder $formBuilder)
    {
        page_title()->setTitle(trans('plugins/archive::archive.create'));

        return $formBuilder->create(ArchiveForm::class)->renderForm();
    }

    /**
     * @param ArchiveRequest $request
     * @return BaseHttpResponse
     */
    public function store(ArchiveRequest $request, BaseHttpResponse $response)
    {
        $archive = $this->archiveRepository->createOrUpdate($request->input());

        event(new CreatedContentEvent(ARCHIVE_MODULE_SCREEN_NAME, $request, $archive));

        return $response
            ->setPreviousUrl(route('archive.index'))
            ->setNextUrl(route('archive.edit', $archive->id))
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
        $archive = $this->archiveRepository->findOrFail($id);

        event(new BeforeEditContentEvent($request, $archive));

        page_title()->setTitle(trans('plugins/archive::archive.edit') . ' "' . $archive->name . '"');

        return $formBuilder->create(ArchiveForm::class, ['model' => $archive])->renderForm();
    }

    /**
     * @param $id
     * @param ArchiveRequest $request
     * @return BaseHttpResponse
     */
    public function update($id, ArchiveRequest $request, BaseHttpResponse $response)
    {
        $archive = $this->archiveRepository->findOrFail($id);

        $archive->fill($request->input());

        $this->archiveRepository->createOrUpdate($archive);

        event(new UpdatedContentEvent(ARCHIVE_MODULE_SCREEN_NAME, $request, $archive));

        return $response
            ->setPreviousUrl(route('archive.index'))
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
            $archive = $this->archiveRepository->findOrFail($id);

            $this->archiveRepository->delete($archive);

            event(new DeletedContentEvent(ARCHIVE_MODULE_SCREEN_NAME, $request, $archive));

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
            $archive = $this->archiveRepository->findOrFail($id);
            $this->archiveRepository->delete($archive);
            event(new DeletedContentEvent(ARCHIVE_MODULE_SCREEN_NAME, $request, $archive));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }
}
