<!DOCTYPE html>
<html>
<head>
<title>
Order a product
</title>
</head>
<style>
table{background-color:#e5a8c5;
border-radius:90px;
}

body{
background-color:#f0d3e9;

font-size:15px;
}
h1{
color:#74429f;
font-family:freestyle script;
text-align:center;
font-size:90px;}
table{margin:auto;}
</style>
<body>
<?php 
session_start();


$logged_in=isset($_SESSION['email']) ;

$cxn = mysqli_connect("sql107.infinityfree.com","if0_41921562","LIF5ukcZI7GijT","if0_41921562_XXX");

$product_id = $_GET['product_id'];
$query      = "SELECT * FROM product_info WHERE product_id = '$product_id'";
$result     = mysqli_query($cxn, $query);
$product    = mysqli_fetch_array($result);

$product_name = $product['product_name'];
$unit_price   = $product['unit_price'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if(!$logged_in){
            echo " You have to be logged in to be able to order any product. ";
            echo "<a href='login.php'>Click here to log in </a>";
        }else{

    $email   = $_SESSION['email'];
    $query2  = "SELECT id FROM customer_info WHERE email = '$email'";
    $result2 = mysqli_query($cxn, $query2);
    $ligne   = mysqli_fetch_array($result2);
    $cust_id = $ligne['id'];

   
    $colors    = $_POST['color'];
    $color_str = "";
    foreach ($colors as $value) {
        $color_str = $color_str . $value . " ";
    }

    $quantity = $_POST['quantity'];

   
    $query3  = "INSERT INTO order_info (customer_id, color, quantity, product_name, unit_price) VALUES ('$cust_id', '$color_str', '$quantity', '$product_name', '$unit_price')";
    $result3 = mysqli_query($cxn, $query3);

    if ($result3) {
        echo "Order placed successfully! <br> "; 
        echo "click";
        echo "<a href='index.html'> here </a>";
        echo "to go back to the main page";


    }  }  }
?>
<h1>Order a product</h1>
<form action="command_produit1.php?product_id=<?php echo $product_id;?>" method="POST" onsubmit ="return Validation_order();">

<table width="100%">
<tr>
<th rowspan="7"><img src="IMG01.png" width="30%" height="60%" alt="Product image will be displayed here"></th>
</tr>
<tr>
<td>Product</td>
<td><?php echo $product_name; ?></td>
</tr>

<tr>
<td>unit_price

</td>
<td><?php echo $unit_price; ?></td>
</tr>
<tr>
<td>Select color</td>
<td>
<input type="checkbox" name ="color[]" value = "black"> Black <br>
<input type="checkbox" name ="color[]" value = "white"> White
<input type="checkbox" name ="color[]" value = "red"> Red <br>
<input type="checkbox" name ="color[]" value = "blue"> Blue 
<input type="checkbox" name ="color[]" value = "pink"> Pink <br>
<input type="checkbox" name ="color[]" value = "purple"> Purple 
</td>
</tr>
<tr>
<td>Quantity</td>
<td>
<select name ="quantity" id="quantity">
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
<option value="6">6</option>
</select>
</td>
</tr>
<tr>
    <td colspan = "1" id ="orderError" style ="color :#990000; text-align:center;"></td>
</tr>    
<th colspan="2"> 
<input type="submit" value="buy now" ></th>

</table>
</form>
</body>
<script>
    function Validation_order(){
var colorInput =document.getElementsByName("color[]");
var quantity = document.getElementById("quantity").value;
var orderError =document.getElementById("orderError");
var colorList ="";
for (var i=0 ; i<colorInput.length; i++){
    if (colorInput[i].checked){
        colorList =colorList + colorInput[i].value + " " ;
    }
}
if (colorList ==""){
    orderError.innerHTML = "Please pick at least one color ";
    return false;
}
if (confirm("Please confirm your choices : \n" +
    "Color (s): "+ colorList + "\n"+
    "quantity: "+ quantity +"\n" ) == false )
     { return false ;}
return true ;
    }
</script>
</body>
</html>
