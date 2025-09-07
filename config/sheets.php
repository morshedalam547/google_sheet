<?php

return [
    'spreadsheet_id' => env('GOOGLE_SHEETS_SPREADSHEET_ID'),
    'sheet'          => env('GOOGLE_SHEETS_SHEET'),
    'service' => [
    'file' => storage_path('app/google/credentials.json'),
],
];


