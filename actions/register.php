<?php
  include "../classes/User.php";

  // create an object of the User class
  $user = new User;

  // call the method
  $user->store($_POST);
?>