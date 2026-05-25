<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registracija - Darbuotojų grafikų planavimas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        
        .error {
            color: #e74c3c;
            margin-top: 5px;
            font-size: 13px;
        }
        
        .info {
            background: #e7f3ff;
            color: #0066cc;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registracija</h1>
        <div class="info">⚠️ Registracija tik administratoriaus patvirtinti. Kreipkitės į administratorių.</div>
        
        <div id="message"></div>
        
        <form id="registerForm">
            @csrf
            <div class="form-group">
                <label for="name">Vardas:</label>
                <input type="text" id="name" name="name" required>
                <div class="error" id="nameError"></div>
            </div>
            
            <div class="form-group">
                <label for="email">El. paštas:</label>
                <input type="email" id="email" name="email" required>
                <div class="error" id="emailError"></div>
            </div>
            
            <div class="form-group">
                <label for="password">Slaptažodis:</label>
                <input type="password" id="password" name="password" required minlength="6">
                <div class="error" id="passwordError"></div>
            </div>
            
            <button type="submit" id="submitBtn">Registruotis</button>
        </form>
        
        <div class="footer">
            Jau turi paskyrą? <a href="/login">Prisijunk čia</a>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const submitBtn = document.getElementById('submitBtn');
            
            submitBtn.disabled = true;
            submitBtn.innerText = 'Registruojama...';
            
            document.getElementById('nameError').innerText = '';
            document.getElementById('emailError').innerText = '';
            document.getElementById('passwordError').innerText = '';
            document.getElementById('message').innerHTML = '';
            
            try {
                const res = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({ name, email, password })
                });

                const data = await res.json();

                if (res.ok) {
                    document.getElementById('message').innerHTML = '<div class="success">✓ Registracija sėkminga! Administratorius netrukus patvirtins jūsų paskyrą.</div>';
                    document.getElementById('registerForm').reset();
                } else {
                    if (data.errors) {
                        if (data.errors.name) {
                            document.getElementById('nameError').innerText = data.errors.name[0];
                        }
                        if (data.errors.email) {
                            document.getElementById('emailError').innerText = data.errors.email[0];
                        }
                        if (data.errors.password) {
                            document.getElementById('passwordError').innerText = data.errors.password[0];
                        }
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('message').innerHTML = '<div class="error">Registruojantis įvyko klaida. Bandykite vėliau.</div>';
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Registruotis';
            }
        });
    </script>
</body>
</html>
