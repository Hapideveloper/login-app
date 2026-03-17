<?php
if(in_array("https", stream_get_wrappers())){
    echo "HTTPS wrapper is enabled!";
} else {
    echo "HTTPS wrapper is NOT enabled!";
}
?>