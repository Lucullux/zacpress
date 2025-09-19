<?php

class AdminPageController {
    public function index() {
        view('admin.dashboard');
    }

    public function pages() {

        $db = new Database();

        view('admin.view-pages', ['pages' => $db->retrieveAllPages(), 'title' => 'Pages']);
    }

    public function posts() {

        $db = new Database();

        view('admin.view-posts', ['posts' => $db->retrieveAllPosts(), 'title' => 'Posts']);
    }

    public function users() {

        $db = new Database();

        view('admin.view-users', ['users' => $db->retrieveAllUsers(), 'title' => 'Users']);
    }

    public function createPage() {
        view('admin.create-page', ['title' => 'Create Page']);
    }

    public function createPost() {
        view('admin.create-post', ['title' => 'Create Post']);
    }

    public function createUser() {
        view('admin.create-user', ['title' => 'Create User']);
    }

    public function create() {
        
        $db = new Database();

        $db->addPost('page', $_POST['title'], $_POST['content'], '/' . $_POST['slug']);

        redirect('/mission-control/pages');
    }

}