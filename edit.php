<?php
require 'Database.php';
require 'Blog.php';

$database = new Database();
$db = $database->connect();
$blog = new Blog($db);
$message = '';

if (isset($_GET['id'])) {
    $postId = $_GET['id'];
    $post = $blog->getPostById($postId);
    if (!$post) {
        header("Location: index.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $postId = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $currentImage = $_POST['current_image'];
    $newImage = $_FILES['image'];
    $image_name = $currentImage;
    $image_upload_ok = true;

    if ($newImage['error'] == UPLOAD_ERR_OK) {
        // New image uploaded, handle it
        $target_dir = "uploads/";
        $image_name = basename($newImage['name']);
        $target_file = $target_dir . $image_name;
        
        // Check if image file is an actual image
        $check = getimagesize($newImage["tmp_name"]);
        if($check === false) {
            $message = "File is not an image.";
            $image_upload_ok = false;
        }
        
        // Check file size
        if ($newImage["size"] > 5000000) {
            $message = "Sorry, your file is too large.";
            $image_upload_ok = false;
        }
        
        // Allow certain file formats
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
            $message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $image_upload_ok = false;
        }
        
        if ($image_upload_ok) {
            if (move_uploaded_file($newImage["tmp_name"], $target_file)) {
                // Delete old image if it exists and is not the new one
                if ($currentImage && $currentImage != $image_name && file_exists($target_dir . $currentImage)) {
                    unlink($target_dir . $currentImage);
                }
            } else {
                $message = "Sorry, there was an error uploading your new file.";
                $image_upload_ok = false;
            }
        }
    }
    
    if ($image_upload_ok) {
        if ($blog->updatePost($postId, $title, $content, $category, $image_name)) {
            $message = "Post updated successfully!";
            header("Location: index.php");
            exit();
        } else {
            $message = "Error updating post.";
        }
    }
    
    $post = $blog->getPostById($postId);
}

$categories = $blog->getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Edit Post</h1>
        <a href="index.php" class="btn btn-secondary mb-3">Back to Blog</a>
        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if (isset($post)): ?>
        <form action="edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
            <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($post['image']); ?>">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content" rows="5" required><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $post['category']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">New Image (Optional)</label>
                <input type="file" class="form-control" id="image" name="image">
                <small class="form-text text-muted">Current Image: <?php echo htmlspecialchars($post['image']); ?></small>
            </div>
            <button type="submit" class="btn btn-success">Update Post</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>