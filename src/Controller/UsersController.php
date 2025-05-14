<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\FrozenTime;
use Cake\Mailer\Mailer;
use Cake\Routing\Router;
use Cake\Utility\Security;


/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Initialize controller
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated(['login']);
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Users->find();
        $users = $this->paginate($query);

        $loggedInUser = $this->request->getAttribute('identity');
        $role = $loggedInUser ? $loggedInUser->role : null;
        if ($role !== 'super') {
            $this->Flash->error(__('Access restricted'));
            return $this->redirect(['action' => 'dashboard']);
        }

        $this->set(compact('users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $loggedInUser = $this->request->getAttribute('identity');
        $role = $loggedInUser ? $loggedInUser->role : null;
        if ($role !== 'super') {
            $this->Flash->error(__('Access restricted'));
            return $this->redirect(['action' => 'dashboard']);
        }

        $user = $this->Users->get($id, contain: []);
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $loggedInUser = $this->request->getAttribute('identity');
        $role = $loggedInUser ? $loggedInUser->role : null;
        if ($role !== 'super') {
            $this->Flash->error(__('Access restricted'));
            return $this->redirect(['action' => 'dashboard']);
        }

        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // ✅ Only update the password if a new one is provided
            if (empty($data['password'])) {
                unset($data['password'], $data['confirm_password']);
            }

            $user = $this->Users->patchEntity($user, $data, [
                'validate' => 'default'
            ]);

            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been updated.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The user could not be updated. Please try again.'));
        }

        // ✅ Unset the password to avoid prefill
        unset($user->password);

        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);

        $loggedInUser = $this->request->getAttribute('identity');
        $role = $loggedInUser ? $loggedInUser->role : null;
        if ($role !== 'super') {
            $this->Flash->error(__('Access restricted'));
            return $this->redirect(['action' => 'dashboard']);
        }

        if ($user->role === 'super') {
            $this->Flash->error(__('You cannot delete a Super User.'));
            return $this->redirect(['action' => 'dashboard']);
        }

        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }


    public function dashboard()
    {
        $user = $this->Authentication->getIdentity();
        $this->set(compact('user'));
    }



    /**
     * Login method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();
        if ($result && $result->isValid()) {
            $target = $this->Authentication->getLoginRedirect() ?? ['controller' => 'Users', 'action' => 'dashboard'];
            return $this->redirect($target);
        }

        if ($this->request->is('post')) {
            $this->Flash->error(__('Invalid username or password'));
        }
    }


    public function logout()
    {
        $this->Authentication->logout();
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }


    public function forgotPassword()
    {
        if ($this->request->is('post')) {
            $email = $this->request->getData('email');
            $user = $this->Users->find()->where(['email' => $email])->first();

            if ($user) {

                $token = bin2hex(Security::randomBytes(16));
                $expiry = FrozenTime::now() -> addHours(24);

                $user-> password_reset_token = $token;
                $user -> password_reset_expiry = $expiry;

                if($this->Users->save($user)){
                $resetLink = Router::url([
                    'controller' => 'Users',
                    'action' => 'resetPassword',
                    $token
                ], true);
            }

                $mailer = new Mailer('default');
                $mailer->setTo($user->email)
                    ->setEmailFormat('html')
                    ->setSubject('Reset Your Password');

                $mailer->viewBuilder()
                    ->disableAutoLayout()
                    ->setTemplate('reset_password')
                    ->setVars(['user' => $user, 'resetLink' => $resetLink]);

                // call deliver on the Mailer object
                $mailer->deliver();
            }

            // Message shown regardless of email validity
            $this->Flash->success(__('If the provided email address is associated with an account in our
            system, a password reset link has been sent.'));
            return $this->redirect(['action' => 'login']);
        }
    }





    public function resetPassword($token = null)
    {
        
        $user = $this->Users->find()
        ->where(['password_reset_token' => $token])
        ->first();

        if (!$user || FrozenTime::now() > $user->password_reset_expiry) {
            $this->Flash->error(__('Invalid reset link.'));
            return $this->redirect(['action' => 'login']);
        }

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $user->password_reset_token = null;
            $user->password_reset_expiry = null;

            if ($data['password'] !== $data['confirm_password']) {
                $this->Flash->error(__('Passwords do not match.'));
            } else {
                $user->password = $data['password'];
                if ($this->Users->save($user)) {
                    $this->Flash->success(__('Updated.'));
                    return $this->redirect(['action' => 'login']);
                }
                $this->Flash->error(__('Password update failed.'));
            }
        }

        $this->set(compact('user'));
    }




    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['login', 'logout', 'forgotPassword', 'resetPassword']);
    }

}
