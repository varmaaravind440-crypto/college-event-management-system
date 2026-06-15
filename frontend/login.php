<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>College Event Management System</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#4f46e5,#7c3aed,#2563eb);
    overflow:hidden;
}

.background{
    position:absolute;
    width:100%;
    height:100%;
}

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.08);
}

.circle:nth-child(1){
    width:250px;
    height:250px;
    top:10%;
    left:10%;
}

.circle:nth-child(2){
    width:350px;
    height:350px;
    bottom:-100px;
    right:-100px;
}

.container{
    width:450px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    border-radius:25px;
    padding:40px;
    text-align:center;
    color:white;
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
}

.logo{
    font-size:60px;
    margin-bottom:10px;
}

h1{
    font-size:30px;
    margin-bottom:10px;
}

.subtitle{
    color:#e5e7eb;
    margin-bottom:30px;
}

select{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    font-size:16px;
    margin-bottom:25px;
    outline:none;
}

button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:white;
    color:#4f46e5;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    transform:translateY(-3px);
}

.footer{
    margin-top:20px;
    font-size:14px;
    color:#e5e7eb;
}

</style>
</head>

<body>

<div class="background">
    <div class="circle"></div>
    <div class="circle"></div>
</div>

<div class="container">

    <div class="logo">🎓</div>

    <h1>College Event Management System</h1>

    <p class="subtitle">
        Select Your College To Continue
    </p>

    <select id="college">
        <option value="">-- Select College --</option>
        <option value="Vardhaman College of Engineering">Vardhaman College of Engineering</option>
    </select>

    <button onclick="enterPortal()">
        Enter Portal →
    </button>

    <div class="footer">
        
    </div>

</div>

<script>

function enterPortal(){

    let college =
    document.getElementById("college").value;

    if(college===""){
        alert("Please Select College");
        return;
    }

    localStorage.setItem(
        "selectedCollege",
        college
    );

    window.location.href =
    "role-selection.html";
}

</script>

</body>
</html>