<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * UsuarioHorarios Controller
 *
 * @property \App\Model\Table\UsuarioHorariosTable $UsuarioHorarios
 */
class UsuarioHorariosController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->UsuarioHorarios->find()
            ->contain(['Usuarios', 'Horarios']);
        $usuarioHorarios = $this->paginate($query);

        $this->set(compact('usuarioHorarios'));
    }

    /**
     * View method
     *
     * @param string|null $id Usuario Horario id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $usuarioHorario = $this->UsuarioHorarios->get($id, contain: ['Usuarios', 'Horarios']);
        $this->set(compact('usuarioHorario'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $usuarioHorario = $this->UsuarioHorarios->newEmptyEntity();
        if ($this->request->is('post')) {
            $usuarioHorario = $this->UsuarioHorarios->patchEntity($usuarioHorario, $this->request->getData());
            if ($this->UsuarioHorarios->save($usuarioHorario)) {
                $this->Flash->success(__('The usuario horario has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The usuario horario could not be saved. Please, try again.'));
        }
        $usuarios = $this->UsuarioHorarios->Usuarios->find('list', limit: 200)->all();
        $horarios = $this->UsuarioHorarios->Horarios->find('list', limit: 200)->all();
        $this->set(compact('usuarioHorario', 'usuarios', 'horarios'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Usuario Horario id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $usuarioHorario = $this->UsuarioHorarios->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $usuarioHorario = $this->UsuarioHorarios->patchEntity($usuarioHorario, $this->request->getData());
            if ($this->UsuarioHorarios->save($usuarioHorario)) {
                $this->Flash->success(__('The usuario horario has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The usuario horario could not be saved. Please, try again.'));
        }
        $usuarios = $this->UsuarioHorarios->Usuarios->find('list', limit: 200)->all();
        $horarios = $this->UsuarioHorarios->Horarios->find('list', limit: 200)->all();
        $this->set(compact('usuarioHorario', 'usuarios', 'horarios'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Usuario Horario id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $usuarioHorario = $this->UsuarioHorarios->get($id);
        if ($this->UsuarioHorarios->delete($usuarioHorario)) {
            $this->Flash->success(__('The usuario horario has been deleted.'));
        } else {
            $this->Flash->error(__('The usuario horario could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
