<?php

class HomeController {
    public function index() {
        view('welcome');
    }

    public function nopage() {
        view('nopage');
    }
}