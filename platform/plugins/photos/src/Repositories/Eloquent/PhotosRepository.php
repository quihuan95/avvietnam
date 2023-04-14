<?php

namespace Botble\Photos\Repositories\Eloquent;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Support\Repositories\Eloquent\RepositoriesAbstract;
use Botble\Photos\Repositories\Interfaces\PhotosInterface;

class PhotosRepository extends RepositoriesAbstract implements PhotosInterface
{
	 /**
     * {@inheritDoc}
     */
    public function getAll()
    {
        $data = $this->model
            ->where('photos.status', '=', BaseStatusEnum::PUBLISHED)
           // ->orderBy('photos.order', 'asc')
            ->orderBy('photos.created_at', 'desc');

        return $this->applyBeforeExecuteQuery($data)->get();
    }

}
