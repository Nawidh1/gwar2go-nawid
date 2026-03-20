(function() {
    var STORAGE_KEY = 'g2g_lang';
    var translations = {
        en: {
            nav_home: 'Home',
            nav_browse: 'Browse',
            nav_map: 'Map',
            nav_list_gear: 'List gear',
            nav_profile: 'Profile',
            nav_inbox: 'Inbox',
            nav_logout: 'Logout',
            nav_login: 'Login',
            nav_register: 'Register',
            search_placeholder: 'Search for surfboards, bikes, skis...',
            hero_badge: 'Adventure Awaits',
            hero_title: 'Rent sports gear ',
            hero_title_italic: 'before',
            hero_title_end: ' you buy it.',
            hero_title_full: 'Rent sports gear <span class="text-slate-400 dark:text-slate-600 italic">before</span> you buy it.',
            hero_placeholder: 'Near Los Angeles, CA',
            hero_explore: 'Explore',
            home_browse_category: 'Browse by category',
            home_top_rated: 'Top Rated Equipment',
            home_top_rated_sub: 'The most popular gear available for rent today.',
            home_view_all: 'View all',
            home_view_details: 'View Details',
            home_per_day: '/day',
            home_no_listings: 'No listings yet (or DB not configured). Run the migration in sql/001_init.sql and add some listings.',
            footer_about: 'About',
            footer_contact: 'Contact',
            footer_terms: 'Terms',
            footer_privacy: 'Privacy',
            footer_copyright: '© Gear2Go. Rent sports gear in your city.',
            footer_lang: 'Language',
            map_search: 'Search',
            map_all_categories: 'All categories',
            map_filter_category_aria: 'Filter by sport category',
            map_location_label: 'Location:',
            map_category_label: 'Category:',
            map_clear: 'Clear',
            map_gear_near_you: 'Gear near you',
            map_on_map_suffix: 'on map',
            map_no_coords: 'No listings with coordinates. Add lat/lng when listing gear, or run seed data.',
            listing_breadcrumb_browse: 'Browse',
            listing_not_found: 'Listing not found',
            listing_not_found_hint: 'Go back to',
            listing_price_per_day: 'Price per day',
            listing_per_day: '/ day',
            listing_rent_now: 'Rent now',
            listing_not_bookable: 'Not bookable yet',
            listing_not_charged: "You won't be charged yet",
            listing_pending_title: 'Pending approval.',
            listing_pending_body: 'This listing is visible only to you until an admin publishes it.',
            listing_rejected_title: 'Not published.',
            listing_rejected_body: 'This listing was not approved.',
            listing_unavailable: 'Unavailable.',
            listing_description: 'Description',
            listing_message_owner: 'Message the owner',
            listing_hosted_by: 'Hosted by',
            listing_message_placeholder: 'Hi! Is this available next weekend?',
            listing_send_message: 'Send message',
            listing_login_required_msg: 'Log in required. You will see a confirmation after sending.',
            common_view: 'View'
        },
        nl: {
            nav_home: 'Home',
            nav_browse: 'Zoeken',
            nav_map: 'Kaart',
            nav_list_gear: 'Plaats aanbod',
            nav_profile: 'Profiel',
            nav_inbox: 'Inbox',
            nav_logout: 'Uitloggen',
            nav_login: 'Inloggen',
            nav_register: 'Registreren',
            search_placeholder: 'Zoek surfboards, fietsen, skis...',
            hero_badge: 'Avontuur wacht',
            hero_title: 'Huur sportmateriaal ',
            hero_title_italic: 'voordat',
            hero_title_end: ' je het koopt.',
            hero_title_full: 'Huur sportmateriaal <span class="text-slate-400 dark:text-slate-600 italic">voordat</span> je het koopt.',
            hero_placeholder: 'Bijv. Amsterdam',
            hero_explore: 'Ontdekken',
            home_browse_category: 'Blader per categorie',
            home_top_rated: 'Best beoordeeld',
            home_top_rated_sub: 'Het populairste materiaal om te huren.',
            home_view_all: 'Alles bekijken',
            home_view_details: 'Bekijken',
            home_per_day: '/dag',
            home_no_listings: 'Nog geen aanbiedingen. Voer sql/001_init.sql uit en voeg listings toe.',
            footer_about: 'Over ons',
            footer_contact: 'Contact',
            footer_terms: 'Voorwaarden',
            footer_privacy: 'Privacy',
            footer_copyright: '© Gear2Go. Huur sportmateriaal in jouw stad.',
            footer_lang: 'Taal',
            map_search: 'Zoeken',
            map_all_categories: 'Alle categorieen',
            map_filter_category_aria: 'Filter op sportcategorie',
            map_location_label: 'Locatie:',
            map_category_label: 'Categorie:',
            map_clear: 'Wissen',
            map_gear_near_you: 'Spullen bij jou in de buurt',
            map_on_map_suffix: 'op de kaart',
            map_no_coords: 'Geen listings met coordinaten. Voeg lat/lng toe bij het plaatsen, of run seed data.',
            listing_breadcrumb_browse: 'Zoeken',
            listing_not_found: 'Advertentie niet gevonden',
            listing_not_found_hint: 'Ga terug naar',
            listing_price_per_day: 'Prijs per dag',
            listing_per_day: '/ dag',
            listing_rent_now: 'Nu huren',
            listing_not_bookable: 'Nog niet boekbaar',
            listing_not_charged: 'Je wordt nog niet belast',
            listing_pending_title: 'Wacht op goedkeuring.',
            listing_pending_body: 'Deze advertentie is alleen voor jou zichtbaar tot een admin publiceert.',
            listing_rejected_title: 'Niet gepubliceerd.',
            listing_rejected_body: 'Deze advertentie is niet goedgekeurd.',
            listing_unavailable: 'Niet beschikbaar.',
            listing_description: 'Beschrijving',
            listing_message_owner: 'Stuur de eigenaar een bericht',
            listing_hosted_by: 'Aangeboden door',
            listing_message_placeholder: 'Hoi! Is dit volgend weekend beschikbaar?',
            listing_send_message: 'Bericht verzenden',
            listing_login_required_msg: 'Inloggen vereist. Je ziet een bevestiging na verzenden.',
            common_view: 'Bekijken'
        }
    };

    function getLang() {
        var stored = (typeof localStorage !== 'undefined' && localStorage.getItem(STORAGE_KEY)) || '';
        return stored === 'nl' ? 'nl' : 'en';
    }

    function setLang(lang) {
        if (typeof localStorage !== 'undefined') localStorage.setItem(STORAGE_KEY, lang);
    }

    function applyLang(lang) {
        var t = translations[lang] || translations.en;
        document.documentElement.lang = lang;
        document.documentElement.setAttribute('data-lang', lang);

        document.querySelectorAll('[data-i18n]').forEach(function(el) {
            var key = el.getAttribute('data-i18n');
            if (t[key] !== undefined) el.textContent = t[key];
        });
        document.querySelectorAll('[data-i18n-placeholder]').forEach(function(el) {
            var key = el.getAttribute('data-i18n-placeholder');
            if (t[key] !== undefined) el.placeholder = t[key];
        });
        document.querySelectorAll('[data-i18n-html]').forEach(function(el) {
            var key = el.getAttribute('data-i18n-html');
            if (t[key] !== undefined) el.innerHTML = t[key];
        });
        document.querySelectorAll('[data-i18n-aria-label]').forEach(function(el) {
            var key = el.getAttribute('data-i18n-aria-label');
            if (t[key] !== undefined) el.setAttribute('aria-label', t[key]);
        });

        var toggle = document.getElementById('g2g-lang-toggle');
        if (toggle) {
            toggle.querySelectorAll('[data-lang-option]').forEach(function(btn) {
                var opt = btn.getAttribute('data-lang-option');
                btn.classList.toggle('bg-primary', opt === lang);
                btn.classList.toggle('text-white', opt === lang);
                btn.classList.toggle('dark:bg-primary', opt === lang);
                btn.classList.toggle('dark:text-white', opt === lang);
                btn.classList.toggle('bg-slate-200', opt !== lang);
                btn.classList.toggle('dark:bg-slate-700', opt !== lang);
                btn.classList.toggle('text-slate-600', opt !== lang);
                btn.classList.toggle('dark:text-slate-300', opt !== lang);
            });
        }
    }

    function t(key) {
        var lang = getLang();
        var dict = translations[lang] || translations.en;
        if (dict[key] !== undefined) return dict[key];
        if (translations.en[key] !== undefined) return translations.en[key];
        return key;
    }

    function init() {
        var lang = getLang();
        applyLang(lang);

        var toggle = document.getElementById('g2g-lang-toggle');
        if (toggle) {
            toggle.querySelectorAll('[data-lang-option]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var opt = btn.getAttribute('data-lang-option');
                    setLang(opt);
                    applyLang(opt);
                });
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.g2gApplyLang = applyLang;
    window.g2gGetLang = getLang;
    window.g2gT = t;
})();
