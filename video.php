<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Video Gallery</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/video.css">
  <script src="js/video.js"></script>
</head>
<body class="video-page">
<header>
  <img src="images/HumberLogoBG.jpg" class="profile-img">
  <nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="calculator.html">Calculator</a></li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">Media +</a>
            <ul class="submenu">
                <li><a href="audio.html">Audio</a></li>
                <li><a href="gallery/gallery.html">Gallery</a></li>
				<li><a href="smplayer.php">Music Player</a></li>
                <li><a href="video.php">Video</a></li>
                <li><a href="filemgr.php">Files</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#" class="dropdown-toggle">Effects +</a>
            <ul class="submenu">
                <li><a href="ripple/ripple.html">Ripple</a></li>
            </ul>
        </li>
    </ul>
</nav>
</header>

<!-- (A) CLOSE FULLSCREEN VIDEO -->
<div id="vClose" onclick="vplay.toggle(false)">X</div>

<!-- (B) VIDEO GALLERY -->
<main>
  <div class="gallery"><?php
    // (B1) GET VIDEO FILES FROM VIDEOS FOLDER
    $dir = __DIR__ . DIRECTORY_SEPARATOR . "videos" . DIRECTORY_SEPARATOR;
    $vid = glob("$dir*.{webm,mp4,ogg}", GLOB_BRACE);

    // (B2) OUTPUT VIDEOS
    if (count($vid) > 0) { foreach ($vid as $v) {
      $file = basename($v);
      $caption = substr($file, 0, strrpos($file, "."));
      printf("<div class='vWrap'>
        <video src='videos/%s'></video>
        <div class='vCaption'>%s</div>
      </div>", rawurlencode($file), $caption);
    }}
  ?></div>
</main>

<footer>
  &copy; Copyright Alikhan Serikzhan, 2024
</footer>

<script src="js/deopdown.js"></script>
</body>
</html>
