<?php

class AdminUserController {
    public function create($data) {

        $db = new Database();

        $db->addUser($data['username'], $data['password']);

        redirect('/mission-control/users');

    }

}