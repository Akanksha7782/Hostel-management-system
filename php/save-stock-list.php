<?php
$data = file_get_contents("php://input");
file_put_contents("stock_data.json", $data);
echo "Stock list saved.";
?>
