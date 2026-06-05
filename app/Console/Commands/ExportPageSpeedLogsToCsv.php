<?php

namespace App\Console\Commands;

use App\Packages\SystemHelper\app\Console\Commands\ZExportPageSpeedLogsToCsv;

if (class_exists('App\Packages\SystemHelper\app\Console\Commands\ZExportPageSpeedLogsToCsv')) {
    class ExportPageSpeedLogsToCsv extends ZExportPageSpeedLogsToCsv
    {
    }
}

