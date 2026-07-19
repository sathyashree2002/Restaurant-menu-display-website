<?php

session_start();
include 'db.php';

// Initialize Cart
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = array();

// Add to cart
if(isset($_POST['add_to_cart'])){
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    
    $found = false;
    foreach($_SESSION['cart'] as &$item){
        if($item['id'] == $id){
            $item['qty']++;
            $found = true;
            break;
        }
    }
    if(!$found){
        $_SESSION['cart'][] = ['id'=>$id,'name'=>$name,'price'=>$price,'qty'=>1];
    }
    header("Location:index.php?".(isset($_GET['subcat'])? "subcat=".$_GET['subcat']:""));
    exit;
}

// Update Qty
if(isset($_POST['update_qty'])){
    $id = intval($_POST['id']);
    $action = $_POST['action'];
    foreach($_SESSION['cart'] as &$item){
        if($item['id'] == $id){
            if($action == 'plus'){ $item['qty']++; }
            if($action == 'minus' && $item['qty']>1){ $item['qty']--; }
            break;
        }
    }
    header("Location:index.php?".(isset($_GET['subcat'])? "subcat=".$_GET['subcat']:""));
    exit;
}

// Load Categories
$categories = $conn->query("SELECT DISTINCT category FROM menu_items");

// Load Items
$sub_category = '';
$items = [];
if(isset($_GET['subcat'])){
    $sub_category = $_GET['subcat'];
    $items = $conn->query("SELECT * FROM menu_items WHERE sub_category='$sub_category'");
}
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<title>Restaurant Menu</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark custom-nav fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">🍽️ Green Palette</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
      <li class="nav-item">
   <button class="nav-link cart-nav-btn" onclick="toggleCart()">
      🛒 Cart (<?= count($_SESSION['cart']) ?>)
   </button>
</li>

        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#menuitems">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#reviews">Reviews</a></li>
      </ul>
    </div>
  </div>
</nav>


<!-- Banner -->

<section class="hero">
  <div class="hero-content">
    <h1>Welcome to Green Palette Restaurant</h1>
    <p>Fresh Ingredients • Delicious Taste • Memorable Experience</p>
    <p>Where Colors Meet Flavors</p>
    <a href="#menuitems" class="btn btn-warning btn-lg">Order Now</a>
  </div>
</section>
<section class="container my-5 text-center">
  <h2>Our Restaurant Ambience</h2>
  <p>Enjoy peaceful dining with a beautiful interior environment and hygienic kitchen.</p>
  <img src="images/interior.jpg" class="img-fluid rounded shadow mt-3" style="max-height:450px;">
</section>


<!-- Floating Cart -->

<div class="cart-box" id="cartBox">

    <h6><i class="fa fa-shopping-cart"></i> Cart (<?= count($_SESSION['cart']) ?>)</h6>
    <?php if(!empty($_SESSION['cart'])){ $total=0; ?>
    <table class="table table-sm text-center">
    <?php foreach($_SESSION['cart'] as $c){ $total += $c['price']*$c['qty']; ?>
        <tr>
            <td><?= $c['name'] ?></td>
            <td>
                <form method="post" class="d-inline">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <input type="hidden" name="action" value="minus">
                    <button name="update_qty" class="btn btn-danger btn-sm qty-btn">-</button>
                </form>
                <?= $c['qty'] ?>
                <form method="post" class="d-inline">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <input type="hidden" name="action" value="plus">
                    <button name="update_qty" class="btn btn-success btn-sm qty-btn">+</button>
                </form>
            </td>
            <td>₹<?= $c['price']*$c['qty'] ?></td>
        </tr>
    <?php } ?>
    </table>
    <div class="fw-bold text-end">Total: ₹<?= $total ?></div>
    <a href="cart.php" class="btn btn-primary btn-sm w-100 mt-2">View Cart</a>
    <?php } else { echo "<small>No items yet</small>"; } ?>
</div>

