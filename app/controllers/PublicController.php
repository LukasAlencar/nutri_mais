<?php

require_once __DIR__ . '/../../admin/db.php';
require_once __DIR__ . '/../models/SectionModel.php';

class PublicController {
    private $model;

    public function __construct(mysqli $conn) {
        $this->model = new SectionModel($conn);
    }

    public function index(): array {
        $data = [];
        $data['hero']     = $this->model->getHero();
        $data['about']    = $this->model->getAbout();
        $data['features'] = $this->model->getFeatures();
        $data['pricing']  = $this->model->getPricing();
        $data['faq']      = $this->model->getFaq();

        $data = $this->normalizeImagePaths($data);

        return $data;
    }

    private function normalizeImagePaths(array $data): array {
        $prefix = '';

        $maybePrefix = function($path) use ($prefix) {
            if (empty($path)) return $path;
            if (strpos($path, $prefix) === 0 || preg_match('#^https?://#', $path)) return $path;
            return $prefix . ltrim($path, '/');
        };

        if (!empty($data['hero']['image'])) {
            $data['hero']['image'] = $maybePrefix($data['hero']['image']);
        }
        if (!empty($data['about']['image'])) {
            $data['about']['image'] = $maybePrefix($data['about']['image']);
        }
        foreach ($data['features'] as &$f) {
            if (!empty($f['image'])) $f['image'] = $maybePrefix($f['image']);
        }
        foreach ($data['pricing'] as &$p) {
            if (!empty($p['image'])) $p['image'] = $maybePrefix($p['image']);
        }
        foreach ($data['faq'] as &$q) {
            if (!empty($q['image'])) $q['image'] = $maybePrefix($q['image']);
        }

        return $data;
    }
}

if (php_sapi_name() !== 'cli' && basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    $controller = new PublicController($conn);
    echo '<pre>'; print_r($controller->index()); echo '</pre>';
}
