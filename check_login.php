<?php


// echo"<pre>";print_r($_SESSION);echo"</pre>";


if (!$_SESSION['user_id']) {
    header("location: login.php");
}