<style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:Segoe UI,sans-serif;
    }

    body{
        background:#f4f7fb;
    }

    .container{
        display:flex;
        height:100vh;
    }

    .left{
        width:50%;
        background:linear-gradient(135deg,#0B2A5B,#133E87);
        color:white;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:60px;
    }

    .content{
        max-width:500px;
    }

    .icon{
        font-size:70px;
        margin-bottom:25px;
    }

    h1{
        font-size:42px;
        margin-bottom:20px;
    }

    p{
        line-height:28px;
        color:#d8e2f1;
        font-size:18px;
    }

    .right{
        width:50%;
        display:flex;
        justify-content:center;
        align-items:center;
        background:white;
    }

    .login-box{
        width:420px;
    }

    h2{
        margin-bottom:10px;
        color:#22324c;
    }

    .sub{
        color:#666;
        margin-bottom:35px;
    }

    label{
        display:block;
        margin-bottom:8px;
        font-weight:600;
        color:#444;
    }

    input{
        width:100%;
        padding:14px;
        border:1px solid #ccc;
        border-radius:10px;
        margin-bottom:20px;
        font-size:15px;
        outline:none;
        transition:.3s;
    }

    input:focus{
        border-color:#0B2A5B;
        box-shadow:0 0 0 3px rgba(11,42,91,.15);
    }

    /* Border merah ketika login gagal */
    .input-error{
        border:2px solid #dc3545 !important;
        background:#fff5f5;
    }

    .input-error:focus{
        border-color:#dc3545 !important;
        box-shadow:0 0 0 3px rgba(220,53,69,.2);
    }

    button{
        width:100%;
        padding:15px;
        background:#0B2A5B;
        color:white;
        border:none;
        border-radius:10px;
        font-size:17px;
        cursor:pointer;
        transition:.3s;
    }

    button:hover{
        background:#123d7b;
    }

    .error{
        background:#ffe6e6;
        color:#b30000;
        border:1px solid #ffb3b3;
        padding:12px;
        border-radius:8px;
        margin-bottom:20px;
        font-size:14px;
    }

    /* Kotak password */
    .password-wrapper{
        position:relative;
        width:100%;
    }

    .password-wrapper input{
        padding-right:50px;
        margin-bottom:20px;
    }

    /* Tombol mata */
    .toggle-password{
        position:absolute;
        right:14px;
        top:50%;
        transform:translateY(-50%);
        width:auto;
        padding:0;
        margin:0;
        background:transparent;
        color:#666;
        border:none;
        font-size:20px;
        cursor:pointer;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .toggle-password:hover{
        background:transparent;
        color:#0B2A5B;
    }

</style>


<div class="container">

    <div class="left">

        <div class="content">

            <div class="icon">
                📩
            </div>

            <h1>SI Persuratan Koperasi</h1>

            <p>
                Sistem untuk mengelola surat masuk,
                surat keluar,
                dan arsip surat secara digital.
            </p>

        </div>

    </div>


    <div class="right">

        <div class="login-box">

            <h2>Selamat Datang</h2>

            <p class="sub">
                Silakan login untuk melanjutkan.
            </p>


            @if ($errors->any())

                <div class="error">
                    Username atau Password yang Anda masukkan salah.
                </div>

            @endif


            <form method="POST" action="{{ route('login.attempt') }}">

                @csrf


                <label>
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    class="{{ $errors->any() ? 'input-error' : '' }}"
                    required
                    autocomplete="username"
                >


                <label>
                    Password
                </label>


                <div class="password-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="{{ $errors->any() ? 'input-error' : '' }}"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        onclick="togglePasswordVisibility()"
                        aria-label="Tampilkan password"
                    >
                        👁️
                    </button>

                </div>


                <button type="submit">
                    Masuk
                </button>

            </form>

        </div>

    </div>

</div>


<script>

    function togglePasswordVisibility() {

        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');

        if (passwordInput.type === 'password') {

            passwordInput.type = 'text';

            toggleButton.innerHTML = '🙈';
            toggleButton.setAttribute(
                'aria-label',
                'Sembunyikan password'
            );

        } else {

            passwordInput.type = 'password';

            toggleButton.innerHTML = '👁️';
            toggleButton.setAttribute(
                'aria-label',
                'Tampilkan password'
            );

        }

    }

</script>