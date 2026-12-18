<?php
return [
 'enabled'=>env('WORKDRIVE_ENABLED',false),
 'accounts_url'=>env('WORKDRIVE_ACCOUNTS_URL','https://accounts.zoho.com'),
 'api_url'=>env('WORKDRIVE_API_URL','https://www.zohoapis.com/workdrive/api/v1'),
 'client_id'=>env('WORKDRIVE_CLIENT_ID'),
 'client_secret'=>env('WORKDRIVE_CLIENT_SECRET'),
 'refresh_token'=>env('WORKDRIVE_REFRESH_TOKEN'),
 'root_folder_id'=>env('WORKDRIVE_ROOT_FOLDER_ID'),
];
