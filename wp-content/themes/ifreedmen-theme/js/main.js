/**
 * iFreedmen Theme JavaScript
 * 
 * @package iFreedmen_Theme
 */

(function() {
    'use strict';
    
    // DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        console.log('iFreedmen Theme loaded');
        
        // Mobile menu toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const menu = document.querySelector('.main-navigation');
        
        if (menuToggle && menu) {
            menuToggle.addEventListener('click', function() {
                menu.classList.toggle('toggled');
            });
        }
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#' && document.querySelector(href)) {
                    e.preventDefault();
                    document.querySelector(href).scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
})();
