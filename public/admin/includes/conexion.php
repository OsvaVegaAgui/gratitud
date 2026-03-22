<?php
    $DB_HOST = 'localhost';
    $DB_NAME = 'gratitudms_db';
    $DB_USER = 'gratitudms_root';
    $DB_PASS = '@MSgratitud2023@';
    
           
	$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
	if (mysqli_connect_errno()) 
	{
	  printf("<h1 style='background-color:rgb(255,0,0); color:white; vertical-align:middle;'>Connect failed: %s\n </h1>", mysqli_connect_error());
	  return false;
	  //break;
	}
	return true;
?>