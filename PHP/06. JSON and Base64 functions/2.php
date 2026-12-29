<?php
 $json_str = '{"Peter":65,"Harry":80,"John":78,"Clark":90}';

 $res = json_decode($json_str);
 print_r($res);
