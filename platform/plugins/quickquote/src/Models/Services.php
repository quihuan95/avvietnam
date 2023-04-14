<?php

namespace Botble\Quickquote\Models;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class Services extends BaseModel
{

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'qq_services';

    /**
     * @var array
     */
    protected $fillable = [
        'name'
    ];

}
