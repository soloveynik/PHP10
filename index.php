<?php
session_start();

function isnum($str)
{
    return is_numeric($str);
}

function calculate($expr)
{
    $expr = str_replace(" ", "", $expr);
    if ($expr == "") return "Пустое выражение";

    $nums = [];
    $ops = [];
    $num = "";

    for ($i = 0; $i < strlen($expr); $i++) {
        $c = $expr[$i];

        if (is_numeric($c) || $c == '.') {
            $num .= $c;
        } else {
            if (!isnum($num)) return "Ошибка числа";
            $nums[] = $num;
            $num = "";

            if (!in_array($c, ['+', '-', '*', '/'])) return "Ошибка оператора";
            $ops[] = $c;
        }
    }

    if (!isnum($num)) return "Ошибка числа";
    $nums[] = $num;

    for ($i = 0; $i < count($ops); $i++) {
        if ($ops[$i] == '*' || $ops[$i] == '/') {
            if ($ops[$i] == '/' && $nums[$i + 1] == 0) return "Деление на 0";
            $res = ($ops[$i] == '*') ? $nums[$i] * $nums[$i + 1] : $nums[$i] / $nums[$i + 1];

            array_splice($nums, $i, 2, [$res]);
            array_splice($ops, $i, 1);
            $i--;
        }
    }

    $result = $nums[0];
    for ($i = 0; $i < count($ops); $i++) {
        if ($ops[$i] == '+') $result += $nums[$i + 1];
        else $result -= $nums[$i + 1];
    }

    return $result;
}

function calculateSq($expr)
{
    while (strpos($expr, '(') !== false) {
        $start = strrpos($expr, '(');
        $end = strpos($expr, ')', $start);
        if ($end === false) return "Ошибка скобок";

        $sub = substr($expr, $start + 1, $end - $start - 1);
        $res = calculate($sub);
        if (!isnum($res)) return $res;

        $expr = substr_replace($expr, $res, $start, $end - $start + 1);
    }
    return calculate($expr);
}

if (isset($_POST['clear'])) {
    unset($_SESSION['history']);
}

$res = "";
$error = "";

if (isset($_POST['val']) && trim($_POST['val']) !== '') {
    $input = $_POST['val'];
    $res = calculateSq($input);

    if (!isset($_SESSION['history'])) $_SESSION['history'] = [];

    if (isnum($res)) {
        $_SESSION['history'][] = $input . " = " . $res;
    } else {
        $error = $res;
    }
} elseif (isset($_POST['val'])) {
    $error = "Пустое выражение";
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            margin-top: 50px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button {
            margin-top: 10px;
            padding: 10px;
            width: 48%;
        }

        .calc {
            background: #4CAF50;
            color: white;
        }

        .clear {
            background: #e74c3c;
            color: white;
        }

        .result {
            margin-top: 15px;
            font-weight: bold;
        }

        .history {
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">
        <form method="POST">
            <input type="text" name="val" placeholder="Введите выражение">
            <button class="calc">Вычислить</button>
            <button class="clear" name="clear">Очистить</button>
        </form>

        <div class="result">
            <?php
            if ($error) echo "Ошибка: $error";
            elseif ($res !== "") echo "Результат: $res";
            ?>
        </div>

        <div class="history">
            <?php foreach ($_SESSION['history'] ?? [] as $h) echo $h . "<br>"; ?>
        </div>
    </div>
</body>

</html>