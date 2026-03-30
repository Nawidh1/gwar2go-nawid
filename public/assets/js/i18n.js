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
            map_search_by_location: 'Search by location...',
            map_search_by_location_aria: 'Search by location',
            map_gear_near_you: 'Gear near you',
            map_on_map_suffix: 'on map',
            map_no_coords: 'No listings with coordinates. Add a map pin (place name or click the map) when listing gear, or run seed data.',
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
            listing_login_to_message: 'Login to message',
            listing_login_to_rent: 'Login to rent',
            listing_login_before_checkout: 'Please sign in before checkout.',
            listing_photo_aria: 'Photo',
            common_view: 'View',

            // Search page
            search_filters: 'Filters',
            search_category: 'Category',
            search_all_categories: 'All categories',
            search_results_breadcrumb: 'Search Results',
            search_results_title: 'Results',
            search_items_available_suffix: 'items available',
            search_no_photo: 'No photo',
            search_per_day_short: '/ day',

            // List gear page
            list_new_listing: 'New listing',
            list_title: 'List your gear',
            list_subtitle: 'Add photos, set a fair daily price, and help renters find you on search and the map.',
            list_step_1: 'Step 1',
            list_step_2: 'Step 2',
            list_step_3: 'Step 3',
            list_photos: 'Photos',
            list_details: 'Details',
            list_location: 'Location',
            list_moderation_title: 'Moderation',
            list_moderation_body: 'New listings are reviewed by an admin before they appear in search and on the map. After submit you can open your listing to preview it.',
            list_click_to_upload: 'Click to upload',
            list_upload_hint: 'JPG, PNG or WebP — up to 6 images',
            list_no_files_selected: 'No files selected',
            list_images_selected_one: '1 image selected',
            list_images_selected_many_suffix: 'images selected',
            list_photos_hint: 'Clear, well-lit shots get more requests.',
            list_title_placeholder: 'e.g. City gravel bike',
            list_description_placeholder: "Condition, what's included, pickup rules…",
            list_location_placeholder: 'e.g. Amsterdam, Centrum',
            list_map_pin: 'Map pin',
            list_optional: '(optional)',
            list_map_pin_hint: 'Choose the pin on the map, or use your place name to auto-fill coordinates.',
            list_latitude: 'Latitude',
            list_longitude: 'Longitude',
            list_place_name: 'Place name',
            list_place_name_hint: 'Type a place name to position the pin. You can also click the map.',
            list_place_name_search_btn: 'Find on map',
            list_quick_tips: 'Quick tips',
            list_tip_1: 'Use natural light and show wear honestly — trust wins rentals.',
            list_tip_2: 'Price per day should match similar gear in your area.',
            list_tip_3: 'Map pin is optional but helps you appear on the map.',
            list_categories: 'Categories',
            list_categories_hint: 'Pick the category that best matches your gear. Same labels are used in search filters.',
            list_basics: 'Basics',
            list_basics_sub: 'Title, category, and what renters should know.',
            list_field_title: 'Title',
            list_field_category: 'Category',
            list_field_description: 'Description',
            list_field_price_per_day: 'Price / day',
            list_field_location: 'Location',
            list_select: 'Select…',
            list_cancel: 'Cancel',
            list_publish: 'Publish listing',

            // Profile page
            profile_items: 'Items',
            profile_reviews: 'Reviews',
            profile_verified: 'Verified',
            profile_your_account: 'Your account',
            profile_gear_host: 'Gear host',
            profile_gear_listed: 'Gear listed',
            profile_edit: 'Edit profile',
            profile_list_gear: 'List gear',
            profile_browse_all: 'Browse all gear',
            profile_contact_hint: 'To contact this host, open an item and use',
            profile_message_owner: 'Message the owner',
            profile_verifications: 'Verifications',
            profile_email_verified: 'Email verified',
            profile_id_verified: 'ID verified',
            profile_phone_verified: 'Phone verified',
            profile_yes: 'Yes',
            profile_no: 'No',
            profile_location: 'Location',
            profile_no_user_loaded: 'No user loaded.',
            profile_your_gear: 'Your gear',
            profile_gear_listed_title: 'Gear listed',
            profile_only_available_hint: 'Only available items are visible to others.',
            profile_no_listings: 'No listings yet.',
            profile_open_listing: 'Open',
            profile_edit_listing: 'Edit',
            profile_delete_listing: 'Delete',
            profile_confirm_delete_listing: 'Delete this listing?',
            profile_browse_user_prefix: 'Browse',
            profile_browse_user_suffix: "’s gear",
            profile_comment_placeholder: 'Quick experience summary…',
            profile_reviews_approved_hint: 'Approved reviews show here.',
            profile_leave_review: 'Leave a review',
            profile_rating: 'Rating',
            profile_comment: 'Comment',
            profile_review_after_approval: 'Appears after admin approval.',
            profile_submit: 'Submit',
            profile_no_approved_reviews: 'No approved reviews yet.',

            // Moderation panel on profile
            mod_title: 'Moderation',
            mod_headline: 'Approve adverts & reviews',
            mod_subtitle: 'This panel is only visible when you logged in as admin.',
            mod_pending_listings: 'Pending listings',
            mod_pending_reviews: 'Pending reviews',
            mod_nothing_pending: 'Nothing pending.',
            mod_approve: 'Approve',
            mod_reject: 'Reject',
            mod_preview: 'Preview',
            mod_host_profile: 'Host profile',

            // Inbox / chat
            inbox_inbox: 'Inbox',
            inbox_chat: 'Chat',
            inbox_conversation: 'Conversation',
            inbox_about_prefix: 'About',
            inbox_open_hint: 'Open a conversation to chat and respond.',
            inbox_back_to_inbox: 'Back to inbox',
            inbox_view_listing: 'View listing',
            inbox_no_messages: 'No messages in this conversation yet.',
            inbox_type_message: 'Type your message…',
            inbox_send: 'Send',
            inbox_no_conversations: 'No conversations yet',
            inbox_no_conversations_body: "When someone messages you from a listing (or you message a host), you’ll see the chat here.",
            inbox_open_chat: 'Open chat',
            inbox_browse_marketplace: 'Browse marketplace',

            // Checkout
            checkout_title: 'Checkout',
            checkout_breadcrumb_search: 'Search',
            checkout_review_sub: 'Review your gear rental details and complete your booking.',
            checkout_booking_details: 'Booking Details',
            checkout_mvp_notice: "MVP: checkout UI only. Later we’ll calculate totals from DB + selected dates.",
            checkout_order_summary: 'Order Summary',
            checkout_confirm_pay: 'Confirm & Pay Securely',

            // Auth page
            auth_hero_title: 'Access premium gear without the premium price.',
            auth_hero_subtitle: 'Join thousands of outdoor enthusiasts who share and rent quality equipment.',
            auth_rating_title: '4.9/5 Rating',
            auth_rating_subtitle: 'from active Gear2Go users',
            auth_welcome_back: 'Welcome back',
            auth_welcome_subtitle: 'Login or create an account to access your gear locker.',
            auth_email: 'Email address',
            auth_email_placeholder: 'name@example.com',
            auth_password: 'Password',
            auth_admin_login_toggle: 'Admin login',
            auth_admin_password: 'Admin password',
            auth_admin_password_hint: 'Only required to open admin + profile.',
            auth_sign_in: 'Sign In',
            auth_display_name: 'Display name',
            auth_display_name_placeholder: 'Your name',
            auth_create_account: 'Create Account',
            auth_email_confirmation_required: 'Email confirmation is required after registration.',
            auth_back_home: 'Back home',
            auth_browse_gear: 'Browse gear',

            // Info
            info_back_home: 'Back to Home',
            info_subtitle: 'Information page linked from the footer.',
            info_about_gear2go: 'About Gear2Go',
            info_about_p1: 'Gear2Go is a community marketplace where people can rent sports equipment from each other. We aim to make quality gear more accessible while reducing waste.',
            info_about_p2: 'List your gear in minutes, set your own daily price, and connect with renters near you through secure in-app messaging.',
            info_contact: 'Contact',
            info_contact_p: 'Need help with a listing, account, or booking question? Reach us by email and we will get back to you as soon as possible.',
            info_email_label: 'Email:',
            info_response_time_label: 'Response time:',
            info_response_time_value: 'Within 1-2 business days',
            info_terms: 'Terms of Service',
            info_terms_p1: 'Users are responsible for accurate listing details, respectful communication, and lawful use of rented equipment.',
            info_terms_p2: 'Gear2Go may remove listings that violate platform rules and may suspend accounts in cases of abuse, fraud, or repeated policy violations.',
            info_privacy: 'Privacy',
            info_privacy_p1: 'We store account and listing data needed to operate the platform. We do not sell personal data to third parties.',
            info_privacy_p2: 'You can request account deletion or data updates by contacting support@gear2go.local.'
            ,
            // Edit profile
            edit_account_settings: 'Account settings',
            edit_subtitle: 'Update your display name and keep your profile recognizable for renters.',
            edit_back_to_profile: 'Back to profile',
            edit_safety_tip_title: 'Safety tip',
            edit_safety_tip_body: 'Use a real name or consistent nickname so renters can recognize you across listings.',
            edit_display_name: 'Display name',
            edit_max_chars: 'Max 120 characters.',
            edit_save: 'Save changes',
            edit_email: 'Email',
            edit_email_readonly: "Changing email isn’t supported in this proof-of-concept."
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
            map_search_by_location: 'Zoek op locatie...',
            map_search_by_location_aria: 'Zoek op locatie',
            map_gear_near_you: 'Spullen bij jou in de buurt',
            map_on_map_suffix: 'op de kaart',
            map_no_coords: 'Geen listings met coordinaten. Voeg een kaartpin toe (plaatsnaam of klik op de kaart) bij het plaatsen, of run seed data.',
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
            listing_login_to_message: 'Inloggen om te berichten',
            listing_login_to_rent: 'Inloggen om te huren',
            listing_login_before_checkout: 'Log eerst in voor je kunt afrekenen.',
            listing_photo_aria: 'Foto',
            common_view: 'Bekijken',

            // Search page
            search_filters: 'Filters',
            search_category: 'Categorie',
            search_all_categories: 'Alle categorieën',
            search_results_breadcrumb: 'Zoekresultaten',
            search_results_title: 'Resultaten',
            search_items_available_suffix: 'items beschikbaar',
            search_no_photo: 'Geen foto',
            search_per_day_short: '/ dag',

            // List gear page
            list_new_listing: 'Nieuwe advertentie',
            list_title: 'Plaats je aanbod',
            list_subtitle: 'Voeg foto’s toe, kies een eerlijke prijs per dag en help huurders je te vinden via zoeken en de kaart.',
            list_step_1: 'Stap 1',
            list_step_2: 'Stap 2',
            list_step_3: 'Stap 3',
            list_photos: 'Foto’s',
            list_details: 'Details',
            list_location: 'Locatie',
            list_moderation_title: 'Moderatie',
            list_moderation_body: 'Nieuwe advertenties worden eerst door een admin gecontroleerd voordat ze zichtbaar zijn in zoeken en op de kaart.',
            list_click_to_upload: 'Klik om te uploaden',
            list_upload_hint: 'JPG, PNG of WebP — tot 6 afbeeldingen',
            list_no_files_selected: 'Geen bestanden geselecteerd',
            list_images_selected_one: '1 afbeelding geselecteerd',
            list_images_selected_many_suffix: 'afbeeldingen geselecteerd',
            list_photos_hint: 'Heldere, goed belichte foto’s zorgen voor meer aanvragen.',
            list_title_placeholder: 'bijv. Stad gravelbike',
            list_description_placeholder: 'Staat, wat inbegrepen is, ophaalregels…',
            list_location_placeholder: 'bijv. Amsterdam, Centrum',
            list_map_pin: 'Kaart pin',
            list_optional: '(optioneel)',
            list_map_pin_hint: 'Kies de pin op de kaart, of gebruik je plaatsnaam om coördinaten automatisch in te vullen.',
            list_latitude: 'Breedtegraad',
            list_longitude: 'Lengtegraad',
            list_place_name: 'Plaatsnaam',
            list_place_name_hint: 'Typ een plaatsnaam om de pin te plaatsen. Je kunt ook op de kaart klikken.',
            list_place_name_search_btn: 'Zoek op kaart',
            list_quick_tips: 'Snelle tips',
            list_tip_1: 'Gebruik natuurlijk licht en wees eerlijk over slijtage — vertrouwen zorgt voor verhuur.',
            list_tip_2: 'De prijs per dag moet passen bij vergelijkbaar aanbod in jouw buurt.',
            list_tip_3: 'Kaartpin is optioneel maar helpt om op de kaart te verschijnen.',
            list_categories: 'Categorieën',
            list_categories_hint: 'Kies de categorie die het beste past. Dezelfde labels zie je ook in de zoekfilters.',
            list_basics: 'Basis',
            list_basics_sub: 'Titel, categorie en wat huurders moeten weten.',
            list_field_title: 'Titel',
            list_field_category: 'Categorie',
            list_field_description: 'Beschrijving',
            list_field_price_per_day: 'Prijs / dag',
            list_field_location: 'Locatie',
            list_select: 'Kies…',
            list_cancel: 'Annuleren',
            list_publish: 'Publiceer advertentie',

            // Profile page
            profile_items: 'Items',
            profile_reviews: 'Reviews',
            profile_verified: 'Geverifieerd',
            profile_your_account: 'Jouw account',
            profile_gear_host: 'Verhuurder',
            profile_gear_listed: 'Aanbod',
            profile_edit: 'Profiel bewerken',
            profile_list_gear: 'Plaats aanbod',
            profile_browse_all: 'Bekijk alles',
            profile_contact_hint: 'Om contact op te nemen, open een item en gebruik',
            profile_message_owner: 'Stuur bericht naar eigenaar',
            profile_verifications: 'Verificaties',
            profile_email_verified: 'E-mail geverifieerd',
            profile_id_verified: 'ID geverifieerd',
            profile_phone_verified: 'Telefoon geverifieerd',
            profile_yes: 'Ja',
            profile_no: 'Nee',
            profile_location: 'Locatie',
            profile_no_user_loaded: 'Geen gebruiker geladen.',
            profile_your_gear: 'Jouw aanbod',
            profile_gear_listed_title: 'Aanbod',
            profile_only_available_hint: 'Alleen beschikbare items zijn zichtbaar voor anderen.',
            profile_no_listings: 'Nog geen aanbod.',
            profile_open_listing: 'Openen',
            profile_edit_listing: 'Bewerken',
            profile_delete_listing: 'Verwijderen',
            profile_confirm_delete_listing: 'Deze advertentie verwijderen?',
            profile_browse_user_prefix: 'Bekijk',
            profile_browse_user_suffix: 'zijn/haar aanbod',
            profile_comment_placeholder: 'Korte samenvatting van je ervaring…',
            profile_reviews_approved_hint: 'Goedgekeurde reviews staan hier.',
            profile_leave_review: 'Laat een review achter',
            profile_rating: 'Beoordeling',
            profile_comment: 'Opmerking',
            profile_review_after_approval: 'Verschijnt na admin goedkeuring.',
            profile_submit: 'Versturen',
            profile_no_approved_reviews: 'Nog geen goedgekeurde reviews.',

            // Moderation panel on profile
            mod_title: 'Moderatie',
            mod_headline: 'Keur advertenties & reviews goed',
            mod_subtitle: 'Dit paneel is alleen zichtbaar als je als admin ingelogd bent.',
            mod_pending_listings: 'Wachtende advertenties',
            mod_pending_reviews: 'Wachtende reviews',
            mod_nothing_pending: 'Niets in afwachting.',
            mod_approve: 'Goedkeuren',
            mod_reject: 'Afkeuren',
            mod_preview: 'Voorbeeld',
            mod_host_profile: 'Host profiel',

            // Inbox / chat
            inbox_inbox: 'Inbox',
            inbox_chat: 'Chat',
            inbox_conversation: 'Gesprek',
            inbox_about_prefix: 'Over',
            inbox_open_hint: 'Open een gesprek om te chatten en te reageren.',
            inbox_back_to_inbox: 'Terug naar inbox',
            inbox_view_listing: 'Bekijk advertentie',
            inbox_no_messages: 'Nog geen berichten in dit gesprek.',
            inbox_type_message: 'Typ je bericht…',
            inbox_send: 'Verzenden',
            inbox_no_conversations: 'Nog geen gesprekken',
            inbox_no_conversations_body: 'Wanneer iemand je een bericht stuurt (of jij een host), zie je hier het gesprek.',
            inbox_open_chat: 'Open chat',
            inbox_browse_marketplace: 'Bekijk marketplace',

            // Checkout
            checkout_title: 'Afrekenen',
            checkout_breadcrumb_search: 'Zoeken',
            checkout_review_sub: 'Controleer je huurdetails en rond je boeking af.',
            checkout_booking_details: 'Boekingsdetails',
            checkout_mvp_notice: 'MVP: alleen checkout UI. Later berekenen we totalen op basis van DB + gekozen data.',
            checkout_order_summary: 'Overzicht',
            checkout_confirm_pay: 'Bevestig & betaal veilig',

            // Auth page
            auth_hero_title: 'Toegang tot topmateriaal zonder topprijs.',
            auth_hero_subtitle: 'Sluit je aan bij duizenden liefhebbers die kwaliteitsmateriaal delen en huren.',
            auth_rating_title: '4.9/5 beoordeling',
            auth_rating_subtitle: 'van actieve Gear2Go gebruikers',
            auth_welcome_back: 'Welkom terug',
            auth_welcome_subtitle: 'Log in of maak een account om je aanbod te beheren.',
            auth_email: 'E-mailadres',
            auth_email_placeholder: 'naam@voorbeeld.com',
            auth_password: 'Wachtwoord',
            auth_admin_login_toggle: 'Admin login',
            auth_admin_password: 'Admin wachtwoord',
            auth_admin_password_hint: 'Alleen nodig om admin + profiel te openen.',
            auth_sign_in: 'Inloggen',
            auth_display_name: 'Weergavenaam',
            auth_display_name_placeholder: 'Jouw naam',
            auth_create_account: 'Account maken',
            auth_email_confirmation_required: 'E-mail bevestiging is vereist na registratie.',
            auth_back_home: 'Terug naar home',
            auth_browse_gear: 'Bekijk aanbod',

            // Info
            info_back_home: 'Terug naar Home',
            info_subtitle: 'Informatiepagina gelinkt vanuit de footer.',
            info_about_gear2go: 'Over Gear2Go',
            info_about_p1: 'Gear2Go is een community marketplace waar mensen sportmateriaal van elkaar kunnen huren. We maken kwaliteit toegankelijker en verminderen verspilling.',
            info_about_p2: 'Plaats je aanbod in minuten, bepaal je eigen dagprijs en chat veilig met huurders in de buurt.',
            info_contact: 'Contact',
            info_contact_p: 'Hulp nodig met een advertentie, account of boeking? Mail ons en we reageren zo snel mogelijk.',
            info_email_label: 'E-mail:',
            info_response_time_label: 'Reactietijd:',
            info_response_time_value: 'Binnen 1-2 werkdagen',
            info_terms: 'Voorwaarden',
            info_terms_p1: 'Gebruikers zijn verantwoordelijk voor correcte advertentie-informatie, respectvolle communicatie en legaal gebruik.',
            info_terms_p2: 'Gear2Go kan advertenties verwijderen die regels schenden en accounts schorsen bij misbruik, fraude of herhaalde overtredingen.',
            info_privacy: 'Privacy',
            info_privacy_p1: 'We bewaren account- en advertentiegegevens die nodig zijn om het platform te laten werken. We verkopen geen persoonsgegevens.',
            info_privacy_p2: 'Je kunt accountverwijdering of data-updates aanvragen via support@gear2go.local.'
            ,
            // Edit profile
            edit_account_settings: 'Accountinstellingen',
            edit_subtitle: 'Werk je weergavenaam bij zodat huurders je makkelijk herkennen.',
            edit_back_to_profile: 'Terug naar profiel',
            edit_safety_tip_title: 'Veiligheidstip',
            edit_safety_tip_body: 'Gebruik een echte naam of vaste nickname zodat huurders je herkennen bij je advertenties.',
            edit_display_name: 'Weergavenaam',
            edit_max_chars: 'Max 120 tekens.',
            edit_save: 'Opslaan',
            edit_email: 'E-mail',
            edit_email_readonly: 'E-mail wijzigen wordt nog niet ondersteund in deze proof-of-concept.'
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
