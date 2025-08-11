<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <title>Đăng Nhập</title>
    <link href="{{asset('assets/auth/css/app.min.css')}}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"> <!-- Thêm Font Awesome -->
</head>

<body>
    <div class="app">
@yield('content')
    </div>

    <script src="{{asset('assets/auth/js/vendors.min.js')}}"></script>
    <script src="{{asset('assets/auth/js/app.min.js')}}"></script>

    <!-- JavaScript để bật/tắt hiển thị mật khẩu -->
    <script>
        document.getElementById('toggle-password').addEventListener('click', function() {
            var passwordField = document.getElementById('password');
            var eyeIcon = document.getElementById('eye-icon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text'; // Hiển thị mật khẩu
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password'; // Ẩn mật khẩu
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>


</body>

</html>
