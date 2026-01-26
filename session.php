<?php
session_set_cookie_params([
"httponly"=>true,
"samesite"=>"Lax" //get request can access but no post request. (need to be on same tab)

]);
session_start();
?>