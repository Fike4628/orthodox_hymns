<!DOCTYPE html>
<html lang="om" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - GAREE FAARUU YMYHKAO</title>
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
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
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
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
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
        
        .step {
            display: none;
        }
        
        .step.active {
            display: block;
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #d4af37;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 0 8px 8px 0;
        }
        
        .info-box h4 {
            margin: 0 0 10px 0;
            color: #2c1810;
        }
        
        .info-box p {
            margin: 0;
            color: #6c757d;
            font-size: 0.9rem;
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
                    <p>Reset Your Password</p>
                </div>
            </div>
            
            <div class="auth-body">
                <div id="alert" class="alert"></div>
                
                <!-- Step 1: Email Verification -->
                <div id="step1" class="step active">
                    <div class="info-box">
                        <h4>Reset Password</h4>
                        <p>Enter your email address or username and we'll send you instructions to reset your password.</p>
                    </div>
                    
                    <form id="emailForm">
                        <div class="form-group">
                            <label for="emailOrUsername">Email or Username</label>
                            <div class="input-icon">
                                <input type="text" id="emailOrUsername" name="emailOrUsername" required placeholder="Enter your email or username">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-auth" id="sendCodeBtn">
                            <span id="sendCodeBtnText">Send Reset Code</span>
                            <div class="loading" id="sendCodeLoading">
                                <div class="spinner"></div>
                                Sending...
                            </div>
                        </button>
                    </form>
                </div>
                
                <!-- Step 2: Code Verification -->
                <div id="step2" class="step">
                    <div class="info-box">
                        <h4>Verification Code</h4>
                        <p>We've sent a verification code to your email. Please enter it below.</p>
                    </div>
                    
                    <form id="codeForm">
                        <div class="form-group">
                            <label for="verificationCode">Verification Code</label>
                            <div class="input-icon">
                                <input type="text" id="verificationCode" name="verificationCode" required placeholder="Enter 6-digit code" maxlength="6">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-auth" id="verifyCodeBtn">
                            <span id="verifyCodeBtnText">Verify Code</span>
                            <div class="loading" id="verifyCodeLoading">
                                <div class="spinner"></div>
                                Verifying...
                            </div>
                        </button>
                        
                        <button type="button" class="btn-auth btn-secondary" onclick="goToStep(1)">
                            Back
                        </button>
                    </form>
                </div>
                
                <!-- Step 3: New Password -->
                <div id="step3" class="step">
                    <div class="info-box">
                        <h4>Create New Password</h4>
                        <p>Please enter your new password below.</p>
                    </div>
                    
                    <form id="passwordForm">
                        <div class="form-group">
                            <label for="newPassword">New Password</label>
                            <div class="input-icon">
                                <input type="password" id="newPassword" name="newPassword" required placeholder="Enter new password">
                                <i class="fas fa-lock"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmNewPassword">Confirm New Password</label>
                            <div class="input-icon">
                                <input type="password" id="confirmNewPassword" name="confirmNewPassword" required placeholder="Confirm new password">
                                <i class="fas fa-lock"></i>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-auth" id="resetPasswordBtn">
                            <span id="resetPasswordBtnText">Reset Password</span>
                            <div class="loading" id="resetPasswordLoading">
                                <div class="spinner"></div>
                                Resetting...
                            </div>
                        </button>
                        
                        <button type="button" class="btn-auth btn-secondary" onclick="goToStep(2)">
                            Back
                        </button>
                    </form>
                </div>
                
                <div class="auth-links">
                    <a href="login.html">Back to Login</a>
                    <span class="divider">•</span>
                    <a href="register.html">Create Account</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let resetCode = '';
        let userEmail = '';
        let username = '';

        document.addEventListener('DOMContentLoaded', function() {
            // Check if user is already logged in
            const currentUser = localStorage.getItem('currentUser');
            if (currentUser) {
                window.location.href = 'admin.html';
            }
        });

        // Email form submission
        document.getElementById('emailForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const emailOrUsername = document.getElementById('emailOrUsername').value.trim();
            
            if (!emailOrUsername) {
                showAlert('Please enter your email or username', 'error');
                return;
            }
            
            showLoading('sendCode', true);
            hideAlert();
            
            try {
                await sendResetCode(emailOrUsername);
            } catch (error) {
                showAlert(error.message, 'error');
                showLoading('sendCode', false);
            }
        });

        // Code verification form submission
        document.getElementById('codeForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const code = document.getElementById('verificationCode').value.trim();
            
            if (!code) {
                showAlert('Please enter the verification code', 'error');
                return;
            }
            
            showLoading('verifyCode', true);
            hideAlert();
            
            try {
                await verifyCode(code);
            } catch (error) {
                showAlert(error.message, 'error');
                showLoading('verifyCode', false);
            }
        });

        // Password reset form submission
        document.getElementById('passwordForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const newPassword = document.getElementById('newPassword').value.trim();
            const confirmNewPassword = document.getElementById('confirmNewPassword').value.trim();
            
            if (!newPassword || !confirmNewPassword) {
                showAlert('Please fill in all fields', 'error');
                return;
            }
            
            if (newPassword !== confirmNewPassword) {
                showAlert('Passwords do not match', 'error');
                return;
            }
            
            if (newPassword.length < 6) {
                showAlert('Password must be at least 6 characters long', 'error');
                return;
            }
            
            showLoading('resetPassword', true);
            hideAlert();
            
            try {
                await resetPassword(newPassword);
            } catch (error) {
                showAlert(error.message, 'error');
                showLoading('resetPassword', false);
            }
        });

        async function sendResetCode(emailOrUsername) {
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            const users = getUsersList();
            const user = users.find(u => 
                u.email === emailOrUsername || u.username === emailOrUsername
            );
            
            if (!user) {
                throw new Error('No account found with this email or username');
            }
            
            if (user.status !== 'active') {
                throw new Error('Account is not active');
            }
            
            // Generate 6-digit code
            resetCode = Math.floor(100000 + Math.random() * 900000).toString();
            userEmail = user.email;
            username = user.username;
            
            // Store reset code (in real app, this would be sent via email)
            localStorage.setItem('resetCode', resetCode);
            localStorage.setItem('resetEmail', userEmail);
            localStorage.setItem('resetCodeTime', new Date().toISOString());
            
            showAlert(`Verification code sent to ${userEmail}. Code: ${resetCode} (Demo: showing code for testing)`, 'info');
            showLoading('sendCode', false);
            
            // Move to step 2
            setTimeout(() => {
                goToStep(2);
            }, 2000);
        }

        async function verifyCode(code) {
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            const storedCode = localStorage.getItem('resetCode');
            const codeTime = localStorage.getItem('resetCodeTime');
            
            if (!storedCode) {
                throw new Error('Reset code expired. Please request a new one.');
            }
            
            // Check if code is expired (15 minutes)
            const codeAge = new Date() - new Date(codeTime);
            if (codeAge > 15 * 60 * 1000) {
                localStorage.removeItem('resetCode');
                localStorage.removeItem('resetEmail');
                localStorage.removeItem('resetCodeTime');
                throw new Error('Reset code expired. Please request a new one.');
            }
            
            if (code !== storedCode) {
                throw new Error('Invalid verification code');
            }
            
            showAlert('Code verified successfully!', 'success');
            showLoading('verifyCode', false);
            
            // Move to step 3
            setTimeout(() => {
                goToStep(3);
            }, 1500);
        }

        async function resetPassword(newPassword) {
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            const users = getUsersList();
            const userIndex = users.findIndex(u => u.email === userEmail || u.username === username);
            
            if (userIndex === -1) {
                throw new Error('User not found');
            }
            
            // Update password
            users[userIndex].password = newPassword; // In real app, this should be hashed
            users[userIndex].updated_at = new Date().toISOString();
            
            updateUsersList(users);
            
            // Clean up reset data
            localStorage.removeItem('resetCode');
            localStorage.removeItem('resetEmail');
            localStorage.removeItem('resetCodeTime');
            
            showAlert('Password reset successfully! Redirecting to login...', 'success');
            
            // Redirect to login after delay
            setTimeout(() => {
                window.location.href = 'login.html';
            }, 2000);
        }

        function goToStep(step) {
            // Hide all steps
            document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
            
            // Show current step
            document.getElementById(`step${step}`).classList.add('active');
            currentStep = step;
            
            // Reset loading states
            showLoading('sendCode', false);
            showLoading('verifyCode', false);
            showLoading('resetPassword', false);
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

        function showLoading(form, show) {
            const btnText = document.getElementById(`${form}BtnText`);
            const loading = document.getElementById(`${form}Loading`);
            const btn = document.getElementById(`${form}Btn`);
            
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
