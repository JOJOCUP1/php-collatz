<?php
if (isset($_POST['number'])){


  $n = intval($_POST['number']);

  if($n <= 0){
    echo "please enter a positive number";
    exit;
  }

echo "<h2>collatz sequence for $n:</h2>";
echo "<p>";


while ($n != 1){
  echo $n . "→";

  if ($n % 2 == 0){
    $n = $n / 2;
  }
  else {
    $n =  3 * $n + 1;
  }
}

echo "1";
echo "</p>";
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Collatz conjecture</title>
</head>
<body>
  <h1>3x + 1 (COLLATZ conjecture)</h1>

<form method="post">
  enter a positive integer :
  <input type="number" name = "number" required>
  <button type="submit">Calculate</button>

</form>

</body>
</html>