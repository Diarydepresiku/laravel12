<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Aplikasi Nilai Santri</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> <!-- jQuery CDN -->
</head>
<body>
    <div class="container"><br>
        <div class="col-md-4 col-md-offset-4">
            <h2 class="text-center"><b>ahmad nur khaaliq</b><br>Login laravel</h3>
            <hr>
            @if(session('error'))
            <div class="alert alert-danger">
                <b>Opps!</b> {{session('error')}}
            </div>
            @endif
            <div id="responseMessage"></div>
            <form id="form" method="post">
            @csrf 
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="name" class="form-control" placeholder="Username" required="">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required="">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Log In</button>
                <hr>
                <p class="text-center">Belum punya akun? <a href="/register">Register</a> sekarang!</p>
            </form>

        </div>
    </div>
<script>
    $(document).ready(function() {
        $('#form').on('submit', function(e) {
            e.preventDefault(); // Mencegah reload halaman

            var form = $(this)[0]; // native DOM element
            var formData = new FormData(form);

            $.ajax({
                url: "/login",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data) {
                    if (data.success) {
                        $('#responseMessage').html(`<div class="alert alert-success">${data.message}</div>`);
                        setTimeout(() => {
                            window.location.href = '/products';
                        }, 2000);
                    } else {
                        $('#responseMessage').html(`<div class="alert alert-danger">${data.message}</div>`);
                    }
                },
                error: function(xhr, status, error) {
                    $('#responseMessage').html(`<div class="alert alert-danger">Terjadi kesalahan!</div>`);
                    console.error("Error:", error);
                }
            });
        });
    });
    </script>

    

</body>
</html>