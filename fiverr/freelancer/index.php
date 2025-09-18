<?php require_once 'classloader.php'; ?>
<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

// If logged-in user is a client or an admin acting as a customer, redirect to client dashboard
if (!empty($_SESSION['is_client']) || (!empty($_SESSION['is_admin']) && $_SESSION['is_admin'])) {
  header("Location: ../client/index.php");
}
?>
<!doctype html>
  <html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
      body {
        font-family: "Arial";
      }
    </style>
  </head>
  <body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container-fluid">
      <div class="display-4 text-center">Hello there and welcome! <span class="text-success"><?php echo $_SESSION['username']; ?></span>. Add Proposal Here!</div>
      <div class="row">
        <div class="col-md-5">
          <div class="card mt-4 mb-4">
            <div class="card-body">
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="card-body">
                  <?php  
                  if (isset($_SESSION['message']) && isset($_SESSION['status'])) {

                    if ($_SESSION['status'] == "200") {
                      echo "<h1 style='color: green;'>{$_SESSION['message']}</h1>";
                    }

                    else {
                      echo "<h1 style='color: red;'>{$_SESSION['message']}</h1>"; 
                    }

                  }
                  unset($_SESSION['message']);
                  unset($_SESSION['status']);
                  ?>
                  <h1 class="mb-4 mt-4">Add Proposal Here!</h1>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Description</label>
                    <input type="text" class="form-control" name="description" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Minimum Price</label>
                    <input type="number" class="form-control" name="min_price" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Max Price</label>
                    <input type="number" class="form-control" name="max_price" required>
                  </div>
                  <div class="form-group">
                    <label>Category</label>
                    <select class="form-control" name="category_id" id="categorySelect">
                      <option value="">Select category</option>
                      <?php foreach ($categoryObj->getCategories() as $cat) { ?>
                        <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Subcategory</label>
                    <select class="form-control" name="subcategory_id" id="subcategorySelect">
                      <option value="">Select subcategory</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Image</label>
                    <input type="file" class="form-control" name="image" required>
                    <input type="submit" class="btn btn-primary float-right mt-4" name="insertNewProposalBtn">
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="col-md-7">
          <?php 
            if (isset($_GET['subcategory_id']) && $_GET['subcategory_id'] !== '') {
              $getProposals = $proposalObj->getProposalsBySubcategory((int)$_GET['subcategory_id']);
            } else if (isset($_GET['category_id']) && $_GET['category_id'] !== '') {
              $getProposals = $proposalObj->getProposalsByCategory((int)$_GET['category_id']);
            } else {
              $getProposals = $proposalObj->getProposals();
            }
          ?>
          <?php foreach ($getProposals as $proposal) { ?>
          <div class="card shadow mt-4 mb-4">
            <div class="card-body">
              <h2><a href="other_profile_view.php?user_id=<?php echo $proposal['user_id']; ?>"><?php echo $proposal['username']; ?></a></h2>
              <img src="<?php echo '../images/' . $proposal['image']; ?>" alt="">
              <?php if (!empty($proposal['category_name']) || !empty($proposal['subcategory_name'])) { ?>
                <p class="mt-2"><span class="badge badge-info"><?php echo htmlspecialchars($proposal['category_name'] ?? ''); ?></span>
                <?php if (!empty($proposal['subcategory_name'])) { ?>
                  <span class="badge badge-secondary"><?php echo htmlspecialchars($proposal['subcategory_name']); ?></span>
                <?php } ?></p>
              <?php } ?>
              <p class="mt-4"><i><?php echo $proposal['proposals_date_added']; ?></i></p>
              <p class="mt-2"><?php echo $proposal['description']; ?></p>
              <h4><i><?php echo number_format($proposal['min_price']) . " - " . number_format($proposal['max_price']); ?> PHP</i></h4>
              <div class="float-right">
                <a href="#">Check out services</a>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </body>
  <script>
    (function () {
      const catSel = document.getElementById('categorySelect');
      const subSel = document.getElementById('subcategorySelect');
      const subMap = {};
      <?php foreach ($categoryObj->getCategories() as $cat) { 
        $subs = $categoryObj->getSubcategoriesByCategory($cat['category_id']); ?>
        subMap["<?php echo $cat['category_id']; ?>"] = [
          <?php foreach ($subs as $s) { ?>
            { id: "<?php echo $s['subcategory_id']; ?>", name: "<?php echo htmlspecialchars($s['name']); ?>" },
          <?php } ?>
        ];
      <?php } ?>
      function renderSubs(id) {
        subSel.innerHTML = '<option value="">Select subcategory</option>';
        (subMap[id] || []).forEach(function (s) {
          var opt = document.createElement('option');
          opt.value = s.id; opt.textContent = s.name; subSel.appendChild(opt);
        });
      }
      if (catSel) {
        catSel.addEventListener('change', function(){ renderSubs(this.value); });
      }
    })();
  </script>
</html>