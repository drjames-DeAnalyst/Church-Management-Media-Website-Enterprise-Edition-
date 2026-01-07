<?php
$mysqli = new mysqli("localhost","root","","drweb_church");
if($mysqli->connect_error){
  die("DB Connection Failed");
}
session_start();