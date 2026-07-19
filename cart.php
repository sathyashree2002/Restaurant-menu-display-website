<?php
session_start();
include 'db.php';

// Remove Item
if(isset($_GET['remove'])){
    $id = intval($_GET['remove']);
    foreach($_SESSION['cart'] as $key => $item){
        if($item['id'] == $id){ unset($_SESSION['cart'][$key]); }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Update Qty
if(isset($_GET['update_qty'])){
    $id = intval($_GET['id']);
    $action = $_GET['update_qty'];
    foreach($_SESSION['cart'] as &$item){
        if($item['id'] == $id){
            if($action=='plus') $item['qty']++;
            if($action=='minus' && $item['qty']>1) $item['qty']--;
            break;
        }
    }
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Cart</title>
<link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container p-4 bg-white shadow rounded">
<h3><i class="fa fa-shopping-cart"></i> My Cart</h3><hr>

<?php if(empty($_SESSION['cart'])){ ?>
<div class="alert alert-info">Cart is Empty!</div>
<a href="index.php" class="btn btn-primary">Back to Menu</a>
<?php } else { ?>

<table class="table table-bordered text-center">
<tr class="table-dark">
<th>Item</th><th>Price</th><th>Qty</th><th>Total</th><th>Action</th>
</tr>

<?php
$grand = 0;
foreach($_SESSION['cart'] as $c){
$sum = $c['price']*$c['qty'];
$grand += $sum;
?>
<tr>
<td><?= $c['name'] ?></td>
<td>₹<?= $c['price'] ?></td>
<td>
<a href="?update_qty=minus&id=<?= $c['id'] ?>" class="btn btn-danger btn-sm">-</a>
<?= $c['qty'] ?>
<a href="?update_qty=plus&id=<?= $c['id'] ?>" class="btn btn-success btn-sm">+</a>
</td>
<td>₹<?= $sum ?></td>
<td><a href="?remove=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Remove</a></td>
</tr>
<?php } ?>
</table>

<h4 class="text-end">Grand Total: ₹<?= $grand ?></h4>
<a href="index.php" class="btn btn-secondary">Back</a>
<a href="#" class="btn btn-success float-end"><i class="fa fa-money-bill"></i> Checkout</a>
<?php } ?>
</div>

</body>
</html>
