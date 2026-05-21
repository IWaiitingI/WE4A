<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController extends Controller {

    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    /**
     * Affiche + traite le formulaire de connexion.
     */
    public function login(): void {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('index.php');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!empty($email) && !empty($password)) {
                $user = $this->userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id_user'];
                    $_SESSION['nom']     = $user['nom'];
                    $_SESSION['role']    = $user['role'];
                    $this->redirect('index.php');
                } else {
                    $error = "Email ou mot de passe incorrect.";
                }
            }
        }

        $this->render('layouts/auth', [
            'content' => 'auth/login',
            'error'   => $error,
        ]);
    }

    /**
     * Affiche + traite le formulaire d'inscription.
     */
    public function register(): void {
        $errors  = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = trim($_POST['firstName'] ?? '');
            $lastName  = trim($_POST['lastName'] ?? '');
            $email     = trim($_POST['email'] ?? '');
            $password  = $_POST['password'] ?? '';
            $confirm   = $_POST['confirmPassword'] ?? '';

            if (empty($firstName) || empty($lastName)) {
                $errors[] = "Le prénom et le nom sont obligatoires.";
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "L'adresse email n'est pas valide.";
            }
            if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password)
                || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
                $errors[] = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.";
            }
            if ($password !== $confirm) {
                $errors[] = "Les mots de passe ne correspondent pas.";
            }
            if (empty($errors) && $this->userModel->emailExists($email)) {
                $errors[] = "Cette adresse email est déjà utilisée.";
            }

            if (empty($errors)) {
                $nom = $firstName . ' ' . $lastName;
                $this->userModel->create($nom, $email, $password);
                $success = true;
            }
        }

        $this->render('layouts/auth', [
            'content' => 'auth/register',
            'errors'  => $errors,
            'success' => $success,
        ]);
    }

    /**
     * Déconnexion.
     */
    public function logout(): void {
        session_destroy();
        $this->redirect('index.php');
    }
}
