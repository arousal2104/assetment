<?php
// print_r($_SERVER);
if (strpos($_SERVER['REQUEST_URI'], '/is/') !== false) {
  // print_r($_SERVER);
  $_SESSION['site_view'] = "is";
}
if (strpos($_SERVER['REQUEST_URI'], '/ac/') !== false) {
  // print_r($_SERVER);
  $_SESSION['site_view'] = "ac";
}
if (strpos($_SERVER['REQUEST_URI'], '/lending/') !== false) {
  // print_r($_SERVER);
  $_SESSION['site_view'] = "lending";
}
// $_SESSION['site_view'] = array();
// print_r($_SESSION);
