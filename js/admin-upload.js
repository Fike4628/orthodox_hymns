// Admin Upload Functionality
console.log('Admin upload script loading...');

function openUploadModal() {
    const modal = document.createElement('div');
    modal.id = 'uploadModal';
    modal.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);display:flex;align-items:center;justify-content:center;z-index:10000;overflow-y:auto;padding:20px;';
    
    modal.innerHTML = `
        <div style="background:white;border-radius:15px;width:100%;max-width:700px;max-height:90vh;overflow-y:auto;box-shadow:0 10px 40px rgba(0,0,0,0.3);">
            <div style="background:linear-gradient(135deg,#2c1810 0%,#4a2c1a 100%);color:white;padding:25px;border-radius:15px 15px 0 0;display:flex;justify-content:space-between;align-items:center;">
                <h2 style="margin:0;font-size:1.5rem;"><i class="fas fa-cloud-upload-alt"></i> Upload Faarfannaa</h2>
                <button onclick="closeUploadModal()" style="background:none;border:none;color:white;font-size:1.5rem;cursor:pointer;padding:5px 10px;"><i class="fas fa-times"></i></button>
            </div>
            <div style="padding:30px;">
                <form id="adminHymnUploadForm" method="POST">
                    <div style="margin-bottom:25px;">
                        <label style="display:block;margin-bottom:8px;color:#2c1810;font-weight:600;"><i class="fas fa-heading"></i> Title *</label>
                        <input type="text" name="title" required style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;box-sizing:border-box;">
                    </div>
                    <div style="margin-bottom:25px;">
                        <label style="display:block;margin-bottom:8px;color:#2c1810;font-weight:600;"><i class="fas fa-file-alt"></i> Lyrics *</label>
                        <textarea name="lyrics" required rows="8" style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;box-sizing:border-box;font-family:inherit;"></textarea>
                    </div>
                    <div style="margin-bottom:25px;">
                        <label style="display:block;margin-bottom:8px;color:#2c1810;font-weight:600;"><i class="fas fa-tags"></i> Category *</label>
                        <select name="category" required style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;box-sizing:border-box;">
                            <option value="">-- Select Category --</option>
                            <option value="1">Fannoo (Masqala)</option>
                            <option value="2">Dhaloota Kiristoos</option>
                            <option value="3">Cuuphaa (Timkat)</option>
                            <option value="4">Hosaa'iinaa</option>
                            <option value="5">Du'aa Ka'uumsaa</option>
                            <option value="6">Bara Haarawaa</option>
                            <option value="7">Yeroo Hundaa</option>
                            <option value="8">Dubartii Maariyaam</option>
                            <option value="9">Ergammootaa</option>
                            <option value="10">Qulqullootaa</option>
                            <option value="11">Faaruu Gaabii</option>
                        </select>
                    </div>
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" onclick="closeUploadModal()" style="padding:12px 24px;border:2px solid #e0e0e0;background:white;color:#666;border-radius:8px;cursor:pointer;"><i class="fas fa-times"></i> Cancel</button>
                        <button type="submit" id="adminSubmitBtn" style="padding:12px 24px;border:none;background:#2c1810;color:white;border-radius:8px;cursor:pointer;"><i class="fas fa-cloud-upload-alt"></i> Upload</button>
                    </div>
                    <div id="adminUploadSuccess" style="display:none;margin-top:20px;padding:15px;background:#d4edda;color:#155724;border-radius:8px;"><i class="fas fa-check-circle"></i> <span id="adminSuccessText"></span></div>
                    <div id="adminUploadError" style="display:none;margin-top:20px;padding:15px;background:#f8d7da;color:#721c24;border-radius:8px;"><i class="fas fa-exclamation-circle"></i> <span id="adminErrorText"></span></div>
                </form>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    document.getElementById('adminHymnUploadForm').addEventListener('submit', handleAdminUpload);
}

function closeUploadModal() {
    const modal = document.getElementById('uploadModal');
    if (modal) modal.remove();
}

function handleAdminUpload(e) {
    e.preventDefault();
    console.log('Admin upload started');
    
    const formData = new FormData(e.target);
    const submitBtn = document.getElementById('adminSubmitBtn');
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
    
    fetch('api/upload_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Response:', data);
        if (data.success) {
            document.getElementById('adminSuccessText').textContent = data.message;
            document.getElementById('adminUploadSuccess').style.display = 'block';
            document.getElementById('adminHymnUploadForm').reset();
            setTimeout(() => {
                closeUploadModal();
                if (typeof loadHymnsData === 'function') loadHymnsData();
            }, 2000);
        } else {
            document.getElementById('adminErrorText').textContent = data.message;
            document.getElementById('adminUploadError').style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('adminErrorText').textContent = 'Network error: ' + error.message;
        document.getElementById('adminUploadError').style.display = 'block';
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-cloud-upload-alt"></i> Upload';
    });
}

console.log('Admin upload script loaded');
