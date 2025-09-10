<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  
?>
<?php include 'includes/navbar.php'; ?>

<div class="max-w-4xl mx-auto">
  <h2 class="text-2xl font-semibold text-primary text-center mb-6">Welcome, <?php echo $_SESSION['username']; ?>!</h2>
  <p class="text-center text-gray-600 mb-10">Here you can post a new article as an admin and view all active articles.</p>

  <div class="bg-white p-8 rounded-2xl shadow-md mb-10">
    <h3 class="text-xl font-semibold text-primary mb-6">Create New Admin Post</h3>
    <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
      <div class="mb-4">
        <label for="title" class="block text-gray-700 font-semibold mb-2">Title</label>
        <input type="text" id="title" name="title" placeholder="Article Title" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
      </div>
      <div class="mb-4">
        <label for="description" class="block text-gray-700 font-semibold mb-2">Content</label>
        <textarea id="description" name="description" placeholder="Write your message as an admin..." rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
      </div>
      <div class="mb-4">
        <label for="image" class="block text-gray-700 font-semibold mb-2">Image</label>
        <input type="file" id="image" name="image" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
      </div>
      <button type="submit" name="insertAdminArticleBtn" class="w-full bg-primary text-white px-5 py-3 rounded-lg font-semibold text-sm hover:bg-blue-700">Post Article</button>
    </form>
  </div>

  <h3 class="text-xl font-semibold text-primary mb-6">All Articles</h3>
  <div class="space-y-6">
    <?php 
      $articleObj = new Article();
      $articles = $articleObj->getActiveArticles(); 
    ?>
    <?php if (!empty($articles)): ?>
      <?php foreach ($articles as $article): ?>
        <div class="bg-white border border-gray-200 rounded-2xl shadow-md">
          <?php if (!empty($article['image_path'])): ?>
            <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" alt="Article Image" class="rounded-t-2xl w-full h-48 object-cover">
          <?php endif; ?>
          <div class="p-6">
            <h3 class="text-lg font-semibold text-primary"><?php echo htmlspecialchars($article['title']); ?></h3>
            <div class="flex items-center gap-2 text-sm text-gray-500 mt-2 mb-4">
              <span><?php echo htmlspecialchars($article['username']); ?></span>
              <span>&bull;</span>
              <span><?php echo date("F j, Y", strtotime($article['created_at'])); ?></span>
              <?php if ($article['is_admin'] == 1): ?>
                <span class="bg-accent text-primary px-2 py-1 rounded-full text-xs font-semibold">Admin Post</span>
              <?php endif; ?>
            </div>
            <p class="text-gray-700">
              <?php echo nl2br(htmlspecialchars($article['content'])); ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-gray-500">No articles found.</p>
    <?php endif; ?>
  </div>
</div>

</main>
<footer class="bg-primary text-white text-center py-4 mt-auto">
  <p>&copy; <?php echo date("Y"); ?> School Publication. All Rights Reserved.</p>
</footer>
</body>
</html>
