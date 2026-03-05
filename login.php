<!DOCTYPE html>
<html lang="om" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GAREE FAARUU YMYHKAO</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2c1810 0%, #4a2c1a 100%);
            padding: 20px;
        }
        
        .auth-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .auth-header {
            background: linear-gradient(135deg, #2c1810 0%, #4a2c1a 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .auth-header .logo {
            margin-bottom: 15px;
        }
        
        .auth-header .church-logo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        
        .auth-header h1 {
            font-size: 1.5rem;
            margin: 0;
            font-weight: 600;
        }
        
        .auth-header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }
        
        .auth-body {
            padding: 40px 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c1810;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        
        .form-group .input-icon {
            position: relative;
        }
        
        .form-group .input-icon i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        .form-group .input-icon input {
            padding-right: 45px;
        }
        
        .btn-auth {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #2c1810 0%, #4a2c1a 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 15px;
        }
        
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44, 24, 16, 0.3);
        }
        
        .btn-auth:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .auth-links {
            text-align: center;
            margin-top: 20px;
        }
        
        .auth-links a {
            color: #d4af37;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .auth-links a:hover {
            color: #2c1810;
        }
        
        .auth-links .divider {
            margin: 0 10px;
            color: #6c757d;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .loading {
            display: none;
            text-align: center;
            margin: 10px 0;
        }
        
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #d4af37;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 10px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Mobile responsive */
        @media (max-width: 480px) {
            .auth-card {
                margin: 10px;
            }
            
            .auth-body {
                padding: 30px 20px;
            }
            
            .auth-header {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo">
                    <img src="images/logo.png" alt="GAREE FAARUU YMYHKAO logo" class="church-logo">
                    <h1>GAREE FAARUU YMYHKAO</h1>
                    <p>Haramaya University Oromo Language Choir</p>
                </div>
            </div>
            
            <div class="auth-body">
                <div id="alert" class="alert"></div>
                
                <form id="loginForm">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-icon">
                            <input type="text" id="username" name="username" required placeholder="Enter your username">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-icon">
                            <input type="password" id="password" name="password" required placeholder="Enter your password">
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-auth" id="loginBtn">
                        <span id="loginBtnText">Login</span>
                        <div class="loading" id="loginLoading">
                            <div class="spinner"></div>
                            Signing in...
                        </div>
                    </button>
                </form>
                
                <div class="auth-links">
                    <a href="register.html">Register</a>
                    <span class="divider">•</span>
                    <a href="forgot-password.html">Forgot Password?</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Check if user is already logged in
        document.addEventListener('DOMContentLoaded', function() {
            const currentUser = localStorage.getItem('currentUser');
            if (currentUser) {
                window.location.href = 'admin.html';
            }
        });

        // Login form submission
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!username || !password) {
                showAlert('Please fill in all fields', 'error');
                return;
            }
            
            // Show loading state
            showLoading(true);
            hideAlert();
            
            try {
                // Simulate API call (replace with actual API call)
                await simulateLogin(username, password);
                
            } catch (error) {
                showAlert(error.message, 'error');
                showLoading(false);
            }
        });

        async function simulateLogin(username, password) {
            // Simulate network delay
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            // Get users from localStorage or use default
            const users = getUsersList();
            const user = users.find(u => u.username === username && u.password === password);
            
            if (!user) {
                throw new Error('Invalid username or password');
            }
            
            if (user.status !== 'active') {
                throw new Error('Your account is not active');
            }
            
            // Update last login
            user.last_login = new Date().toISOString();
            updateUsersList(users);
            
            // Store current user session
            localStorage.setItem('currentUser', JSON.stringify({
                id: user.id,
                username: user.username,
                role: user.role,
                full_name: user.full_name,
                login_time: new Date().toISOString()
            }));
            
            // Show success message
            showAlert('Login successful! Redirecting...', 'success');
            
            // Redirect to admin dashboard
            setTimeout(() => {
                window.location.href = 'admin.html';
            }, 1500);
        }

        function getUsersList() {
            const stored = localStorage.getItem('users');
            if (stored) {
                return JSON.parse(stored);
            }
            
            // Default users
            return [
                {
                    id: 1,
                    username: 'admin',
                    password: 'admin123',
                    full_name: 'Administrator',
                    role: 'admin',
                    status: 'active',
                    last_login: null,
                    created_at: new Date().toISOString()
                },
                {
                    id: 2,
                    username: 'editor',
                    password: 'editor123',
                    full_name: 'Editor',
                    role: 'editor',
                    status: 'active',
                    last_login: null,
                    created_at: new Date().toISOString()
                }
            ];
        }

        function updateUsersList(users) {
            localStorage.setItem('users', JSON.stringify(users));
        }

        function showAlert(message, type) {
            const alert = document.getElementById('alert');
            alert.textContent = message;
            alert.className = `alert alert-${type}`;
            alert.style.display = 'block';
        }

        function hideAlert() {
            const alert = document.getElementById('alert');
            alert.style.display = 'none';
        }

        function showLoading(show) {
            const btnText = document.getElementById('loginBtnText');
            const loading = document.getElementById('loginLoading');
            const btn = document.getElementById('loginBtn');
            
            if (show) {
                btnText.style.display = 'none';
                loading.style.display = 'block';
                btn.disabled = true;
            } else {
                btnText.style.display = 'inline';
                loading.style.display = 'none';
                btn.disabled = false;
            }
        }
    </script>
</body>
</html>
