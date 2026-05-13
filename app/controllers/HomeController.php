<?php
require_once APP_ROOT . '/core/Controller.php';
require_once APP_ROOT . '/app/models/Project.php';
require_once APP_ROOT . '/app/models/User.php';

/**
 * HomeController
 * Landing page publik
 */
class HomeController extends Controller
{
    public function index(): void
    {
        $projectModel = new Project();
        $stats        = $projectModel->getStats();
        $featured     = $projectModel->getMarketplace([], 1);

        $this->render('landing/index', [
            'title'    => APP_NAME . ' - Platform Micro-Experience & Virtual Internship',
            'stats'    => $stats,
            'featured' => array_slice($featured, 0, 6),
            'user'     => $this->getCurrentUser(),
        ]);
    }
}
