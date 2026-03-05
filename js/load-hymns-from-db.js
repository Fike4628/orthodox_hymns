// Load Hymns from Database API
// This file fetches hymns from the MySQL database via API

console.log('Loading hymns from database...');

// Override the loadHymns function to fetch from database
function loadHymns() {
    console.log('Fetching hymns from database API...');
    
    // Show loading indicator
    const contentArea = document.querySelector('.content-area');
    if (contentArea) {
        contentArea.innerHTML = '<div class="loading"><div class="spinner"></div><p>Loading hymns...</p></div>';
    }
    
    // Fetch hymns from database
    fetch('api/hymns.php')
        .then(response => {
            console.log('API Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('API Response:', data);
            
            if (data.success && data.data) {
                const hymns = data.data;
                console.log(`Loaded ${hymns.length} hymns from database`);
                
                // Transform database hymns to match expected format
                const transformedHymns = hymns.map(hymn => ({
                    id: hymn.id,
                    title_om: hymn.title_om || hymn.title_am || hymn.title_en || 'Untitled',
                    title_am: hymn.title_am,
                    title_en: hymn.title_en,
                    lyrics_om: hymn.lyrics_om || hymn.lyrics_am || hymn.lyrics_en || '',
                    lyrics_am: hymn.lyrics_am,
                    lyrics_en: hymn.lyrics_en,
                    categories: hymn.category_ids ? hymn.category_ids.split(',') : [],
                    status: hymn.status,
                    play_count: hymn.play_count || 0,
                    created_at: hymn.created_at
                }));
                
                console.log('Transformed hymns:', transformedHymns);
                
                // Store in localStorage for compatibility with existing code
                localStorage.setItem('uploadedHymns', JSON.stringify(transformedHymns));
                
                // Populate sidebar
                if (transformedHymns.length === 0) {
                    showEmptyState();
                } else {
                    populateSidebarWithHymns(transformedHymns);
                }
                
                // Clear loading indicator
                if (contentArea) {
                    contentArea.innerHTML = '';
                }
            } else {
                console.error('API returned error:', data.message);
                showErrorState('Failed to load hymns: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error fetching hymns:', error);
            showErrorState('Error loading hymns: ' + error.message);
            
            // Fallback to localStorage if API fails
            console.log('Falling back to localStorage...');
            try {
                const stored = localStorage.getItem('uploadedHymns');
                const uploadedHymns = stored ? JSON.parse(stored) : [];
                
                if (uploadedHymns.length > 0) {
                    console.log(`Loaded ${uploadedHymns.length} hymns from localStorage`);
                    populateSidebarWithHymns(uploadedHymns);
                    if (contentArea) {
                        contentArea.innerHTML = '';
                    }
                } else {
                    showEmptyState();
                }
            } catch (e) {
                console.error('Error loading from localStorage:', e);
                showEmptyState();
            }
        });
}

function showErrorState(message) {
    const contentArea = document.querySelector('.content-area');
    if (contentArea) {
        contentArea.innerHTML = `
            <div class="content-section">
                <div class="error-message" style="background: #f8d7da; color: #721c24; padding: 20px; border-radius: 5px; text-align: center;">
                    <i class="fas fa-exclamation-circle" style="font-size: 3rem; margin-bottom: 10px;"></i>
                    <h2>Error Loading Hymns</h2>
                    <p>${message}</p>
                    <button onclick="location.reload()" class="btn btn-primary" style="margin-top: 15px;">
                        <i class="fas fa-sync"></i> Retry
                    </button>
                </div>
            </div>
        `;
    }
}

function showEmptyState() {
    const contentArea = document.querySelector('.content-area');
    if (contentArea) {
        contentArea.innerHTML = `
            <div class="content-section">
                <div class="empty-state" style="text-align: center; padding: 50px 20px;">
                    <i class="fas fa-music" style="font-size: 5rem; color: #d4af37; margin-bottom: 20px;"></i>
                    <h2>No Hymns Yet</h2>
                    <p>Upload your first hymn to get started!</p>
                    <a href="upload.php" class="btn btn-primary" style="margin-top: 20px; display: inline-block; padding: 12px 24px; background: #2c1810; color: white; text-decoration: none; border-radius: 5px;">
                        <i class="fas fa-plus"></i> Upload Hymn
                    </a>
                </div>
            </div>
        `;
    }
}

// Auto-refresh hymns every 30 seconds to show newly uploaded hymns
// BUT only refresh if we're not currently viewing a hymn
setInterval(() => {
    // Check if user is currently viewing a hymn (content area has hymn-lyrics-fullscreen class)
    const contentArea = document.querySelector('.content-area');
    const isViewingHymn = contentArea && contentArea.querySelector('.hymn-lyrics-fullscreen');
    
    // Only refresh if NOT viewing a hymn
    if (!isViewingHymn) {
        console.log('Auto-refreshing hymns list...');
        loadHymns();
    } else {
        console.log('Skipping auto-refresh - user is viewing a hymn');
    }
}, 30000);

console.log('Database hymn loader initialized');
