<?php
require 'Database.php';
require 'Blog.php';

$database = new Database();
$db = $database->connect();
$blog = new Blog($db);

if (isset($_GET['id'])) {
    $postId = $_GET['id'];

    // Get the post to find the image file to delete
    $post = $blog->getPostById($postId);
    if ($post) {
        $image_file = 'uploads/' . $post['image'];
        // Delete the post from the database
        if ($blog->deletePost($postId)) {
            // Delete the image file from the server
            if (file_exists($image_file)) {
                unlink($image_file);
            }
        }
    }
}
header("Location: index.php");
exit();
?>