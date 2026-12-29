<?php
 $files = scandir('.');

 foreach($files as $file){
     if($file == '.' || $file == '..'){
         continue;
     }
     if(!is_dir($file)){
         $extension = pathinfo($file, PATHINFO_EXTENSION);
         echo "File Name: ". $file ." | ". "Extension: ". $extension . "\n";
     }
 }
