<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Controller\Controller;


/**
 * Packages Controller
 *
 * @property \App\Model\Table\PackagesTable $Packages
 */
class PackagesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $packages = $this->Packages->find()
            ->contain(['Events'])
            ->all();

        $this->set(compact('packages'));
    }

    /**
     * View method
     *
     * @param string|null $id Package id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $package = $this->Packages->get($id, [
            'contain' => ['Events']
        ]);

        $this->set(compact('package'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $package = $this->Packages->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Handle image upload
            /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
            $uploadedFile = $data['image'] ?? null;
            if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                $originalName = $uploadedFile->getClientFilename();
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                $filename = uniqid('package_') . '.' . $ext;

                $dir = WWW_ROOT . 'img' . DS . 'packages';
                if (!file_exists($dir)) {
                    mkdir($dir, 0775, true);
                }

                $targetPath = $dir . DS . $filename;
                $uploadedFile->moveTo($targetPath);

                $data['image'] = $filename;
            } else {
                unset($data['image']);
            }

            $package = $this->Packages->patchEntity($package, $data);

            if ($this->Packages->save($package)) {
                $this->Flash->success(__('The package has been created.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The package could not be saved. Please try again.'));
        }

        $this->set(compact('package'));
    }

    public function edit($id = null)
    {
        $package = $this->Packages->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // Handle image upload
            /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
            $uploadedFile = $data['image'] ?? null;
            if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                $originalName = $uploadedFile->getClientFilename();
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                $filename = uniqid('package_') . '.' . $ext;

                $dir = WWW_ROOT . 'img' . DS . 'packages';
                if (!file_exists($dir)) {
                    mkdir($dir, 0775, true);
                }

                $uploadedFile->moveTo($dir . DS . $filename);
                $data['image'] = $filename;
            } else {
                unset($data['image']); // keep existing image if none uploaded
            }

            $package = $this->Packages->patchEntity($package, $data);

            if ($this->Packages->save($package)) {
                $this->Flash->success(__('The package has been updated.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The package could not be updated. Please try again.'));
        }

        $this->set(compact('package'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Package id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $package = $this->Packages->get($id);

        if ($this->Packages->delete($package)) {
            $this->Flash->success(__('Package deleted.'));
        } else {
            $this->Flash->error(__('Package could not be deleted.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function manageEvents($id)
    {
        $package = $this->Packages->get($id, [
            'contain' => ['Events']
        ]);

        // Use the associations directly
        $allEvents = $this->Packages->Events->find('list', [
            'keyField' => 'id',
            'valueField' => 'event_type'
        ])->toArray();

        $existingLinks = [];
        $results = $this->Packages->EventPackages
            ->find()
            ->where(['package_id' => $id])
            ->all();

        foreach ($results as $link) {
            $existingLinks[$link->event_id] = $link;
        }

        if ($this->request->is(['post', 'put'])) {
            $submitted = $this->request->getData('events');

            debug($submitted);

            // Remove all existing links for this package
            $this->Packages->EventPackages->deleteAll(['package_id' => $id]);

            foreach ($submitted as $eventId => $eventData) {
                if (!empty($eventData['assigned']) && is_numeric($eventId)) {
                    $entity = $this->Packages->EventPackages->newEntity([
                        'event_id' => (int)$eventId,
                        'package_id' => (int)$id,
                        'price' => $eventData['price'] ?? 0
                    ]);
                    if (!$this->Packages->EventPackages->save($entity)) {
                        $this->Flash->error('Failed to save event assignment for Event ID: ' . $eventId);
                    }
                }
            }

            $this->Flash->success('Event assignments updated.');
            return $this->redirect(['action' => 'index']);
        }


        $this->set(compact('package', 'allEvents', 'existingLinks'));
    }



}
