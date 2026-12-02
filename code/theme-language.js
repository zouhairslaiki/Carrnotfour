document.addEventListener('DOMContentLoaded', function() {
    initTheme();
    initLanguage();
    
    const profileDropdown = document.getElementById('profileDropdown');
    if (profileDropdown) {
        addThemeLanguageToDropdown(profileDropdown);
    }
});

function initTheme() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
}

function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    updateUserPreference('dark_mode', newTheme === 'dark' ? 1 : 0);
    
    updateThemeButton(newTheme);
}

function updateThemeButton(theme) {
    const button = document.querySelector('.theme-toggle');
    if (button) {
        button.innerHTML = theme === 'dark' 
            ? '<span class="icon">☀️</span> Light Mode' 
            : '<span class="icon">🌙</span> Dark Mode';
    }
}

function createThemeToggle() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const button = document.createElement('button');
    button.className = 'theme-toggle';
    button.innerHTML = currentTheme === 'dark' 
        ? '<span class="icon">☀️</span> Light Mode' 
        : '<span class="icon">🌙</span> Dark Mode';
    button.onclick = toggleTheme;
    document.body.appendChild(button);
}

function initLanguage() {
    const savedLang = localStorage.getItem('language') || 'fr';
    applyLanguage(savedLang);
}

function changeLanguage(lang) {
    console.log('Changing language to:', lang);
    localStorage.setItem('language', lang);
    applyLanguage(lang);
    
    updateUserPreference('language', lang);
    
    const langNames = {
        'fr': '🇫🇷 Français',
        'en': '🇬🇧 English',
        'ar': '🇸🇦 العربية'
    };
    
    const feedback = document.createElement('div');
    feedback.style.position = 'fixed';
    feedback.style.top = '80px';
    feedback.style.right = '20px';
    feedback.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
    feedback.style.color = 'white';
    feedback.style.padding = '20px 30px';
    feedback.style.borderRadius = '12px';
    feedback.style.zIndex = '10000';
    feedback.style.boxShadow = '0 8px 32px rgba(102, 126, 234, 0.4)';
    feedback.style.fontSize = '16px';
    feedback.style.fontWeight = '600';
    feedback.style.animation = 'slideIn 0.3s ease-out';
    feedback.innerHTML = `🌐 ${langNames[lang]}<br><small style="opacity: 0.9; font-size: 12px; font-weight: 400;">Chargement...</small>`;
    document.body.appendChild(feedback);
    
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    `;
    document.head.appendChild(style);
    
    setTimeout(() => {
        window.location.reload();
    }, 500);
}

function applyLanguage(lang) {
    document.documentElement.setAttribute('lang', lang);
    
    const elements = document.querySelectorAll('[data-lang-fr][data-lang-en][data-lang-ar]');
    elements.forEach(el => {
        const text = el.getAttribute(`data-lang-${lang}`);
        if (text) {
            el.textContent = text;
        }
    });
    
    const langSelect = document.getElementById('langSelect');
    if (langSelect) {
        langSelect.value = lang;
    }
}

function createLanguageSelector() {
    const savedLang = localStorage.getItem('language') || 'fr';
    
    const container = document.createElement('div');
    container.className = 'language-selector';
    container.innerHTML = `
        <span class="icon">🌐</span>
        <select id="langSelect" onchange="changeLanguage(this.value)">
            <option value="fr" ${savedLang === 'fr' ? 'selected' : ''}>Français</option>
            <option value="en" ${savedLang === 'en' ? 'selected' : ''}>English</option>
            <option value="ar" ${savedLang === 'ar' ? 'selected' : ''}>العربية</option>
        </select>
    `;
    document.body.appendChild(container);
}

function addThemeLanguageToDropdown(dropdown) {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const savedLang = localStorage.getItem('language') || 'fr';
    
    const themeTranslations = {
        'light': {
            'fr': '🌙 Mode Sombre',
            'en': '🌙 Dark Mode',
            'ar': '🌙 الوضع الداكن'
        },
        'dark': {
            'fr': '☀️ Mode Clair',
            'en': '☀️ Light Mode',
            'ar': '☀️ الوضع الفاتح'
        }
    };
    
    const themeLink = document.createElement('a');
    themeLink.href = '#';
    themeLink.style.display = 'flex';
    themeLink.style.alignItems = 'center';
    themeLink.style.padding = '12px 20px';
    themeLink.style.fontWeight = '600';
    themeLink.style.fontSize = '14px';
    themeLink.style.transition = 'all 0.3s ease';
    themeLink.style.borderRadius = '0';
    themeLink.innerHTML = themeTranslations[currentTheme][savedLang];
    themeLink.onclick = function(e) {
        e.preventDefault();
        toggleTheme();
        setTimeout(() => {
            const newTheme = document.documentElement.getAttribute('data-theme');
            const currentLang = localStorage.getItem('language') || 'fr';
            themeLink.innerHTML = themeTranslations[newTheme][currentLang];
        }, 100);
    };
    
    const langContainer = document.createElement('div');
    langContainer.style.display = 'flex';
    langContainer.style.alignItems = 'center';
    langContainer.style.justifyContent = 'space-between';
    langContainer.style.padding = '12px 20px';
    langContainer.style.borderTop = '1px solid rgba(0,0,0,0.08)';
    langContainer.style.borderBottom = '1px solid rgba(0,0,0,0.08)';
    langContainer.style.margin = '8px 0';
    langContainer.style.background = 'rgba(255,255,255,0.5)';
    langContainer.style.transition = 'all 0.3s ease';
    
    const langLabel = document.createElement('span');
    langLabel.innerHTML = '🌐';
    langLabel.style.fontSize = '20px';
    langLabel.style.display = 'flex';
    langLabel.style.alignItems = 'center';
    
    const langSelect = document.createElement('select');
    langSelect.style.border = '2px solid #e2e8f0';
    langSelect.style.background = 'white';
    langSelect.style.fontSize = '13px';
    langSelect.style.cursor = 'pointer';
    langSelect.style.outline = 'none';
    langSelect.style.padding = '6px 32px 6px 10px';
    langSelect.style.borderRadius = '8px';
    langSelect.style.fontWeight = '600';
    langSelect.style.color = '#334155';
    langSelect.style.appearance = 'none';
    langSelect.style.backgroundImage = 'url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'12\' height=\'12\' viewBox=\'0 0 12 12\'%3E%3Cpath fill=\'%23667eea\' d=\'M6 9L1 4h10z\'/%3E%3C/svg%3E")';
    langSelect.style.backgroundRepeat = 'no-repeat';
    langSelect.style.backgroundPosition = 'right 10px center';
    langSelect.style.transition = 'all 0.3s ease';
    langSelect.innerHTML = `
        <option value="fr" ${savedLang === 'fr' ? 'selected' : ''}>🇫🇷 Français</option>
        <option value="en" ${savedLang === 'en' ? 'selected' : ''}>🇬🇧 English</option>
        <option value="ar" ${savedLang === 'ar' ? 'selected' : ''}>🇸🇦 العربية</option>
    `;
    
    langSelect.onmouseover = function() {
        this.style.borderColor = '#667eea';
        this.style.boxShadow = '0 0 0 3px rgba(102, 126, 234, 0.1)';
        this.style.transform = 'scale(1.02)';
    };
    langSelect.onmouseout = function() {
        this.style.borderColor = '#e2e8f0';
        this.style.boxShadow = 'none';
        this.style.transform = 'scale(1)';
    };
    langSelect.onfocus = function() {
        this.style.borderColor = '#667eea';
        this.style.boxShadow = '0 0 0 3px rgba(102, 126, 234, 0.15)';
    };
    langSelect.onblur = function() {
        this.style.borderColor = '#e2e8f0';
        this.style.boxShadow = 'none';
    };
    langSelect.onchange = function() {
        changeLanguage(this.value);
    };
    
    langContainer.appendChild(langLabel);
    langContainer.appendChild(langSelect);
    
    const logoutLink = dropdown.querySelector('.logout-link');
    if (logoutLink) {
        dropdown.insertBefore(themeLink, logoutLink);
        dropdown.insertBefore(langContainer, logoutLink);
    } else {
        dropdown.appendChild(themeLink);
        dropdown.appendChild(langContainer);
    }
}

function updateUserPreference(key, value) {
    const paths = [
        'update_preferences.php',
        'Carrnotfour/code/update_preferences.php',
        '../Carrnotfour/code/update_preferences.php',
        '../../Carrnotfour/code/update_preferences.php'
    ];
    
    const updatePath = window.location.pathname.includes('/code/') 
        ? 'update_preferences.php' 
        : 'Carrnotfour/code/update_preferences.php';
    
    fetch(updatePath, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            key: key,
            value: value
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Preference updated:', key, value);
        }
    })
    .catch(error => {
        console.error('Error updating preference:', error);
    });
}

const translations = {
    fr: {
        welcome: 'Bienvenue',
        login: 'Se connecter',
        signup: 'S\'inscrire',
        logout: 'Déconnexion',
        products: 'Produits',
        categories: 'Catégories',
        cart: 'Panier',
        profile: 'Profil',
        settings: 'Paramètres',
        search: 'Rechercher',
        add_to_cart: 'Ajouter au panier',
        price: 'Prix',
        description: 'Description',
        email: 'Email',
        password: 'Mot de passe',
        username: 'Nom d\'utilisateur'
    },
    en: {
        welcome: 'Welcome',
        login: 'Login',
        signup: 'Sign Up',
        logout: 'Logout',
        products: 'Products',
        categories: 'Categories',
        cart: 'Cart',
        profile: 'Profile',
        settings: 'Settings',
        search: 'Search',
        add_to_cart: 'Add to Cart',
        price: 'Price',
        description: 'Description',
        email: 'Email',
        password: 'Password',
        username: 'Username'
    },
    ar: {
        welcome: 'مرحبا',
        login: 'تسجيل الدخول',
        signup: 'إنشاء حساب',
        logout: 'تسجيل الخروج',
        products: 'المنتجات',
        categories: 'الفئات',
        cart: 'السلة',
        profile: 'الملف الشخصي',
        settings: 'الإعدادات',
        search: 'بحث',
        add_to_cart: 'أضف إلى السلة',
        price: 'السعر',
        description: 'الوصف',
        email: 'البريد الإلكتروني',
        password: 'كلمة المرور',
        username: 'اسم المستخدم'
    }
};

function t(key) {
    const lang = localStorage.getItem('language') || 'fr';
    return translations[lang][key] || key;
}
