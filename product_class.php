<?php
include_once "db_config.php";


class Product{

    public $id;
    public $name;
    public $description;
    public $price;
    public $offer_price;

    public function __construct($id, $name, $description, $price, $offer_price)
    {
        $this->id=$id;
        $this->name=$name;
        $this->description=$description;
        $this->price=$price;
        $this->offer_price=$offer_price;
    }


public function save(){
   global $db;
   $save= $db->query("insert into Products (name, description, price, offer_price) VALUES ('$this->name', '$this->description', '$this->price', '$this->offer_price')");
     if($save){
         return "Data Saved Successfully";
      
     }

}

public static function delete($id){
    global $db;
    $delete=$db->query("delete from Products where id=$id");
     if($delete){
         return ("Data delete successfully");
     }
}




     

public function update(){
    global $db;
    $update=$db->query("update products set name='$this->name', description='$this->description', price='$this->price', offer_price='$this->offer_price' where id=$this->id " );
    if($update){
         return ("Update successfully");
     }
}

public static function find($id){
    global $db;
     $data= $db->query("select * from products where id=$id");
   
     $product = $data->fetch_assoc();
        if(count($product)){
          return $product;
        }
    }

// public static function getall(){
public static function getall(){
  global $db;
  $data =$db-> query("select * from products");
  $html ="<table border=1 cellpadding=3 cellspacing=0>";
  $html.= "<tr>
            <th> ID</th>
            <th> Name</th>
            <th> description</th>
            <th> price</th>
            <th>offer_price</th>
            <th> Action</th>
  
  
  </tr>";

    while( $row = $data->fetch_object()){
     $html.="<tr>
        <td>{$row->id}</td>
        <td>{$row->name}</td>
        <td>{$row->description}</td>
        <td>{$row->price}</td>
        <td>{$row->offer_price}</td>
            <td><button> <a href='productApp.php?HR={$row->id}'>Edit</a></button>  <button> <a href='productApp.php?id={$row->id}'>Delete</a></button> </td>
     </tr>";
  }
   $html.= "</table>";
    return  $html;
}

// }



}


// $pro1= new Product(4,"Jackfruit","Fruits", 20, 17);
//  echo $pro1->save();


// echo Product::delete(1);
// $pro1= new Product(4,"Jackfruit","Fruits", 20, 17);
// $pro1->update();



//echo Product::getall()








?>