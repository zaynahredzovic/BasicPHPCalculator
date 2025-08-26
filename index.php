<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Calculator</title>
</head>
<body>
    <div class="calc-container">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <input type="number" name="num1" placeholder="Number 1">
        <select name="operator" id="operator">
            <option value="add">+</option>
            <option value="subtract">-</option>
            <option value="multiply">*</option>
            <option value="devide">/</option>
        </select>
        <input type="number" name="num2" placeholder="Number 2">
        
        <button>Calculate</button>
    </form>

    <?php 
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            //grab data
            $num1 = filter_input(INPUT_POST, "num1",FILTER_SANITIZE_NUMBER_FLOAT);
            $num2 = filter_input(INPUT_POST, "num2",FILTER_SANITIZE_NUMBER_FLOAT);
            $operator = htmlspecialchars($_POST["operator"]);

            //error handlers
            $errors = false;
            if (empty($num1) || empty($num2) || empty($operator)){
                echo "<p class='calc-error'> Fill in all fields!</p>";
                $errors = true;
            }

            if(!is_numeric($num1)|| !is_numeric($num2)){
            echo "<p class='calc-error'> Only use numbers!</p>";

            }
            $value = 0;

            //calculate
            if(!$errors){
                switch ($operator){
                    case "add":
                        $value = $num1 + $num2;
                        break;
                    case "subtract":
                        $value = $num1 - $num2;
                    break;
                    case "multiply":
                        $value = $num1 * $num2;
                    break;
                    case "devide":
                        $value = $num1 / $num2;
                    break;
                    default:
                    echo "<p class='calc-error'> Something went wrong!</p>";
                }
                
                echo "<p class='calc-result'>Result = " . $value . "</p>";

            }

        }
    ?>
</div>
</body>
</html>