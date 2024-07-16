<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

abstract class BaseCommand extends Command
{
    protected const ALL_VALID_RESPONSES = ['Y', 'y', 'N', 'n'];
    protected const SENTENCE_INVALID_RESPONSE = 'La réponse doit être y ou n.';
    protected const YES_RESPONSES = ['Y', 'y'];

    protected function runCommand(string $commandName, OutputInterface $output, array $arguments = []): int|bool
    {
        $arguments = \array_merge(['command' => $commandName], $arguments);
        $input = new ArrayInput($arguments);

        try {
            $this->getApplication()->doRun($input, $output);
        } catch (\Exception|\Throwable $e) {
            return false;
        }

        return true;
    }

    protected function serverStart(OutputInterface $output): int
    {
        $serverProcess = new Process(['symfony', 'server:start']);
        $serverProcess->setTimeout(null);
        $serverProcess->run(function ($type, $buffer) use ($output) {
            $output->write($buffer);
        });

        return Command::SUCCESS;
    }
}
