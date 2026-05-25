/*==================== SHOW MENU ====================*/
const showMenu = (toggleId, navId) =>{
    const toggle = document.getElementById(toggleId),
    nav = document.getElementById(navId)
    
    // Validate that variables exist
    if(toggle && nav){
        toggle.addEventListener('click', ()=>{
            // We add the show-menu class to the div tag with the nav__menu class
            nav.classList.toggle('show-menu')
        })
    }
}
showMenu('nav-toggle','nav-menu')

/*==================== REMOVE MENU MOBILE ====================*/
const navLink = document.querySelectorAll('.nav__link')

function linkAction(){
    const navMenu = document.getElementById('nav-menu')
    // When we click on each nav__link, we remove the show-menu class
    navMenu.classList.remove('show-menu')
}
navLink.forEach(n => n.addEventListener('click', linkAction))


/*==================== CHANGE BACKGROUND HEADER ====================*/ 
function scrollHeader(){
    const nav = document.getElementById('header')
    // When the scroll is greater than 200 viewport height, add the scroll-header class to the header tag
    if(this.scrollY >= 200) nav.classList.add('scroll-header'); else nav.classList.remove('scroll-header')
}
window.addEventListener('scroll', scrollHeader)

/*==================== SHOW SCROLL TOP ====================*/ 
function scrollTop(){
    const scrollTop = document.getElementById('scroll-top');
    // When the scroll is higher than 560 viewport height, add the show-scroll class to the a tag with the scroll-top class
    if(this.scrollY >= 560) scrollTop.classList.add('show-scroll'); else scrollTop.classList.remove('show-scroll')
}
window.addEventListener('scroll', scrollTop)

/*==================== DARK LIGHT THEME ====================*/ 
const themeButton = document.getElementById('theme-button')
const darkTheme = 'dark-theme'
const iconTheme = 'bx-sun'

// Previously selected topic (if user selected)
const selectedTheme = localStorage.getItem('selected-theme')
const selectedIcon = localStorage.getItem('selected-icon')

// We obtain the current theme that the interface has by validating the dark-theme class
const getCurrentTheme = () => document.body.classList.contains(darkTheme) ? 'dark' : 'light'
const getCurrentIcon = () => themeButton.classList.contains(iconTheme) ? 'bx-moon' : 'bx-sun'

// We validate if the user previously chose a topic
if (selectedTheme) {
  // If the validation is fulfilled, we ask what the issue was to know if we activated or deactivated the dark
  document.body.classList[selectedTheme === 'dark' ? 'add' : 'remove'](darkTheme)
  themeButton.classList[selectedIcon === 'bx-moon' ? 'add' : 'remove'](iconTheme)
}

// Activate / deactivate the theme manually with the button
themeButton.addEventListener('click', () => {
    // Add or remove the dark / icon theme
    document.body.classList.toggle(darkTheme)
    themeButton.classList.toggle(iconTheme)
    // We save the theme and the current icon that the user chose
    localStorage.setItem('selected-theme', getCurrentTheme())
    localStorage.setItem('selected-icon', getCurrentIcon())
})

/*==================== SCROLL REVEAL ANIMATION ====================*/
const allSections = document.querySelectorAll('.section');

const revealSection = function (entries, observer) {
  const [entry] = entries;

  if (!entry.isIntersecting) return;
  entry.target.classList.remove('section--hidden');
  observer.unobserve(entry.target);
};

const sectionObserver = new IntersectionObserver(revealSection, {
  root: null,
  threshold: 0.15,
});
allSections.forEach(function (section) {
  sectionObserver.observe(section);
  section.classList.add('section--hidden');
});

/*==================== AJAX REGISTER ====================*/
const registerForm = document.getElementById('register-form');
const registerMessage = document.getElementById('register-message');

if(registerForm) {
    registerForm.addEventListener('submit', function(e) {
        e.preventDefault(); // Această linie oprește trimiterea clasică a paginii!

        const formData = new FormData(registerForm);

        fetch('register_process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            // Aici se întâmplă redirecționarea magică
            if(data === "success_real") {
                const msg = encodeURIComponent("Cont creat! Verifică adresa de email pentru activare.");
                window.location.href = `status.php?msg=${msg}`;
            } else if(data.includes("success_sim")) {
                const params = data.split('?')[1];
                window.location.href = `status.php?sim_link=true&${params}`;
            } else {
                registerMessage.style.color = "#dc3545";
                registerMessage.innerHTML = data;
            }
        })
        .catch(error => {
            registerMessage.innerHTML = "A apărut o eroare la trimitere.";
            console.error('Error:', error);
        });
    });
}

