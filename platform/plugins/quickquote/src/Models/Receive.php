<?php

namespace Botble\Quickquote\Models;

use Botble\Base\Enums\BaseStatusEnum;
use Botble\Base\Models\BaseModel;

class Receive extends BaseModel
{

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'qq_receive';

    /**
     * @var array
     */
    protected $fillable = [
        'name'
    ];

}
