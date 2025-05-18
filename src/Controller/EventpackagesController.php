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
        $Packages = $this->fetchTable('Packages');
        $Events = $this->fetchTable('Events');
        $Eventpackages = $this->fetchTable('Eventpackages');

        $package = $Packages->get($packageId);
        $events = $Events->find('list', ['keyField' => 'id', 'valueField' => 'event_type'])->toArray();

        $existingLinks = $Eventpackages
            ->find()
            ->where(['package_id' => $packageId])
            ->all()
            ->combine('event_id', fn($row) => $row)
            ->toArray();

        if ($this->request->is(['post', 'put'])) {
            $submitted = $this->request->getData('events');

            foreach ($events as $eventId => $eventName) {
                $eventData = $submitted[$eventId] ?? [];
                $assigned = !empty($eventData['assigned']);
                $existing = $existingLinks[$eventId] ?? null;

                if ($assigned) {
                    // Create or update
                    $entity = $existing ? $Eventpackages->patchEntity($existing, []) : $Eventpackages->newEntity([]);

                    $entity->event_id = (int)$eventId;
                    $entity->package_id = (int)$packageId;
                    $entity->price = (float)($eventData['price'] ?? 0);
                    $entity->extra_price = (float)($eventData['extra_price'] ?? 0);

                    // Handle image
                    $uploadedFile = $eventData['image'] ?? null;
                    if ($uploadedFile instanceof \Psr\Http\Message\UploadedFileInterface && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                        $originalName = $uploadedFile->getClientFilename();
                        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                        $mimeType = $uploadedFile->getClientMediaType();

                        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];

                        if (!in_array($ext, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
                            $this->Flash->error("Invalid image format for event \"$eventName\". Only JPG, PNG, and GIF allowed.");
                            continue; // skip this one and go to next event
                        }

                        $filename = uniqid('eventpkg_') . '.' . $ext;
                        $dir = WWW_ROOT . 'img' . DS . 'eventpackages';
                        if (!file_exists($dir)) {
                            mkdir($dir, 0775, true);
                        }

                        $uploadedFile->moveTo($dir . DS . $filename);
                        $entity->image = $filename;
                    }
                    elseif ($existing && !empty($existing->image)) {
                        $entity->image = $existing->image; // Retain old image
                    }

                    if (!$Eventpackages->save($entity)) {
                        $this->Flash->error("Failed to save event ID $eventId");
                    }

                } elseif ($existing) {
                    // Unchecked but exists → delete
                    $Eventpackages->delete($existing);
                }
            }

            $this->Flash->success('Event assignments updated successfully.');
            return $this->redirect(['controller' => 'Packages', 'action' => 'index']);
        }

        $this->set(compact('package', 'events', 'existingLinks'));
    }


}
