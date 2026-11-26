<?php

return [

    /*
     * Set the names of files you want to add to generated javascript.
     * Otherwise all the files will be included.
     *
     * 'messages' => [
     *     'validation',
     *     'forum/thread',
     * ],
     */
    'messages' => [
        'admin',
        'auth',
        'errors',
        'general',
        'table',
        'taxonomy',

        /**
         * Hàm isMessagesExcluded
         * (Mariuzzo/LaravelJsLocalization/Generators/LangJsGenerator)
         * line 201: $filePath = substr($filePath, 0, -4);
         * --> "-4" chỉ lấy được name của file php, còn file json thì sẽ cắt đến dấu "."
         * do đó để include các file json phải là "vi.", "en." ...
         */
        'vi.',
        'en.',
    ],

    /*
     * The default path to use for the generated javascript.
     */
    'path' => resource_path('js/messages.json'),
];
