<?php

namespace App\Console\Commands;

use App\Packages\Production\app\Console\Commands\ZVersionGet;

if (class_exists('App\Packages\Production\app\Console\Commands\ZVersionGet')) {
    class VersionGet extends ZVersionGet
    {
    }
}

