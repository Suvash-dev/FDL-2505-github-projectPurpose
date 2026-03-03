<?php 


$videoUrl = $_REQUEST['youtube_url'];

$sepertaed_url = explode('v=',$videoUrl);

// echo $videoUrl;



if (count($sepertaed_url) > 1){
   $id = end($sepertaed_url);
   $api = "https://img.youtube.com/vi/$id/maxresdefault.jpg";

   echo "<a href= '$api' download> <img src='$api'></a>";


} else{
    $sepertaed_url = explode('?si=',$videoUrl);
    $sepertaed_url_1stpart = $sepertaed_url[0];
    $sepertaed_url_final = explode('youtu.be/',$sepertaed_url_1stpart);
    $id = end($sepertaed_url_final);
    $api = "https://img.youtube.com/vi/$id/maxresdefault.jpg";

   echo "<a href= '$api' download> <img src='$api'></a>";

}





?>

<!-- anchor download attribute -->
 <!-- <a href="/images/myw3schoolsimage.jpg" download> -->

<!-- https://youtu.be/6PR6AihZYQI?si=I8zp2fGVx24rgF0_ -->
 <!-- https://www.youtube.com/watch?v=6PR6AihZYQI -->