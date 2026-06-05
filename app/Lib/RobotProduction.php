<?php

namespace App\Lib;

use App\Helpers\Helper;
use App\Models\ProductionLog;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

/**
 * Class Robot
 * @package App\Lib
 */
class RobotProduction
{

    private Command $console;
    private string $now;
    private array $logs = [];
    private array $errors = [];
    private array $config;
    private float $start;
    private float $end;
    private array $parts = [];
    private float $timeout = 600;
    private ?ProductionLog $productionLog = null;
    private array $stages = [];
    private bool $refresh = false;
    private bool $partial = false;
    private array $files = [];
    private string $local_linux_user = 'hadi';

    /**
     * RobotProduction constructor.
     * @param Command $console
     * @param bool $partial
     * @param bool $refresh
     * @param array $files
     */
    public function __construct(Command $console, bool $partial = false, bool $refresh = false, array $files = [])
    {
        $this->console = $console;
        $this->refresh = $refresh;
        $this->partial = $partial;
        $this->files = $files;

        $this->init();
    }

    /**
     * @return void
     */
    public function init(): void
    {
        $now = now();
        $this->now = $now->format('Y-m-d-His');
        $this->logs = [];
        $this->errors = [];

        $config = [
            'path' => '/home/' . $this->local_linux_user . '/my-git',
            'media_path' => '/media/' . $this->local_linux_user . '/68662FCA662F97B8/projects/itbazar.com',

            'server' => 'itbsevrer.itbazars.ir',
            'server_path' => '/home/itbazar/domains/itbazar.com',
            'server_user' => 'itbazar',

            'server_encoder' => 'gitserver.itbazar.com',
            'server_encoder_path' => '/opt/ioncube-encoder5-basic-11.0',

            'server_backup' => 'gitserver.itbazar.com',
            'server_backup_user' => 'root',
            'server_backup_path' => '/home/admin/admin_backups/itbazar.com-versions',

            'last_now' => $this->now,
        ];

        $config['temp_path'] = $config['path'] . '/temp-itb-project';
        $config['src_path'] = $config['path'] . '/itb-project';

        if ($this->partial === false) {
            $all_stages = [
                'clean',
                'makeVersion',
                //'syncBackupVersions',
                'makeNpm',
                'makeDecodeZipFile',
                'uploadDecodeZipFileToEncoderServer',
                'makeEncodeZipFile',
                'downloadEncodeZipFile',
                'makeUpdateZipFile',
                'uploadUpdateZipFileToServer',
                'makeBackupZipFileOnServer',
                'updateServer',
                'updatePermission',
                'getVersion',
                'complete',
            ];

            // check refresh
            if ($this->refresh) {
                DB::table('api_production_logs')->update(['processing' => 0]);
            }

            // read last record of production_log
            $this->productionLog = ProductionLog::where('processing', 1)
                ->orderBy('id', 'desc')
                ->first();

            if ($this->productionLog) {
                $this->productionLog->attempts++;
                $this->productionLog->save();
                $config['last_now'] = $this->productionLog->last_now;
            } else {
                $this->productionLog = ProductionLog::create([
                    'stage' => null,
                    'last_now' => $this->now,
                    'start_at' => $now->format('Y-m-d H:i:s'),
                    'end_at' => null,
                    'duration' => null,
                    'attempts' => 1,
                    'version' => null,
                    'processing' => 1,
                ]);
            }

            $last_stage = $this->productionLog->stage;
            foreach ($all_stages as $stage) {
                if (!$last_stage) {
                    $this->stages[] = $stage;
                } else {
                    if ($last_stage === $stage) {
                        $last_stage = null;
                    }
                }
            }
        } else {
            $all_stages = [
                'makeDecodeZipFile',
                'uploadDecodeZipFileToEncoderServer',
                'makeEncodeZipFile',
                'downloadEncodeZipFile',
                'makeUpdateZipFile',
                'uploadUpdateZipFileToServer',
                'updateServer',
                'updatePermission',
            ];

            $this->stages = $all_stages;
        }

        $this->config = $config;
    }

