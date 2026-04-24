/**
 * script.js - Client-Side Interactivity and Validation
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Highlight Active Navigation Link
    const currentPath = window.location.pathname.split('/').pop() || 'index.html';
    const navLinks = document.querySelectorAll('.nav-links a');
    
    navLinks.forEach(link => {
        const linkPath = link.getAttribute('href');
        if (linkPath === currentPath) {
            link.style.color = 'var(--primary-red)';
            link.style.borderBottom = '2px solid var(--primary-red)';
        }
    });

    // 2. Form Validation (Contact and Booking)
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            const name = form.querySelector('#name').value.trim();
            const phone = form.querySelector('#phone').value.trim();
            const message = form.querySelector('#message').value.trim();
            
            // Basic validation
            if (name === '' || phone === '' || message === '') {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return;
            }
            
            // Phone number validation (basic check for 10 digits)
            const phoneRegex = /^[0-9]{10}$/;
            if (!phoneRegex.test(phone.replace(/\s/g, ''))) {
                e.preventDefault();
                alert('Please enter a valid 10-digit phone number.');
                return;
            }
            
            // Show loading state on button
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
        });
    });
});
