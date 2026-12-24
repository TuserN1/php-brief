<? 
try{
 $con = mysqli_connect("database","iot_user","iot_password","iot_platform");

 }catch(Exception $e){
    //  Check connection
     echo "Failed to connect to MySQL: " . $e->getMessage();
     exit();
     }
     
 $Query = "SELECT *,Locations.Name AS local,Devices.Name AS device FROM Devices JOIN Locations ON Locations.id=LocationId ";
 $result = mysqli_query($con, $Query);
 $devices=mysqli_fetch_all($result,MYSQLI_ASSOC);



 




?>