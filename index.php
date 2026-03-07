<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(135deg,green, white);
    margin:0;
    padding:0;
}

.container{
    width:420px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
}

input, textarea{
    width:100%;
    padding:8px;
    margin-top:5px;
    margin-bottom:15px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:10px;
    background:#667eea;
    color:white;
    border:none;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#5563c1;
}

.options{
    margin-bottom:15px;
}

.options label{
    display:block;
    margin-bottom:6px;
    cursor:pointer;
}

.options input{
    margin-right:8px;
    width:auto;
}
</style>
</head>

<body>

<div class="container">

<h2>Profile Generator</h2>

<form action="profile.php" method="POST" enctype="multipart/form-data">

<label>Full Name</label>
<input type="text" name="fullname" required>

<label>Age</label>
<input type="number" name="age" required>

<label>Course / Program</label>
<input type="text" name="course" required>

<label>Email Address</label>
<input type="email" name="email" required>

<label>Gender</label>
<div class="options">
<label><input type="radio" name="gender" value="Male"> Male</label>
<label><input type="radio" name="gender" value="Female"> Female</label>
<label><input type="radio" name="gender" value="Other"> Other</label>
</div>

<label>Hobbies</label>
<div class="options">
<label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
<label><input type="checkbox" name="hobbies[]" value="Gaming"> Gaming</label>
<label><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label>
<label><input type="checkbox" name="hobbies[]" value="Music"> Music</label>
<label><input type="checkbox" name="hobbies[]" value="Traveling"> Traveling</label>
</div>

<label>Short Biography</label>
<textarea name="bio" rows="4"></textarea>

<label>Upload Profile Image</label>
<input type="file" name="profile_image" required>

<button type="submit">Generate My Profile</button>

</form>

</div>

</body>
</html> 