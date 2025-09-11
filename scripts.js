document.addEventListener('DOMContentLoaded', function() {
  // Initialize all functionality
  initSearchBar();
  initMobileMenu();
  initCartPanel();
  initAuthModals();
  initToastNotifications();
  initBackToTop();
  initCategoryFunctions();
  initProductFilters();
});
// Category display functionality
function showCategory(category) {
  // Hide all category products and the category cards
  document.querySelectorAll('.category-products').forEach(el => el.style.display = 'none');
  document.querySelector('.row.g-4.mb-5').style.display = 'none';
  
  // Show the selected category
  document.getElementById(`${category}-products`).style.display = 'block';
  
  // Load products for this category
  loadCategoryProducts(category);
}

function hideCategories() {
  // Show the category cards
  document.querySelector('.row.g-4.mb-5').style.display = 'flex';
  
  // Hide all category products
  document.querySelectorAll('.category-products').forEach(el => el.style.display = 'none');
}

function loadCategoryProducts(category) {
  const container = document.querySelector(`#${category}-products .row.g-3`);
  container.innerHTML = ''; // Clear previous products
  
  // Sample product data - you would replace this with your actual product data
  const products = {
    clothing: [
      { name: "Onesie (Bodysuit)", price: "₹779", image: "imgaes/baby.jpeg" },
      { name: "Rompers", price: "₹889", image: "imgaes/dmt3.jpeg" },
      { name: "Baby Hoodi", price: "₹1000", image: "imgaes/dress2.jpeg" },
      { name: "Baby Plush", price: "₹999", image: "imgaes/dress5.jpeg" },
      
    ],
    toys: [
      { name: "Rainbow Stacking Blocks", price: "₹1200", image: "imgaes/d2.jpg" },
      { name: "Musical Xylophone", price: "₹1500", image: "imgaes/d6.jpg" },
      { name: "Cuddly Teddy Bear", price: "₹899", image: "imgaes/d4.jpg" }
    ],
    babycare: [
      { name: "Baby Feeding Set", price: "₹1299", image: "imgaes/d3.jpg" },
      { name: "Animal Sippy Cup", price: "₹599", image: "imgaes/d7.jpg" }
    ],
    books: [
      { name: "Adventure Storybook", price: "₹499", image: "imgaes/d5.jpg" }
    ]
  };
  
  // Add products to the container
  products[category].forEach(product => {
    const productHTML = `
      <div class="col-6 col-md-4 col-lg-3">
        <div class="bg-white rounded-3 shadow-sm overflow-hidden h-100">
          <div class="position-relative">
            <img src="${product.image}" alt="${product.name}" class="w-100" style="height: 200px; object-fit: cover;">
            <button class="position-absolute top-0 end-0 m-2 btn btn-light rounded-circle p-1 text-muted">
              <i class="ri-heart-line"></i>
            </button>
          </div>
          <div class="p-3">
            <h3 class="h6 fw-medium mb-1">${product.name}</h3>
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <span class="fw-bold text-primary">${product.price}</span>
              </div>
              <button class="btn btn-primary rounded-circle p-1">
                <i class="ri-shopping-cart-line"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    `;
    container.insertAdjacentHTML('beforeend', productHTML);
  });
}

// Search Bar Functionality
function initSearchBar() {
  const searchButton = document.querySelector('[data-bs-toggle="collapse"][data-bs-target="#searchBar"]');
  const searchInput = document.querySelector('#searchBar input');
  
  if (searchButton && searchInput) {
    searchButton.addEventListener('click', function() {
      setTimeout(() => searchInput.focus(), 300);
    });
  }
}

// Mobile Menu Functionality
function initMobileMenu() {
  const mobileMenu = new bootstrap.Offcanvas(document.getElementById('mobileMenu'));
}

// Cart Panel Functionality
function initCartPanel() {
  const cartPanel = new bootstrap.Offcanvas(document.getElementById('cartPanel'));
}

