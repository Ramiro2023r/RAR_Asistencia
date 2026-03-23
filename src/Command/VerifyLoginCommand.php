<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Authentication\PasswordHasher\DefaultPasswordHasher;

class VerifyLoginCommand extends Command
{
    public function execute(Arguments $args, ConsoleIo $io)
    {
        $io->out('Iniciando diagnostico de usuarios y contraseñas...');
        
        try {
            $usuariosTable = $this->fetchTable('Usuarios');
            $users = $usuariosTable->find()->all();
        } catch (\Exception $e) {
             $io->error('Error al conectar con la tabla Usuarios: ' . $e->getMessage());
             return;
        }

        $hasher = new DefaultPasswordHasher();
        // Common passwords to test against
        $commonPasswords = ['123456', 'password', 'admin', '12345678', 'admin123', 'secret'];

        if ($users->isEmpty()) {
            $io->warning('No se encontraron usuarios en la base de datos.');
            return;
        }

        foreach ($users as $user) {
            $io->out("------------------------------------------------");
            $io->out("ID: " . $user->id);
            $io->out("Usuario: " . $user->usuario);
            $io->out("Hash almacenado: " . $user->clave);

            $isBcrypt = strpos($user->clave, '$2y$') === 0;
            if ($isBcrypt) {
                 $io->out("Formato de Hash: Bcrypt (Correcto)");
            } else {
                 $io->error("Formato de Hash: NO ES BCRYPT. Posiblemente texto plano o formato incorrecto.");
            }

            $matchFound = false;
            foreach ($commonPasswords as $pwd) {
                if ($hasher->check($pwd, $user->clave)) {
                    $io->success("¡CONTRASEÑA ENCONTRADA! La contraseña es: " . $pwd);
                    $matchFound = true;
                    break;
                }
            }
            
            if (!$matchFound) {
                 $io->out("No coincide con contraseñas comunes.");
                 
                 // Check if it matches plain text exactly
                 foreach ($commonPasswords as $pwd) {
                     if ($user->clave === $pwd) {
                          $io->error("¡ALERTA! La contraseña está guardada en TEXTO PLANO: " . $pwd);
                          $matchFound = true;
                          break;
                     }
                 }
            }
        }
        $io->out("------------------------------------------------");
        $io->out('Diagnostico finalizado.');
    }
}
