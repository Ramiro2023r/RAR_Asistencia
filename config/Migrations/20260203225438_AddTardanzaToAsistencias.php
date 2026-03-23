<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddTardanzaToAsistencias extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('asistencias');
        $table->addColumn('tardanza_minutos', 'integer', [
            'default' => null,
            'limit' => 11,
            'null' => false,
        ]);
        $table->addColumn('observaciones', 'text', [
            'default' => null,
            'null' => false,
        ]);
        $table->addIndex([
            'tardanza_minutos',
        
            ], [
            'name' => 'BY_TARDANZA_MINUTOS',
            'unique' => false,
        ]);
        $table->addIndex([
            'observaciones',
        
            ], [
            'name' => 'BY_OBSERVACIONES',
            'unique' => false,
        ]);
        $table->update();
    }
}
