<?php

namespace App;

return [
    ...require './src/Artist/router.php',
    ...require './src/Exhibition/router.php',
    ...require './src/Media/router.php',
    ...require './src/Pages/router.php',
    ...require './src/Shop/router.php',
    ...require './src/User/router.php',
];