<pre>
    <?php
    $a=10;
    $b=5;

    $add = $a + $b;
    $sub = $a - $b;
    $mul = $a * $b;
    $div = $a / $b;
    $mod = $a % $b;

    echo "Arithmetic Operators : " . "<br><br>";
    echo "Addition : " . $add . "<br>";

    echo "Substraction : " . $sub . "<br>";

    echo "Multiplication : " . $mul . "<br>";

    echo "Division : " . $div . "<br>";

    echo "Modulo : " . $mod . "<br><br>";

    $x=20;
    $y=10;
    $x+=$y;

    echo "Assignment Operators : ". "<br><br>";
    echo "x += y : ".$x."<br>"."<br>";

    $p = 10;
    $q = 20;

    echo "Comparision Operators : <br><br>";
    echo "Equal to (p == q) : ".($p == $q)."<br>";
    echo "Not Equal to (p != q) : ".($p != $q)."<br>";
    echo "(p > q) : ".($p > $q)."<br>";
    echo "(p < q) : ".($p < $q)."<br>";
    echo "(p >= q) : ".($p >= $q)."<br>";
    echo "(p <= q) : ".($p <= $q)."<br><br>";

    $bool1=true;
    $bool2=false;

    echo "Logical Operators"."<br><br>";
    echo "And".($bool1 && $bool2)."<br>";
    echo "Or".($bool1 || $bool2)."<br>";
    echo "Not".(!$bool1)."<br><br>";

    $num = 5;

    echo "Increament and Decreament Operators"."<br><br>";
    echo "Initial Value ".$num."<br>";
    $num++;
    echo "After Increament Value ".$num."<br>";
    $num--;
    echo "After Decreament Value ".$num."<br>";

?>
</pre>