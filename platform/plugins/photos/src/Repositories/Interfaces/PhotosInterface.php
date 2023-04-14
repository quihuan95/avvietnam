<?php

namespace Botble\Photos\Repositories\Interfaces;

use Botble\Support\Repositories\Interfaces\RepositoryInterface;

interface PhotosInterface extends RepositoryInterface
{
	
    public function getAll();
}
