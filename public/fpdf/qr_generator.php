<?php
include "./phpqrcode/lib/full/qrlib.php";

QRcode::png($_GET['code']);


?>