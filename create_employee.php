<?php
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add Employee</title>
</head>
<body>
    <form action ="text.php" method ="post">
        <input type ="button" value ="New Department">
        <input type ="button" value ="Department List">
        <input type ="button" value ="New Employee">
        <input type ="button" value ="Employee list">
        <h2>New Employee</h2>
        First Name:
        <input type ="text" name = "fname" id = "fname" ><br>
        Last Name:
        <input type ="text" name = "lname" id = "lname" ><br>
        Department:
        <input type ="text" name = "department_name" id = "department_name" ><br>
        Gender:
        <input type ="radio"  name= "gender" id = "male"  value = "male" checked>
        <label>male</label>
        <input type ="radio"  name= "gender" id = "female"  value = "female">
        <label>female</label>
        <input type ="radio"  name= "gender" id = "diverse"  value = "diverse"
        <label>diverse</label>
        <br>
        Department:
            <select name = "department" id = "department" name = "department">
                <option value = "HR">HR</option>
                <option value = "Production">Production</option>
                <option value = "Verkauf">Verkauf</option>
            </select>
        <br><br>
        <input type="reset" value ="Reset">
        <input type ="submit" value ="Submit">

    </form>

</body>
</html>
