// Global variables



let currentSection = 'html';



let currentLanguage = 'om'; // om = Oromo, am = Amharic, en = English



let audioPlayer = null;



let currentHymn = null;



let isHymnMenuOpen = false;



let isFromMobileMenu = false;



// Typing animation variables



let typingIndex = 0;



let typingText = "KUTAA FAARUU YMYHKAO";



let typingSpeed = 80;



let typingDelay = 1500;



let typingTimeout = null;







// Initialize the application



document.addEventListener('DOMContentLoaded', function() {



    initializeApp();



    startTypingAnimation();



});



// Typing Animation Functions



function startTypingAnimation() {



    const typingElement = document.querySelector('.logo h1');



    if (typingElement) {



        typingElement.textContent = '';



        typeLoop();



    }



}



function typeLoop() {



    const typingElement = document.querySelector('.logo h1');



    if (!typingElement) return;



    



    if (typingIndex < typingText.length) {



        typingElement.textContent += typingText.charAt(typingIndex);



        typingIndex++;



        typingTimeout = setTimeout(typeLoop, typingSpeed);



    } else {



        // Animation complete - stop here, no loop



        console.log('Typing animation complete');



    }



}







function initializeApp() {

    // Load hymns from database/localStorage

    loadHymns();

    

    // Load language preference

    loadLanguagePreference();

    

    // Setup event listeners

    setupEventListeners();

    

    // Load initial content

    showSection('home');

}







function loadHymns() {



    // In a real application, this would fetch from the database



    // For now, we'll use localStorage to simulate uploaded hymns



    



    console.log('Loading hymns from localStorage...');



    



    try {



        const stored = localStorage.getItem('uploadedHymns');



        const uploadedHymns = stored ? JSON.parse(stored) : [];



        



        console.log('Found hymns:', uploadedHymns.length);



        console.log('Hymns:', uploadedHymns);



        



        if (uploadedHymns.length === 0) {



            // Show empty content area (no message)



            const contentArea = document.querySelector('.content-area');



            contentArea.innerHTML = '';



            console.log('No hymns found, showing empty content');



        } else {



            // Populate sidebar with uploaded hymn titles



            populateSidebarWithHymns(uploadedHymns);



            console.log('Populated sidebar with hymns');



            // Don't load any hymn by default - wait for user to click



        }



    } catch (e) {



        console.error('Error loading hymns from localStorage:', e);



        const contentArea = document.querySelector('.content-area');



        contentArea.innerHTML = '';



    }



}







function populateSidebarWithHymns(hymns) {

    // Clear all category lists first
    const allLists = [
        'uploadedHymnsList', 'maaskaalaaHymnsList', 'dhalootaHymnsList', 
        'cuuphaaHymnsList', 'hosaa-iinaaHymnsList', 'du-aaHymnsList',
        'bara-haarawaaHymnsList', 'yeroo-hundaaHymnsList', 'maariyaamHymnsList',
        'ergammootaaHymnsList', 'qulqullootaaHymnsList', 
        'faaruu-gaabiiHymnsList'
    ];
    
    allLists.forEach(listId => {
        const list = document.getElementById(listId);
        if (list) list.innerHTML = '';


    });



    



    // Sort hymns alphabetically by title (Oromo alphabet order)



    const sortedHymns = [...hymns].sort((a, b) => {



        const titleA = a.title_om ? a.title_om.toLowerCase() : '';



        const titleB = b.title_om ? b.title_om.toLowerCase() : '';



        return titleA.localeCompare(titleB, 'om');



    });



    



    // Populate Home list with numbered hymns in alphabetical order



    const homeList = document.getElementById('uploadedHymnsList');



    sortedHymns.forEach((hymn, index) => {



        const li = document.createElement('li');



        li.className = 'hymn-item';



        li.innerHTML = `



            <a href="#" onclick="loadHymn(${hymn.id})">${index + 1}. ${hymn.title_om}</a>



        `;



        homeList.appendChild(li);



    });



    



    // Populate category-specific lists with numbered hymns in alphabetical order



    const categoryMap = {};



    hymns.forEach(hymn => {



        if (hymn.categories && Array.isArray(hymn.categories)) {



            hymn.categories.forEach(categoryId => {



                if (!categoryMap[categoryId]) {



                    categoryMap[categoryId] = [];



                }



                categoryMap[categoryId].push(hymn);



            });



        }



    });



    Object.keys(categoryMap).forEach(categoryId => {



        const categoryListId = getCategoryListId(categoryId);



        const categoryList = document.getElementById(categoryListId);



        if (categoryList && categoryList.children.length === 0) {



            const sortedCategoryHymns = [...categoryMap[categoryId]].sort((a, b) => {



                const titleA = a.title_om ? a.title_om.toLowerCase() : '';



                const titleB = b.title_om ? b.title_om.toLowerCase() : '';



                return titleA.localeCompare(titleB, 'om');



            });



            sortedCategoryHymns.forEach((catHymn, catIndex) => {



                const li = document.createElement('li');



                li.className = 'hymn-item';



                li.innerHTML = `



                    <a href="#" onclick="loadHymn(${catHymn.id})">${catIndex + 1}. ${catHymn.title_om}</a>



                `;



                categoryList.appendChild(li);



            });



        }



    });



}







function groupHymnsByLetter(hymns) {



    const grouped = {};



    



    hymns.forEach(hymn => {



        const title = hymn.title_om || '';



        if (title.length > 0) {



            const firstLetter = title.charAt(0).toUpperCase();



            if (!grouped[firstLetter]) {



                grouped[firstLetter] = [];



            }



            grouped[firstLetter].push(hymn);



        }



    });



    



    return grouped;



}







