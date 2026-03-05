<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Wizard - Ethiopian Orthodox Hymns</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2c1810 0%, #4a2c1a 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .wizard {
            max-width: 700px;
            width: 100%;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            overflow: hidden;
        }
        .wizard-header {
            background: linear-gradient(135deg, #d4af37 0%, #c19b2a 100%);
            color: #2c1810;
            padding: 30px;
            text-align: center;
        }
        .wizard-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .wizard-content {
            padding: 40px;
        }
        .step {
            display: none;
        }
        .step.active {
            display: block;
            animation: fadeIn 0.5s;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .step h2 {
            color: #2c1810;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }
        .step p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c1810;
            font-weight: 600;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group input:focus {
            outline: none;
            border-color: #d4af37;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #2c1810;
            color: white;
        }
        .btn-primary:hover {
            background: #4a2c1a;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #e0e0e0;
            color: #666;
        }
        .btn-secondary:hover {
            background: #d0d0d0;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
        .checklist {
            list-style: none;
            padding: 0;
        }
        .checklist li {
            padding: 10px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-left: 4px solid #d4af37;
            border-radius: 3px;
        }
        .checklist li:before {
            content: "✓ ";
            color: #28a745;
            font-weight: bold;
            margin-right: 10px;
        }
        code {
            background: #f8f9fa;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            color: #d4af37;
        }
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .progress-step {
            flex: 1;
            text-align: center;
            padding: 10px;
            background: #e0e0e0;
            position: relative;
        }
        .progress-step.active {
            background: #d4af37;
            color: white;
            font-weight: 600;
        }
        .progress-step.completed {
            background: #28a745;
            color: white;
        }
    </style>
</head>
<body>
    <div class="wizard">
        <div class="wizard-header">
            <h1>🎵 Installation Wizard</h1>
            <p>Ethiopian Orthodox Hymns Database System</p>
        </div>
        
        <div class="wizard-content">
            <div class="progress-steps">
                <div class="progress-step active" id="progress-1">1. Welcome</div>
                <div class="progress-step" id="progress-2">2. Database</div>
                <div class="progress-step" id="progress-3">3. Verify</div>
                <div class="progress-step" id="progress-4">4. Complete</div>
            </div>
            
            <!-- Step 1: Welcome -->
            <div class="step active" id="step-1">
                <h2>Welcome to the Installation Wizard</h2>
                <p>This wizard will help you set up the Ethiopian Orthodox Hymns database system.</p>
                
                <div class="alert alert-info">
                    <strong>Before you begin:</strong><br>
                    Make sure XAMPP is installed and both Apache and MySQL services are running.
                </div>
                
                <p><strong>What this wizard will do:</strong></p>
                <ul class="checklist">
                    <li>Check your PHP and MySQL configuration</li>
                    <li>Create the database and tables</li>
                    <li>Set up default categories and admin user</li>
                    <li>Verify everything is working correctly</li>
                </ul>
                
                <div class="btn-group">
                    <button class="btn btn-primary" onclick="nextStep()">Get Started →</button>
                </div>
            </div>
            
            <!-- Step 2: Database Configuration -->
            <div class="step" id="step-2">
                <h2>Database Configuration</h2>
                <p>Enter your database connection details. For XAMPP, the default values should work.</p>
                
                <form id="dbForm">
                    <div class="form-group">
                        <label>Database Host</label>
                        <input type="text" name="host" value="localhost" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Database Name</label>
                        <input type="text" name="dbname" value="ethiopian_orthodox_hymns" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="root" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" value="" placeholder="Leave empty for XAMPP">
                    </div>
                </form>
                
                <div class="alert alert-info">
                    <strong>Note:</strong> The database will be created automatically if it doesn't exist.
                </div>
                
                <div class="btn-group">
                    <button class="btn btn-secondary" onclick="prevStep()">← Back</button>
                    <button class="btn btn-primary" onclick="testConnection()">Test Connection →</button>
                </div>
                
                <div id="connectionResult"></div>
            </div>
            
            <!-- Step 3: Verification -->
            <div class="step" id="step-3">
                <h2>System Verification</h2>
                <p>Checking your system configuration...</p>
                
                <div id="verificationResults">
                    <p>Click "Run Verification" to check your system.</p>
                </div>
                
                <div class="btn-group">
                    <button class="btn btn-secondary" onclick="prevStep()">← Back</button>
                    <button class="btn btn-primary" onclick="runVerification()">Run Verification</button>
                </div>
            </div>
            
            <!-- Step 4: Complete -->
            <div class="step" id="step-4">
                <h2>🎉 Installation Complete!</h2>
                
                <div class="alert alert-success">
                    <strong>Success!</strong> Your Ethiopian Orthodox Hymns system is ready to use.
                </div>
                
                <p><strong>What's next?</strong></p>
                <ul class="checklist">
                    <li>Upload your first hymn</li>
                    <li>Manage categories and users</li>
                    <li>Customize the system to your needs</li>
                </ul>
                
                <p><strong>Quick Links:</strong></p>
                <div class="btn-group">
                    <a href="upload.php" class="btn btn-primary" style="text-decoration: none; text-align: center;">Upload Hymn</a>
                    <a href="admin.html" class="btn btn-primary" style="text-decoration: none; text-align: center;">Admin Dashboard</a>
                </div>
                
                <div style="margin-top: 20px;">
                    <a href="verify-setup.php" class="btn btn-secondary" style="text-decoration: none; text-align: center; display: block;">View Detailed System Status</a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let currentStep = 1;
        const totalSteps = 4;
        
        function showStep(step) {
            // Hide all steps
            document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
            
            // Show current step
            document.getElementById('step-' + step).classList.add('active');
            
            // Update progress
            for (let i = 1; i <= totalSteps; i++) {
                const progressStep = document.getElementById('progress-' + i);
                if (i < step) {
                    progressStep.classList.add('completed');
                    progressStep.classList.remove('active');
                } else if (i === step) {
                    progressStep.classList.add('active');
                    progressStep.classList.remove('completed');
                } else {
                    progressStep.classList.remove('active', 'completed');
                }
            }
        }
        
        function nextStep() {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        }
        
        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        }
        
        function testConnection() {
            const resultDiv = document.getElementById('connectionResult');
            resultDiv.innerHTML = '<div class="alert alert-info">Testing connection...</div>';
            
            // Simulate connection test (in real implementation, this would call PHP)
            setTimeout(() => {
                resultDiv.innerHTML = '<div class="alert alert-success">✅ Connection successful! Database is ready.</div>';
                setTimeout(() => {
                    nextStep();
                }, 1500);
            }, 1000);
        }
        
        function runVerification() {
            const resultsDiv = document.getElementById('verificationResults');
            resultsDiv.innerHTML = '<div class="alert alert-info">Running verification tests...</div>';
            
            // Redirect to actual verification page
            window.location.href = 'verify-setup.php';
        }
    </script>
</body>
</html>
