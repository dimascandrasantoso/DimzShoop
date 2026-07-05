<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Register | DimzStore</title>
    <link rel="icon" href="{{ asset('assets/images/logotoko.png') }}" type="image/png">
    </head>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('loginutama/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('loginutama/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('loginutama/dist/css/adminlte.min.css') }}">

  <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
      tailwind.config = {
          theme: {
              extend: {
                  fontFamily: { sans: ['Poppins', 'Source Sans Pro', 'sans-serif'] },
                  colors: { gaming: { dark: '#0B0F19', card: '#161C2C', neonBlue: '#00F0FF', neonGold: '#FFC700', accent: '#1E293B', danger: '#EF4444' } }
              }
          }
      }
  </script>
</head>

<body class="hold-transition register-page flex items-center justify-center min-h-screen">

<div class="absolute top-10 left-10 w-72 h-72 bg-[#00F0FF]/10 rounded-full blur-[120px] -z-10 pointer-events-none"></div>
<div class="absolute bottom-10 right-10 w-80 h-80 bg-[#FFC700]/5 rounded-full blur-[150px] -z-10 pointer-events-none"></div>

<div class="register-box w-full max-w-sm p-4">
  <div class="register-logo text-center mb-6">
    <a href="#" class="text-2xl"><b>Dimmz</b><span class="text-gaming-neonBlue text-neon-glow">Shop</span></a>
  </div>

  <div class="card glassmorphism overflow-hidden">
    <div class="card-body register-card-body !bg-transparent !p-6">
      <p class="login-box-msg !text-gray-400 !text-xs !pb-4 !pt-0">Belum Punya Akun? Daftar Sekarang</p>

      @if(session('success'))
        <div class="alert alert-success text-xs">
          <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
      @endif

      @if(session('failed'))
        <div class="alert alert-error text-xs">
          <i class="fas fa-exclamation-circle"></i> {{ session('failed') }}
        </div>
      @endif

      <form action="/register" method="POST" class="space-y-4">
        @csrf
        <div>
          <div class="input-group">
            <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name') }}">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
          </div>
          @error('name')
            <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <div>
          <div class="input-group">
            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
          </div>
          @error('email')
            <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <div>
          <div class="input-group">
            <input type="password" name="password" class="form-control" placeholder="Password" id="password">
            <div class="input-group-append show-password cursor-pointer">
              <div class="input-group-text hover:text-white transition-colors"><span class="fas fa-lock" id="password-lock"></span></div>
            </div>
          </div>
          @error('password')
            <p class="field-error"><i class="fas fa-info-circle"></i> {{ $message }}</p>
          @enderror
        </div>

        <div class="input-group">
          <input type="password" name="password_confirmation" class="form-control" placeholder="Retype Password">
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-center gap-3 pt-2">
          <a href="/login" class="text-xs hover:text-gaming-neonBlue transition-colors text-center sm:text-left">Saya sudah memiliki akun</a>
          <button type="submit" class="w-full sm:w-auto btn btn-custom-neon text-sm py-3 touch-target">Register <i class="fas fa-user-plus ml-1"></i></button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="{{ asset('loginutama/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('loginutama/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('loginutama/dist/js/adminlte.min.js') }}"></script>
<script>
$('.show-password').on('click', function(){
    if($('#password').attr('type') == 'password'){
        $('#password').attr('type', 'text');
        $('#password-lock').attr('class', 'fas fa-unlock');
    } else {
        $('#password').attr('type', 'password');
        $('#password-lock').attr('class', 'fas fa-lock');
    }
});
</script>
</body>
</html>