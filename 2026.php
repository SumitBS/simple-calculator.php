<!DOCTYPE html>
<html>
<head>
    <title>PHP Calculator</title>
</head>
<body>

<h2>Simple Calculator </h2>

<form method="post">
    Number 1:
    <input type="number" name="num1" required><br><br>

    Number 2:
    <input type="number" name="num2" required><br><br>

    Operation:
    <select name="operation">
        <option value="add">Addition</option>
        <option value="sub">Subtraction</option>
        <option value="mul">Multiplication</option>
        <option value="div">Division</option>
    </select><br><br>

    <input type="submit" name="calculate" value="Calculate">
</form>

<?php
class Calculator
{
    public $a, $b;


    function __construct($num1, $num2)
    {
        $this->a = $num1;
        $this->b = $num2;
    }

   
    function calculate($op)
    {
        switch ($op) {
            case "add":
                return $this->a + $this->b;

            case "sub":
                return $this->a - $this->b;

            case "mul":
                return $this->a * $this->b;

            case "div":
                if ($this->b == 0) {
                    return "Cannot divide by zero";
                }
                return $this->a / $this->b;

            default:
                return "Invalid operation";
        }
    }

   
    function __destruct(){}
   
}

if (isset($_POST['calculate'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $op   = $_POST['operation'];

    $obj = new Calculator($num1, $num2);
    $result = $obj->calculate($op);

    echo "<h3>Result: $result</h3>";
}
?>

</body>
</html>
