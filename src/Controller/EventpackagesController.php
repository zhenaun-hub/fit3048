<?php
declare(strict_types=1);

namespace App\Controller;
use App\Controller\AppController;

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

    public function manage($packageId)
    {
        $this->loadModel('Packages');
        $this->loadModel('Events');
        $this->loadModel('Eventpackages');

        $package = $this->Packages->get($packageId);
        $events = $this->Events->find('list', ['keyField' => 'id', 'valueField' => 'event_type'])->toArray();

        $existingLinks = $this->Eventpackages
            ->find()
            ->where(['package_id' => $packageId])
            ->all()
            ->combine('event_id', fn($row) => $row)
            ->toArray();

        if ($this->request->is(['post', 'put'])) {
            $submitted = $this->request->getData('events');

            // Delete all current assignments for this package
            $this->Eventpackages->deleteAll(['package_id' => $packageId]);

            foreach ($submitted as $eventId => $eventData) {
                if (!empty($eventData['assigned']) && is_numeric($eventId)) {
                    $entity = $this->Eventpackages->newEntity([
                        'event_id' => (int)$eventId,
                        'package_id' => (int)$packageId,
                        'price' => (float)($eventData['price'] ?? 0),
                    ]);
                    if (!$this->Eventpackages->save($entity)) {
                        $this->Flash->error("Failed to save event ID $eventId");
                    }
                }
            }

            $this->Flash->success('Event assignments updated.');
            return $this->redirect(['controller' => 'Packages', 'action' => 'index']);
        }

        $this->set(compact('package', 'events', 'existingLinks'));
    }


}
