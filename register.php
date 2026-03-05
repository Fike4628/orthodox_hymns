<!DOCTYPE html>
<html lang="om" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - GAREE FAARUU YMYHKAO</title>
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
            max-width: 450px;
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
            max-height: 60vh;
            overflow-y: auto;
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
        
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }
        
        .form-group select:focus {
            outline: none;
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        
        .password-strength {
            margin-top: 5px;
            height: 4px;
            border-radius: 2px;
            background: #e9ecef;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            transition: width 0.3s, background-color 0.3s;
            width: 0%;
        }
        
        .password-strength-bar.weak {
            background: #dc3545;
            width: 33%;
        }
        
        .password-strength-bar.medium {
            background: #ffc107;
            width: 66%;
        }
        
        .password-strength-bar.strong {
            background: #28a745;
            width: 100%;
        }
        
        .password-requirements {
            margin-top: 8px;
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .password-requirements ul {
            margin: 5px 0;
            padding-left: 20px;
        }
        
        .password-requirements li {
            margin: 2px 0;
        }
        
        .password-requirements li.valid {
            color: #28a745;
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
                    <p>Create Your Account</p>
                </div>
            </div>
            
            <div class="auth-body">
                <div id="alert" class="alert"></div>
                
                <form id="registerForm">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <div class="input-icon">
                            <input type="text" id="fullName" name="fullName" required placeholder="Enter your full name">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-icon">
                            <input type="text" id="username" name="username" required placeholder="Choose a username">
                            <i class="fas fa-user-tag"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-icon">
                            <input type="email" id="email" name="email" required placeholder="Enter your email">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone (Optional)</label>
                        <div class="input-icon">
                            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                            <i class="fas fa-phone"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="church">Church Affiliation</label>
                        <div class="input-icon">
                            <input type="text" id="church" name="church" placeholder="Enter your church name">
                            <i class="fas fa-church"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="">Select your role</option>
                            <option value="user">User</option>
                            <option value="editor">Editor</option>
                            <option value="moderator">Moderator</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-icon">
                            <input type="password" id="password" name="password" required placeholder="Create a password">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div class="password-requirements">
                            <small>Password must contain:</small>
                            <ul>
                                <li id="req-length">At least 8 characters</li>
                                <li id="req-uppercase">One uppercase letter</li>
                                <li id="req-lowercase">One lowercase letter</li>
                                <li id="req-number">One number</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <div class="input-icon">
                            <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Confirm your password">
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-auth" id="registerBtn">
                        <span id="registerBtnText">Create Account</span>
                        <div class="loading" id="registerLoading">
                            <div class="spinner"></div>
                            Creating account...
                        </div>
                    </button>
                </form>
                
                <div class="auth-links">
                    <a href="login.html">Already have an account? Login</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if user is already logged in
            const currentUser = localStorage.getItem('currentUser');
            if (currentUser) {
                window.location.href = 'admin.html';
            }
            
            // Password strength checker
            document.getElementById('password').addEventListener('input', checkPasswordStrength);
        });

        // Registration form submission
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                fullName: document.getElementById('fullName').value.trim(),
                username: document.getElementById('username').value.trim(),
                email: document.getElementById('email').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                church: document.getElementById('church').value.trim(),
                role: document.getElementById('role').value,
                password: document.getElementById('password').value.trim(),
                confirmPassword: document.getElementById('confirmPassword').value.trim()
            };
            
            // Validation
            const validation = validateRegistration(formData);
            if (!validation.valid) {
                showAlert(validation.message, 'error');
                return;
            }
            
            // Show loading state
            showLoading(true);
            hideAlert();
            
            try {
                await registerUser(formData);
            } catch (error) {
                showAlert(error.message, 'error');
                showLoading(false);
            }
        });

        function validateRegistration(data) {
            if (!data.fullName || !data.username || !data.email || !data.role || !data.password) {
                return { valid: false, message: 'Please fill in all required fields' };
            }
            
            if (data.password !== data.confirmPassword) {
                return { valid: false, message: 'Passwords do not match' };
            }
            
            if (data.password.length < 8) {
                return { valid: false, message: 'Password must be at least 8 characters long' };
            }
            
            if (!validateEmail(data.email)) {
                return { valid: false, message: 'Please enter a valid email address' };
            }
            
            // Check if username already exists
            const users = getUsersList();
            if (users.find(u => u.username === data.username)) {
                return { valid: false, message: 'Username already exists' };
            }
            
            if (users.find(u => u.email === data.email)) {
                return { valid: false, message: 'Email already registered' };
            }
            
            return { valid: true };
        }

        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('passwordStrengthBar');
            
            let strength = 0;
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password)
            };
            
            // Update requirement indicators
            document.getElementById('req-length').className = requirements.length ? 'valid' : '';
            document.getElementById('req-uppercase').className = requirements.uppercase ? 'valid' : '';
            document.getElementById('req-lowercase').className = requirements.lowercase ? 'valid' : '';
            document.getElementById('req-number').className = requirements.number ? 'valid' : '';
            
            // Calculate strength
            Object.values(requirements).forEach(met => {
                if (met) strength++;
            });
            
            // Update strength bar
            strengthBar.className = 'password-strength-bar';
            if (strength <= 1) {
                strengthBar.classList.add('weak');
            } else if (strength <= 3) {
                strengthBar.classList.add('medium');
            } else {
                strengthBar.classList.add('strong');
            }
        }

        async function registerUser(data) {
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            const users = getUsersList();
            const newUser = {
                id: users.length > 0 ? Math.max(...users.map(u => u.id)) + 1 : 1,
                username: data.username,
                email: data.email,
                password: data.password, // In real app, this should be hashed
                full_name: data.fullName,
                phone: data.phone || null,
                church_affiliation: data.church || null,
                role: data.role,
                status: 'active', // New accounts are active immediately
                last_login: null,
                created_at: new Date().toISOString()
            };
            
            users.push(newUser);
            updateUsersList(users);
            
            showAlert('Registration successful! You can now login with your credentials.', 'success');
            
            // Clear form
            document.getElementById('registerForm').reset();
            document.getElementById('passwordStrengthBar').className = 'password-strength-bar';
            
            // Redirect to login after delay
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 3000);
        }

        function getUsersList() {
            const stored = localStorage.getItem('users');
            return stored ? JSON.parse(stored) : [];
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
            const btnText = document.getElementById('registerBtnText');
            const loading = document.getElementById('registerLoading');
            const btn = document.getElementById('registerBtn');
            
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
