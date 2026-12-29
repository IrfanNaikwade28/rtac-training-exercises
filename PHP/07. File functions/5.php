<?php

if (!is_dir("uploads/")) {
    mkdir("uploads/", 0755, true);
}

file_put_contents('uploads/test.txt', 'Test for dir');