// Authentication Modals
function initAuthModals() {
  const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
  const signupModal = new bootstrap.Modal(document.getElementById('signupModal'));
  
  // Switch between login and signup modals
  document.querySelector('[data-bs-target="#signupModal"]')?.addEventListener('click', function() {
    loginModal.hide();
    signupModal.show();
  });
  
  document.querySelector('[data-bs-target="#loginModal"]')?.addEventListener('click', function() {
    signupModal.hide();
    loginModal.show();
  });
  
  // Form submissions
  document.getElementById('loginForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    showToast('Successfully logged in!');
    loginModal.hide();
  });
  
  document.getElementById('signupForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const pw = this.querySelector('[name="password"]').value;
    const cpw = this.querySelector('[name="confirm-password"]').value;
    
    if (pw !== cpw) {
      showToast('Passwords do not match!', 'error');
      return;
    }
    
    showToast('Account created successfully!');
    signupModal.hide();
  });
}

// Toast Notifications
function initToastNotifications() {
  const toastEl = document.getElementById('toastNotification');
  const toast = toastEl ? new bootstrap.Toast(toastEl) : null;
  
  window.showToast = function(message, type = 'success') {
    if (!toastEl) return;
    
    const toastBody = toastEl.querySelector('.flex-grow-1 p.fw-medium');
    if (toastBody) {
      toastBody.textContent = message;
      
      // Update icon based on type
      const icon = toastEl.querySelector('.text-primary i');
      if (icon) {
        icon.className = type === 'error' ? 'ri-close-line fs-5' : 'ri-check-line fs-5';
      }
    }
    
    toast.show();
  };
}

