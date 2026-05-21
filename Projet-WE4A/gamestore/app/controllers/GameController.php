<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/GameModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/ReviewModel.php';
require_once __DIR__ . '/../models/PlatformModel.php';

class GameController extends Controller {

    private GameModel    $gameModel;
    private CategoryModel $categoryModel;
    private ReviewModel  $reviewModel;
    private PlatformModel $platformModel;

    public function __construct() {
        $this->gameModel     = new GameModel();
        $this->categoryModel = new CategoryModel();
        $this->reviewModel   = new ReviewModel();
        $this->platformModel = new PlatformModel();
    }

    /**
     * Page d'accueil / liste des jeux (avec filtres).
     */
    public function index(): void {
        $filters = [
            'platform' => $_GET['platform'] ?? null,
            'category' => $_GET['category'] ?? 0,
            'search'   => $_GET['search'] ?? '',
            'sort'     => $_GET['sort'] ?? 'news',
        ];

        $games      = $this->gameModel->getAll($filters);
        $categories = $this->categoryModel->getAll();

        $this->render('layouts/main', [
            'content'    => 'game/index',
            'games'      => $games,
            'categories' => $categories,
            'filters'    => $filters,
        ]);
    }

    /**
     * Fragment AJAX : renvoie uniquement les cartes de jeux.
     */
    public function ajaxGames(): void {
        $filters = [
            'platform' => $_GET['platform'] ?? null,
            'category' => $_GET['category'] ?? 0,
            'search'   => $_GET['search'] ?? '',
            'sort'     => $_GET['sort'] ?? 'news',
        ];
        $games = $this->gameModel->getAll($filters);
        $this->render('game/cards', ['games' => $games]);
    }

    /**
     * Page de détail d'un jeu.
     */
    public function detail(): void {
        $id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $jeu = $this->gameModel->getById($id);

        if (!$jeu) {
            $this->redirect('index.php');
        }

        $plateformes  = $this->gameModel->getPlatforms($id);
        $avis         = $this->reviewModel->getByGame($id);
        $noteMoyenne  = $jeu['note'] ? round($jeu['note'], 1) : null;
        $avisError    = null;

        // Traitement du formulaire d'avis
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_avis'])) {
            if (!isset($_SESSION['user_id'])) {
                $avisError = "Vous devez être connecté pour laisser un avis.";
            } else {
                $commentaire = trim($_POST['commentaire'] ?? '');
                $note        = (int)($_POST['note'] ?? 0);

                if (empty($commentaire)) {
                    $avisError = "Le commentaire ne peut pas être vide.";
                } elseif ($note < 1 || $note > 5) {
                    $avisError = "La note doit être entre 1 et 5.";
                } elseif ($this->reviewModel->userAlreadyReviewed($_SESSION['user_id'], $id)) {
                    $avisError = "Vous avez déjà laissé un avis pour ce jeu.";
                } else {
                    $this->reviewModel->create($_SESSION['user_id'], $id, $commentaire, $note);
                    $this->redirect("game-detail.php?id=$id");
                }
            }
        }

        $this->render('layouts/main', [
            'content'     => 'game/detail',
            'jeu'         => $jeu,
            'plateformes' => $plateformes,
            'avis'        => $avis,
            'noteMoyenne' => $noteMoyenne,
            'avisError'   => $avisError,
        ]);
    }
}
