
<form method="GET">
    <table border="1">
        <caption>Rectangle Area Task</caption>

        <tr>
            <td>Enter Length:</td>
            <td><input type="text" name="l"></td>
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

    $l = !empty($_GET['l']) ? $_GET['l'] : 0;
    $h = !empty($_GET['h']) ? $_GET['h'] : 0;

    $Ans = $l * $h;

    echo "4. &nbsp;";
    echo "Length = $l <br>";
    echo "Height = $h <br>";

    echo "&nbsp;&nbsp;&nbsp;&nbsp;Rectangle Area: <br>";
    echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
    echo "$l * $h = $Ans";

}

?>
