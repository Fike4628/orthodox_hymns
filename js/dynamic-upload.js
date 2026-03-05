// Dynamic Upload Form Category Management
// This file handles dynamic category loading in the upload form

// Function to load categories dynamically in upload form
function loadDynamicCategoriesInUpload() {
    const categoryGrid = document.querySelector('.category-grid');
    if (!categoryGrid) return;
    
    // Get categories from localStorage
    const categories = getDynamicCategories();
    
    // Clear existing categories
    categoryGrid.innerHTML = '';
    
    // Add categories dynamically
    categories.forEach(category => {
        const categoryItem = document.createElement('div');
        categoryItem.className = 'category-item';
        
        categoryItem.innerHTML = `
            <input type="checkbox" id="cat${category.id}" name="categories[]" value="${category.id}">
            <label for="cat${category.id}">${category.name}</label>
        `;
        
        categoryGrid.appendChild(categoryItem);
    });
    
    // Re-initialize category selection enhancement
    initializeCategorySelection();
}

// Function to initialize category selection enhancement
function initializeCategorySelection() {
    // Category selection enhancement
    document.querySelectorAll('.category-item').forEach(item => {
        item.addEventListener('click', function(e) {
            // Prevent clicking on the checkbox itself from triggering the event twice
            if (e.target.type !== 'checkbox') {
                const checkbox = this.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                updateCategoryStyle(this, checkbox.checked);
            }
        });
        
        // Handle direct checkbox clicks
        const checkbox = item.querySelector('input[type="checkbox"]');
        checkbox.addEventListener('change', function() {
            updateCategoryStyle(item, this.checked);
        });
    });
    
    // Initialize category styles on page load
    document.querySelectorAll('.category-item').forEach(item => {
        const checkbox = item.querySelector('input[type="checkbox"]');
        updateCategoryStyle(item, checkbox.checked);
    });
}

// Function to update category visual style
function updateCategoryStyle(item, isChecked) {
    if (isChecked) {
        item.style.background = '#f8f9fa';
        item.style.borderColor = '#d4af37';
    } else {
        item.style.background = '';
        item.style.borderColor = '';
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Load dynamic categories if we're on upload page
    if (document.querySelector('.category-grid')) {
        loadDynamicCategoriesInUpload();
    }
});

// Export functions for global use
window.loadDynamicCategoriesInUpload = loadDynamicCategoriesInUpload;