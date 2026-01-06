<?php

if(file_exists("/workshop1/bootstrap.txt")){
    $content = file_get_contents("/workshop1/bootstrap.txt") ? : "No Content Found";
} else {
    $content = "File not found.";
}

echo "<h2>Hello!</h2>";
echo "<p> $content </p>";
?>
