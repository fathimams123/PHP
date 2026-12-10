<?php

$indianPlayers=array("MS Dhoni","Sachin Tedulker","Virat Kohli","Ravindra Jadeja","Mohammed Shami");

echo "<table border='1'>
	<tr>
		<th>SL NO</th>
		<th>Player Name</th>
	</tr>
     ";
     
$i=1;
foreach($indianPlayers as $Players)
{

 echo "
 	<tr>
 	
 		<td>$i</td>
 		<td>$Players</td>
 	
 	
 	</tr>
      ";
      
      $i++;

}

echo "</table>";

?>
