<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
}
?>

<h2>Enquiry Form</h2>

<form method="post">
<input type="text" name="name" placeholder="Your Name" required><br>
<textarea name="msg" placeholder="Your Message"></textarea><br>
<button type="submit">Submit</button>
</form>

<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    echo "<h3>Submitted Successfully!</h3>";
    echo "Name: ".$_POST['name']."<br>";
    echo "Message: ".$_POST['msg'];
}
?>