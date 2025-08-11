@extends('auth.master')
@section('content')
    <div class="container">
        <div class="d-flex full-height p-v-15 flex-column justify-content-between">
            <div class="d-none d-md-flex p-h-40">

            </div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="m-t-20">Quên mật khẩu</h2>
                                <p class="m-b-30">Nhập email</p>
                                <form method="POST" action="{{ route('password.check-email') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="email">Email:</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="Email" required>
                                    </div>
                                        <button style="padding: 10px 70px;" type="submit" class="btn btn-primary">Gửi
                                            Mã OTP</button>

                                </form>

                            </div>
                        </div>
                        <div class="offset-md-1 col-md-6 d-none d-md-block">
                            <img class="img-fluid" src="{{ asset('assets/auth/images/others/login-2.png') }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="d-none d-md-flex  p-h-40 justify-content-between">
                    <span class="">© 2023 Forumalobacsi</span>
                    <ul class="list-inline">
                        <li class="list-inline-item">
                            <a class="text-dark text-link" href="#">Điều khoản</a>
                        </li>
                        <li class="list-inline-item">
                            <a class="text-dark text-link" href="#">Bảo mật</a>
                        </li>
                    </ul>
                </div>

                <!-- Phần "Quên mật khẩu" -->
                <div class="text-center mt-4">
                    <p>Quên mật khẩu? <br>Vui lòng liên hệ: <strong>0376175030</strong></p>
                </div>

            </div>
        </div>
    @endsection
