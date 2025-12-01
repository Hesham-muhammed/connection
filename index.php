<?php
include('connection.php');
//prepare
//execute
//fetch
//print
// crud operation create , read ,update , delete

$page = 'All';
if (isset($_GET['message'])) {
    $page = $_GET['message'];
}

if ($page == 'All') {
    $statement = $connect->prepare("SELECT * FROM customers ");
    $statement->execute();
    $result = $statement->fetchAll();

    foreach ($result as $item) {
        echo "<h4>" . $item['customer_id'] . "</h4>";
        echo "<h4>" . $item['name'] . "</h4>";
        echo "<h4>" . $item['email'] . "</h4>";
        echo "<a href= 'index.php?message=show&userId=".$item['customer_id']."'> show </a>";
        echo "&nbsp;";
        echo "&nbsp;";
        echo "<a href= 'index.php?message=delete&userId=".$item['customer_id']."'> delete </a>";
        
        echo "<hr>";
    }

}elseif ($page == 'show') {
    if(isset($_GET['userId'])){
        $Id = $_GET['userId'];
    }
    $statement = $connect->prepare("SELECT * FROM customers WHERE customer_id=?") ;
    $statement-> execute(array($Id));
    $result = $statement->fetch();
            echo "<h4>" . $result['customer_id'] . "</h4>";
            echo "<h4>" . $result['name'] . "</h4>";
            echo "<h4>" . $result['email'] . "</h4>";
            echo "<h4>" . $result['password'] . "</h4>";
            echo "<h4>".$result['city']."</h4>";
            echo "<a href='index.php?message=All'>Back home</a>" ;

        


}elseif($page=="delete"){
    if(isset($_GET['userId'])){
        $Id = $_GET['userId'];
    }

    $statement = $connect ->prepare("DELETE FROM customers WHERE customer_id=?");
    $statement->execute(array($Id));
    header("Location:index.php");
}
?>