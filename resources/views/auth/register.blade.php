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
                                <h2 class="m-t-20">Đăng Kí</h2>
                                <p class="m-b-30">Nhập email và mật khẩu để đăng nhập</p>
                                <form method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="email">Name</label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            placeholder="Name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email:</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="Email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="address">Địa chỉ:</label>
                                        <input type="text" class="form-control" id="address" name="address"
                                            placeholder="Địa chỉ" required>
                                    </div>
                                     <div class="form-group">
                                        <label for="phone">Số điện thoại:</label>
                                        <input type="text" class="form-control" id="phone" name="phone"
                                            placeholder="Số điện thoại" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Mật khẩu:</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Mật khẩu" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="toggle-password">
                                                    <i class="fas fa-eye" id="eye-icon"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>
                                            <input type="checkbox" name="remember" /> Ghi nhớ mật khẩu
                                        </label>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Đăng Kí</button>
                                </form>

                            </div>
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
