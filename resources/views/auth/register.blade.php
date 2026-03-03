<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{min-height:100vh;background:#444A54;font-family:'Poppins',sans-serif;}

.snow {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    background-image: 
        radial-gradient(white 2px, transparent 2px),
        radial-gradient(white 3px, transparent 3px),
        radial-gradient(white 1px, transparent 1px);
    background-size: 200px 200px, 300px 300px, 150px 150px;
    animation: snowMove 25s linear infinite;
    opacity: 0.6;
    z-index: 9999;
}

@keyframes snowMove {
    from { background-position: 0 0, 0 0, 0 0; }
    to { background-position: 0 1000px, 0 800px, 0 600px; }
}


.container{display:flex;width:100%;min-height:100vh;}

.left{
    flex:1;background:#C3D1EB;display:flex;
    align-items:center;padding-left:100px;
    border-top-right-radius:180px;
    border-bottom-right-radius:180px;
}
.left-content{max-width:420px;}
.left h1{font-family:'Playfair Display',serif;font-size:52px;color:#181B21;margin-bottom:25px;}
.left p{font-size:20px;color:#181B21;line-height:1.6;}

.right{flex:1;display:flex;justify-content:center;align-items:center;}

.form-wrapper{text-align:center;}
.register-title{
    font-family:'Playfair Display',serif;
    font-size:48px;color:#EFF1F5;margin-bottom:30px;
}

.form-box{
    background:#9AA8C0;
    padding:25px 35px;
    width:360px;
    text-align:left;
}

label{display:block;font-size:13px;margin-top:12px;}
input[type="text"],
input[type="email"],
input[type="password"]{
    width:100%;padding:8px;
}

.checkbox{
    display:flex;align-items:center;
    margin-top:18px;font-size:13px;color:#1B1E23;
}
.checkbox input{margin-right:8px;}

.btn{
    width:100%;padding:13px;
    background:#1B1E23;border:none;
    color:white;cursor:pointer;
    font-size:15px;margin-top:25px;
    transition:0.3s;
}
.btn:hover{background:#000;}

.error{
    background:#ffe5e5;color:#a40000;
    padding:10px;margin-bottom:15px;
    font-size:13px;text-align:left;
}

@media(max-width:900px){
    .container{flex-direction:column;}
    .left{border-radius:0;padding:60px 40px;text-align:center;justify-content:center;}
    .right{padding:50px 0;}
    .register-title{font-size:36px;}
    .form-box{width:90%;}
}
</style>
</head>

<body>
<div class="snow"></div>
<div class="container">

<div class="left">
    <div class="left-content">
        <h1>Hi! Diji Chingku!</h1>
        <p>
            Don't have an account yet?<br>
            Please register first
        </p>
    </div>
</div>

<div class="right">
    <div class="form-wrapper">

        <h2 class="register-title">Register</h2>

        <div class="form-box">

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>

                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required>

                <label>Phone Number</label>
                <input type="text" name="phone_number" value="{{ old('phone_number') }}" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required>

                <div class="checkbox">
                    <input type="checkbox" required>
                    <label>I agree to terms and conditions</label>
                </div>

                <button type="submit" class="btn">Register</button>
            </form>

        </div>
    </div>
</div>

</div>

</body>
</html>
