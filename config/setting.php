<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Demo Mode
    |--------------------------------------------------------------------------
    |
    | This value determines whether the application is in demo mode.
    |
    |
    */
    'demo_mode' => (bool) env('DEMO_MODE', false),
    /*
      |--------------------------------------------------------------------------
      | Default OTP Verified Duration
      |--------------------------------------------------------------------------
      |
      | This value is the number of minutes after which the OTP expires.
      |
      |
      */

    'otp_verified_duration' => (int) env('OTP_VERIFIED_DURATION', 1),

    /*
      |--------------------------------------------------------------------------
      | Image Upload Settings
      |--------------------------------------------------------------------------
      |
      | These settings define the allowed MIME types and maximum file size for
      | image uploads within the application.
      | * Allowed image MIME types for uploads.
      | * Example: 'jpeg,jpg,png,gif,webp'
      */
    'image_mime_types' => env('IMAGE_MIME_TYPES', 'jpeg,jpg,png,gif,webp,heic'),
    'image_max_size' => env('IMAGE_MAX_SIZE', 2048),

    /*
      |--------------------------------------------------------------------------
      | File Upload Settings
      |--------------------------------------------------------------------------
      |
      | These settings define the allowed MIME types for general file uploads
      | within the application.
      | * Allowed file MIME types for uploads.
      | * Example: 'jpeg,jpg,png,gif,webp,svg,pdf,doc,docx,xls,xlsx,txt,mp4,mov,avi,mp3,wav,m4a,aac,ogg,flac'
      */
    'file_mime_types' => env('FILE_MIME_TYPES', 'jpeg,jpg,png,gif,webp,svg,pdf,doc,docx,xls,xlsx,txt,mp4,mov,avi,mp3,wav,m4a,aac,ogg,flac'),
    'file_max_size' => env('FILE_MAX_SIZE', 5120), // 5MB



    /*
      |--------------------------------------------------------------------------
      | Default Prefix
      |--------------------------------------------------------------------------
      |
      | This value is  the default prefix for support ticket.
      |
      |
      */

    'prefix_support_token' => env('DEFAULT_PREFIX_SUPPORT_TOKEN', 'ST-'),

    /*
      |--------------------------------------------------------------------------
      | Default Suffix
      |--------------------------------------------------------------------------
      |
      | This value is  the default suffix for support token.
      |
      |
      */

    'suffix_support_token' => env('DEFAULT_SUFFIX_SUPPORT_TOKEN', 'ST-'),




    /*
      |--------------------------------------------------------------------------
      | Default Chunk Size
      |--------------------------------------------------------------------------
      |
      | This value is  the default chunk size for user.
      |
      |
      */

    'user_chunk_size' => env('USER_CHUNK_SIZE', 200),


    /*
      |--------------------------------------------------------------------------
      | Default Token Expiry
      |--------------------------------------------------------------------------
      |
      | This value is the default expiry time for tokens.
      |
      */
    'refresh_token_expiry' => env('REFRESH_TOKEN_EXPIRY', 30), // 30 days
    'access_token_expiry' => env('ACCESS_TOKEN_EXPIRY', 30), // 30 minutes
    /*
     |--------------------------------------------------------------------------
     | Driver Block Amount
     |--------------------------------------------------------------------------
     |
     | This value is the default block amount for drivers.
     |
     */
    "driver_block_amount" => env('DRIVER_BLOCK_AMOUNT', 100),

];
