<?php



   
   if (isset($id)) {
   
       echo "<h1>Patient ID: " . htmlspecialchars($id) . "</h1>";
   } else {
       echo "<h1>No Patient ID provided.</h1>";
   }

?>