<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Empresas Controller
 */
class EmpresasController extends AppController
{
    public function edit()
    {
        $id = $this->usuario_sesion->empresa_id;
        
        if (!$id) {
            $this->Flash->error('No tienes una empresa asignada.');
            return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
        }

        $empresa = $this->Empresas->get($id);
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            $empresa = $this->Empresas->patchEntity($empresa, $this->request->getData());
            if ($this->Empresas->save($empresa)) {
                $this->Flash->success('Los datos de la empresa han sido actualizados.');
            } else {
                $this->Flash->error('No se pudo actualizar la empresa. Intente nuevamente.');
            }
        }
        
        // Count workers
        $trabajadoresCount = $this->fetchTable('Usuarios')->find()
            ->where(['empresa_id' => $id, 'rol' => 'TRABAJADOR'])
            ->count();
            
        $this->set(compact('empresa', 'trabajadoresCount'));
    }
}
