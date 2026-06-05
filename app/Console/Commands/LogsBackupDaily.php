<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

/**
 * Class LogsBackupDaily
 * @package App\Console\Commands
 */
class LogsBackupDaily extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-logs:backup-daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a backup of server logs on /var/log/nginx/domains/logs';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    private function process(array $commands): Process
    {
        $commands = join(' && ', $commands);
        $process = Process::fromShellCommandline($commands, null, null, null, 600);
        $process->run();

        if (!$process->isSuccessful()) {
            $error = $process->getErrorOutput();
            $this->line($error);
        }

        return $process;
    }

    private function remoteProcess(string $server, string $user, array $commands): Process
    {
        $commands = array_merge(['sudo -su ' . $user], $commands);
        $commands = "\n" . join("\n", $commands) . "\n";
        $commands = ['ssh ' . $server . ' <<\EOF' . $commands . 'EOF'];

        return $this->process($commands);
    }

    public function handle()
    {
        $now = now()->format('Y-m-d');
        $process = $this->remoteProcess('itbsevrer.itbazars.ir', 'root', [
            'cd /var/log/nginx/domains',
            'mkdir -p logs',
            'zip -rq ' . $now . '.zip itbazar.com.log itbazar.com.error.log',
            'mv ' . $now . '.zip logs/',
        ]);
    }

}
