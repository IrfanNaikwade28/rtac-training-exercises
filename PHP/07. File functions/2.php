<?php
if(!is_dir("yourfoldername/files/")){
    mkdir("yourfoldername/files/", 0755, true);
}
file_put_contents(
    "yourfoldername/files/file.txt",
    "File handling is an important part of any web application. You often need to open and process a file for different tasks.",
);
