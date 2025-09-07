<?php
require_once __DIR__ . '/../Models/User.php';

class UserController {
    private $model;
    public function __construct() {
        $this->model = new User();
    }

    public function index() {
        echo json_encode($this->model->all());
    }

    public function show($id) {
        $user = $this->model->find($id);
        echo json_encode($user ?: ["error"=>"User not found"]);
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $this->model->create($data);
        echo json_encode(["message"=>"User created", "id"=>$id]);
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        $this->model->update($id,$data);
        echo json_encode(["message"=>"User updated"]);
    }

    public function destroy($id) {
        $this->model->delete($id);
        echo json_encode(["message"=>"User deleted"]);
    }
}
