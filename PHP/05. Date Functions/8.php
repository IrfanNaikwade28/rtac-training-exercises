<?php
 $date1 = date_create("2022-01-01");
 $date2 = date_create("2022-04-10");

 $diff = date_diff($date1, $date2);

 echo date_interval_format($diff, "Total number of days: %a \n");
 echo date_interval_format($diff, "Total number of days: +%a \n");
 echo date_interval_format($diff, "Month: %m, days: %d \n");
