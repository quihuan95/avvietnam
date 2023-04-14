<?php

return [
    [
        'name' => 'Photos',
        'flag' => 'photos.index',
    ],
    [
        'name'        => 'Create',
        'flag'        => 'photos.create',
        'parent_flag' => 'photos.index',
    ],
    [
        'name'        => 'Edit',
        'flag'        => 'photos.edit',
        'parent_flag' => 'photos.index',
    ],
    [
        'name'        => 'Delete',
        'flag'        => 'photos.destroy',
        'parent_flag' => 'photos.index',
    ],
];
