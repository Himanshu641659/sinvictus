<?php

class AdminController extends Controller {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/admin/login');
        }

        $contacts = [];
        try {
            $db = Database::getInstance()->getConnection();
            if ($db) {
                $stmt = $db->query("SELECT * FROM contacts ORDER BY created_at DESC");
                $contacts = $stmt->fetchAll();
            }
        } catch (Exception $e) {
            error_log("AdminController index DB error: " . $e->getMessage());
        }

        // Fetch cases
        $cases = $this->getCasesFromJson();

        $this->view('admin/dashboard', ['contacts' => $contacts, 'cases' => $cases]);
    }

    public function login() {
        $this->view('admin/login');
    }

    public function authenticate() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        try {
            $db = Database::getInstance()->getConnection();
            if ($db) {
                $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password_hash'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $this->redirect('/admin');
                    return;
                }
            }
        } catch (Exception $e) {
            error_log("AdminController authenticate DB error: " . $e->getMessage());
        }

        $this->view('admin/login', ['error' => 'Invalid credentials']);
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        $this->redirect('/admin/login');
    }

    public function createCase() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) $this->redirect('/admin/login');
        $this->view('admin/cases/form');
    }

    public function storeCase() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) $this->redirect('/admin/login');

        // Handle file upload
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploadDir = __DIR__ . '/../../assets/images/';
            $fileName = basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = './assets/images/' . $fileName;
            }
        }

        $cases = $this->getCasesFromJson();
        $maxId = 0;
        foreach ($cases as $c) {
            if (isset($c['id']) && (int)$c['id'] > $maxId) {
                $maxId = (int)$c['id'];
            }
        }

        $newCase = [
            'id' => $maxId + 1,
            'client' => $_POST['client'] ?? '',
            'short_desc' => $_POST['short_desc'] ?? '',
            'image' => $imagePath,
            'challenge' => $_POST['challenge'] ?? '',
            'solution' => $_POST['solution'] ?? '',
            'impact' => $_POST['impact'] ?? '',
            'metric_label' => $_POST['metric_label'] ?? '',
            'metric_value' => (int)($_POST['metric_value'] ?? 0),
            'currency' => $_POST['currency'] ?? ''
        ];

        $cases[] = $newCase;
        $this->saveCasesToJson($cases);

        $this->redirect('/admin');
    }

    public function editCase() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) $this->redirect('/admin/login');
        
        $id = (int)($_GET['id'] ?? 0);
        $cases = $this->getCasesFromJson();
        $case = null;
        foreach ($cases as $c) {
            if ((int)($c['id'] ?? 0) === $id) {
                $case = $c;
                break;
            }
        }

        $this->view('admin/cases/form', ['case' => $case]);
    }

    public function updateCase() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) $this->redirect('/admin/login');

        $id = (int)($_POST['id'] ?? 0);
        
        // Handle file upload if new image
        $imagePath = $_POST['existing_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploadDir = __DIR__ . '/../../assets/images/';
            $fileName = basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = './assets/images/' . $fileName;
            }
        }

        $cases = $this->getCasesFromJson();
        foreach ($cases as &$c) {
            if ((int)($c['id'] ?? 0) === $id) {
                $c['client'] = $_POST['client'] ?? '';
                $c['short_desc'] = $_POST['short_desc'] ?? '';
                $c['image'] = $imagePath;
                $c['challenge'] = $_POST['challenge'] ?? '';
                $c['solution'] = $_POST['solution'] ?? '';
                $c['impact'] = $_POST['impact'] ?? '';
                $c['metric_label'] = $_POST['metric_label'] ?? '';
                $c['metric_value'] = (int)($_POST['metric_value'] ?? 0);
                $c['currency'] = $_POST['currency'] ?? '';
                break;
            }
        }
        unset($c);

        $this->saveCasesToJson($cases);

        $this->redirect('/admin');
    }

    public function deleteCase() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) $this->redirect('/admin/login');

        $id = (int)($_GET['id'] ?? 0);
        $cases = $this->getCasesFromJson();
        $cases = array_filter($cases, function($c) use ($id) {
            return (int)($c['id'] ?? 0) !== $id;
        });

        $this->saveCasesToJson($cases);

        $this->redirect('/admin');
    }

    private function getCasesFromJson() {
        $jsonPath = __DIR__ . '/../../cases.json';
        if (file_exists($jsonPath)) {
            $jsonData = file_get_contents($jsonPath);
            return json_decode($jsonData, true) ?? [];
        }
        return [];
    }

    private function saveCasesToJson($cases) {
        $jsonPath = __DIR__ . '/../../cases.json';
        file_put_contents($jsonPath, json_encode(array_values($cases), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
