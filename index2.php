<html>
<head>
<title>yeshu</title>
</head>
<body>
<form action="form.php" method="post">
<p>
<label>First name:</label>
<input type="text" name="fname">
</p>
<p>
<label>Last name:</label>
<input type="text" name="lname">
</p>
<p>
<label>gender:</label>
<input type="text" name="gender">
</p>
<p>
<label>DOB:</label>
<input type="date" name="dob" value="<?php echo date("Y-m-d")?>" readonly required>
</p>
<p>
 
<input type="submit" name="submit">
</p>
</form>
</body>
</html>