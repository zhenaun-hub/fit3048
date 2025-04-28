<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Eventpackages Controller
 *
 * @property \App\Model\Table\EventpackagesTable $Eventpackages
 */
class EventpackagesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Eventpackages->find()
            ->contain(['Events', 'Packages']);
        $eventpackages = $this->paginate($query);

        $this->set(compact('eventpackages'));
    }

    /**
     * View method
     *
     * @param string|null $id Eventpackage id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $eventpackage = $this->Eventpackages->get($id, contain: ['Events', 'Packages']);
        $this->set(compact('eventpackage'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $eventpackage = $this->Eventpackages->newEmptyEntity();
        if ($this->request->is('post')) {
            $eventpackage = $this->Eventpackages->patchEntity($eventpackage, $this->request->getData());
            if ($this->Eventpackages->save($eventpackage)) {
                $this->Flash->success(__('The eventpackage has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The eventpackage could not be saved. Please, try again.'));
        }
        $events = $this->Eventpackages->Events->find('list', limit: 200)->all();
        $packages = $this->Eventpackages->Packages->find('list', limit: 200)->all();
        $this->set(compact('eventpackage', 'events', 'packages'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Eventpackage id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $eventpackage = $this->Eventpackages->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $eventpackage = $this->Eventpackages->patchEntity($eventpackage, $this->request->getData());
            if ($this->Eventpackages->save($eventpackage)) {
                $this->Flash->success(__('The eventpackage has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The eventpackage could not be saved. Please, try again.'));
        }
        $events = $this->Eventpackages->Events->find('list', limit: 200)->all();
        $packages = $this->Eventpackages->Packages->find('list', limit: 200)->all();
        $this->set(compact('eventpackage', 'events', 'packages'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Eventpackage id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $eventpackage = $this->Eventpackages->get($id);
        if ($this->Eventpackages->delete($eventpackage)) {
            $this->Flash->success(__('The eventpackage has been deleted.'));
        } else {
            $this->Flash->error(__('The eventpackage could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
