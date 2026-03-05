// Dynamic Category Management System
// This file handles dynamic category creation and management

// Function to get categories from localStorage
function getDynamicCategories() {
    const storedCategories = JSON.parse(localStorage.getItem('categories') || 'null');
    if (storedCategories && storedCategories.length > 0) {
        return storedCategories;
    }
    
    // Default categories if none exist
    const defaultCategories = [
        { id: '1', name: 'Faarfannaa Fannoo', description: 'Fannoo celebration hymns', slug: 'maaskaalaa' },
        { id: '2', name: 'Faarfannaa Dhaloota Kiristoos', description: 'Birth of Christ hymns', slug: 'dhaloota' },
        { id: '3', name: 'Faarfannaa Cuuphaa', description: 'Baptism hymns', slug: 'cuuphaa' },
        { id: '4', name: 'Faarfannaa Hosaa\'iinaa', description: 'Hosanna hymns', slug: 'hosaa-iinaa' },
        { id: '5', name: 'Faarfannaa Du\'aa Ka\'uumsa', description: 'Lent prayers hymns', slug: 'du-aa' },
        { id: '6', name: 'Faarfannaa Bara Haarawaa', description: 'New Year hymns', slug: 'bara-haarawaa' },
        { id: '7', name: 'Faarfannaa Yeroo Hundaa', description: 'General hymns', slug: 'yeroo-hundaa' },
        { id: '8', name: 'Faarfannaa Dubaroo Maariyaam', description: 'St. Mary hymns', slug: 'maariyaam' },
        { id: '9', name: 'Faarfannaa Ergammootaa', description: 'Disciples hymns', slug: 'ergammootaa' },
        { id: '10', name: 'Faarfannaa Qulqullootaa', description: 'Saints hymns', slug: 'qulqullootaa' },
        { id: '11', name: 'Faarfannaa Faaruu Gaabii', description: 'Thanksgiving hymns', slug: 'faaruu-gaabii' }
    ];
    
    // Save defaults to localStorage
    localStorage.setItem('categories', JSON.stringify(defaultCategories));
    return defaultCategories;
}

// Function to generate navigation HTML dynamically
function generateDynamicNavigation() {
    const categories = getDynamicCategories();
    const navContainer = document.querySelector('.nav-horizontal');
    
    if (!navContainer) return;
    
    // Clear existing navigation (except home)
    const homeNav = navContainer.querySelector('[data-section="home"]');
    navContainer.innerHTML = '';
    
    // Add home navigation back
    if (homeNav) {
        navContainer.appendChild(homeNav);
    } else {
        // Create home navigation if it doesn't exist
        const homeNavItem = document.createElement('li');
        homeNavItem.className = 'nav-item';
        homeNavItem.setAttribute('data-section', 'home');
        homeNavItem.innerHTML = `
            <a href="#" onclick="showSection('home')">
                <i class="fas fa-home"></i> <span class="nav-text">Home (Faarfannaa)</span>
            </a>
        `;
        navContainer.appendChild(homeNavItem);
    }
    
    // Add dynamic categories
    categories.forEach(category => {
        const navItem = document.createElement('li');
        navItem.className = 'nav-item';
        navItem.setAttribute('data-section', category.slug);
        
        // Get appropriate icon for category
        const icon = getCategoryIcon(category.slug);
        
        navItem.innerHTML = `
            <a href="#" onclick="showSection('${category.slug}')">
                <i class="fas ${icon}"></i> <span class="nav-text">${getShortCategoryName(category.name)}</span>
            </a>
        `;
        
        navContainer.appendChild(navItem);
    });
}

// Function to generate sidebar sections dynamically
function generateDynamicSidebar() {
    const categories = getDynamicCategories();
    const sidebarContent = document.querySelector('.sidebar-content');
    
    if (!sidebarContent) return;
    
    // Keep home section, remove others
    const homeSection = sidebarContent.querySelector('#home-links');
    sidebarContent.innerHTML = '';
    
    // Add home section back
    if (homeSection) {
        sidebarContent.appendChild(homeSection);
    }
    
    // Add dynamic category sections
    categories.forEach(category => {
        const sectionDiv = document.createElement('div');
        sectionDiv.className = 'section-links';
        sectionDiv.id = `${category.slug}-links`;
        sectionDiv.style.display = 'none';
        
        sectionDiv.innerHTML = `
            <h3>${category.name}</h3>
            <ul id="${category.slug}HymnsList">
                <!-- ${category.name} hymns will appear here -->
            </ul>
        `;
        
        sidebarContent.appendChild(sectionDiv);
    });
}

