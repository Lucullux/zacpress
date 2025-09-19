<?php

class PageController {
    public function show($slug) {

        $db = new Database();

        $post = $db->retrievePage( "/{$slug['slug']}" );
        // die(var_dump($post));
        view('view-page', ['title' => $post['title'], 'content' => $post['content']]);
    }

}