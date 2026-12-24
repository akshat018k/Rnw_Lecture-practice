
<form method="GET">
    <table border="1">
        <caption>Triangle Area Task</caption>

        <tr>
            <td>Enter Base:</td>
            <td><input type="text" name="b"></td>
        </tr>

        <tr>
            <td>Enter Height:</td>
            <td><input type="text" name="h"></td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="submit"></td>
        </tr>
    </table>
</form>

<?php

if(isset($_GET['submit'])) {

    $b = !empty($_GET['b']) ? $_GET['b'] : 0;
    $h = !empty($_GET['h']) ? $_GET['h'] : 0;

    $Ans = ($b * $h) / 2;

    echo "5. &nbsp;";
    echo "Base = $b <br>";
    echo "Height = $h <br>";

    echo "&nbsp;&nbsp;&nbsp;&nbsp;Triangle Area: <br>";
    echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
    echo "($b * $h) / 2 = $Ans";

}

?>
