<!DOCTYPE html>
<html>
<head>
  <title>Hiru TV Wishes Page</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #f8fafc, #e0f2fe);
    }

    .box {
      background: rgba(255, 255, 255, 0.9);
      padding: 35px;
      border-radius: 18px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.12);
      width: 300px;
      text-align: center;
      backdrop-filter: blur(8px);
      border: 1px solid rgba(0,0,0,0.05);
      transition: 0.3s;
    }

    .box:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.18);
    }

    h2 {
      margin-bottom: 20px;
      color: #1f2937;
      font-size: 20px;
    }

    input {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border: 1px solid #d1d5db;
      border-radius: 10px;
      outline: none;
      transition: 0.2s;
    }

    input:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 6px rgba(59,130,246,0.3);
    }

    button {
      width: 100%;
      padding: 12px;
      /* background: linear-gradient(135deg, #e7ff12, #6366f1); */
      color: black;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      margin-top: 10px;
      font-weight: bold;
      transition: 0.3s;
      background-color: yellow;
    }

    button:hover {
      opacity: 0.9;
      transform: scale(1.02);
    
    }

    .footer {
      margin-top: 12px;
      font-size: 12px;
      color: #6b7280;
    }
  </style>
</head>
<body>

  <div class="box">
    <h2>Hiru TV Wishes Login 🌟</h2>

    <input type="text" id="username" placeholder="Username">
    <input type="password" id="password" placeholder="Password">

    <button onclick="login()">Login</button>

    <div class="footer">Welcome to Hiru TV Wishes ✨</div>
  </div>

  <script>
    function login() {
      let user = document.getElementById("username").value;
      let pass = document.getElementById("password").value;

      if(user === "admin" && pass === "1234") {
        alert("Login Success 🎉");
      } else {
        alert("Wrong Username or Password ❌");
      }
    }
  </script>

</body>
</html>