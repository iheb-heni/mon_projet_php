<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\User;
use App\Helpers\Security;
use App\Helpers\Logger;
use Exception;

class UserController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    public function login()
    {
        if ($this->isPost()) {
            $this->validateCsrfToken();

            $email = $this->getPost('email');
            $password = $this->getPost('password');

            // Basic validation
            if (empty($email) || empty($password)) {
                $this->logger->warning('Tentative de connexion avec champs vides');
                $_SESSION['flash'] = ["message" => "Veuillez remplir tous les champs", "type" => "error"];
            } else {
                $user = User::authenticate($email, $password);

                if ($user) {
                    $_SESSION['user_id'] = $user->id;
                    $_SESSION['user_email'] = $user->email;
                    $_SESSION['user_role'] = $user->role ?? 'user';

                    $this->logger->info('Connexion réussie', ['user_id' => $user->id]);
                    $_SESSION['flash'] = ["message" => "Connexion réussie !", "type" => "success"];
                    $this->redirect('dashboard');
                    return;
                } else {
                    $this->logger->warning('Échec de connexion', ['email' => $email]);
                    $_SESSION['flash'] = ["message" => "Email ou mot de passe incorrect", "type" => "error"];
                }
            }
        }

        $data = [
            'title' => "Connexion",
            'csrf_token' => $this->generateCsrfToken()
        ];

        $this->view('auth/login', $data);
    }

    public function register()
    {
        if ($this->isPost()) {
            $this->validateCsrfToken();

            $email = $this->getPost('email');
            $password = $this->getPost('password');
            $confirm_password = $this->getPost('confirm_password');

            try {
                // Validation
                if (empty($email) || empty($password) || empty($confirm_password)) {
                    throw new Exception("Veuillez remplir tous les champs");
                }

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new Exception("Adresse email invalide");
                }

                if (!Security::validatePassword($password)) {
                    throw new Exception("Le mot de passe ne respecte pas les critères de sécurité");
                }

                if ($password !== $confirm_password) {
                    throw new Exception("Les mots de passe ne correspondent pas");
                }

                $user = new User();
                $user->email = $email;
                $user->setPassword($password);
                $user->created_at = date('Y-m-d H:i:s');
                $user->role = 'user';
                $user->active = 1;

                if ($user->save()) {
                    $this->logger->info('Nouvel utilisateur inscrit', ['email' => $email]);
                    $_SESSION['flash'] = ["message" => "Inscription réussie ! Vous pouvez maintenant vous connecter.", "type" => "success"];
                    $this->redirect('login');
                    return;
                } else {
                    // Save failed silently; log and inform the user
                    $this->logger->error('Échec insertion utilisateur', ['email' => $email]);
                    $_SESSION['flash'] = ["message" => "Erreur lors de l'inscription, veuillez réessayer ou contacter l'administrateur.", "type" => "error"];
                }
            } catch (Exception $e) {
                $this->logger->warning('Échec inscription', ['error' => $e->getMessage()]);
                $_SESSION['flash'] = ["message" => $e->getMessage(), "type" => "error"];
            }
        }

        $data = [
            'title' => "Inscription",
            'csrf_token' => $this->generateCsrfToken()
        ];

        $this->view('auth/register', $data);
    }

    public function logout()
    {
        $userId = $this->getCurrentUserId();
        $this->logger->info('Déconnexion utilisateur', ['user_id' => $userId]);

        session_destroy();
        $this->redirect('');
    }

    public function dashboard()
    {
        $this->requireLogin();

        $userId = $this->getCurrentUserId();
        $user = User::find($userId);

        if (!$user) {
            $this->logger->error('Utilisateur non trouvé', ['user_id' => $userId]);
            session_destroy();
            $this->redirect('/login');
            return;
        }

        $data = [
            'title' => "Tableau de bord",
            'user' => $user,
            'csrf_token' => $this->generateCsrfToken()
        ];

        $this->view('dashboard', $data);
    }

    public function updateProfile()
    {
        $this->requireLogin();

        if ($this->isPost()) {
            $this->validateCsrfToken();

            $userId = $this->getCurrentUserId();
            $user = User::find($userId);

            if (!$user) {
                $_SESSION['flash'] = ["message" => "Utilisateur non trouvé", "type" => "error"];
                $this->redirect('/login');
                return;
            }

            try {
                $data = [
                    'email' => $this->getPost('email')
                ];

                if ($user->updateProfile($data)) {
                    $this->logger->info('Profil mis à jour', ['user_id' => $userId]);
                    $_SESSION['flash'] = ["message" => "Profil mis à jour avec succès", "type" => "success"];
                } else {
                    throw new Exception("Erreur lors de la mise à jour du profil");
                }
            } catch (Exception $e) {
                $this->logger->error('Erreur mise à jour profil', [
                    'user_id' => $userId,
                    'error' => $e->getMessage()
                ]);
                $_SESSION['flash'] = ["message" => $e->getMessage(), "type" => "error"];
            }
        }

        $this->redirect('/dashboard');
    }
}