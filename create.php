<?php
require 'Database.php';
require 'Blog.php';

$database = new Database();
$db = $database->connect();
$blog = new Blog($db);
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];

    // Handle image upload
    $image = $_FILES['image'];
    $image_name = basename($image['name']);
    $target_dir = "uploads/";
    $target_file = $target_dir . $image_name;
    $image_upload_ok = true;
    
    // Check if image file is an actual image
    $check = getimagesize($image["tmp_name"]);
    if($check === false) {
        $message = "File is not an image.";
        $image_upload_ok = false;
    }
    
    // Check file size
    if ($image["size"] > 5000000) {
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
        if (move_uploaded_file($image["tmp_name"], $target_file)) {
            if ($blog->createPost($title, $content, $category, $image_name)) {
                $message = "Post created successfully!";
                header("Location: index.php");
                exit();
            } else {
                $message = "Error creating post.";
            }
        } else {
            $message = "Sorry, there was an error uploading your file.";
        }
    }
}

$categories = $blog->getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Create New Post</h1>
        <a href="index.php" class="btn btn-secondary mb-3">Back to Blog</a>
        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="create.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Upload Image</label>
                <input type="file" class="form-control" id="image" name="image" required>
            </div>
            <button type="submit" class="btn btn-success">Create Post</button>
        </form>
    </div>
</body>
</html>