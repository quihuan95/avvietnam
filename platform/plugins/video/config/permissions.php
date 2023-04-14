<?php

return [
    [
        'name' => 'Videos',
        'flag' => 'video.index',
    ],
    [
        'name'        => 'Create',
        'flag'        => 'video.create',
        'parent_flag' => 'video.index',
    ],
    [
        'name'        => 'Edit',
        'flag'        => 'video.edit',
        'parent_flag' => 'video.index',
    ],
    [
        'name'        => 'Delete',
        'flag'        => 'video.destroy',
        'parent_flag' => 'video.index',
    ],
];
