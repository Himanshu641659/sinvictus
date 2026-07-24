<?php

class ContactController extends Controller {
    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $name = trim($_POST['name'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $project = trim($_POST['project'] ?? '');

        if ($name === '' || $contact === '' || $project === '') {
            $this->redirect('/?error=1#contact');
            return;
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
        $ref = $_SERVER['HTTP_REFERER'] ?? null;

        try {
            $db = Database::getInstance()->getConnection();
            if ($db) {
                $stmt = $db->prepare("INSERT INTO contacts (name, contact, project, referrer, ip, ua) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $contact, $project, $ref, $ip, $ua]);
                $this->redirect('/?submitted=1#contact');
                return;
            }
        } catch (Exception $e) {
            error_log("Contact submission DB error: " . $e->getMessage());
        }

        $this->redirect('/?error=1#contact');
    }
}
