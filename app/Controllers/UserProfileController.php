<?php
require_once __DIR__ . '/../Models/UserProfile.php';

class UserProfileController {
    private $model;
    public function __construct() {
        $this->model = new UserProfile();
    }

    
    public function index() {
        echo json_encode($this->model->all());
    }

     
    public function show($id) {
        $profile = $this->model->find($id);
        echo json_encode($profile ?: ["error" => "Profile not found"]);
    }

     
    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!empty($data['user_id'])) {
            $this->model->create($data);
            echo json_encode(["message" => "Profile created"]);
        } else {
            echo json_encode(["error" => "user_id is required"]);
        }
    }

     
    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);

        if ($id) {
            $this->model->update($id, $data);
            echo json_encode(["message" => "Profile updated"]);
        } else {
            echo json_encode(["error" => "Profile ID required"]);
        }
    }

   
    public function destroy($id) {
        if ($id) {
            $this->model->delete($id);
            echo json_encode(["message" => "Profile deleted"]);
        } else {
            echo json_encode(["error" => "Profile ID required"]);
        }
    }
}
