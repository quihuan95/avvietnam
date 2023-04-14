<?php

namespace Botble\Photos\Repositories\Caches;

use Botble\Support\Repositories\Caches\CacheAbstractDecorator;
use Botble\Photos\Repositories\Interfaces\PhotosInterface;

class PhotosCacheDecorator extends CacheAbstractDecorator implements PhotosInterface
{
 /**
     * {@inheritDoc}
     */
    public function getAll()
    {
        return $this->getDataIfExistCache(__FUNCTION__, func_get_args());
    }

}
