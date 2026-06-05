<?php

namespace App\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;


/**
 * Class MyCommand
 * @package App\Console\Commands
 */
class MyCommand extends Command
{

    protected $disabled = false;

    /**
     * MyCommand constructor.
     */
    public function __construct()
    {
        if($this->disabled) {
            $this->hidden = true;
        }
        parent::__construct();
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return false|mixed
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        if (!$this->disabled) {
            return parent::execute($input, $output);
        }

        echo "\n\rError!\n\rThis command has been disabled!\n\r";
        return false;
    }

    /**
     * @param $result
     */
    protected function logResult($result)
    {
        echo "\n";
        echo "----------------------------------------";
        foreach ($result as $var => $val) {
            echo "\n";
            echo $var . ' = ' . $val;
        }
        echo "\n";
    }

}
