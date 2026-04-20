// Form validation
function validateForm() {
    let name = document.getElementById('full_name');
    let email = document.getElementById('email');
    let phone = document.getElementById('phone');
    
    if(name.value == '') {
        alert('Please enter your full name');
        name.focus();
        return false;
    }
    
    if(email.value == '') {
        alert('Please enter your email');
        email.focus();
        return false;
    }
    
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!emailPattern.test(email.value)) {
        alert('Please enter a valid email address');
        email.focus();
        return false;
    }
    
    if(phone.value == '') {
        alert('Please enter your phone number');
        phone.focus();
        return false;
    }
    
    return true;
}

// Add event listeners to forms
document.addEventListener('DOMContentLoaded', function() {
    let forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', validateForm);
    });
});

// Alert message for gallery clicks
function orderNow(item) {
    alert('You will be redirected to order page');
}

// Dynamic menu filtering (optional)
function filterMenu(category) {
    let items = document.querySelectorAll('.menu-item');
    items.forEach(function(item) {
        if(category === 'all' || item.classList.contains(category)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}