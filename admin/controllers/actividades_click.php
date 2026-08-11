<?php
include_once('../models/ActividadesClick.php');
if (isset($_POST['opcn'])) {
  $res =   ActividadesClick::update($_POST);
  echo json_encode($res);
}
