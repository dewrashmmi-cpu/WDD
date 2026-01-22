

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Form validation.
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.style.borderColor = '#cc0000';
        } else {
            input.style.borderColor = '';
        }
    });
    
    if (!isValid) {
        alert('Please fill in all required fields!');
    }
    
    return isValid;
}

// Add to cart animation.
function addToCartAnimation(button) {
    const originalText = button.innerHTML;
    button.innerHTML = '✓ Added!';
    button.style.backgroundColor = 'var(--forest-green)';
    
    setTimeout(() => {
        button.innerHTML = originalText;
        button.style.backgroundColor = '';
    }, 2000);
}

// Image lazy loading.
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
});

// Quantity selector for cart.
function updateQuantity(input) {
    const min = parseInt(input.min) || 1;
    const max = parseInt(input.max) || 100;
    let value = parseInt(input.value);
    
    if (isNaN(value) || value < min) {
        input.value = min;
    } else if (value > max) {
        input.value = max;
    }
}

// Price range filter.
function filterByPrice() {
    const priceRange = document.getElementById('price-range');
    if (!priceRange) return;
    
    const selectedRange = priceRange.value;
    const products = document.querySelectorAll('.product-card');
    
    products.forEach(product => {
        const price = parseFloat(product.dataset.price);
        let show = true;
        
        if (selectedRange === 'under-100' && price >= 100) {
            show = false;
        } else if (selectedRange === '100-200' && (price < 100 || price > 200)) {
            show = false;
        } else if (selectedRange === 'over-200' && price <= 200) {
            show = false;
        }
        
        product.style.display = show ? 'block' : 'none';
    });
}

// Search functionality.
function searchProducts() {
    const searchInput = document.getElementById('search-input');
    if (!searchInput) return;
    
    const searchTerm = searchInput.value.toLowerCase();
    const products = document.querySelectorAll('.product-card');
    
    products.forEach(product => {
        const productName = product.querySelector('.product-name').textContent.toLowerCase();
        const productDesc = product.querySelector('.product-info').textContent.toLowerCase();
        
        if (productName.includes(searchTerm) || productDesc.includes(searchTerm)) {
            product.style.display = 'block';
        } else {
            product.style.display = 'none';
        }
    });
}

// Mobile menu.
function toggleMobileMenu() {
    const nav = document.querySelector('nav ul');
    if (nav) {
        nav.classList.toggle('mobile-active');
    }
}

// Confirmation dialogs.
function confirmDelete(itemName) {
    return confirm(`Are you sure you want to delete "${itemName}"?`);
}


function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'loading-spinner';
    loader.innerHTML = '<div style="text-align: center; padding: 2rem;"><div style="border: 4px solid #f3f3f3; border-top: 4px solid var(--forest-green); border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto;"></div></div>';
    document.body.appendChild(loader);
}

function hideLoading() {
    const loader = document.getElementById('loading-spinner');
    if (loader) {
        loader.remove();
    }
}


function toggleFavorite(productId) {
    let favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
    
    if (favorites.includes(productId)) {
        favorites = favorites.filter(id => id !== productId);
        alert('Removed from favorites!');
    } else {
        favorites.push(productId);
        alert('Added to favorites!');
    }
    
    localStorage.setItem('favorites', JSON.stringify(favorites));
}


window.addEventListener('scroll', function() {
    const scrollBtn = document.getElementById('scroll-to-top');
    if (scrollBtn) {
        if (window.pageYOffset > 300) {
            scrollBtn.style.display = 'block';
        } else {
            scrollBtn.style.display = 'none';
        }
    }
});

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}


document.addEventListener('DOMContentLoaded', function() {
    console.log('VelvetVogue Web initialized!');
    
    //listeners to quantity inputs
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            updateQuantity(this);
        });
    });
});