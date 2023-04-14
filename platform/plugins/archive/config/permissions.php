<?php

return [
    [
        'name' => 'Archives',
        'flag' => 'archive.index',
    ],
    [
        'name'        => 'Create',
        'flag'        => 'archive.create',
        'parent_flag' => 'archive.index',
    ],
    [
        'name'        => 'Edit',
        'flag'        => 'archive.edit',
        'parent_flag' => 'archive.index',
    ],
    [
        'name'        => 'Delete',
        'flag'        => 'archive.destroy',
        'parent_flag' => 'archive.index',
    ],
];
