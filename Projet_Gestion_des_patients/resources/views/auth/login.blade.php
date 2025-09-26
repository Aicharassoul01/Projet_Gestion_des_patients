<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Login - Clinique</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    /* RESET & FOND */
    * { box-sizing: border-box; margin:0; padding:0; font-family: 'Segoe UI', sans-serif; }
    body {
      background: linear-gradient(135deg, #4caf50, #81c784);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* CONTAINER */
    .login-container {
      background: white;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    /* ROLES */
    .roles {
      display:flex;
      gap:10px;
      margin-bottom:20px;
      justify-content: center;
    }
    .role-btn {
      padding:8px 16px;
      border:1px solid #4caf50;
      cursor:pointer;
      border-radius:8px;
      background:white;
      color:#4caf50;
      font-weight: bold;
      transition: 0.3s;
    }
    .role-btn:hover { background:#4caf50; color:white; }
    .role-btn.active { background:#4caf50; color:white; }

    /* FORM */
    form div { margin-bottom:15px; }
    label { display:block; margin-bottom:6px; color:#555; }
    input {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }
    input:focus { outline:none; border-color:#4caf50; }

    button {
      width: 100%;
      padding: 12px;
      border:none;
      background:#4caf50;
      color:white;
      font-weight:bold;
      border-radius:8px;
      cursor:pointer;
      font-size: 16px;
      transition: 0.3s;
    }
    button:hover { background:#43a047; }

    .error {
      color:#b00020;
      text-align:center;
      margin-bottom:15px;
    }

  </style>
</head>
<body>
  <div class="login-container">
    <h1>Page de Connexion</h1>

    <div class="roles" role="tablist">
      <div class="role-btn active" data-role="admin">Administrateur</div>
      <div class="role-btn" data-role="medecin">Médecins</div>
      <div class="role-btn" data-role="patient">Patients</div>
    </div>

    @if(session('error'))
      <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('auth.login') }}">
      @csrf
      <input type="hidden" name="role" id="roleInput" value="admin">

      <div>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required value="{{ old('email') }}">
      </div>

      <div>
        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" required>
      </div>

      <button type="submit">Se connecter</button>
    </form>
  </div>

  <script>
    const buttons = document.querySelectorAll('.role-btn');
    const roleInput = document.getElementById('roleInput');
    const email = document.getElementById('email');

    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        buttons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        roleInput.value = btn.dataset.role;

        if (btn.dataset.role === 'admin') {
          email.placeholder = 'admin@exemple.com';
        } else if (btn.dataset.role === 'medecin') {
          email.placeholder = 'medecin@exemple.com';
        } else {
          email.placeholder = 'patient@exemple.com';
        }
      });
    });
  </script>
</body>
</html>
