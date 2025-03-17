<?php
    include '../classes/User.php';
    include '../classes/Post.php';
    include '../Classes/Admin.php';
    include '../Classes/Guest.php';
    include '../Classes/ImagePost.php';
    include '../Classes/VideoPost.php';

    $userObj = new User();
    $adminObj = new Admin();
    $guestObj = new Guest();

    $userObj->setUserDta(1,'John Doe','john@example.com');
    $adminObj->setUserDta(2,'Jane Admin','admin@example.com');
    $guestObj->setUserDta(3,'Jane Guest','guest@example.com');

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna</title>

<style>
</style>
</head>
<body>
    <h2>Daftar Pengguna</h2>

    <p><?php echo $userObj->getName();?>    <?php echo $userObj->getEmail();?></p>
    <p><?php echo $adminObj->getName();?>    <?php echo $adminObj->getEmail();?></p>
    <p><?php echo $guestObj->getName();?>    <?php echo $guestObj->getEmail();?></p>


    <?php
    $postObj = new Post;
    $posts = $postObj->getPostsByUser(1);

    while ($postRow = $posts->fetch_assoc()){
        $postObj->setPostData($postRow['id'],$postRow['user_id'],$postRow['title'],$postRow['content']);
        echo "<strong>{$postObj->getTitle()}</strong>: {$postObj->getContent()}<br>";
    }
    ?>
    <h3>Postingan Khusus:</h3>
    <?php
    $imagePost = new ImagePost();
    $imagePost->setPostData(1, 1, 'Image Post', '../img/post1.jpg');
    $videoPost = new VideoPost();
    $videoPost->setPostData(2, 1, 'Video Post', '../videos/post1.mp4');
    ?>

    <p><?php echo $imagePost->getTitle(); ?>: <?php echo $imagePost->getContent(); ?></p>
    <p><?php echo $videoPost->getTitle(); ?>: <?php echo $videoPost->getContent(); ?></p>

</body>
</html>