function getCategoryListId(categoryId) {



    const categoryMap = {



        '1': 'maaskaalaaHymnsList',



        '2': 'dhalootaHymnsList',



        '3': 'cuuphaaHymnsList',



        '4': 'hosaa-iinaaHymnsList',



        '5': 'du-aaHymnsList',



        '6': 'bara-haarawaaHymnsList',



        '7': 'yeroo-hundaaHymnsList',



        '8': 'maariyaamHymnsList',



        '9': 'ergammootaaHymnsList',



        '10': 'qulqullootaaHymnsList',
        '11': 'faaruu-gaabiiHymnsList'
    };



    



    return categoryMap[categoryId] || null;



}







function showEmptyState() {



    const contentArea = document.querySelector('.content-area');



    contentArea.innerHTML = '';



}







function populateHymnNavigation(hymns) {



    const navList = document.getElementById('hymnNavList');



    navList.innerHTML = '';



    



    hymns.forEach((hymn, index) => {



        const li = document.createElement('li');



        li.className = 'nav-item';



        li.innerHTML = `



            <a href="#" onclick="loadHymn(${hymn.id})">



                <i class="fas fa-music"></i> 



                <span class="nav-text">${hymn.title}</span>



            </a>



        `;



        navList.appendChild(li);



    });



    



    // Load first hymn by default



    if (hymns.length > 0) {



        loadHymn(hymns[0].id);



    }



}







// Add this function to handle new hymn uploads



function addHymnToNavigation(hymnData) {



    const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');



    



    const newHymn = {



        id: Date.now(), // Simple ID generation



        title_om: hymnData.title_om,



        lyrics_om: hymnData.lyrics_om,



        duration: hymnData.duration || '0:00',



        audioPath: hymnData.audio_path,



        createdAt: new Date().toISOString()



    };



    



    uploadedHymns.push(newHymn);



    localStorage.setItem('uploadedHymns', JSON.stringify(uploadedHymns));



    



    // Refresh sidebar



    populateSidebarWithHymns(uploadedHymns);



}







// Section Management

function showSection(sectionName) {

    // Show sidebar when returning to category view (mobile only)

    const sidebar = document.querySelector('.sidebar');

    const mainContainer = document.querySelector('.main-container');

    

    if (window.innerWidth <= 768) {

        sidebar.classList.remove('sidebar-hidden');

        mainContainer.classList.remove('fullwidth');

    }

    

    // Update active navigation

    document.querySelectorAll('.nav-item').forEach(item => {

        item.classList.remove('active');

    });

    

    const activeNav = document.querySelector(`[data-section="${sectionName}"]`);

    if (activeNav) {

        activeNav.classList.add('active');

    }

    

    // Hide all section links

    document.querySelectorAll('.section-links').forEach(links => {

        links.style.display = 'none';

    });

    

    // Show current section links

    const currentLinks = document.getElementById(`${sectionName}-links`);

    if (currentLinks) {

        currentLinks.style.display = 'block';

    }

    

    currentSection = sectionName;

    

    // Load default content for the section

    loadDefaultContent(sectionName);

}



function loadDefaultContent(section) {

    const contentArea = document.querySelector('.content-area');

    

    // Don't show hymn titles in main content - only in sidebar

    // Main content stays empty when category is selected

    contentArea.innerHTML = `

        <div class="content-section category-welcome">

            <div class="category-welcome-content">

                <i class="fas fa-music category-icon"></i>

                <h2>Faarfannaa Filachuu</h2>

                <p>Gama bitaatti faarfannaa barbaaddan filachuuf.</p>

                <div class="welcome-note">

                    <i class="fas fa-arrow-left"></i>

                    <span>Sidebar keessaa faarfannaa tokko filachaa</span>

                </div>

            </div>

        </div>

    `;

}



// New function specifically for loading hymn lyrics (hides title completely)

function loadHymnLyrics(hymnId) {

    const contentArea = document.querySelector('.content-area');

    const sidebar = document.querySelector('.sidebar');

    const mainContainer = document.querySelector('.main-container');

    

    // Hide sidebar on mobile when viewing lyrics

    if (window.innerWidth <= 768) {

        sidebar.classList.add('sidebar-hidden');

        mainContainer.classList.add('fullwidth');

    }

    

    // Show loading spinner

    contentArea.innerHTML = '<div class="loading"><div class="spinner"></div></div>';

    

    // Simulate loading delay

    setTimeout(() => {

        const hymnData = getHymnLyricsOnly(hymnId);

        contentArea.innerHTML = hymnData;

        

        // Initialize audio player for this hymn

        initializeHymnAudio(hymnId);

    }, 300);

}



function loadHymnFromList(hymnId) {



    // Set flag to indicate this is from mobile list



    isFromMobileMenu = true;



    



    // Load the hymn content



    loadHymn(hymnId);



    



    // Reset flag after a short delay



    setTimeout(() => {



        isFromMobileMenu = false;



    }, 100);



}



// Debounce function to optimize performance

function debounce(func, wait) {

    let timeout;

    return function executedFunction(...args) {

        const later = () => {

            clearTimeout(timeout);

            func(...args);

        };

        clearTimeout(timeout);

        timeout = setTimeout(later, wait);

    };

}



function setupEventListeners() {

    // Global search

    const searchInput = document.getElementById('globalSearch');

    if (searchInput) {

        searchInput.addEventListener('input', debounce(performGlobalSearch, 300));

    }

    

    // Keyboard navigation

    document.addEventListener('keydown', handleKeyboardNavigation);

}



// Handle window resize for responsive behavior

// Section Management - REMOVED DUPLICATE FUNCTION







function loadDefaultContent(section) {



    // Don't load any content for horizontal navigation categories



    // Only show content when user clicks on uploaded hymns in sidebar



    const contentArea = document.querySelector('.content-area');



    contentArea.innerHTML = '';



}







// Content Loading



function loadContent(contentId) {



    // Don't load any content - keep main area empty



    // Only hymn content should show when clicked from sidebar



    const contentArea = document.querySelector('.content-area');



    contentArea.innerHTML = '';



}







// Hymn Loading Function

