<nav class="navbar navbar-expand-lg navbar-dark p-4" style="background-color: #023E8A;">
  <a class="navbar-brand" href="index.php">Client Panel</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Categories</a>
        <div class="dropdown-menu" aria-labelledby="categoriesDropdown">
          <a class="dropdown-item" href="index.php">All</a>
          <div class="dropdown-divider"></div>
          <?php foreach ($categoryObj->getCategories() as $cat) { ?>
            <a class="dropdown-item" href="index.php?category_id=<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></a>
            <?php $subs = $categoryObj->getSubcategoriesByCategory($cat['category_id']); if (!empty($subs)) { ?>
              <div class="dropdown-item-text pl-4">
                <?php foreach ($subs as $sub) { ?>
                  <div><a class="dropdown-item" href="index.php?subcategory_id=<?php echo $sub['subcategory_id']; ?>">- <?php echo htmlspecialchars($sub['name']); ?></a></div>
                <?php } ?>
              </div>
              <div class="dropdown-divider"></div>
            <?php } ?>
          <?php } ?>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="project_offers_submitted.php">Project Offers Submitted </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile</a>
      </li>
      <?php if ($userObj->isAdmin()) { ?>
      <li class="nav-item">
        <a class="nav-link" href="index.php#add-category">Add Category</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php#add-subcategory">Add Subcategory</a>
      </li>
      <?php } ?>
      <li class="nav-item">
        <a class="nav-link" href="core/handleForms.php?logoutUserBtn=1">Logout</a>
      </li>
    </ul>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
