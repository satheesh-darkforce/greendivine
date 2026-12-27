<?php
// /lp/ itself is not a page: stops the web server from listing the landing pages in this folder.
http_response_code(404);
header('X-Robots-Tag: noindex');
echo 'Not found';
