<?php

namespace App\Console\Commands;

use App\Packages\SystemHelper\app\Console\Commands\ZStatisticsProject;

if (class_exists('App\Packages\SystemHelper\app\Console\Commands\ZStatisticsProject')) {
    class StatisticsProject extends ZStatisticsProject
    {
    }
}

