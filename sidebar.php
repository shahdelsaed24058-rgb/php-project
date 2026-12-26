        <!-- Sidebar -->
        <div class="col-12 col-md-3 col-lg-2 sidebar collapse d-md-block"
             id="sidebarMenu">

            <div class="logo">Learnify.</div>

            <a href="dashboard.php" class="<?php if ($active == 'dashboard') { echo 'active'; } ?>">
                Dashboard
            </a>

            <a href="manage-posts.php" class="<?php if ($active == 'posts') { echo 'active'; } ?>">
                Manage Posts
            </a>

            <a href="add-post.php" class="<?php if ($active == 'add-post') { echo 'active'; } ?>">
                Add New Post
            </a>

            <a href="categories.php" class="<?php if ($active == 'categories') { echo 'active'; } ?>">
                Categories
            </a>

            <a href="add-category.php" class="<?php if ($active == 'add-category') { echo 'active'; } ?>">
                Add Category
            </a>

            <a href="comments.php" class="<?php if ($active == 'comments') { echo 'active'; } ?>">
                Comments
            </a>

            <hr>

            <a href="../index.php" target="_blank">View Website</a>

        </div>
