<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Eventpackage Controller
 *
 * @property \App\Model\Table\EventpackageTable $Eventpackage
 */
class EventpackageController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Eventpackage->find()
            ->contain(['Events', 'Packages']);
        $eventpackage = $this->paginate($query);

        $this->set(compact('eventpackage'));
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
        $eventpackage = $this->Eventpackage->get($id, contain: ['Events', 'Packages']);
        $this->set(compact('eventpackage'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $eventpackage = $this->Eventpackage->newEmptyEntity();
        if ($this->request->is('post')) {
            $eventpackage = $this->Eventpackage->patchEntity($eventpackage, $this->request->getData());
            if ($this->Eventpackage->save($eventpackage)) {
                $this->Flash->success(__('The eventpackage has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The eventpackage could not be saved. Please, try again.'));
        }
        $events = $this->Eventpackage->Events->find('list', limit: 200)->all();
        $packages = $this->Eventpackage->Packages->find('list', limit: 200)->all();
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
        $eventpackage = $this->Eventpackage->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $eventpackage = $this->Eventpackage->patchEntity($eventpackage, $this->request->getData());
            if ($this->Eventpackage->save($eventpackage)) {
                $this->Flash->success(__('The eventpackage has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The eventpackage could not be saved. Please, try again.'));
        }
        $events = $this->Eventpackage->Events->find('list', limit: 200)->all();
        $packages = $this->Eventpackage->Packages->find('list', limit: 200)->all();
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
        $eventpackage = $this->Eventpackage->get($id);
        if ($this->Eventpackage->delete($eventpackage)) {
            $this->Flash->success(__('The eventpackage has been deleted.'));
        } else {
            $this->Flash->error(__('The eventpackage could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
