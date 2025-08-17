<html>

<head>
    <?php include 'head.php' ?>
    <title>Add new post</title>
</head>

<body>
    <div class="main-div">
        <?php include 'aside.php' ?>
        <div class="new-post">
            <h2>Add New Post</h2>
            <form class="new-post-form" method="POST" action="" enctype="multipart/form-data">
                <label>
                    Title 
                    <input type="text" name="title" placeholder="Post title" required />
                </label>
                <label>
                    Content 
                    <textarea name="content" placeholder="Post content" minlength="10" rows="20" required></textarea>
                </label>
                <label>
                    Select Category 
                    <select name="category">
                        <option disabled selected>Select Category</option>
                        <option>Label 1</option>
                        <option>Label 2</option>
                        <option>Label 3</option>
                    </select>
                </label>
                <label>
                    Upload Photo 
                    <input type="file" name="photo" />
                </label>
                <label class='submit'>
                    <input type="submit" name="publish" value="Publish Post" />
                    <input type="submit" name="draft" value="Draft Post" />
                </label>
            </form>
            <div class="result">Draft saved or post published <span class="close"><i class="bi bi-x-lg"></i></span></div>
        </div>
    </div>
</body>

</html>