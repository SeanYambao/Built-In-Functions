<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Built-in Functions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$school = "HOLY ANGEL UNIVERSITY";
$name = "Sean Yambao";
$sample = "   Hello World   ";
$replaceStr = "I love PHP programming";
?>

<h1>MDTM Hands-On Mod5</h1>

<table>
    <tr>
        <th colspan="2">Changing the Case of Characters</th>
    </tr>
    <tr>
        <td>Lowercase</td>
        <td><?php echo trim(strtolower($school)); ?></td>
    </tr>
    <tr>
        <td>Uppercase</td>
        <td><?php echo trim(strtoupper($school)); ?></td>
    </tr>
    <tr>
        <td>Capitalize</td>
        <td><?php echo trim(ucwords(strtolower($school))); ?></td>
    </tr>

    <tr>
        <th colspan="2">Counting Characters and Words</th>
    </tr>
    <tr>
        <td>Number of Characters</td>
        <td><?php echo strlen(trim($name)); ?></td>
    </tr>
    <tr>
        <td>Number of Words</td>
        <td><?php echo str_word_count(trim($name)); ?></td>
    </tr>

    <tr>
        <th colspan="2">Removing and Replacing Characters</th>
    </tr>
    <tr>
        <td>Remove whitespaces from left</td>
        <td><?php echo ltrim($sample); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from right</td>
        <td><?php echo rtrim($sample); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from left and right</td>
        <td><?php echo trim($sample); ?></td>
    </tr>
    <tr>
        <td>String replace</td>
        <td><?php echo trim(str_replace("PHP", "HTML", $replaceStr)); ?></td>
    </tr>
    <tr>
        <td>String ireplace</td>
        <td><?php echo trim(str_ireplace("php", "JavaScript", $replaceStr)); ?></td>
    </tr>
    <tr>
        <td>String Repeat</td>
        <td><?php echo trim(str_repeat("Hi ", 3)); ?></td>
    </tr>

    <tr>
        <th colspan="2">Other Built-in Functions</th>
    </tr>
    <tr>
        <td>Reverse String</td>
        <td><?php echo trim(strrev($name)); ?></td>
    </tr>
    <tr>
        <td>Substring</td>
        <td><?php echo trim(substr($school, 0, 10)); ?></td>
    </tr>
    <tr>
        <td>Position of Word</td>
        <td><?php echo trim(strpos($replaceStr, "PHP")); ?></td>
    </tr>
    <tr>
        <td>Shuffle String</td>
        <td><?php echo trim(str_shuffle($name)); ?></td>
    </tr>
    <tr>
        <td>Uppercase First Letter</td>
        <td><?php echo trim(ucfirst("hello")); ?></td>
    </tr>
    <tr>
        <td>Lowercase First Letter</td>
        <td><?php echo trim(lcfirst("Hello")); ?></td>
    </tr>
    <tr>
        <td>Repeat String</td>
        <td><?php echo trim(str_repeat("Bye ", 2)); ?></td>
    </tr>
    <tr>
        <td>Check if String Contains Word</td>
        <td><?php echo trim(str_contains($replaceStr, "PHP") ? "Yes" : "No"); ?></td>
    </tr>
    <tr>
        <td>Length of String (Multibyte)</td>
        <td><?php echo trim(mb_strlen($replaceStr)); ?></td>
    </tr>

</table>

</body>
</html>
