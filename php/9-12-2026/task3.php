
<form method="GET">
    <table border="1">
        <caption>Circle Area Task</caption>

        <tr>
            <td>Enter Radius:</td>
            <td><input type="text" name="r"></td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="submit"></td>
        </tr>
    </table>
</form>

<?php

if(isset($_GET['submit'])) {

    $r = !empty($_GET['r']) ? $_GET['r'] : 0;
    $pi = 3.14;

    $circle = $pi * $r * $r;
    $circumference = 2 * $pi * $r;

    echo "3. &nbsp;";
    echo "r = $r <br>";

    echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;a. Circle Area: <br>';
    echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
    echo $pi . ' * ' . $r . ' * ' . $r . ' = ' . $circle . '<br><br>';

    echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;b. Circle Circumference: <br>';
    echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
    echo '2 * ' . $pi . ' * ' . $r . ' = ' . $circumference;
}

?>