// Function to update JavaScript category mappings
function updateCategoryMappings() {
    const categories = getDynamicCategories();
    
    // Update the getCategoryListId function dynamically
    window.dynamicCategoryMap = {};
    categories.forEach(category => {
        window.dynamicCategoryMap[category.id] = `${category.slug}HymnsList`;
    });
}

// Function to update navigation translations
function updateNavigationTranslations() {
    const categories = getDynamicCategories();
    
    // Create dynamic translations
    const enTranslations = { 'home': 'Home' };
    const omTranslations = { 'home': 'fuula duree' };
    
    categories.forEach(category => {
        enTranslations[category.slug] = getEnglishCategoryName(category.name);
        omTranslations[category.slug] = getShortCategoryName(category.name);
    });
    
    // Store for use in main script
    window.dynamicNavTexts = {
        'en': enTranslations,
        'om': omTranslations
    };
}

// Helper function to get category icon
function getCategoryIcon(slug) {
    const iconMap = {
        'maaskaalaa': 'fa-cross',
        'dhaloota': 'fa-star',
        'cuuphaa': 'fa-water',
        'hosaa-iinaa': 'fa-leaf',
        'du-aa': 'fa-cross',
        'bara-haarawaa': 'fa-calendar-alt',
        'yeroo-hundaa': 'fa-music',
        'maariyaam': 'fa-female',
        'ergammootaa': 'fa-users',
        'qulqullootaa': 'fa-saint',
        'faaruu-gaabii': 'fa-microphone',
    };
    
    return iconMap[slug] || 'fa-music';
}

// Helper function to get short category name for navigation
function getShortCategoryName(fullName) {
    return fullName.replace('Faarfannaa ', '').replace('Dubaroo ', '');
}

// Helper function to get English category name
function getEnglishCategoryName(oromoName) {
    const translationMap = {
        'Faarfannaa Fannoo': 'Fannoo',
        'Faarfannaa Dhaloota Kiristoos': 'Christmas',
        'Faarfannaa Cuuphaa': 'Epiphany',
        'Faarfannaa Hosaa\'iinaa': 'Hosanna',
        'Faarfannaa Du\'aa Ka\'uumsa': 'Lent',
        'Faarfannaa Bara Haarawaa': 'New Year',
        'Faarfannaa Yeroo Hundaa': 'All Time',
        'Faarfannaa Dubaroo Maariyaam': 'St. Mary',
        'Faarfannaa Ergammootaa': 'Disciples',
        'Faarfannaa Qulqullootaa': 'Saints',
        'Faarfannaa Faaruu Gaabii': 'Thanksgiving'
    };
    
    return translationMap[oromoName] || oromoName.replace('Faarfannaa ', '');
}

// Function to initialize dynamic category system
function initializeDynamicCategories() {
    generateDynamicNavigation();
    generateDynamicSidebar();
    updateCategoryMappings();
    updateNavigationTranslations();
}

// Function to refresh the system when categories are added/updated
function refreshCategorySystem() {
    initializeDynamicCategories();
    
    // Refresh the main script's category list
    if (typeof populateSidebarWithHymns === 'function') {
        const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');
        populateSidebarWithHymns(uploadedHymns);
    }
}

// Function to add a new category and refresh the system
function addCategoryAndRefresh(categoryData) {
    const categories = getDynamicCategories();
    
    // Generate new ID
    const newId = String(Math.max(...categories.map(c => parseInt(c.id))) + 1);
    
    // Create slug from name
    const slug = categoryData.name
        .toLowerCase()
        .replace(/faarfannaa\s+/g, '')
        .replace(/[^a-z0-9\s]/g, '')
        .replace(/\s+/g, '-')
        .replace(/^-+|-+$/g, '');
    
    // Create new category
    const newCategory = {
        id: newId,
        name: categoryData.name,
        description: categoryData.description,
        slug: slug,
        created_at: new Date().toISOString()
    };
    
    // Add to categories
    categories.push(newCategory);
    
    // Save to localStorage
    localStorage.setItem('categories', JSON.stringify(categories));
    
    // Refresh the entire system
    refreshCategorySystem();
    
    return newCategory;
}

// Export functions for global use
window.getDynamicCategories = getDynamicCategories;
window.initializeDynamicCategories = initializeDynamicCategories;
window.refreshCategorySystem = refreshCategorySystem;
window.addCategoryAndRefresh = addCategoryAndRefresh;