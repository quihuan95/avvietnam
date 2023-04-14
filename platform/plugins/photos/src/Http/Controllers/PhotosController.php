<?php

namespace Botble\Photos\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Photos\Http\Requests\PhotosRequest;
use Botble\Photos\Repositories\Interfaces\PhotosInterface;
use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Exception;
use Botble\Photos\Tables\PhotosTable;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Photos\Forms\PhotosForm;
use Botble\Base\Forms\FormBuilder;

class PhotosController extends BaseController
{
    /**
     * @var PhotosInterface
     */
    protected $photosRepository;

    /**
     * @param PhotosInterface $photosRepository
     */
    public function __construct(PhotosInterface $photosRepository)
    {
        $this->photosRepository = $photosRepository;
    }

    /**
     * @param PhotosTable $dataTable
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * @throws \Throwable
     */
    public function index(PhotosTable $table)
    {
        page_title()->setTitle(trans('plugins/photos::photos.name'));

        return $table->renderTable();
    }

    /**
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function create(FormBuilder $formBuilder)
    {
        page_title()->setTitle(trans('plugins/photos::photos.create'));

        return $formBuilder->create(PhotosForm::class)->renderForm();
    }

    /**
     * @param PhotosRequest $request
     * @return BaseHttpResponse
     */
    public function store(PhotosRequest $request, BaseHttpResponse $response)
    {
        $photos = $this->photosRepository->createOrUpdate($request->input());

        event(new CreatedContentEvent(PHOTOS_MODULE_SCREEN_NAME, $request, $photos));

        return $response
            ->setPreviousUrl(route('photos.index'))
            ->setNextUrl(route('photos.edit', $photos->id))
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
        $photos = $this->photosRepository->findOrFail($id);

        event(new BeforeEditContentEvent($request, $photos));

        page_title()->setTitle(trans('plugins/photos::photos.edit') . ' "' . $photos->name . '"');

        return $formBuilder->create(PhotosForm::class, ['model' => $photos])->renderForm();
    }

    /**
     * @param $id
     * @param PhotosRequest $request
     * @return BaseHttpResponse
     */
    public function update($id, PhotosRequest $request, BaseHttpResponse $response)
    {
        $photos = $this->photosRepository->findOrFail($id);

        $photos->fill($request->input());

        $this->photosRepository->createOrUpdate($photos);

        event(new UpdatedContentEvent(PHOTOS_MODULE_SCREEN_NAME, $request, $photos));

        return $response
            ->setPreviousUrl(route('photos.index'))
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
            $photos = $this->photosRepository->findOrFail($id);

            $this->photosRepository->delete($photos);

            event(new DeletedContentEvent(PHOTOS_MODULE_SCREEN_NAME, $request, $photos));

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
            $photos = $this->photosRepository->findOrFail($id);
            $this->photosRepository->delete($photos);
            event(new DeletedContentEvent(PHOTOS_MODULE_SCREEN_NAME, $request, $photos));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }
}
