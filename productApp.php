<?php


 include_once ("product_class.php");

// save
if (isset($_POST['btn_Name'])) {
    $name=$_POST['name'];
    $description=$_POST['description'];
    $price=$_POST['price'];
    $offer_price=$_POST['offer_price'];
    $product = new Product("",$name, $description,  $price, $offer_price);
    $ad_P= $product->save();

    if ($ad_P) {
        echo $ad_p;
       unset ($_POST ['name']);
       unset ($_POST ['description']);
       unset ($_POST ['price']);
       unset ($_POST ['offer_price']);
    }

}



if(isset($_GET['id'])){
    $id= $_GET['id'];
    Product::delete($id);
  }

$find=null;
if (isset($_GET['HR'])) {
  $id= $_GET ['HR'];
  $find=Product::find($id);
}





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<H1>product Table</H1>
<a href="productApp.php">ADD New Product</a>
<?php
echo Product::getall();
?>

<?php if(is_null($find)){ ?>
    <h1>Add Product table</h1>
    <form action="" method="POST">
        <label for=name>Product Name</label>
        <input type="text" name="name" id="name"><br><br>

        <label for="description">Description</label>
       <input type="text" name="description" id="description"><br><br>

       <label for="price">Price</label>
       <input type="number" name="price" id="price" ><br><br>


    <label for="offer_price">Offer_price</label>
    <input type="number" name="offer_price" id="offer_price">

    <input type="submit" name="btn_Name" >



    </form>



<?php
}else{

?>




    <h1>Update Product table</h1>
    <form action="" method="POST">
        <label for=name>Product Name</label>
        <input type="text" name="name" id="name" value="<?php echo $find['name']?>"><br><br>

        <label for="description">Description</label>
       <input type="text" name="description" id="description" value="<?php echo $find['description']?>"><br><br>

       <label for="price">Price</label>
       <input type="number" name="price" id="price" value="<?php echo $find['price']?>"><br><br>


    <label for="offer_price">Offer_price</label>
    <input type="number" name="offer_price" id="offer_price" value="<?php echo $find['offer_price']?>">

    <input type="submit" name="btn_Name" >



    </form>

    <?php
}
    ?>
</body>
</html>