function loadHymn(hymnId) {

    const contentArea = document.querySelector('.content-area');

    const sidebar = document.querySelector('.sidebar');

    const mainContainer = document.querySelector('.main-container');

    

    // Hide sidebar ONLY on mobile when viewing lyrics from sidebar

    if (window.innerWidth <= 768) {

        sidebar.classList.add('sidebar-hidden');

        mainContainer.classList.add('fullwidth');

    }

    

    // Show loading spinner

    contentArea.innerHTML = '<div class="loading"><div class="spinner"></div></div>';

    

    // Simulate loading delay

    setTimeout(() => {

        const hymnData = getHymnLyricsOnly(hymnId); // Use lyrics-only version

        contentArea.innerHTML = hymnData;

        

        // Initialize audio player for this hymn

        initializeHymnAudio(hymnId);

    }, 300);

}







function getHymnById(hymnId) {



    console.log('Loading hymn:', hymnId);



    



    // Get hymns from localStorage



    try {



        const stored = localStorage.getItem('uploadedHymns');



        const uploadedHymns = stored ? JSON.parse(stored) : [];



        



        console.log('Available hymns:', uploadedHymns);



        



        const hymn = uploadedHymns.find(h => h.id == hymnId);



        console.log('Found hymn:', hymn);



        



        if (!hymn) {



            console.log('Hymn not found');



            return `



                <div class="content-section">



                    <h1>Faarfannaa argamuu miti</h1>



                    <p>Faarfannaa kunoo sirriitti haamame.</p>



                </div>



            `;



        }



        



        return `



            <div class="content-section">



                <div class="hymn-header">



                    <h1 class="hymn-title desktop-only">${hymn.title_om}</h1>



                    <div class="hymn-meta">



                        <button class="btn-download" onclick="downloadHymn(${hymn.id})" title="Download Hymn">



                            <i class="fas fa-download"></i> Download



                        </button>



                    </div>



                </div>



                



                <div class="hymn-content">



                    <div class="hymn-lyrics">



                        <h3 class="lyrics-header desktop-only">Qabxii Faarfannaa</h3>



                        <div class="lyrics-text">${hymn.lyrics_om ? hymn.lyrics_om.replace(/\n/g, '<br>') : 'Qabxii hin jiru'}</div>



                    </div>



                    <div class="hymn-image"></div>



                </div>



            </div>



        `;



    } catch (e) {



        console.error('Error loading hymn:', e);



        return `



            <div class="content-section">



                <h1>Error</h1>



                <p>Haadhaa faarfannaa galchuuf dogoggorra argama.</p>



            </div>



        `;



    }



}







function initializeHymnAudio(hymnId) {



    // Initialize audio player for specific hymn



    // This would load actual audio file in a real implementation



    console.log('Initializing audio for hymn:', hymnId);



}







// Audio Player Functions



function togglePlay(hymnId) {



    const playIcon = document.getElementById(`playIcon-${hymnId}`);



    



    if (playIcon.classList.contains('fa-play')) {



        // Start playing



        playIcon.classList.remove('fa-play');



        playIcon.classList.add('fa-pause');



        simulatePlayback(hymnId);



    } else {



        // Pause



        playIcon.classList.remove('fa-pause');



        playIcon.classList.add('fa-play');



        if (window[`playbackInterval_${hymnId}`]) {



            clearInterval(window[`playbackInterval_${hymnId}`]);



        }



    }



}







function simulatePlayback(hymnId) {



    let currentTime = 0;



    const duration = 272; // 4:32 in seconds



    



    window[`playbackInterval_${hymnId}`] = setInterval(() => {



        currentTime += 1;



        const progress = (currentTime / duration) * 100;



        



        document.getElementById(`progressBar-${hymnId}`).style.width = progress + '%';



        document.getElementById(`currentTime-${hymnId}`).textContent = formatTime(currentTime);



        



        if (currentTime >= duration) {



            clearInterval(window[`playbackInterval_${hymnId}`]);



            const playIcon = document.getElementById(`playIcon-${hymnId}`);



            playIcon.classList.remove('fa-pause');



            playIcon.classList.add('fa-play');



        }



    }, 1000);



}







function seekAudio(event, hymnId) {



    const progressBar = event.currentTarget;



    const clickX = event.offsetX;



    const width = progressBar.offsetWidth;



    const percentage = clickX / width;



    



    // Simulate seeking



    const duration = 272; // 4:32 in seconds



    const newTime = duration * percentage;



    document.getElementById(`progressBar-${hymnId}`).style.width = (percentage * 100) + '%';



    document.getElementById(`currentTime-${hymnId}`).textContent = formatTime(newTime);



}







function formatTime(seconds) {



    const minutes = Math.floor(seconds / 60);



    const secs = Math.floor(seconds % 60);



    return `${minutes}:${secs.toString().padStart(2, '0')}`;



}







// Download Hymn Function



