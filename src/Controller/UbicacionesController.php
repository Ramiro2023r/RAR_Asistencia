<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;

/**
 * Ubicaciones Controller
 *
 * @property \App\Model\Table\UbicacionesTable $Ubicaciones
 */
class UbicacionesController extends AppController
{
    /**
     * Index method
     */
    public function index()
    {
        $query = $this->Ubicaciones->find()
            ->where(['empresa_id' => $this->usuario_sesion->empresa_id]);
            
        $ubicaciones = $this->paginate($query);

        $this->set(compact('ubicaciones'));
    }

    /**
     * Add method
     */
    public function add()
    {
        $ubicacion = $this->Ubicaciones->newEmptyEntity();
        if ($this->request->is('post')) {
            $ubicacion = $this->Ubicaciones->patchEntity($ubicacion, $this->request->getData());
            $ubicacion->empresa_id = $this->usuario_sesion->empresa_id;
            
            if ($this->Ubicaciones->save($ubicacion)) {
                $this->Flash->success(__('La ubicación ha sido guardada.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar la ubicación. Por favor, intente de nuevo.'));
        }
        $this->set(compact('ubicacion'));
    }

    /**
     * Edit method
     */
    public function edit($id = null)
    {
        $ubicacion = $this->Ubicaciones->get($id, [
            'conditions' => ['empresa_id' => $this->usuario_sesion->empresa_id]
        ]);
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            $ubicacion = $this->Ubicaciones->patchEntity($ubicacion, $this->request->getData());
            if ($this->Ubicaciones->save($ubicacion)) {
                $this->Flash->success(__('La ubicación ha sido actualizada.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo actualizar la ubicación.'));
        }
        $this->set(compact('ubicacion'));
    }

    /**
     * Delete method
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ubicacion = $this->Ubicaciones->get($id, [
            'conditions' => ['empresa_id' => $this->usuario_sesion->empresa_id]
        ]);
        
        if ($this->Ubicaciones->delete($ubicacion)) {
            $this->Flash->success(__('La ubicación ha sido eliminada.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar la ubicación.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
