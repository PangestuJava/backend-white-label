<?php

use Illuminate\Support\Facades\Facade;

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application. This value is used when the
    | framework needs to place the application's name in a notification or
    | any other location as required by the application or its packages.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    'purwantara_create' => env('PURWANTARA_CREATE', 'https://sandbox-api.purwantara.id/v1/payment-link'),
    'purwantara_secret' => env('PURWANTARA_SECRET', '305ed72364764039279797e73c8b3d46528e4870ec9b925c527d954b73af1005'),
    'purwantara_token' => env('PURWANTARA_TOKEN', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiI5MmU4YTk0MC05ZjU1LTQ1NzMtOTYwNC1lYjM4NWZhZmMxMzkiLCJqdGkiOiIyNTgxYjZhZjZjZmFiZDJmMDViOTYxYzY2OGU4YjMwZTFlZjI2MzkzMzgzNGEwNzI0NDRmMWFlNGVmNjQ3NTlhMWRiMWZlZDViZTAyZmM1NyIsImlhdCI6MTcxOTM4OTA0MC44Mzc0NzcsIm5iZiI6MTcxOTM4OTA0MC44Mzc0ODIsImV4cCI6MTc1MDkyNTA0MC44MjczNzQsInN1YiI6IjEzNyIsInNjb3BlcyI6WyJ2aXJ0dWFsX2FjY291bnQtcmVhZCIsInZpcnR1YWxfYWNjb3VudC13cml0ZSIsImNhcmQtcmVhZCIsImNhcmQtd3JpdGUiLCJld2FsbGV0LXJlYWQiLCJld2FsbGV0LXdyaXRlIiwiaW52b2ljZS1yZWFkIiwiaW52b2ljZS13cml0ZSIsInBheW1lbnRfbGluay1yZWFkIiwicGF5bWVudF9saW5rLXdyaXRlIl19.eHZN6L6JM4g1ptJGJSUmtYb1D_BkUJ_VxjU21rjRiW_FDcS0Wctss5s-YD7IZebN_7XzU36L5C0FrYzZdvbWmMEnXDRFqSJ6CvEaiYaFGSMdKzbP3ACnrDo-rJXk73iJrU1U_W8FClbt7t1HGrlvokJl3Z45a-M1MktHEf9TYidAt1Ooe8pQQQkE3h9C7deAz9BdZCFaKekKL2WgoP0IHfksKksGe3EGQNcLF1pGehJqJHSs7qBpXLFSnpcpgowk_W2MZ_vPFVWp9BN6VmM2X3ypsiuh-_n3z6U5tEQ5jm30Siw9gRsJQz8-iaQLXUPGpTyoindkZVGbB5hLwrue2lhpho7nuCU1CR7HBAQgt4N4VhG8eiS7HnVYU5WzApOCNafDZSc3B9m-jKoPgwYmK3pSkUFUq2IbDGHL4pDoO6phiSa_JY6hbeUwKB5OvyefhJheQcKJBAXSoHF35h76t_Us5I5oUuWUAQP6s6Q7fP-gUfKsFfbJ2SY-YVNnOQ7m4wyj9r76WNCA4P2Sk4JDc3xllp3glDhi1CW7jjQwxjpUBQGKh3aeqIXq16JWvCsD5ExORYdnh2nM9FDPvWcXnExolh4iakT_ulRYISJctQOiAKa-xz4cKeibHSMrrVyYJsW1hGYbI8Ixzo1irz2o1AHfb71ePE8e_PmJCRmDd-g'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | your application so that it is used when running Artisan tasks.
    |
    */

    'url' => env('APP_URL', 'http://localhost:8004'),

    'urlFrontEnd' => 'https://web.safarfriendly.com',

    'frontend_url' => env('FRONTEND_URL', 'http://localhost:3000'),

    'asset_url' => env('ASSET_URL', '/'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. We have gone
    | ahead and set this to a sensible default for you out of the box.
    |
    */

    'timezone' => env('APP_TIMEZONE', 'UTC'),

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by the translation service provider. You are free to set this value
    | to any of the locales which will be supported by the application.
    |
    */

    'locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Application Fallback Locale
    |--------------------------------------------------------------------------
    |
    | The fallback locale determines the locale to use when the current one
    | is not available. You may change the value to correspond to any of
    | the language folders that are provided through your application.
    |
    */

    'fallback_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Faker Locale
    |--------------------------------------------------------------------------
    |
    | This locale will be used by the Faker PHP library when generating fake
    | data for your database seeds. For example, this will be used to get
    | localized telephone numbers, street address information and more.
    |
    */

    'faker_locale' => 'id_ID',

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is used by the Illuminate encrypter service and should be set
    | to a random, 32 character string, otherwise these encrypted strings
    | will not be safe. Please do this before deploying an application!
    |
    */

    'key' => env('APP_KEY'),

    'cipher' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | These configuration options determine the driver used to determine and
    | manage Laravel's "maintenance mode" status. The "cache" driver will
    | allow maintenance mode to be controlled across multiple machines.
    |
    | Supported drivers: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => 'file',
        // 'store'  => 'redis',
    ],

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    |
    | The service providers listed here will be automatically loaded on the
    | request to your application. Feel free to add your own services to
    | this array to grant expanded functionality to your applications.
    |
    */

    'providers' => [

        /*
         * Laravel Framework Service Providers...
         */
        Illuminate\Auth\AuthServiceProvider::class,
        Illuminate\Broadcasting\BroadcastServiceProvider::class,
        Illuminate\Bus\BusServiceProvider::class,
        Illuminate\Cache\CacheServiceProvider::class,
        Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
        Illuminate\Cookie\CookieServiceProvider::class,
        Illuminate\Database\DatabaseServiceProvider::class,
        Illuminate\Encryption\EncryptionServiceProvider::class,
        Illuminate\Filesystem\FilesystemServiceProvider::class,
        Illuminate\Foundation\Providers\FoundationServiceProvider::class,
        Illuminate\Hashing\HashServiceProvider::class,
        Illuminate\Mail\MailServiceProvider::class,
        Illuminate\Notifications\NotificationServiceProvider::class,
        Illuminate\Pagination\PaginationServiceProvider::class,
        Illuminate\Pipeline\PipelineServiceProvider::class,
        Illuminate\Queue\QueueServiceProvider::class,
        Illuminate\Redis\RedisServiceProvider::class,
        Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
        Illuminate\Session\SessionServiceProvider::class,
        Illuminate\Translation\TranslationServiceProvider::class,
        Illuminate\Validation\ValidationServiceProvider::class,
        Illuminate\View\ViewServiceProvider::class,
        Spatie\Permission\PermissionServiceProvider::class,
        Maatwebsite\Excel\ExcelServiceProvider::class,

        /*
         * Package Service Providers...
         */

        /*
         * Application Service Providers...
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        // App\Providers\BroadcastServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,
        App\Providers\TelescopeServiceProvider::class,

    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | This array of class aliases will be registered when this application
    | is started. However, feel free to register as many as you wish as
    | the aliases are "lazy" loaded so they don't hinder performance.
    |
    */

    'aliases' => Facade::defaultAliases()->merge([
        // 'ExampleClass' => App\Example\ExampleClass::class,
        'Excel' => Maatwebsite\Excel\Facades\Excel::class,
    ])->toArray(),

];
