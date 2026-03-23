<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;

class CheckRoleCommand extends Command
{
    public function execute(Arguments $args, ConsoleIo $io)
    {
        $io->out('Checking role for user: admin');
        
        $usuariosTable = $this->fetchTable('Usuarios');
        $user = $usuariosTable->find()->where(['usuario' => 'admin'])->first();

        if ($user) {
            $io->out("ID: " . $user->id);
            $io->out("Rol: '" . $user->rol . "'"); // Quotes to see if empty or spaces
        } else {
            $io->error("User admin not found.");
        }
    }
}
