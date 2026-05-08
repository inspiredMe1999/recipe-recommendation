<!-- login.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
  <title>Login</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
      /* style.css */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', sans-serif;
}

body {
  background: #f3f4f6;
  background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('uploads/img/recipe-bg.jpeg') center/cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100vh;
}

.container {
  background: #fff;
  padding: 15px 30px;
  border-radius: 10px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
  width: 100%;
  width: min(90%, 600px);
}
.logo {
  font-size:1.5rem;
  margin:1rem;
  font-weight: bold;
  color: #ff8c42;
  text-align:center;
}

h2 {
  text-align: center;
  margin-bottom: 15px;
  color: #333;
  letter-spacing:2px;
}

p {
    font-size:14px;
    letter-spacing:1px;
}

form input {
  width: 100%;
  padding: 12px 15px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 16px;
  transition: border 0.3s;
}

form input:focus {
  border-color: #ff8c42;
  outline: none;
}

button {
  width: 100%;
  padding: 12px;
  background-color: #ff8c42;
  border: none;
  color: white;
  font-size: 16px;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.3s;
}

button:hover {
  background-color: #ff8c42;
}

p {
  text-align: center;
  margin-top: 15px;
}

a {
  color: #3b82f6;
  text-decoration: none;
}


  </style>
</head>
<body>
    <div class="container">
    <a href="index.php"><div class="logo"><i class="fa fa-hamburger"></i> Tasty Reps</div></a>
  <h2>Login</h2>
  <p>Login now to start cooking with your favorite recipes</p>
  <form id="loginForm">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
  </form>
  <p>No account? <a href="register.php">Register</a></p>
  </div>

  <script>
    document.getElementById("loginForm").onsubmit = function(e) {
      e.preventDefault();
      const form = new FormData(this);

      fetch("ajax/handle_login.php", {
        method: "POST",
        body: form
      })
      .then(res => res.json())
      .then(data => {
        Swal.fire(data.status === "success" ? "Success" : "Error", data.message, data.status);
        if (data.status === "success") {
          setTimeout(() => location.href = "index.php", 1500);
        }
      });
    };
  </script>
</body>
</html>