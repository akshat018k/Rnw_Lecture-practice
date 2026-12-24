<form>
    <table border="1">
        <tr>
            <td>Enter value a: </td>
            <td><input type="text" name="a"></td>
        </tr>

        <tr>
            <td>Enter value b: </td>
            <td><input type="text" name="b"></td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="submit"></td>
        </tr>
    </table>
</form>

<?php

if(!empty($_GET['submit'])){

    $a = !empty($_GET['a'])?$_GET['a']:0;
    $b = !empty($_GET['b'])?$_GET['b']:0;
    $Ans = $a * $a + ( 2 * $a * $b ) + $b * $b;

    echo "Sum of Two Value: $Ans";
}
?>