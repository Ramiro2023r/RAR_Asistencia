<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;

class SeedLocationCommand extends Command
{
    public function execute(Arguments $args, ConsoleIo $io)
    {
        $io->out('Verifying and Seeding Default Location...');
        
        $ubicacionesTable = $this->fetchTable('Ubicaciones');
        
        // Check if any location exists for company 0 or 1
        $exists = $ubicacionesTable->find()->first();

        if ($exists) {
            $io->warning('Locations already exist. Skipping seed.');
            $io->out("Existing Location: " . $exists->nombre);
            return;
        }

        $io->out('Creating default "Oficina Principal" location...');
        
        $location = $ubicacionesTable->newEmptyEntity();
        $location = $ubicacionesTable->patchEntity($location, [
            'empresa_id' => 0, // Default/Global company
            'nombre' => 'Oficina Principal (Default)',
            'latitud' => '-12.046374', // Example: Lima Plaza Mayor
            'longitud' => '-77.042793',
            'radio_metros' => 50000000, // Huge radius to allow testing from anywhere
            'activo' => 1
        ]);

        if ($ubicacionesTable->save($location)) {
            $io->success('Default location created successfully!');
            $io->out('Name: ' . $location->nombre);
            $io->out('Radius: ' . $location->radio_metros . ' meters');
        } else {
            $io->error('Failed to save location.');
            print_r($location->getErrors());
        }
    }
}