<!-- Categories -->
<h4>Categories</h4>
<?php while($cat=$categories->fetch_assoc()){ ?>
    <a href="?cat=<?= urlencode($cat['category']) ?>" class="btn btn-primary btn-sm"><?= $cat['category'] ?></a>
<?php } ?>
<hr>
<?php
// Subcategories
if(isset($_GET['cat'])){
    $cat = $_GET['cat'];
    $subcats = $conn->query("SELECT DISTINCT sub_category FROM menu_items WHERE category='$cat'");
    echo "<h5>Subcategories</h5>";
    while($sub=$subcats->fetch_assoc()){
        echo '<a href="?subcat='.urlencode($sub['sub_category']).'" class="btn btn-secondary btn-sm">'.$sub['sub_category'].'</a> ';
    }
    echo "<hr>";
}
?>


<?php if($sub_category && !empty($items)) { ?>
    

    <h2 id="menuitems" class="text-center mt-5 mb-4">Our Delicious Menu</h2>
    <div class="container"><div class="row">
<?php while($i=$items->fetch_assoc()){ ?>
<div class="col-md-3">
    <div class="item-box">
        <h6><?= $i['name'] ?></h6>
        <p class="price">₹<?= $i['price'] ?></p>
        <form method="post">
            <input type="hidden" name="add_to_cart" value="1">
            <input type="hidden" name="id" value="<?= $i['id'] ?>">
            <input type="hidden" name="name" value="<?= $i['name'] ?>">
            <input type="hidden" name="price" value="<?= $i['price'] ?>">
            <button type="submit" class="btn addcart-btn w-100">Add to Cart</button><br>

    
        </form>
    </div>
</div>
<?php } ?>
</div></div>
<?php } ?>
<!-- Items -->
<section id="services" class="services text-center">
  <h2>Our Services</h2>
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <i class="fa fa-truck fa-3x"></i>
        <h4>Fast Delivery</h4>
        <p>Get food delivered to your home within 30 minutes.</p>
      </div>
      <div class="col-md-4">
        <i class="fa fa-utensils fa-3x"></i>
        <h4>Dine In</h4>
        <p>Enjoy a peaceful dining experience with family.</p>
      </div>
      <div class="col-md-4">
        <i class="fa fa-birthday-cake fa-3x"></i>
        <h4>Party Orders</h4>
        <p>We accept birthday & event catering orders.</p>
      </div>
    </div>
  </div>
</section><br><br>
<section id="about" class="container my-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="images/chef.jpg" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-6">
      <h2>Our Master Chef</h2>
      <p>
      Our restaurant is led by Chef Arjun Rao, a 5-star experienced chef with 15 years of culinary expertise.
      We combine traditional recipes with modern cooking techniques to bring you unforgettable flavors.
      </p>
      <p>
      We believe food is not just eating — it's an emotion.
      </p>
    </div>
  </div>
</section><br>
<section id="reviews" class="reviews">
  <h2 class="text-center">Customer Reviews</h2>
  <div class="container">
    <div class="review-card">
      ⭐⭐⭐⭐⭐ Amazing taste and fast service! — Priya
    </div>
    <div class="review-card">
      ⭐⭐⭐⭐⭐ Best pasta I ever had! — Rahul
    </div>
    <div class="review-card">
      ⭐⭐⭐⭐ Very hygienic and affordable — Sneha
    </div>
    <div class="review-card">
      ⭐⭐⭐⭐⭐ Very hygienic and affordable — Anushka
    </div>
  </div>
</section>


<script>
function toggleCart(){
   var cart=document.getElementById("cartBox");
   if(cart.style.display==="none") cart.style.display="block";
   else cart.style.display="none";
}
</script>
<footer class="footer">
  <div class="container text-center">
    <h4>Green Palette Restaurant</h4>
    <p>Open: 10 AM - 11 PM</p>
    <p>Contact: +91 98765 43210</p>
    <p>Email: greenpalette@gmail.com</p>
    <p>© 2026 All Rights Reserved</p>
  </div>
</footer>
<script>
if(window.location.href.includes("subcat=")){
   window.location.hash="menuitems";
}
</script>

</body>
</html>
