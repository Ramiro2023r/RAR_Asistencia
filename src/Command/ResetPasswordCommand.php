<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;

class ResetPasswordCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser->addArgument('username', [
            'help' => 'The username to reset',
            'required' => true
        ]);
        $parser->addArgument('password', [
            'help' => 'The new password',
            'required' => true
        ]);
        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io)
    {
        $username = $args->getArgument('username');
        $password = $args->getArgument('password');

        $io->out("Attempting to reset password for user: $username");

        try {
            $usersTable = $this->fetchTable('Usuarios');
            $user = $usersTable->find()->where(['usuario' => $username])->first();

            if (!$user) {
                $io->error("User '$username' not found.");
                return;
            }

            // Entity setter _setClave will handle hashing automatically
            $user->clave = $password;
            
            if ($usersTable->save($user)) {
                 $io->success("Password for user '$username' has been reset successfully.");
                 $io->out("New password is: $password");
            } else {
                 $io->error("Failed to save user.");
                 print_r($user->getErrors());
            }

        } catch (\Exception $e) {
            $io->error($e->getMessage());
        }
    }
}
