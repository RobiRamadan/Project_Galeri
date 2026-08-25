/* JavaScript Document

Tooplate 2151 Winter Gallery

https://www.tooplate.com/view/2151-winter-gallery

*/

// Mobile Menu Toggle
// Mobile Menu Toggle
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const navLinks = document.getElementById('navLinks');

if (mobileMenuBtn && navLinks) {
   mobileMenuBtn.addEventListener('click', () => {
      navLinks.classList.toggle('active');
   });
}

// Smooth scroll for navigation links
document.querySelectorAll('.nav-links a').forEach(link => {
   link.addEventListener('click', (e) => {
      const targetId = link.getAttribute('href');
      if (targetId && targetId.startsWith('#')) {
         e.preventDefault();
         const targetSection = document.querySelector(targetId);

         if (targetSection) {
            targetSection.scrollIntoView({
               behavior: 'smooth',
               block: 'start'
            });

            if (navLinks) {
               navLinks.classList.remove('active');
            }
         }
      }
   });
});

// Scroll spy for active menu states
const sections = document.querySelectorAll('section[id]');
const navLinksArray = document.querySelectorAll('.nav-links a');

function setActiveLink() {
   let currentSection = '';

   sections.forEach(section => {
      const sectionTop = section.offsetTop;
      if (window.scrollY >= sectionTop - 200) {
         currentSection = section.getAttribute('id');
      }
   });

   navLinksArray.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === `#${currentSection}`) {
         link.classList.add('active');
      }
   });
}

if (sections.length > 0 && navLinksArray.length > 0) {
   window.addEventListener('scroll', setActiveLink);
   setActiveLink();
}

// Filter Functionality
const filterBtns = document.querySelectorAll('.filter-btn');
const galleryItems = document.querySelectorAll('.gallery-item');

if (filterBtns.length > 0) {
   filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
         filterBtns.forEach(b => b.classList.remove('active'));
         btn.classList.add('active');

         const filterValue = btn.getAttribute('data-filter');
         if (filterValue) {
            galleryItems.forEach(item => {
               if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                  item.style.display = 'block';
                  item.style.animation = 'none';
                  setTimeout(() => {
                     item.style.animation = 'fadeInUp 0.6s ease forwards';
                  }, 10);
               } else {
                  item.style.display = 'none';
               }
            });
         }
      });
   });
}

// Lightbox Functionality
const lightbox = document.getElementById('lightbox');
const lightboxImage = document.getElementById('lightboxImage');
const lightboxTitle = document.getElementById('lightboxTitle');
const lightboxCategory = document.getElementById('lightboxCategory');
const closeLightbox = document.getElementById('closeLightbox');
const prevImage = document.getElementById('prevImage');
const nextImage = document.getElementById('nextImage');

let currentImageIndex = 0;
let visibleImages = [];

function updateVisibleImages() {
   visibleImages = Array.from(galleryItems).filter(item =>
      item.style.display !== 'none'
   );
}

if (galleryItems.length > 0 && lightbox) {
   galleryItems.forEach((item, index) => {
      item.addEventListener('click', () => {
         updateVisibleImages();
         currentImageIndex = visibleImages.indexOf(item);
         openLightbox(item);
      });
   });
}

function openLightbox(item) {
   if (!item || !lightbox) return;
   const img = item.querySelector('img');
   const title = item.querySelector('.gallery-title');
   const category = item.querySelector('.gallery-category');

   if (img && lightboxImage) {
      lightboxImage.src = img.src;
      lightboxImage.alt = img.alt || '';
   }
   if (title && lightboxTitle) {
      lightboxTitle.textContent = title.textContent;
   }
   if (category && lightboxCategory) {
      lightboxCategory.textContent = category.textContent;
   }

   lightbox.classList.add('active');
   document.body.style.overflow = 'hidden';
}

if (closeLightbox) {
   closeLightbox.addEventListener('click', () => {
      lightbox.classList.remove('active');
      document.body.style.overflow = 'auto';
   });
}

if (lightbox) {
   lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) {
         lightbox.classList.remove('active');
         document.body.style.overflow = 'auto';
      }
   });
}

if (prevImage) {
   prevImage.addEventListener('click', () => {
      if (visibleImages.length === 0) return;
      currentImageIndex = (currentImageIndex - 1 + visibleImages.length) % visibleImages.length;
      openLightbox(visibleImages[currentImageIndex]);
   });
}

if (nextImage) {
   nextImage.addEventListener('click', () => {
      if (visibleImages.length === 0) return;
      currentImageIndex = (currentImageIndex + 1) % visibleImages.length;
      openLightbox(visibleImages[currentImageIndex]);
   });
}

// Keyboard navigation
document.addEventListener('keydown', (e) => {
   if (!lightbox || !lightbox.classList.contains('active')) return;

   if (e.key === 'Escape') {
      lightbox.classList.remove('active');
      document.body.style.overflow = 'auto';
   } else if (e.key === 'ArrowLeft' && prevImage) {
      prevImage.click();
   } else if (e.key === 'ArrowRight' && nextImage) {
      nextImage.click();
   }
});

updateVisibleImages();