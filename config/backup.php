<?php

return [

    'backup' => [

        /*
         * The name of the default backup destination to use
         */
        'destination' => [

            'name' => env('BACKUP_DESTINATION', 'local'),
        ],

        /*
         * The disk names on which the backups will be stored
         */
        'disks' => [
            'local' => [
                'driver' => 'local',
                'root' => storage_path('app/backup-temp'),
            ],
        ],
    ],

    /*
     * This class configures the BACKUP_COMMAND, which by default runs:
     * php artisan backup:run --only-db
     */
    'commands' => [

        'backup' => [
            'name' => 'backup:run',
            'command' => 'backup:run',
        ],

    ],
];
