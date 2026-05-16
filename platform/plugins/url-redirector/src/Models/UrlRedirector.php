<?php

namespace ArchiElite\UrlRedirector\Models;

use Botble\Base\Models\BaseModel;

class UrlRedirector extends BaseModel
{
    protected $table = 'url_redirector';

    protected $fillable = [
        'original',
        'target',
        'visits',
    ];
}