/*==================== CRUD MENU AJAX ====================*/
const menuContainer = document.getElementById('menu-container');
const addMenuForm = document.getElementById('add-menu-form');

// 1. FUNCȚIA READ: Ia produsele din PHP și le pune în HTML
function fetchMenu() {
    if(!menuContainer) return;

    // Am scos folderul din cale, apelăm direct fișierul php
    fetch('menu_read.php')
    .then(response => {
        if (!response.ok) throw new Error('Eroare rețea');
        return response.json();
    })
    .then(products => {
        menuContainer.innerHTML = ''; 

        if(products.length === 0) {
            menuContainer.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: var(--text-color-light);">Meniul este gol momentan.</p>';
            return;
        }

        products.forEach(product => {
            const productCard = `
                <div class="menu__content" id="product-${product.id}">
                    <img src="${product.image_url ? product.image_url : 'img/lunch.png'}" alt="" class="menu__img">
                    <h3 class="menu__name" contenteditable="true" onblur="updateProduct(${product.id})">${product.name}</h3>
                    <span class="menu__detail" contenteditable="true" onblur="updateProduct(${product.id})">${product.detail}</span>
                    <span class="menu__preci"><span contenteditable="true" onblur="updateProduct(${product.id})">${product.price}</span> Lei</span>
                    
                    <div style="margin-top: 1rem; display: flex; gap: 0.5rem; justify-content: center;">
                        <button onclick="deleteProduct(${product.id})" class="button" style="padding: 0.25rem 0.5rem; background-color: #dc3545; font-size: 0.8rem; border: none; cursor: pointer; border-radius: 0.3rem;">Șterge</button>
                    </div>
                </div>
            `;
            menuContainer.innerHTML += productCard;
        });
    })
    .catch(err => {
        console.error('Eroare la încărcarea meniului:', err);
        if(menuContainer) {
            menuContainer.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #dc3545;">Eroare la conectarea cu baza de date.</p>';
        }
    });
}

document.addEventListener('DOMContentLoaded', fetchMenu);

// 2. FUNCȚIA CREATE: Trimite un produs nou prin formular
if(addMenuForm) {
    addMenuForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(addMenuForm);

        fetch('menu_create.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                addMenuForm.reset(); 
                fetchMenu(); 
            } else {
                alert('Eroare la adăugare: ' + data.message);
            }
        })
        .catch(err => {
            alert('Eroare de comunicare cu serverul.');
            console.error(err);
        });
    });
}

// 3. FUNCȚIA DELETE: Șterge un produs folosind ID-ul lui
function deleteProduct(id) {
    if(confirm('Sigur vrei să ștergi acest preparat din meniu?')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('menu_delete.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                const element = document.getElementById(`product-${id}`);
                if(element) element.remove();
            } else {
                alert('Nu s-a putut șterge produsul.');
            }
        })
        .catch(err => console.error(err));
    }
}

// 4. FUNCȚIA UPDATE: Modifică datele live când utilizatorul dă click în altă parte
function updateProduct(id) {
    const card = document.getElementById(`product-${id}`);
    if(!card) return;

    const name = card.querySelector('.menu__name').innerText;
    const detail = card.querySelector('.menu__detail').innerText;
    const priceText = card.querySelector('.menu__preci span').innerText;
    const price = parseInt(priceText) || 0;

    const formData = new FormData();
    formData.append('id', id);
    formData.append('name', name);
    formData.append('detail', detail);
    formData.append('price', price);

    fetch('menu_update.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status !== 'success') {
            console.error('Eroare la salvarea modificării.');
        }
    })
    .catch(err => console.error(err));
}

/*==================== AJAX LOGIN ====================*/
const loginForm = document.getElementById('login-form');
const loginMessage = document.getElementById('login-message');

if(loginForm) {
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault(); // Oprim reîncărcarea paginii

        const formData = new FormData(loginForm);

        fetch('login_process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json()) // Așteptăm un răspuns de tip JSON de la PHP
        .then(data => {
            if(data.status === "success") {
                loginMessage.style.color = "var(--first-color)"; // Culoarea verde a site-ului
                loginMessage.innerHTML = data.message;
                loginForm.reset();
                
                // Opțional: Putem să-l redirecționăm pe prima pagină după 2 secunde de succes
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 2000);
            } else {
                loginMessage.style.color = "#dc3545"; // Culoare roșie pentru erori
                loginMessage.innerHTML = data.message;
            }
        })
        .catch(error => {
            loginMessage.style.color = "#dc3545";
            loginMessage.innerHTML = "A apărut o eroare la conectare.";
            console.error('Error:', error);
        });
    });
}