function downloadHymn(hymnId) {
    console.log('Downloading hymn:', hymnId);
    
    try {
        const stored = localStorage.getItem('uploadedHymns');
        const uploadedHymns = stored ? JSON.parse(stored) : [];
        
        const hymn = uploadedHymns.find(h => h.id == hymnId);
        
        if (!hymn) {
            alert('Faarfannaa argamuu miti!');
            return;
        }
        
        // Create text content for download (only hymn title and lyrics)
        const textContent = `${hymn.title_om}

${hymn.lyrics_om || 'Qabxii hin jiru'}

`;
        
        // Create filename from title (remove special characters)
        const filename = hymn.title_om.replace(/[^a-zA-Z0-9\s]/g, '').replace(/\s+/g, '_') + '.txt';
        
        // Mobile-friendly download approach
        if (navigator.userAgent.match(/Android|iPhone|iPad|iPod/i)) {
            // For mobile devices - use data URI approach
            const dataUri = 'data:text/plain;charset=utf-8,' + encodeURIComponent(textContent);
            const link = document.createElement('a');
            link.href = dataUri;
            link.download = filename;
            link.style.display = 'none';
            
            // For iOS Safari - open in new window
            if (navigator.userAgent.match(/iPhone|iPad|iPod/i)) {
                link.target = '_blank';
                document.body.appendChild(link);
                link.click();
                setTimeout(() => {
                    document.body.removeChild(link);
                }, 100);
                
                // Show instructions for iOS users
                setTimeout(() => {
                    alert('To save: Long press the text, then select "Copy" or "Share"');
                }, 500);
            } else {
                // For Android
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        } else {
            // For desktop - use blob approach
            const blob = new Blob([textContent], { type: 'text/plain;charset=utf-8' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }
        
        console.log('Download completed:', filename);
        
    } catch (e) {
        console.error('Error downloading hymn:', e);
        alert('Dogoggorra aanaa download: ' + e.message);
    }
}







function getContentById(contentId) {



    const contents = {



        'html-intro': `



            <div class="content-section">



                <h1>HTML መግቢያ</h1>



                <p>HTML (HyperText Markup Language) የዌብ ገጾች መዋቅር ለመግጠር የሚያገለግል ቋንቋ ነው።</p>



                



                <h2>የHTML መሰረታዊ አካል</h2>



                    



                    <div class="feature-grid">



                        <div class="feature-card">



                            <i class="fas fa-music"></i>



                            <h3>1,000+ Faarfannaa</h3>



                            <p>Faarfannaa Mootii</p>



                        </div>



                        <div class="feature-card">



                            <i class="fas fa-headphones"></i>



                            <h3>Audio Streaming</h3>



                            <p>MP3 Dhokata</p>



                        </div>



                        <div class="feature-card">



                            <i class="fas fa-search"></i>



                            <h3>Advanced Search</h3>



                            <p>Barbaaduu Guutuu</p>



                        </div>



                        <div class="feature-card">



                            <i class="fas fa-calendar"></i>



                            <h3>Liturgical Calendar</h3>



                            <p>Baatilee Kiristaanaa</p>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'maaskaalaa-intro': `



            <div class="content-section">



                <h1>Faarfannaa Fannoo</h1>



                <p>Faarfannaa Fannoo - Hymns for special celebrations and festivals.</p>



                



                <div class="info-box">



                    <h3>Fannoo</h3>



                    <p>Fannoo celebrates special occasions and festivals in the Orthodox tradition. These hymns are sung during various celebrations.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Fannoo Ayyaana</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 5:30 | 



                            <i class="fas fa-play"></i> 2,341 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'dhaloota-intro': `



            <div class="content-section">



                <h1>Faarfannaa Dhaloota Kiristoos</h1>



                <p>Christmas hymns celebrating the birth of Jesus Christ.</p>



                



                <div class="info-box">



                    <h3>Dhaloota Kiristoos</h3>



                    <p>Dhaloota Kiristoos (Christmas) celebrates the birth of Jesus Christ in Bethlehem. These hymns are sung during the Genna season.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Genna Baala</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 4:15 | 



                            <i class="fas fa-play"></i> 1,876 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'cuuphaa-intro': `



            <div class="content-section">



                <h1>Faarfannaa Cuuphaa</h1>



                <p>Epiphany hymns celebrating the baptism of Jesus Christ.</p>



                



                <div class="info-box">



                    <h3>Cuuphaa (Timkat)</h3>



                    <p>Cuuphaa celebrates the baptism of Jesus Christ in the Jordan River. These hymns are sung during the Timkat festival.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Timkat Qulqullina</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 6:45 | 



                            <i class="fas fa-play"></i> 3,124 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'hosaa-iinaa-intro': `



            <div class="content-section">



                <h1>Faarfannaa Hosaa'iinaa</h1>



                <p>Palm Sunday hymns celebrating the triumphant entry of Jesus into Jerusalem.</p>



                



                <div class="info-box">



                    <h3>Hosaa'iinaa</h3>



                    <p>Hosaa'iinaa (Palm Sunday) commemorates Jesus Christ's triumphant entry into Jerusalem. These hymns celebrate this joyous occasion.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Hosaa'iinaa Zeenya</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 3:30 | 



                            <i class="fas fa-play"></i> 1,543 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'du-aa-intro': `



            <div class="content-section">



                <h1>Faarfannaa Du'aa Ka'uumsa Gooftaa</h1>



                <p>Good Friday hymns commemorating the crucifixion of Jesus Christ.</p>



                



                <div class="info-box">



                    <h3>Du'aa Ka'uumsa Gooftaa</h3>



                    <p>Du'aa Ka'uumsa Gooftaa (Good Friday) commemorates the crucifixion of Jesus Christ. These are solemn hymns of reflection and lamentation.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Siklet Dargaggageessa</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 7:20 | 



                            <i class="fas fa-play"></i> 2,876 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'bara-haarawaa-intro': `



            <div class="content-section">



                <h1>Faarfannaa Bara Haarawaa</h1>



                <p>Pentecost hymns celebrating the descent of the Holy Spirit.</p>



                



                <div class="info-box">



                    <h3>Bara Haarawaa</h3>



                    <p>Bara Haarawaa (New Year) celebrates the Ethiopian New Year with traditional hymns and prayers.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Manfaa Qiddus</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 4:50 | 



                            <i class="fas fa-play"></i> 1,923 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'yeroo-hundaa-intro': `



            <div class="content-section">



                <h1>Faarfannaa Yeroo Hundaa</h1>



                <p>General hymns for daily worship and praise.</p>



                



                <div class="info-box">



                    <h3>Yeroo Hundaa</h3>



                    <p>These are general hymns that can be sung throughout the year for various occasions and daily worship.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Misganaa Gooftaa</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 3:45 | 



                            <i class="fas fa-play"></i> 2,156 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'maariyaam-intro': `



            <div class="content-section">



                <h1>Faarfannaa Dubartii Maariyaam</h1>



                <p>Hymns dedicated to St. Mary, the mother of Jesus.</p>



                



                <div class="info-box">



                    <h3>Dubartii Maariyaam</h3>



                    <p>These hymns honor St. Mary, the mother of Jesus Christ, celebrating her purity, devotion, and role in salvation.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Maariyaam Uumaa</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 5:15 | 



                            <i class="fas fa-play"></i> 3,421 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'ergammootaa-intro': `



            <div class="content-section">



                <h1>Faarfannaa Ergammootaa</h1>



                <p>Hymns dedicated to the apostles of Jesus Christ.</p>



                



                <div class="info-box">



                    <h3>Ergammootaa</h3>



                    <p>These hymns honor the apostles who spread the teachings of Jesus Christ and established the early church.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Ergamoota Qulqullina</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 4:30 | 



                            <i class="fas fa-play"></i> 1,789 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'qulqullootaa-intro': `



            <div class="content-section">



                <h1>Faarfannaa Qulqullootaa</h1>



                <p>Hymns dedicated to the saints of the Ethiopian Orthodox Church.</p>



                



                <div class="info-box">



                    <h3>Qulqullootaa</h3>



                    <p>These hymns honor the saints who lived holy lives and continue to inspire the faithful through their examples.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Qulqullota Uumaa</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 6:10 | 



                            <i class="fas fa-play"></i> 2,567 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `,



        



        'faaruu-gaabii-intro': `



            <div class="content-section">



                <h1>Faarfannaa Faaruu Gaabii</h1>



                <p>Choir hymns and singing techniques for church worship.</p>



                



                <div class="info-box">



                    <h3>Faaruu Gaabii</h3>



                    <p>These are choir hymns and teachings about proper singing techniques for church worship and liturgical services.</p>



                </div>



                



                <div class="hymn-grid">



                    <div class="hymn-card">



                        <div class="hymn-title">Zemari Gaabbii</div>



                        <div class="hymn-meta">



                            <i class="fas fa-clock"></i> 4:20 | 



                            <i class="fas fa-play"></i> 1,234 ጊዜ



                        </div>



                        <div class="hymn-actions">



                            <button class="btn btn-primary">



                                <i class="fas fa-play"></i> Dhoksi



                            </button>



                            <button class="btn btn-secondary">



                                <i class="fas fa-heart"></i>



                            </button>



                        </div>



                    </div>



                </div>



            </div>



        `



    };



    



    return contents[contentId] || `



        <div class="content-section">



            <h1>Kan jiru sirriitti haamame</h1>



            <p>Fakkeenya kana irratti xiyyeeffatto.</p>



        </div>



    `;



}







function initializeContent(contentId) {



    // Initialize specific content functionality



    if (contentId === 'hymns-browse') {



        initializeHymnBrowse();



    } else if (contentId === 'admin-dashboard') {



        initializeDashboard();



    }



}







// Audio Player Functions



function initializeAudioPlayer() {



    audioPlayer = new Audio();



    audioPlayer.addEventListener('timeupdate', updateProgress);



    audioPlayer.addEventListener('loadedmetadata', updateDuration);



    audioPlayer.addEventListener('ended', onAudioEnded);



}







function playHymn(hymnId) {



    // In a real application, this would load the actual audio file



    const hymnData = {



        1: {



            title: 'የእመቤታችን ማርያም መዝሙር',



            lyrics: 'ማርያም ማርያም የእግዚአብሔር እናት\nየሰማይ ንግሥት የምድር መስተዋት\nበአንቺ ምስጋና ሰማይ ይሞላል\nበአንቺ ክብር ምድር ትጸናለች',



            duration: '4:32'



        },



        2: {



            title: 'የጾመ ነቢያት መዝሙር',



            lyrics: 'ጾመ ነቢያት በእውነት ነው\nየእግዚአብሔር ቃል እናዘምርበታለሁ\nበጸሎትና በጾም እንጸናለን\nበቅዱሳን መንገድ እንሄዳለን',



            duration: '3:45'



        },



        3: {



            title: 'የፋሲካ መዝሙር',



            lyrics: 'ፋሲካ በዓል የምስጋና በዓል\nክርስቶስ ተነስቶ ሞትን አሸነፈ\nበምስጋና እንዘምር እንደምስጋኜ\nበፍቅርና በሰላም እንኖራለን',



            duration: '5:12'



        }



    };



    



    currentHymn = hymnData[hymnId];



    if (!currentHymn) return;



    



    // Show audio player



    const player = document.getElementById('audioPlayer');



    if (player) {



        player.style.display = 'block';



        



        // Update hymn info



        document.getElementById('currentHymnTitle').textContent = currentHymn.title;



        document.getElementById('currentHymnLyrics').textContent = currentHymn.lyrics;



        document.getElementById('duration').textContent = currentHymn.duration;



        



        // Simulate audio loading



        setTimeout(() => {



            document.getElementById('currentTime').textContent = '0:00';



            document.getElementById('progressBar').style.width = '0%';



        }, 100);



    }



}







function togglePlay() {



    const playIcon = document.getElementById('playIcon');



    



    if (audioPlayer.paused) {



        // Simulate playing



        playIcon.className = 'fas fa-pause';



        simulatePlayback();



    } else {



        // Simulate pausing



        playIcon.className = 'fas fa-play';



        if (window.playbackInterval) {



            clearInterval(window.playbackInterval);



        }



    }



}







function simulatePlayback() {



    let currentTime = 0;



    const duration = 272; // 4:32 in seconds



    



    window.playbackInterval = setInterval(() => {



        currentTime += 1;



        const progress = (currentTime / duration) * 100;



        



        document.getElementById('progressBar').style.width = progress + '%';



        document.getElementById('currentTime').textContent = formatTime(currentTime);



        



        if (currentTime >= duration) {



            clearInterval(window.playbackInterval);



            onAudioEnded();



        }



    }, 1000);



}







function updateProgress() {



    if (audioPlayer.duration) {



        const progress = (audioPlayer.currentTime / audioPlayer.duration) * 100;



        document.getElementById('progressBar').style.width = progress + '%';



        document.getElementById('currentTime').textContent = formatTime(audioPlayer.currentTime);



    }



}







function updateDuration() {



    document.getElementById('duration').textContent = formatTime(audioPlayer.duration);



}







function onAudioEnded() {



    document.getElementById('playIcon').className = 'fas fa-play';



    document.getElementById('progressBar').style.width = '100%';



}







function seekAudio(event) {



    const progressBar = event.currentTarget;



    const clickX = event.offsetX;



    const width = progressBar.offsetWidth;



    const percentage = clickX / width;



    



    // Simulate seeking



    const duration = 272; // 4:32 in seconds



    const newTime = duration * percentage;



    document.getElementById('progressBar').style.width = (percentage * 100) + '%';



    document.getElementById('currentTime').textContent = formatTime(newTime);



}







function formatTime(seconds) {



    const minutes = Math.floor(seconds / 60);



    const secs = Math.floor(seconds % 60);



    return `${minutes}:${secs.toString().padStart(2, '0')}`;



}







// Search Functions



function performGlobalSearch() {



    const searchTerm = document.getElementById('globalSearch').value.trim();



    



    if (searchTerm.length < 2) return;



    



    console.log('Searching for:', searchTerm);



    



    // Get hymns from localStorage



    const stored = localStorage.getItem('uploadedHymns');



    const uploadedHymns = stored ? JSON.parse(stored) : [];



    



    if (uploadedHymns.length === 0) {



        showNoResults(searchTerm);



        return;



    }



    



    // Search hymns with fuzzy matching



    const searchResults = searchHymns(uploadedHymns, searchTerm);



    



    // Display results



    displaySearchResults(searchResults, searchTerm);



}







function searchHymns(hymns, searchTerm) {



    const results = [];



    const lowerSearchTerm = searchTerm.toLowerCase();



    



    hymns.forEach(hymn => {



        let score = 0;



        



        // Search only in title_om (hymn titles)



        if (hymn.title_om) {



            const title = hymn.title_om.toLowerCase();



            



            if (title === lowerSearchTerm) score += 100;



            else if (title.startsWith(lowerSearchTerm)) score += 80;



            else if (title.includes(lowerSearchTerm)) score += 60;



            else if (isFuzzyMatch(title, lowerSearchTerm)) score += 40;



            else {



                const distance = levenshteinDistance(title, lowerSearchTerm);



                const maxLength = Math.max(title.length, lowerSearchTerm.length);



                const similarity = 1 - (distance / maxLength);



                



                if (similarity > 0.6) {



                    score += Math.floor(similarity * 30);



                }



            }



        }



        



        if (score > 0) {



            results.push({ hymn, score });



        }



    });



    



    results.sort((a, b) => b.score - a.score);



    return results;



}







function isFuzzyMatch(text, searchTerm) {



    const searchParts = searchTerm.split(' ').filter(part => part.length > 0);



    if (searchParts.length === 0) return false;



    if (searchParts.length === 1) return text.includes(searchParts[0]);



    return searchParts.every(part => text.includes(part));



}







function levenshteinDistance(str1, str2) {



    const matrix = [];



    for (let i = 0; i <= str2.length; i++) matrix[i] = [i];



    for (let j = 0; j <= str1.length; j++) matrix[0][j] = j;



    



    for (let i = 1; i <= str2.length; i++) {



        for (let j = 1; j <= str1.length; j++) {



            if (str2.charAt(i - 1) === str1.charAt(j - 1)) {



                matrix[i][j] = matrix[i - 1][j - 1];



            } else {



                matrix[i][j] = Math.min(



                    matrix[i - 1][j - 1] + 1,



                    matrix[i][j - 1] + 1,



                    matrix[i - 1][j] + 1



                );



            }



        }



    }



    return matrix[str2.length][str1.length];



}







function displaySearchResults(results, searchTerm) {



    const contentArea = document.querySelector('.content-area');



    



    if (results.length === 0) {



        showNoResults(searchTerm);



        return;



    }



    



    let resultsHTML = `



        <div class="content-section">



            <h1>Search Results</h1>



            <p>${results.length} results found for "${searchTerm}"</p>



            <div class="search-results">



    `;



    



    results.forEach((result, index) => {



        const hymn = result.hymn;



        resultsHTML += `



            <div class="search-result-item" onclick="loadHymn(${hymn.id})">



                <div class="result-title">${hymn.title_om || 'Untitled Hymn'}</div>



                <div class="result-meta">



                    <span><i class="fas fa-clock"></i> ${hymn.duration || '0:00'}</span>



                </div>



            </div>



        `;



    });



    



    resultsHTML += `



            </div>



        </div>



    `;



    



    contentArea.innerHTML = resultsHTML;



}







function showNoResults(searchTerm) {



    const contentArea = document.querySelector('.content-area');



    contentArea.innerHTML = `



        <div class="content-section">



            <h1>No Results Found</h1>



            <p>No hymns found matching "${searchTerm}"</p>



        </div>



    `;



}







// Language Toggle



function toggleLanguage() {

    // Cycle through languages: om -> en -> om

    if (currentLanguage === 'om') {

        currentLanguage = 'en';

    } else {

        currentLanguage = 'om';

    }



    const langText = document.getElementById('langText');

    const langNames = {

        'om': 'English',

        'en': 'Afaan Oromoo'

    };



    langText.textContent = langNames[currentLanguage];



    // Update page language attributes

    updatePageLanguage();



    console.log('Language changed to:', currentLanguage);



}







function updatePageLanguage() {



    const html = document.documentElement;



    const title = document.title;



    const logo = document.querySelector('.logo h1');



    const logoSpan = document.querySelector('.logo span');



    const searchPlaceholder = document.getElementById('globalSearch');



    



    // Language content

    const translations = {

        'en': {

            title: 'KUTAA FAARUU YMYHKAO',

            logo: 'KUTAA FAARUU YMYHKAO',

            logoSpan: 'Haramaya University Oromo Language Choir',

            searchPlaceholder: 'Search hymns...',

            htmlLang: 'en',

            dir: 'ltr'

        },

        'om': {

            title: 'KUTAA FAARUU YMYHKAO',

            logo: 'KUTAA FAARUU YMYHKAO',

            logoSpan: 'Haramaya University Oromo Language Choir',

            searchPlaceholder: 'faarfanaabarbaadi...',

            htmlLang: 'om',

            dir: 'ltr'

        }

    };



    



    const lang = translations[currentLanguage];



    



    // Update page elements



    if (title) document.title = lang.title;



    if (html) {



        html.lang = lang.htmlLang;



        html.dir = lang.dir;



    }



    if (logo) logo.textContent = lang.logo;



    if (logoSpan) logoSpan.textContent = lang.logoSpan;



    if (searchPlaceholder) searchPlaceholder.placeholder = lang.searchPlaceholder;



    



    // Update navigation text



    updateNavigationText();

    

    // Update sidebar section titles

    updateSidebarTitles();



    



    // Save language preference



    localStorage.setItem('preferredLanguage', currentLanguage);



}







function updateNavigationText() {

    const navTexts = {

        'en': {

            'home': 'Home',

            'maaskaalaa': 'Finding of the Cross',

            'dhaloota': 'Christmas',

            'cuuphaa': 'Epiphany',

            'hosaa-iinaa': 'Hosanna',

            'du-aa': 'Resurrection',

            'bara-haarawaa': 'New Year',

            'yeroo-hundaa': 'All Time',

            'maariyaam': 'St. Mary',


            'ergammootaa': 'Messengers',

            'qulqullootaa': 'Saints',

            'faaruu-gaabii': 'Hymn of Repentance',


        },

        'om': {

            'home': 'fuula duree',

            'maaskaalaa': 'Fannoo',

            'dhaloota': 'Dhaloota Kiristoos',

            'cuuphaa': 'Cuuphaa',

            'hosaa-iinaa': 'Hosaa\'iina',

            'du-aa': 'Du\'aa Ka\'uumsa',

            'bara-haarawaa': 'Bara Haarawaa',

            'yeroo-hundaa': 'Yeroo Hundaa',

            'maariyaam': 'Dubaro Maariyaam',


            'ergammootaa': 'Ergamoota',

            'qulqullootaa': 'Qulqullota',

            'faaruu-gaabii': 'Gaabbii',


        }

    };



    const navItems = document.querySelectorAll('.nav-text');

    navItems.forEach(item => {

        const section = item.closest('.nav-item').dataset.section;

        if (navTexts[currentLanguage] && navTexts[currentLanguage][section]) {

            item.textContent = navTexts[currentLanguage][section];

        }

    });

}



function updateSidebarTitles() {

    const sidebarTitles = {

        'en': {

            'home-links': 'Hymns',

            'maaskaalaa-links': 'Finding of the Cross',

            'dhaloota-links': 'Christmas Hymns',

            'cuuphaa-links': 'Epiphany Hymns',

            'hosaa-iinaa-links': 'Hosanna Hymns',

            'du-aa-links': 'Resurrection',

            'bara-haarawaa-links': 'New Year Hymns',

            'yeroo-hundaa-links': 'All Time Hymns',

            'maariyaam-links': 'St. Mary Hymns',

            'ergammootaa-links': 'Messengers Hymns',

            'qulqullootaa-links': 'Saints Hymns',

            'faaruu-gaabii-links': 'Hymn of Repentance'

        },

        'om': {

            'home-links': 'Faarfannaa',

            'maaskaalaa-links': 'Fannoo',

            'dhaloota-links': 'Faarfannaa Dhaloota Kiristoos',

            'cuuphaa-links': 'Faarfannaa Cuuphaa',

            'hosaa-iinaa-links': 'Faarfannaa Hosaa\'iinaa',

            'du-aa-links': 'Du\'aa Ka\'uumsa',

            'bara-haarawaa-links': 'Faarfannaa Bara Haarawaa',

            'yeroo-hundaa-links': 'Faarfannaa Yeroo Hundaa',

            'maariyaam-links': 'Faarfannaa Dubaroo Maariyaam',

            'ergammootaa-links': 'Faarfannaa Ergammootaa',

            'qulqullootaa-links': 'Faarfannaa Qulqullootaa',

            'faaruu-gaabii-links': 'Gaabbii'

        }

    };



    // Update sidebar section titles

    Object.keys(sidebarTitles[currentLanguage]).forEach(sectionId => {

        const sectionElement = document.getElementById(sectionId);

        if (sectionElement) {

            const titleElement = sectionElement.querySelector('h3');

            if (titleElement) {

                titleElement.textContent = sidebarTitles[currentLanguage][sectionId];

            }

        }

    });

}







// Load saved language preference on page load



function loadLanguagePreference() {

    const savedLanguage = localStorage.getItem('preferredLanguage');

    

    if (savedLanguage && ['om', 'en'].includes(savedLanguage)) {

        currentLanguage = savedLanguage;

        updatePageLanguage();

    }

}







// Keyboard Navigation



function handleKeyboardNavigation(event) {



    // Ctrl/Cmd + K for search focus



    if ((event.ctrlKey || event.metaKey) && event.key === 'k') {



        event.preventDefault();



        document.getElementById('globalSearch').focus();



    }



    



    // Escape to clear search



    if (event.key === 'Escape') {



        const searchInput = document.getElementById('globalSearch');



        if (searchInput.value) {



            searchInput.value = '';



            searchInput.blur();



        }



    }



}







// Utility Functions



function debounce(func, wait) {



    let timeout;



    return function executedFunction(...args) {



        const later = () => {



            clearTimeout(timeout);



            func(...args);



        };



        clearTimeout(timeout);



        timeout = setTimeout(later, wait);



    };



}







function initializeHymnBrowse() {



    // Initialize hymn browsing functionality



    console.log('Hymn browse initialized');



}







function initializeDashboard() {



    // Initialize dashboard functionality



    console.log('Dashboard initialized');



}







// Hymn Menu Functions



function toggleHymnMenu() {



    const hymnMenuDropdown = document.getElementById('hymnMenuDropdown');



    const menuIconItem = document.querySelector('.menu-icon-item');



    



    isHymnMenuOpen = !isHymnMenuOpen;



    



    if (isHymnMenuOpen) {



        hymnMenuDropdown.classList.add('active');



        menuIconItem.classList.add('active');



        document.body.style.overflow = 'hidden'; // Prevent background scrolling



        populateHymnMenuList();



    } else {



        closeHymnMenu();



    }



}







function closeHymnMenu() {



    const hymnMenuDropdown = document.getElementById('hymnMenuDropdown');



    const menuIconItem = document.querySelector('.menu-icon-item');



    



    hymnMenuDropdown.classList.remove('active');



    menuIconItem.classList.remove('active');



    document.body.style.overflow = ''; // Restore scrolling



    isHymnMenuOpen = false;



}







function populateHymnMenuList() {



    const hymnMenuList = document.getElementById('hymnMenuList');



    



    // Get hymns from localStorage



    try {



        const stored = localStorage.getItem('uploadedHymns');



        const uploadedHymns = stored ? JSON.parse(stored) : [];



        



        // Sort hymns alphabetically



        const sortedHymns = [...uploadedHymns].sort((a, b) => {



            const titleA = a.title_om ? a.title_om.toLowerCase() : '';



            const titleB = b.title_om ? b.title_om.toLowerCase() : '';



            return titleA.localeCompare(titleB, 'om');



        });



        



        // Clear existing list



        hymnMenuList.innerHTML = '';



        



        // Populate with hymn titles vertically



        sortedHymns.forEach((hymn, index) => {



            const hymnItem = document.createElement('div');



            hymnItem.className = 'hymn-menu-item';



            hymnItem.onclick = () => loadHymnFromMenu(hymn.id);



            



            hymnItem.innerHTML = `



                <p class="hymn-menu-title">



                    <span class="hymn-menu-number">${index + 1}.</span>



                    ${hymn.title_om}



                </p>



            `;



            



            hymnMenuList.appendChild(hymnItem);



        });



        



        if (sortedHymns.length === 0) {



            hymnMenuList.innerHTML = '<p style="text-align: center; color: #666; padding: 20px;">No hymns available</p>';



        }



        



    } catch (e) {



        console.error('Error loading hymn menu list:', e);



        hymnMenuList.innerHTML = '<p style="text-align: center; color: #666; padding: 20px;">Error loading hymns</p>';



    }



}







function loadHymnFromMenu(hymnId) {



    // Set flag to indicate this is from mobile menu



    isFromMobileMenu = true;



    



    // Load the hymn content



    loadHymn(hymnId);



    



    // Close menu after selection



    closeHymnMenu();



    



    // Reset flag after a short delay



    setTimeout(() => {



        isFromMobileMenu = false;



    }, 100);



}





// New function for lyrics only view (no title)

function getHymnLyricsOnly(hymnId) {

    console.log('Loading hymn lyrics only:', hymnId);

    

    try {

        const stored = localStorage.getItem('uploadedHymns');

        const uploadedHymns = stored ? JSON.parse(stored) : [];

        

        const hymn = uploadedHymns.find(h => h.id == hymnId);

        

        if (!hymn) {

            return `

                <div class="content-section">

                    <div class="empty-state">

                        <i class="fas fa-exclamation-triangle"></i>

                        <h2>Faarfannaa argamuu miti</h2>

                        <p>Faarfannaa kunoo sirriitti haamame.</p>

                        <button class="btn-back-mobile" onclick="showSection('${currentSection}')">

                            <i class="fas fa-arrow-left"></i> Deebii

                        </button>

                    </div>

                </div>

            `;

        }

        

        // Check if it's desktop or mobile
        const isDesktop = window.innerWidth > 768;
        
        return `

            <div class="content-section hymn-lyrics-fullscreen">

                <div class="hymn-content-fullscreen ${isDesktop ? 'desktop-grid' : ''}">

                    <div class="hymn-lyrics-only">

                        <div class="lyrics-text-fullscreen">${hymn.lyrics_om ? hymn.lyrics_om.replace(/\n/g, '<br>') : 'Qabxii hin jiru'}</div>

                    </div>

                    ${isDesktop ? '<div class="hymn-image-desktop"></div>' : '<div class="hymn-image-mobile"></div>'}

                </div>

                

                <div class="hymn-actions-mobile">

                    <button class="btn-back-mobile" onclick="showSection('${currentSection}')" title="Gara Category Deebii">

                        <i class="fas fa-arrow-left"></i> Deebii

                    </button>

                    <button class="btn-download-mobile" onclick="downloadHymn(${hymn.id})" title="Download">

                        <i class="fas fa-download"></i>

                    </button>

                </div>

            </div>

        `;

        

    } catch (e) {

        console.error('Error loading hymn lyrics:', e);

        return `

            <div class="content-section">

                <div class="empty-state">

                    <i class="fas fa-exclamation-triangle"></i>

                    <h2>Dogoggora</h2>

                    <p>Faarfannaa fe'uuf dogoggorri uumame.</p>

                    <button class="btn-back-mobile" onclick="showSection('${currentSection}')">

                        <i class="fas fa-arrow-left"></i> Deebii

                    </button>

                </div>

            </div>

        `;

    }

}