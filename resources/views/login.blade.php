<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        body {
            background: linear-gradient(135deg, #2c2c2c, #1a1a1a);
            height: 100vh;
        }

        .form-box {
            max-width: 450px;
            margin: auto;
            margin-top: 100px;
        }

        .card {
            border-radius: 20px;
        }

        .title {
            font-size: 40px;
            font-weight: bold;
        }

        .input-custom {
            font-size: 20px;
            padding: 12px;
        }

        .btn-custom {
            font-size: 20px;
            padding: 10px;
            border-radius: 10px;
        }
    </style>


</head>

<body>

    <div class="form-box">
        <form onsubmit="return tekshir()" class="card p-4 shadow">


            <h3 class="text-center mb-4 title text-dark">Admin Login</h3>

            <input type="text" id="login" class="form-control input-custom mb-3" placeholder="Login">
            <input type="password" id="password" class="form-control input-custom mb-3" placeholder="Password">

            <div id="xato" class="text-danger mb-2 text-center"></div>

            <button class="btn btn-primary w-100 btn-custom mb-2" type="submit">
                Kirish
            </button>

            <a href="/" class="btn btn-outline-dark w-100 btn-custom">
                Orqaga qaytish
            </a>

        </form>


    </div>

    <script>
        function tekshir() {
            let login = document.getElementById("login");
            let password = document.getElementById("password");
            let xato = document.getElementById("xato");

            let togriLogin = "admin";
            let togriParol = "1234";

            login.classList.remove("is-invalid");
            password.classList.remove("is-invalid");
            xato.innerText = "";

            if (login.value === togriLogin && password.value === togriParol) {
                alert("Xush kelibsiz ADMIN!");
                window.location.href = "admin";
                return false;
            } else {
                xato.innerText = "Login yoki parol xato!";
                login.classList.add("is-invalid");
                password.classList.add("is-invalid");
                return false;
            }
        }
    </script>

</body>

</html>