// Back to Top Button
function initBackToTop() {
  const backToTopButton = document.getElementById('backToTop');
  
  if (backToTopButton) {
    window.addEventListener('scroll', function() {
      if (window.pageYOffset > 300) {
        backToTopButton.style.opacity = '1';
        backToTopButton.style.visibility = 'visible';
      } else {
        backToTopButton.style.opacity = '0';
        backToTopButton.style.visibility = 'hidden';
      }
    });

    backToTopButton.addEventListener('click', function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
}

// Category Functions
function initCategoryFunctions() {
  // Make functions available globally
  window.showCategory = function(category) {
    // Hide all category products and the category cards
    document.querySelectorAll('.category-products').forEach(el => el.style.display = 'none');
    document.getElementById('category-cards').style.display = 'none';
    
    // Show the selected category
    const categoryEl = document.getElementById(`${category}-products`);
    if (categoryEl) {
      categoryEl.style.display = 'block';
      
      // Scroll to the category section
      document.getElementById('categories').scrollIntoView({ behavior: 'smooth' });
      
      // Load products for this category
      loadCategoryProducts(category);
    }
  };

  window.hideCategories = function() {
    // Show the category cards
    document.getElementById('category-cards').style.display = 'flex';
    
    // Hide all category products
    document.querySelectorAll('.category-products').forEach(el => el.style.display = 'none');
  };

  // function loadCategoryProducts(category) {
  //   const container = document.querySelector(`#${category}-products .row.g-3`);
  //   if (!container) return;
    
  //   container.innerHTML = ''; // Clear previous products
    
  //   // Sample product data
  //   const products = {
  //     clothing: [
  //       { name: "Onesie (Bodysuit)", price: "₹779", image: "imgaes/baby.jpeg" },
  //       { name: "Rompers", price: "₹889", image: "imgaes/dmt3.jpeg" },
  //       { name: "Baby Hoodi", price: "₹1000", image: "imgaes/dress2.jpeg" },
  //       { name: "Baby Plush", price: "₹999", image: "imgaes/dress5.jpeg" },
  //       { name: "Baby Bib", price: "₹1200", image: "imgaes/d3.jpg" },
  //       { name: "Baby Mittens", price: "₹899", image: "imgaes/dr6.jpeg" },
  //       { name: "Baby Overalls", price: "₹1099", image: "imgaes/dr7.jpeg" },
  //       { name: "Bloomers", price: "₹1299", image: "imgaes/cl1.jpg" }
  //     ],
  //     toys: [
  //       { name: "Mr. Fluffy Toy", price: "₹799", image: "imgaes/teddy1.jpeg" },
  //       { name: "Race Car Toy", price: "₹1500", image: "imgaes/car2.jpeg" },
  //       { name: "Teddy Bearr", price: "₹899", image: "imgaes/teddy6.jpeg" },
  //       { name: "Classic Brown Teddy Bea", price: "₹900", image: "imgaes/teddy7.jpeg" },
  //       { name: "Fancy CarToy", price: "₹999", image: "imgaes/car1.jpeg" },
  //       { name: "Soft Plush Toy", price: "₹900", image: "imgaes/teddy4.jpeg" },
  //       { name: "Cube Toy", price: "₹999", image: "imgaes/cube toy.jpeg" },
  //       { name: "Classic Car", price: "₹1000", image: "imgaes/car.jpeg" },
  //       { name: "Teddy Boo Toy", price: "1200", image: "imgaes/teddy3.jpeg" }
  //     ],
  //     babycare: [
  //       { name: "Baby Feeding Set", price: "₹1299", image: "imgaes/d3.jpg" },
  //       { name: "Animal Sippy Cup", price: "₹599", image: "imgaes/d7.jpg" },
  //       { name: "Baby Bottle Set", price: "₹999", image: "imgaes/bottel3.jpeg" },
  //       { name: "Baby Care Kit", price: "₹1599", image: "imgaes/d8.jpg" }
  //     ],
  //     books: [
  //       { name: "Adventure Storybook", price: "₹499", image: "imgaes/d5.jpg" },
  //       { name: "ABC Learning Book", price: "₹399", image: "imgaes/d9.jpg" },
  //       { name: "Colorful Picture Book", price: "₹599", image: "imgaes/d1.jpg" }
  //     ]
  //   };
    
  //   // Add products to the container
  //   if (products[category]) {
  //     products[category].forEach(product => {
  //       const productHTML = `
  //         <div class="col-6 col-md-4 col-lg-3">
  //           <div class="bg-white rounded-3 shadow-sm overflow-hidden h-100 product-card">
  //             <div class="position-relative">
  //               <img src="${product.image}" alt="${product.name}" class="w-100" style="height: 200px; object-fit: cover;">
  //               <button class="position-absolute top-0 end-0 m-2 btn btn-light rounded-circle p-1 text-muted">
  //                 <i class="ri-heart-line"></i>
  //               </button>
  //             </div>
  //             <div class="p-3">
  //               <h3 class="h6 fw-medium mb-1">${product.name}</h3>
  //               <div class="d-flex justify-content-between align-items-center">
  //                 <div>
  //                   <span class="fw-bold text-primary">${product.price}</span>
  //                 </div>
  //                 <button class="btn btn-primary rounded-circle p-1" onclick="addToCart('${product.name.replace(/'/g, "\\'")}', '${product.price}', '${product.image}')">
  //                   <i class="ri-shopping-cart-line"></i>
  //                 </button>
  //               </div>
  //             </div>
  //           </div>
  //         </div>
  //       `;
  //       container.insertAdjacentHTML('beforeend', productHTML);
  //     });
  //   }
  // }

  // Cart functionality
  window.addToCart = function(name, price, image) {
    // In a real app, you would add this to a cart array or send to server
    console.log(`Added to cart: ${name} - ${price}`);
    showToast(`${name} added to cart!`);
    
    // Update cart count
    const cartBadge = document.querySelector('.cart-badge');
    if (cartBadge) {
      const currentCount = parseInt(cartBadge.textContent) || 0;
      cartBadge.textContent = currentCount + 1;
    }
  };
}

// Product Filtering (if you have filter functionality)
function initProductFilters() {
  // Add your product filtering logic here if needed
  // This would handle any product filtering/sorting functionality
}
  

  // Back to top button
  window.addEventListener('scroll', function() {
    const backToTopButton = document.getElementById('backToTop');
    if (window.pageYOffset > 300) {
      backToTopButton.style.opacity = '1';
      backToTopButton.style.visibility = 'visible';
    } else {
      backToTopButton.style.opacity = '0';
      backToTopButton.style.visibility = 'hidden';
    }
  });

  document.getElementById('backToTop').addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // Initialize tooltips
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
  // Function to load products from API
function loadProducts(categoryId = 0) {
    let url = 'api/products.php';
    if (categoryId > 0) {
        url += `?category_id=${categoryId}`;
    }
    
    fetch(url)
        .then(response => response.json())
        .then(products => {
            displayProducts(products);
        })
        .catch(error => console.error('Error:', error));
}

function displayProducts(products) {
  const container = document.querySelector('.products-container');
  container.innerHTML = '';

  products.forEach(product => {
    const isInStock = product.in_stock == 1;

    let productHTML = `
      <div class="col-md-4 mb-4">
        <div class="card h-100 border-0 shadow-sm">
          <img src="assets/uploads/${product.image}" class="card-img-top" alt="${product.name}" style="height: 250px; object-fit: cover;">
          <div class="card-body d-flex flex-column justify-content-between">
            <div>
              <h5 class="card-title mb-1">${product.name}</h5>
              <p class="card-text text-muted small">${product.description || ''}</p>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
              <span class="fw-bold text-primary fs-5">₹${parseFloat(product.price).toFixed(2)}</span>
              ${isInStock
                ? `<button class="btn btn-sm btn-outline-primary" onclick="addToCart(${product.id})">
                     <i class="ri-shopping-cart-line"></i> Add to Cart
                   </button>`
                : `<button class="btn btn-sm btn-outline-secondary" disabled title="Currently unavailable">
                     ❌ Out of Stock
                   </button>`}
            </div>
          </div>
        </div>
      </div>
    `;

    container.insertAdjacentHTML('beforeend', productHTML);
  });
}


// Function to load categories
function loadCategories() {
    fetch('api/categories.php')
        .then(response => response.json())
        .then(categories => {
            displayCategories(categories);
        })
        .catch(error => console.error('Error:', error));
}

// Function to display categories
function displayCategories(categories) {
    const container = document.querySelector('.categories-container');
    container.innerHTML = '';
    
    categories.forEach(category => {
        const categoryHTML = `
            <div class="col-md-3 mb-4">
                <div class="card category-card" onclick="loadProducts(${category.id})">
                    <div class="card-body">
                        <h5 class="card-title">${category.name}</h5>
                        <p class="card-text">${category.description}</p>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', categoryHTML);
    });
}

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
    loadProducts();
});

// In your existing JavaScript, update the loadCategoryProducts function
function loadCategoryProducts(category) {
    const container = document.querySelector(`#${category}-products .row.g-3`);
    container.innerHTML = '<div class="col-12 text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
    
    // Fetch products from API
    fetch(`api/products.php?category_id=${getCategoryId(category)}`)
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                container.innerHTML = '';
                
                data.data.forEach(product => {
                    const productHTML = `
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="bg-white rounded-3 shadow-sm overflow-hidden h-100 product-card">
                                <div class="position-relative">
                                    <img src="uploads/${product.image || 'placeholder.jpg'}" alt="${product.name}" class="w-100" style="height: 200px; object-fit: cover;">
                                    <button class="position-absolute top-0 end-0 m-2 btn btn-light rounded-circle p-1 text-muted">
                                        <i class="ri-heart-line"></i>
                                    </button>
                                </div>
                                <div class="p-3">
                                    <h3 class="h6 fw-medium mb-1">${product.name}</h3>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            ${product.sale_price ? `
                                                <span class="text-muted text-decoration-line-through small">₹${product.price.toFixed(2)}</span>
                                                <span class="fw-bold text-danger ms-1">₹${product.sale_price.toFixed(2)}</span>
                                            ` : `
                                                <span class="fw-bold text-primary">₹${product.price.toFixed(2)}</span>
                                            `}
                                        </div>
                                        <button class="btn btn-primary rounded-circle p-1" onclick="addToCart('${product.name}', ${product.sale_price || product.price}, '${product.image || 'placeholder.jpg'}')">
                                            <i class="ri-shopping-cart-line"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    container.insertAdjacentHTML('beforeend', productHTML);
                });
            } else {
                container.innerHTML = '<div class="col-12 text-center py-5 text-muted">No products found in this category</div>';
            }
        })
        .catch(error => {
            console.error('Error loading products:', error);
            container.innerHTML = '<div class="col-12 text-center py-5 text-danger">Error loading products. Please try again.</div>';
        });
}

function getCategoryId(category) {
    // This would map your frontend category names to database IDs
    const categoryMap = {
        'clothing': 1,
        'toys': 2,
        'babycare': 3,
        'books': 4
    };
    return categoryMap[category] || 0;
}
// Logout functionality
document.getElementById('logoutBtn')?.addEventListener('click', function(e) {
  e.preventDefault();
  localStorage.removeItem('currentUser');
  window.location.href = 'index.html';
});
//Registration
async function registerUser() {
    const userData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value
    };

    try {
        const response = await fetch('/kidsmart/api.php/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(userData)
        });

        const data = await response.json();
        
        if(data.success) {
            alert('Registration successful! Please login.');
            window.location.href = 'login.html';
        } else {
            alert('Error: ' + data.message);
        }
    } catch(error) {
        console.error('Error:', error);
        alert('An error occurred during registration');
    }
}
//product list
async function loadProducts() {
    try {
        const response = await fetch('/kidsmart/api.php/products?limit=12');
        const data = await response.json();
        
        const productsContainer = document.getElementById('products-container');
        productsContainer.innerHTML = '';
        
        data.products.forEach(product => {
            const productCard = `
                <div class="product-card">
                    <img src="${product.image}" alt="${product.name}">
                    <h3>${product.name}</h3>
                    <p>$${product.price.toFixed(2)}</p>
                    <button onclick="addToCart(${product.id})">Add to Cart</button>
                    <a href="product-details.html?id=${product.id}">View Details</a>
                </div>
            `;
            productsContainer.innerHTML += productCard;
        });
    } catch(error) {
        console.error('Error loading products:', error);
    }
}
//cart
// Add to cart
async function addToCart(productId, quantity = 1) {
    try {
        const response = await fetch('/kidsmart/api.php/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        });

        const data = await response.json();
        
        if(data.success) {
            updateCartCount();
            alert('Product added to cart!');
        } else {
            alert('Error: ' + data.message);
        }
    } catch(error) {
        console.error('Error:', error);
        alert('An error occurred while adding to cart');
    }
}

// Update cart count in header
async function updateCartCount() {
    try {
        const response = await fetch('/kidsmart/api.php/cart');
        const data = await response.json();
        
        const cartCount = document.getElementById('cart-count');
        cartCount.textContent = data.item_count || 0;
    } catch(error) {
        console.error('Error updating cart count:', error);
    }
}
//checkout
async function processCheckout() {
    const billingAddress = {
        name: document.getElementById('billing-name').value,
        email: document.getElementById('billing-email').value,
        phone: document.getElementById('billing-phone').value,
        address: document.getElementById('billing-address').value,
        city: document.getElementById('billing-city').value,
        state: document.getElementById('billing-state').value,
        zip: document.getElementById('billing-zip').value,
        country: document.getElementById('billing-country').value
    };

    const shippingAddress = {
        name: document.getElementById('shipping-name').value,
        email: document.getElementById('shipping-email').value,
        phone: document.getElementById('shipping-phone').value,
        address: document.getElementById('shipping-address').value,
        city: document.getElementById('shipping-city').value,
        state: document.getElementById('shipping-state').value,
        zip: document.getElementById('shipping-zip').value,
        country: document.getElementById('shipping-country').value
    };

    const paymentMethod = document.querySelector('input[name="payment-method"]:checked').value;
    const notes = document.getElementById('order-notes').value;

    try {
        const response = await fetch('/kidsmart/api.php/orders', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                billing_address: billingAddress,
                shipping_address: shippingAddress,
                payment_method: paymentMethod,
                notes: notes
            })
        });

        const data = await response.json();
        
        if(data.success) {
            // Redirect to order confirmation page
            window.location.href = `order-confirmation.html?order_id=${data.order_id}`;
        } else {
            alert('Error: ' + (data.message || 'Failed to process order'));
        }
    } catch(error) {
        console.error('Error:', error);
        alert('An error occurred during checkout');
    }
}