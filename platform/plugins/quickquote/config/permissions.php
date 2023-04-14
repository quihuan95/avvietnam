<?php

return [
    [
        'name' => 'Quickquotes',
        'flag' => 'quickquote.index',
    ],
    [
        'name'        => 'Create',
        'flag'        => 'quickquote.create',
        'parent_flag' => 'quickquote.index',
    ],
    [
        'name'        => 'Edit',
        'flag'        => 'quickquote.edit',
        'parent_flag' => 'quickquote.index',
    ],
    [
        'name'        => 'Delete',
        'flag'        => 'quickquote.destroy',
        'parent_flag' => 'quickquote.index',
    ],
];