    /**
     * @return void
     */
    public function run(): void
    {
        if (Config::get('app.debug')) {
            $this->start = microtime(true);

            foreach ($this->stages as $stage) {
                if (!count($this->errors)) {
                    $this->$stage();
                }
            }

            $this->end = microtime(true);
            $this->showOutput();
        } else {
            $this->console->line('<fg=red>error: This tools runs only on development server!</>');
        }
    }

    /**
     * @return void
     */
    private function clean(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $commands = [
            'rm -rf ' . $this->config['src_path'] . '/public/css',
            'rm -rf ' . $this->config['src_path'] . '/public/fonts',
            'rm -rf ' . $this->config['src_path'] . '/public/images',
            'rm -rf ' . $this->config['src_path'] . '/public/js',
        ];

        $commands = join(' && ', $commands);
        $process = Process::fromShellCommandline($commands, null, null, null, $this->timeout);
        $process->enableOutput();
        $process->run();

        if ($error = $process->getErrorOutput()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function makeVersion(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $temp_path = $this->config['temp_path'];
        $src_path = $this->config['src_path'];
        $media_path = $this->config['media_path'];

        $commands = [
            'mkdir -p ' . $temp_path . '/' . $now,
        ];

        $files = [
            'app/',
            'config/',
            'database/',
            'resources/',
            'routes/',
            '.babelrc',
            '.env',
            '.gitignore',
            '.styleci.yml',
            'artisan',
            'composer.json',
            'package.json',
            'phpunit.xml',
            'README.md',
            'server.php',
            'webpack.config',
            'webpack.config.js',
            'webpack.mix.js',
        ];

        foreach ($files as $file) {
            $chmod = '755';
            if (rtrim($file, '/') === $file) {
                $chmod = '644';
            }

            $commands[] = 'rsync -av --chmod=' . $chmod . ' ' . $src_path . '/' . $file . ' ' .
                $temp_path . '/' . $now . '/' . rtrim($file, '/');
        }

        $commands = array_merge($commands, [
            'cd ' . $temp_path,
            'zip -rq ' . $now . '.zip ' . $now,
            'mv ' . $now . '.zip ' . $media_path . '/versions/' . $now . '.zip',
            'rm -r ' . $now,
        ]);

        $commands = join(' && ', $commands);
        $process = Process::fromShellCommandline($commands, null, null, null, $this->timeout);
        $process->enableOutput();
        $process->run();

        if ($error = $process->getErrorOutput()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function syncBackupVersions(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $media_path = $this->config['media_path'];
        $server_backup = $this->config['server_backup'];
        $server_backup_path = $this->config['server_backup_path'];
        $server_backup_user = $this->config['server_backup_user'];

        $commands = [
            'rsync -avP --chmod=0644 --chown=' . $server_backup_user . ':' . $server_backup_user . ' ' .
            $media_path . '/versions/ ' .
            $server_backup . ':' . $server_backup_path,
        ];

        $commands = join(' && ', $commands);

        try {
            $process = Process::fromShellCommandline($commands, null, null, null, 300);
            $process->run();
        } catch (\Exception $e) {
            if ($process->getExitCode() === 143) {
                echo "\nsleep for 20 seconds.\n";
                sleep(20);
                $this->syncBackupVersions();
            }
        }

        if ($error = $process->getErrorOutput()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function makeNpm(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $src_path = $this->config['src_path'];

        $commands = [
            'cd ' . $src_path,
            'npm run production',
        ];

        try {
            $commands = join(' && ', $commands);
            $process = Process::fromShellCommandline($commands, null, null, null, $this->timeout);
            $process->run();

            if ($error = $process->getExitCode()) {
                echo $error;
                $this->raiseError($error);
            } else {
                echo $process->getOutput();
                $this->endPart($part_name);
                $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
            }
        } catch (\Exception $e) {
            $this->raiseError($e->getMessage());
        }
    }

    /**
     * @return void
     */
    private function makeDecodeZipFile(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $temp_path = $this->config['temp_path'];
        $src_path = $this->config['src_path'];

        $commands = [
            'mkdir ' . $temp_path . '/' . $now . '-decode',
        ];

        $files = [
            'app/',
            'config/',
            'database/',
            'routes/',
        ];

        if ($this->partial) {
            $files = $this->files;
            foreach ($files as $file) {
                $commands[] = 'mkdir -p ' . $temp_path . '/' . $now . '-decode' . '/' . dirname($file);
            }
        }

        foreach ($files as $file) {
            $commands[] = 'rsync -av --chmod=755 ' . $src_path . '/' . $file . ' ' .
                $temp_path . '/' . $now . '-decode/' . rtrim($file, '/');
        }

        $commands = array_merge($commands, [
            'cd ' . $temp_path,
            'zip -rq ' . $now . '-decode.zip ' . $now . '-decode',
            'rm -rf ' . $now . '-decode',
        ]);

        $commands = join(' && ', $commands);
        $process = Process::fromShellCommandline($commands, null, null, null, $this->timeout);
        $process->run();

        if ($error = $process->getErrorOutput()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function uploadDecodeZipFileToEncoderServer(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $temp_path = $this->config['temp_path'];
        $server_encoder = $this->config['server_encoder'];
        $server_encoder_path = $this->config['server_encoder_path'];

        $commands = [
            'rsync -avP --chown=root:root' .
            ' --chmod=0644 ' . $temp_path . '/' . $now . '-decode.zip ' .
            $server_encoder . ':' . $server_encoder_path . '/' . $now . '-decode.zip',
            'rm ' . $temp_path . '/' . $now . '-decode.zip'
        ];

        $commands = join(' && ', $commands);
        $process = Process::fromShellCommandline($commands, null, null, null, $this->timeout);
        $process->run();

        if ($error = $process->getErrorOutput()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function makeEncodeZipFile(): void
    {
        $part_name = __FUNCTION__;

        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $server_encoder_path = $this->config['server_encoder_path'];
        $server_encoder = $this->config['server_encoder'];

        $commands = [
            'cd ' . $server_encoder_path,
            'unzip -o ' . $now . '-decode.zip',
            './ioncube_encoder.sh -74 ' . $now . '-decode -o ' . $now . '-encode',
            'rm ' . $now . '-decode.zip',
            'rm -rf ' . $now . '-decode',
            'zip -rq ' . $now . '-encode.zip ' . $now . '-encode',
            'rm -rf ' . $now . '-encode',
        ];

        $process = Helper::runCommandsOnServer($server_encoder, $commands);

        if ($error = $process->getExitCode()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function downloadEncodeZipFile(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $server_encoder = $this->config['server_encoder'];
        $server_encoder_path = $this->config['server_encoder_path'];
        $temp_path = $this->config['temp_path'];

        $commands = [
            'rsync -av --chmod=644 ' . $server_encoder . ':' .
            $server_encoder_path . '/' . $now . '-encode.zip ' .
            $temp_path . '/' . $now . '-encode.zip',
        ];

        $commands = join(' && ', $commands);
        $process = Process::fromShellCommandline($commands, null, null, null, $this->timeout);
        $process->run();

        if ($error = $process->getErrorOutput()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();

            $commands = [
                'cd ' . $server_encoder_path,
                'rm ' . $now . '-encode.zip',
            ];
            $process = Helper::runCommandsOnServer($server_encoder, $commands);

            if ($error = $process->getExitCode()) {
                $this->raiseError($error);
            } else {
                echo $process->getOutput();
                $this->endPart($part_name);
                $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
            }
        }
    }

    /**
     * @return void
     */
    private function makeUpdateZipFile(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $temp_path = $this->config['temp_path'];
        $src_path = $this->config['src_path'];

        if (false === $this->partial) {
            $commands = [
                'cd ' . $temp_path,
                'unzip -o ' . $now . '-encode.zip',
                'mv ' . $now . '-encode ' . $now,
                'cd ' . $now,
                'mkdir laravel',
                'mkdir public_html',
                'mv app laravel/',
                'mv config laravel/',
                'mv database laravel/',
                'mv routes laravel/',
                'mkdir laravel/resources',
                'rsync -av --chmod=755 ' . $src_path . '/resources/lang/ ' . $temp_path . '/' . $now . '/laravel/resources/lang',
                'rsync -av --chmod=755 ' . $src_path . '/resources/views/ ' . $temp_path . '/' . $now . '/laravel/resources/views',
            ];

            $files = [
                'css/',
                'fonts/',
                'images/',
                'js/',
            ];

            foreach ($files as $file) {
                $commands[] = 'rsync -av --chmod=755 ' . $src_path . '/public/' . $file . ' ' .
                    $temp_path . '/' . $now . '/public_html/' . rtrim($file, '/');
            }

            $commands = array_merge($commands, [
                'zip -rq ' . $now . '-update.zip ' . 'laravel public_html',
                'rm -rf laravel',
                'rm -rf public_html',
                'mv ' . $now . '-update.zip ' . $temp_path,
                'cd ' . $temp_path,
                'rm -rf ' . $now,
                'rm -f ' . $now . '-encode.zip',
            ]);
        } else {
            $commands = [
                'cd ' . $temp_path,
                'unzip -o ' . $now . '-encode.zip',
                'mkdir -p ' . $now . '-partial',
                'mv ' . $now . '-encode ' . $now . '-partial/laravel',
                'cd ' . $now . '-partial',
                'zip -rq ' . $now . '-partial.zip ' . 'laravel',
                'rm -rf laravel',
                'mv ' . $now . '-partial.zip ' . $temp_path,
                'cd ' . $temp_path,
                'rm -rf ' . $now . '-partial',
                'rm -f ' . $now . '-encode.zip',
            ];
        }

        $commands = join(' && ', $commands);
        $process = Process::fromShellCommandline($commands, null, null, null, $this->timeout);
        $process->run();

        if ($error = $process->getErrorOutput()) {
            echo $error;
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function uploadUpdateZipFileToServer(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $server = $this->config['server'];
        $server_user = $this->config['server_user'];
        $temp_path = $this->config['temp_path'];
        $server_path = $this->config['server_path'];
        $zip_name = $now . '-' . ($this->partial ? 'partial' : 'update') . '.zip';

        $commands = [
            'rsync -avP --chown=' . $server_user . ':' . $server_user . ' --chmod=0644 ' .
            $temp_path . '/' . $zip_name . ' ' . $server . ':' . $server_path . '/' . $zip_name,
            'rm -rf ' . $temp_path . '/' . $zip_name
        ];

        $commands = join(' && ', $commands);

        try {
            $process = Process::fromShellCommandline($commands, null, null, null, 300);
            $process->run();
        } catch (\Exception $e) {
            if ($process->getExitCode() === 143) {
                echo "\nsleep for 20 seconds.\n";
                sleep(20);
                $this->uploadUpdateZipFileToServer();
            }
        }

        if ($error = $process->getErrorOutput()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function makeBackupZipFileOnServer(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $server_user = $this->config['server_user'];
        $server_path = $this->config['server_path'];
        $server_temp = $server_path . '/temp';
        $server = $this->config['server'];

        $commands = [
            'cd ' . $server_path,
            'sudo -su ' . $server_user,
            'mkdir ' . $server_temp,
            'mkdir ' . $server_temp . '/laravel',
            'mkdir ' . $server_temp . '/public_html',
            'cp -r ' . $server_path . '/laravel/app ' . $server_temp . '/laravel',
            'cp -r ' . $server_path . '/laravel/config ' . $server_temp . '/laravel',
            'cp -r ' . $server_path . '/laravel/database ' . $server_temp . '/laravel',
            'cp -r ' . $server_path . '/laravel/resources ' . $server_temp . '/laravel',
            'cp -r ' . $server_path . '/laravel/routes ' . $server_temp . '/laravel',
            'cp -r ' . $server_path . '/public_html/css ' . $server_temp . '/public_html',
            'cp -r ' . $server_path . '/public_html/fonts ' . $server_temp . '/public_html',
            'cp -r ' . $server_path . '/public_html/js ' . $server_temp . '/public_html',
            'cp -r ' . $server_path . '/public_html/images ' . $server_temp . '/public_html',
            'cd ' . $server_temp,
            'zip -rq ' . $now . '-backup.zip laravel public_html',
            'mv ' . $now . '-backup.zip ' . $server_path . '/',
            'rm -rf ' . $server_temp,
        ];

        $process = Helper::runCommandsOnServer($server, $commands);

        if ($error = $process->getExitCode()) {
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function updateServer()
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $now = $this->config['last_now'];
        $server_user = $this->config['server_user'];
        $server_path = $this->config['server_path'];
        $server = $this->config['server'];

        $commands = [
            'sudo -su ' . $server_user,
            'cd ' . $server_path,
        ];

        if (false === $this->partial) {
            $commands = array_merge($commands, [
                'rm -rf ' . $server_path . '/public_html/js',
                'rm -rf app',
                'rm -rf config',
                'rm -rf database',
                'rm -rf resources',
                'rm -rf routes',
                'unzip -o ' . $now . '-update.zip',
            ]);
        } else {
            $commands = array_merge($commands, [
                'unzip -o ' . $now . '-partial.zip',
            ]);
        }

        $commands = array_merge($commands, [
            'cd ' . $server_path . '/laravel',
            'php artisan z-version:update',
            'php artisan config:cache',
            'php artisan migrate',
            'php artisan cache:clear',
            'php artisan route:cache',
            'php artisan view:cache',
            'php artisan optimize',
            'php artisan queue:restart',
        ]);

        $process = Helper::runCommandsOnServer($server, $commands);

        if ($error = $process->getExitCode()) {
            echo $error;
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function updatePermission(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $server_path = $this->config['server_path'];
        $server = $this->config['server'];

        $files = [
            'laravel/app',
            'laravel/config',
            'laravel/database',
            'laravel/resources',
            'laravel/routes',
            'public_html/css',
            'public_html/fonts',
            'public_html/images',
            'public_html/js',
        ];

        $commands = [];
        foreach ($files as $file) {
            $commands[] = 'cd ' . $server_path . '/' . $file;
            $commands[] = 'find . -type f -exec chmod 0644 {} \;';
            $commands[] = 'find . -type d -exec chmod 0755 {} \;';
        }

        $process = Helper::runCommandsOnServer($server, $commands);

        if ($error = $process->getExitCode()) {
            echo $error;
            $this->raiseError($error);
        } else {
            echo $process->getOutput();
            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function getVersion(): void
    {
        $part_name = __FUNCTION__;
        $this->startPart($part_name);

        $server_path = $this->config['server_path'];
        $server = $this->config['server'];
        $server_user = $this->config['server_user'];

        $commands = [
            'sudo -su ' . $server_user,
            'cd ' . $server_path . '/laravel',
            'php artisan z-version:get',
        ];

        $process = Helper::runCommandsOnServer($server, $commands);

        if ($error = $process->getExitCode()) {
            echo $error;
            $this->raiseError($error);
        } else {
            $this->productionLog->version = $process->getOutput();
            $this->productionLog->save();

            $this->endPart($part_name);
            $this->logs[] = '<fg=green>success: ✔ ' . $part_name . '</>';
        }
    }

    /**
     * @return void
     */
    private function complete(): void
    {
        $now = now();
        $this->productionLog->processing = 0;
        $this->productionLog->stage = 'complete';
        $this->productionLog->end_at = $now->format('Y-m-d H:i:s');
        $start_at = Carbon::createFromDate($this->productionLog->start_at);
        $this->productionLog->duration = (int)($now->diffInSeconds($start_at));
        $this->productionLog->save();
    }

    /**
     * @param string $part_name
     * @return void
     */
    private function startPart(string $part_name)
    {
        $this->parts[$part_name]['start'] = microtime(true);
        $this->console->line('<fg=green>' . $part_name . ' start...</>');
    }

    /**
     * @param string $part_name
     * @return void
     */
    private function endPart(string $part_name): void
    {
        $this->parts[$part_name]['end'] = microtime(true);
        $this->parts[$part_name]['duration'] = $this->parts[$part_name]['end'] -
            $this->parts[$part_name]['start'];
        $this->console->line('<fg=green>' . $part_name . ' end in ' .
            round($this->parts[$part_name]['duration'], 3) . ' seconds</>');

        if ($this->productionLog) {
            $this->productionLog->stage = $part_name;
            $this->productionLog->save();
        }
    }

    /**
     * @param $error
     * @return void
     */
    private function raiseError($error): void
    {
        $this->console->line("<fg=red>Error: " . $error . "</>");
        $this->errors[] = $error;
    }


}
