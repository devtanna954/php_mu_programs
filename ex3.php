<?php
$a=20;
$b=20;
function test()
{
    echo "Hello";
    global $a,$b;
    $b=$a+$b;
}
test();
echo "<br>".$b;
?>