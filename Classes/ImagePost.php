<?php
include_once '../Classes/Post.php';

class ImagePost extends Post {
    public function getContent() {
        return "<img src='" . parent::getContent() . "' />";
    }
}
?>
