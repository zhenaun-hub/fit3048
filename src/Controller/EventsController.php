<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Events Controller
 *
 * @property \App\Model\Table\EventsTable $Events
 */
class EventsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Events->find();
        $events = $this->paginate($query);

        $this->set(compact('events'));
    }

    /**
     * View method
     *
     * @param string|null $id Event id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $event = $this->Events->get($id);
        $this->set(compact('event'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $event = $this->Events->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
            $uploadedFile = $data['image'] ?? null;
            if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                $originalName = $uploadedFile->getClientFilename();
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);

                $mimeType = $uploadedFile->getClientMediaType();
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];

                if (!in_array($ext, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
                    $this->Flash->error(__('Invalid image format. Only JPG, PNG, and GIF files are allowed.'));
                    return $this->redirect($this->request->getRequestTarget());
                }

                $filename = uniqid('event_') . '.' . $ext;

                $dir = WWW_ROOT . 'img' . DS . 'events';
                if (!file_exists($dir)) {
                    mkdir($dir, 0775, true);
                }

                $targetPath = $dir . DS . $filename;
                $uploadedFile->moveTo($targetPath);

                $data['image'] = $filename; // replace uploaded file in data
            } else {
                unset($data['image']); // no image uploaded
            }

            $event = $this->Events->patchEntity($event, $data);

            if ($this->Events->save($event)) {
                $this->Flash->success(__('The event has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The event could not be saved. Please try again.'));
        }

        $this->set(compact('event'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Event id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $event = $this->Events->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
            $uploadedFile = $data['image'] ?? null;
            if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                $originalName = $uploadedFile->getClientFilename();
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);

                $mimeType = $uploadedFile->getClientMediaType();
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];

                if (!in_array($ext, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
                    $this->Flash->error(__('Invalid image format. Only JPG, PNG, and GIF files are allowed.'));
                    return $this->redirect($this->request->getRequestTarget());
                }

                $filename = uniqid('event_') . '.' . $ext;

                $dir = WWW_ROOT . 'img' . DS . 'events';
                if (!file_exists($dir)) {
                    mkdir($dir, 0775, true);
                }

                $targetPath = $dir . DS . $filename;
                $uploadedFile->moveTo($targetPath);

                $data['image'] = $filename; // replace uploaded file
            } else {
                unset($data['image']); // if no new image uploaded, don't overwrite
            }

            $event = $this->Events->patchEntity($event, $data);

            if ($this->Events->save($event)) {
                $this->Flash->success(__('The event has been updated.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The event could not be updated. Please try again.'));
        }

        $this->set(compact('event'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Event id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        try {
            $event = $this->Events->get($id);

            if ($this->Events->delete($event)) {
                $this->Flash->success(__('The event has been successfully deleted.'));
            } else {
                $this->Flash->error(__('The event could not be deleted. Please try again.'));
            }

        } catch (\Exception $e) {
            $this->Flash->error(__('Error occurred: {0}', $e->getMessage()));
        }

        return $this->redirect(['action' => 'index']);
    }
}
