<?php

namespace App\Console\Commands;

use App\Packages\Production\app\Console\Commands\ZVersionUpdate;

if (class_exists('App\Packages\Production\app\Console\Commands\ZVersionUpdate')) {
    class VersionUpdate extends ZVersionUpdate
    {
    }
}

