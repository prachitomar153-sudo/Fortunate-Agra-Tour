<?Php
$mysql_hostname = "localhost";
$mysql_user = "u782886354_fortunate";
$mysql_password = "Fortunate#001";
$mysql_database = "u782886354_fortunate";
$con= mysqli_connect($mysql_hostname, $mysql_user, $mysql_password);
  if(! $con ){
            die('Could not connect: ' . mysqli_error());
         }
        
   mysqli_select_db($con,$mysql_database);
?>