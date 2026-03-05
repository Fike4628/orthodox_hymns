<!DOCTYPE html>
<html lang="om" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Faarfannaa - Ethiopian Orthodox Hymns</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .upload-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .upload-form {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #fafafa;
        }
        
        .form-section h3 {
            color: #2c1810;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-section h3 i {
            color: #d4af37;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c1810;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #d4af37;
            box-shadow: 0 0 0 2px rgba(212,175,55,0.2);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn-upload {
            background: #2c1810;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-upload:hover {
            background: #4a2c1a;
            transform: translateY(-2px);
        }
        
        .btn-upload:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            display: none;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            display: none;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-top">
            <div class="container">
                <div class="logo">
                    <img src="images/logo.png" alt="GAREE FAARUU YMYHKAO logo" class="church-logo">
                    <h1>GAREE FAARUU YMYHKAO</h1>
                    <span>Haramaya University Oromo Language Choir</span>
                </div>
                <div class="header-actions">
                    <a href="index.html" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Home
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="main-container">
        <main class="content">
            <div class="upload-container">
                <div class="upload-form">
                    <h2 style="text-align: center; color: #2c1810; margin-bottom: 30px;">
                        <i class="fas fa-cloud-upload-alt"></i> Upload Faarfannaa
                    </h2>
                    
                    <form id="hymnUploadForm" method="POST">
                        <!-- Basic Information -->
                        <div class="form-section">
                            <h3><i class="fas fa-info-circle"></i> Odeeffannoo Guutuu</h3>
                            
                            <div class="form-group">
                                <label for="title">Maqaan Faarfannaa (Hymn Title) *</label>
                                <input type="text" id="title" name="title" class="form-control" required>
                                <small id="titleError" style="color: red; display: none;">This title already exists!</small>
                            </div>
                        </div>

                        <!-- Lyrics -->
                        <div class="form-section">
                            <h3><i class="fas fa-file-alt"></i> Qabxii Faarfannaa (Lyrics)</h3>
                            
                            <div class="form-group">
                                <label for="lyrics">Qabxii Faarfannaa *</label>
                                <textarea id="lyrics" name="lyrics" class="form-control" rows="6" placeholder="Qabxii faarfannaa kunoo galchi..." required></textarea>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="form-section">
                            <h3><i class="fas fa-tags"></i> Gosaawwan (Category)</h3>
                            
                            <div class="form-group">
                                <label for="category">Gosaa Filadhu (Select Category) *</label>
                                <select id="category" name="category" class="form-control" required>
                                    <option value="">-- Gosaa Filadhu / Select Category --</option>
                                    <option value="1">Fannoo (Masqala) - Finding of the Cross</option>
                                    <option value="2">Faarfannaa Dhaloota Kiristoos - Christmas Hymns</option>
                                    <option value="3">Faarfannaa Cuuphaa (Timkat) - Epiphany Hymns</option>
                                    <option value="4">Faarfannaa Hosaa'iinaa - Palm Sunday Hymns</option>
                                    <option value="5">Faarfannaa Du'aa Ka'uumsaa - Resurrection/Easter Hymns</option>
                                    <option value="6">Faarfannaa Bara Haarawaa - New Year Hymns</option>
                                    <option value="7">Faarfannaa Yeroo Hundaa - General/Anytime Hymns</option>
                                    <option value="8">Faarfannaa Dubartii Maariyaam - Hymns of St. Mary</option>
                                    <option value="9">Faarfannaa Ergammootaa - Apostles Hymns</option>
                                    <option value="10">Faarfannaa Qulqullootaa - Saints Hymns</option>
                                    <option value="11">Faarfannaa Faaruu Gaabii - Fasting/Lent Hymns</option>
                                </select>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div style="text-align: center; margin-top: 30px;">
                            <button type="submit" class="btn-upload" id="submitBtn">
                                <i class="fas fa-cloud-upload-alt"></i> Upload Faarfannaa
                            </button>
                        </div>

                        <!-- Success/Error Messages -->
                        <div class="success-message" id="successMessage">
                            <i class="fas fa-check-circle"></i> <span id="successText">Faarfannaa siifameera! Upload success!</span>
                        </div>
                        
                        <div class="error-message" id="errorMessage">
                            <i class="fas fa-exclamation-circle"></i> <span id="errorText">Error uploading hymn</span>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Real-time duplicate title check
        let titleCheckTimeout;
        document.getElementById('title').addEventListener('input', function() {
            const title = this.value.trim();
            const titleError = document.getElementById('titleError');
            
            clearTimeout(titleCheckTimeout);
            
            if (title.length < 3) {
                titleError.style.display = 'none';
                return;
            }
            
            titleCheckTimeout = setTimeout(() => {
                fetch('api/check_duplicate_title.php?title=' + encodeURIComponent(title))
                    .then(response => response.json())
                    .then(data => {
                        if (data.exists) {
                            titleError.style.display = 'block';
                            this.setCustomValidity('This title already exists');
                        } else {
                            titleError.style.display = 'none';
                            this.setCustomValidity('');
                        }
                    })
                    .catch(error => {
                        console.error('Error checking title:', error);
                        titleError.style.display = 'none';
                        this.setCustomValidity('');
                    });
            }, 500);
        });
        
        // Form submission with AJAX
        document.getElementById('hymnUploadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            console.log('Form submitted');
            
            // Get form data
            const formData = new FormData(this);
            const submitBtn = document.getElementById('submitBtn');
            
            // Validate
            const title = formData.get('title').trim();
            const lyrics = formData.get('lyrics').trim();
            const category = formData.get('category');
            
            if (!title) {
                showError('Title is required!');
                return;
            }
            
            if (!lyrics) {
                showError('Lyrics are required!');
                return;
            }
            
            if (!category) {
                showError('Please select a category!');
                return;
            }
            
            // Disable submit button
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            
            console.log('Sending data to server:', {
                title: title,
                lyrics: lyrics,
                category: category
            });
            
            // Send AJAX request
            fetch('api/upload_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                
                if (data.success) {
                    showSuccess(data.message);
                    
                    // Reset form
                    document.getElementById('hymnUploadForm').reset();
                    
                    // Redirect after 2 seconds
                    setTimeout(() => {
                        window.location.href = 'index.html';
                    }, 2000);
                } else {
                    showError(data.message || 'Upload failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Network error: ' + error.message);
            })
            .finally(() => {
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-cloud-upload-alt"></i> Upload Faarfannaa';
            });
        });

        function showSuccess(message) {
            const successMessage = document.getElementById('successMessage');
            const successText = document.getElementById('successText');
            successText.textContent = message;
            successMessage.style.display = 'block';
            
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 5000);
        }

        function showError(message) {
            const errorMessage = document.getElementById('errorMessage');
            const errorText = document.getElementById('errorText');
            errorText.textContent = message;
            errorMessage.style.display = 'block';
            
            setTimeout(() => {
                errorMessage.style.display = 'none';
            }, 5000);
        }
    </script>
</body>
</html>
