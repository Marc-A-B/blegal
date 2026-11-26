<?php
defined('BLEGAL') or exit;

/*
 * bLEGAL — English content.
 *
 * All firm content below is carried over from the live site (blegal.me,
 * pages index / about / team / services / contact). Wording is kept; only
 * typographical errors were corrected. Every edit is listed in
 * docs/CONTENT-CHANGES.md. Text marked  // NEW  is new interface copy
 * (calls-to-action, section labels) awaiting partner approval.
 */

return [

    /* ------------------------------------------------------------------ */
    'firm' => [
        'name'       => 'bLEGAL',
        'legal_name' => 'bLEGAL Law Firm',
        'phones'     => ['+961-9-938 638', '+961-9-838 638'],
        'mobile'     => '+961-71-838 638',
        'email'      => 'info@blegal.me',
        'address'    => ['bLEGAL Offices', 'Business Center, 3rd Floor', 'Adlieh Street, facing the Court of Justice', 'Jounieh, Lebanon'],
        'geo'        => [33.98498, 35.63683],
        'maps_url'   => 'https://www.google.com/maps/search/?api=1&query=33.98498,35.63683',
        'map_embed'  => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d928.9274619003208!2d35.636835026315225!3d33.98498328069628!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzPCsDU5JzA2LjMiTiAzNcKwMzgnMTIuNCJF!5e1!3m2!1sen!2s!4v1418047883585',
        'bar'        => 'All members of the bLEGAL Law Firm are officially registered with the Beirut Bar Association.',
        'region'     => 'Although a Lebanese firm based in Lebanon, bLEGAL maintains strong connections with legal offices across the MENA region.',
    ],

    /* ------------------------------------------------------------------ */
    // Same five items as the original menu, plus Careers. "Contact" becomes a button.
    'nav' => [
        ['file' => 'index.php',    'label' => 'Home'],
        ['file' => 'about.php',    'label' => 'About us'],
        ['file' => 'team.php',     'label' => 'Our Team'],
        ['file' => 'services.php', 'label' => 'Areas of Expertise'],
        ['file' => 'careers.php',  'label' => 'Careers'],   // NEW
        ['file' => 'contact.php',  'label' => 'Contact'],
    ],

    'ui' => [ // NEW interface copy
        'cta_consult'   => 'Schedule a consultation',
        'cta_contact'   => 'Contact a lawyer',
        'cta_assist'    => 'Request legal assistance',
        'skip'          => 'Skip to main content',
        'menu'          => 'Menu',
        'close'         => 'Close',
        'read_profile'  => 'View profile',
        'all_expertise' => 'All areas of expertise',
        'meet_team'     => 'Meet the team',
        'learn_more'    => 'Learn more',
        'call'          => 'Call',
        'email'         => 'Email',
    ],

    /* ------------------------------------------------------------------ */
    // The seven homepage slider captions of the original site, reused.
    'slides' => [
        ['Private Law Specialists', 'with an Array of Expertise'],
        ['Professional, efficient, and personal legal advice', 'Catered to your specific needs'],
        ['Strategically located in the heart of Keserwan', 'facing the Court of Justice in Jounieh'],
        ['A Team of Legal Professionals', 'All Under One Office'],
        ['bLEGAL', 'LAW FIRM'],
        ['Legal Counsel', 'Serving your needs'],
        ['Contact us', 'Visit us at our offices in Jounieh facing the Court of Justice. Call to reserve an appointment.'],
    ],

    /* ------------------------------------------------------------------ */
    // Homepage "About the Firm" (verbatim from index.php)
    'about_home' => [
        'The bLEGAL team was assembled by Me. Andre Bassil to give clients the highest level of legal assistance and provide professional, dedicated, and personal care within a Lebanese legal framework.',
        'Sought for their intelligence, high ethical standards, adaptability, efficiency, and specialized advice, the multi-talented team strives to offer clients the best legal care available to assure a full protection of their rights and peace of mind.',
        'From its offices facing the Court of Justice in Jounieh, the Firm serves individuals, multi-national corporations, and institutions in Lebanon and overseas.',
        'Furthermore, the bLEGAL team\'s extensive experience and training gives them authority in a wide scope of legal fields including: Business and Corporate Law, Real Estate Law, Civil and Contract Law, Responsibilities, Leasing Law, Intellectual Property Law, Labor Law, School Education and Higher Education Law, Mediation and Arbitration, International Law, Wakf, Family and Inheritance Law.',
    ],

    // About page (verbatim from about.php, split into paragraphs for readability)
    'about_page' => [
        'After gaining extensive experience in advisory and legal action in different areas of expertise, both working together and within different firms, the bLEGAL team finally assembled under the patronage of Me. Andre Bassil to give their clients the highest level of legal assistance while offering first-rate, professional, dedicated, and personal care.',
        'Sought for their adaptability, high ethical standards, efficiency, as well as qualified and specialized advice, the bLEGAL team offers their clients the best legal care available to assure a full protection of rights and peace of mind.',
        'Their clients range from individuals, businesses, religious institutions, schools, universities, wakf, convents, NGOs, restaurants, insurance companies, trade companies, services, engineering companies, contractors, designers, consultants, offshore companies, artists, directors, publishers, and producers, to family businesses, retail groups, holding companies, and multi-nationals, each receiving the legal care tailored to their specific needs and requests.',
    ],

    // Firm values, drawn word-for-word from the qualities named in the existing texts.
    'values' => [
        ['Professional', 'Professional, dedicated, and personal care within a Lebanese legal framework.'],
        ['Ethical', 'Sought for their intelligence, high ethical standards, and adaptability.'],
        ['Efficient', 'Efficient, specialized advice catered to your specific needs.'],
        ['Protective', 'A full protection of your rights and peace of mind.'],
    ],

    // "Who are our clients?" (verbatim from about.php)
    'clients' => [
        ['title' => 'Institutions', 'items' => ['Religious Institutions', 'Churches', 'Schools', 'Convents', 'NGOs', 'Wakf', 'Universities', 'Rehabilitation Centers']],
        ['title' => 'Services Industry', 'items' => ['Consulting', 'Insurance companies', 'Engineering companies', 'Designers', 'Development & IT', 'Contracting & Public Works', 'Real Estate', 'Tenants', 'Sports & Tourism', 'Branding, Advertising & Marketing Agencies', 'Medical Clinics']],
        ['title' => 'Retail', 'items' => ['Global Food Trade', 'Clothing companies', 'Production Lines', 'Commercial Representation & Agencies', 'Offshore & Holding Companies', 'Family Businesses', 'Hospitality', 'Food & Beverages', 'Pharmaceutical Companies']],
        ['title' => 'Art & Music', 'items' => ['Music Publishing Companies', 'Producers', 'Artists', 'Copyright Owners', 'Film Directors', 'Computer Graphics & Animation']],
    ],

    /* ------------------------------------------------------------------ */
    // Areas of Expertise (verbatim from services.php). "group" is new — used to organise the page.
    'expertise_groups' => [
        'business'     => 'Business & Commercial',
        'property'     => 'Property, Family & Estates',
        'disputes'     => 'Contracts, Liability & Employment',
        'institutions' => 'Institutions',
    ],
    'expertise' => [
        ['slug' => 'business-corporate-law', 'group' => 'business', 'img' => 'xp-business', 'w' => 417,
         'title' => 'Business and Corporate Law',
         'text'  => 'We ensure your corporation is fully covered legally from its establishment to its day-to-day functionality, providing legal counsel, official registration and paperwork, as well as drafting Agreements and closing deals.'],
        ['slug' => 'intellectual-property-law', 'group' => 'business', 'img' => 'xp-ip', 'w' => 417,
         'title' => 'Intellectual Property Law',
         'text'  => 'We have become experts at the protection of Intellectual Property Law in all its forms, in the Music industry as well as in all businesses and production, be it trademarks, patents, or copyrights.'],
        ['slug' => 'bankruptcy-liquidation', 'group' => 'business', 'img' => 'xp-bankruptcy', 'w' => 417,
         'title' => 'Bankruptcy & Liquidation',
         'text'  => 'Our firm encompasses lawyers who have been assigned as official receivers for Bankruptcy and can take care of all necessary procedures for an efficient liquidation or bankruptcy.'],
        ['slug' => 'real-estate-law', 'group' => 'property', 'img' => 'xp-real-estate', 'w' => 417,
         'title' => 'Real Estate Law',
         'text'  => 'We provide you with all you need for the suitable transfer of property as well as any and all legal procedures needed by the Lebanese government officials for your real estate projects.'],
        ['slug' => 'inheritance-law', 'group' => 'property', 'img' => 'xp-inheritance', 'w' => 417,
         'title' => 'Inheritance Law',
         'text'  => 'Losing a loved one is never easy, but getting lost in the pile of paperwork and procedures required thereafter can make it even harder. Our Firm is here to take care of all such procedures to ensure the smooth functionality of all legal processes required.'],
        ['slug' => 'leasing-law', 'group' => 'property', 'img' => 'xp-leasing', 'w' => 417,
         'title' => 'Leasing Law',
         'text'  => 'Whether you are looking to rent land, real estate, or objects; whether you are a landlord, or tenant; whether your lease is subject to the old or new leasing law, we\'re here to provide you with advice and solutions that cater to your needs.'],
        ['slug' => 'civil-contract-law', 'group' => 'disputes', 'img' => 'xp-contracts', 'w' => 417,
         'title' => 'Civil Contract Law',
         'text'  => 'Our Team is fully qualified to draft comprehensive contracts that fully protect our Clients and clearly set out the terms of any Agreement.'],
        ['slug' => 'liability-torts', 'group' => 'disputes', 'img' => 'xp-liability', 'w' => 417,
         'title' => 'Liability Law & Torts',
         'text'  => 'When it comes to damages, assignment of responsibility can be tricky. We aim to provide our Clients with full legal protection of their rights as victims or potentially responsible defendants.'],
        ['slug' => 'labor-law', 'group' => 'disputes', 'img' => 'xp-labor', 'w' => 417,
         'title' => 'Labor Law',
         'text'  => 'Both Employers and Employees need sound legal advice as to their obligations and rights as stated in the Lebanese Labor Law. Our firm aims to provide such advice as well as take care of any legal action that might ensue from the infringements of these rights and obligations.'],
        ['slug' => 'educational-institutions', 'group' => 'institutions', 'img' => 'xp-education', 'w' => 250,
         'title' => 'Educational Institutions',
         'text'  => 'Institutions in general have a constant load of legal issues to be taken care of. Our Firm is here to provide your Organization, School, Convent, University, or any other Institution with the legal counsel needed to best manage such institution and avoid unnecessary conflict.'],
        ['slug' => 'wakf', 'group' => 'institutions', 'img' => 'xp-wakf', 'w' => 417,
         'title' => 'Wakf',
         'text'  => 'Management of Wakf assets requires a great deal of legal knowledge and practical know-how. Our firm has extensive experience in such matters and can provide you with any and all needed legal services.'],
        ['slug' => 'non-governmental-organizations', 'group' => 'institutions', 'img' => 'xp-ngo', 'w' => 250,
         'title' => 'Non-Governmental Organizations',
         'text'  => 'Institutions in general have a constant load of legal issues to be taken care of. Our Firm is here to provide your Organization, School, Convent, or any other Institution with the legal counsel needed to best manage such institution and avoid unnecessary conflict.'],
    ],

    /* ------------------------------------------------------------------ */
    // Client journeys on the homepage. Titles/intros are NEW; the sentences
    // in quotes are existing site content.
    'journeys' => [
        ['key' => 'individuals', 'title' => 'Individuals & Families',
         'text' => 'Property, inheritance, leasing and liability matters, handled with professional, dedicated, and personal care.',
         'areas' => ['real-estate-law', 'inheritance-law', 'leasing-law', 'liability-torts'],
         'cta' => ['Request legal assistance', 'assistance']],
        ['key' => 'business', 'title' => 'Businesses & Corporations',
         'text' => 'Fully covered legally from establishment to day-to-day functionality, from registration to closing deals.',
         'areas' => ['business-corporate-law', 'intellectual-property-law', 'labor-law', 'bankruptcy-liquidation'],
         'cta' => ['Schedule a consultation', 'consultation']],
        ['key' => 'international', 'title' => 'International Clients',
         'text' => 'The Firm serves individuals, multi-national corporations, and institutions in Lebanon and overseas, with strong connections across the MENA region.',
         'areas' => ['business-corporate-law', 'civil-contract-law', 'real-estate-law'],
         'cta' => ['Contact a lawyer', 'international']],
        ['key' => 'institutions', 'title' => 'Institutions',
         'text' => 'Schools, universities, convents, NGOs and Wakf: the legal counsel needed to best manage your institution and avoid unnecessary conflict.',
         'areas' => ['educational-institutions', 'wakf', 'non-governmental-organizations'],
         'cta' => ['Schedule a consultation', 'consultation']],
    ],

    /* ------------------------------------------------------------------ */
    // Legal team (verbatim bios from team.php). "focus" and "education" are
    // extracted from each bio — nothing has been added that the bio does not state.
    'team' => [
        [
            'slug' => 'andre-bassil', 'name' => 'Andre D. Bassil', 'role' => 'Managing Partner', 'photo' => 'andre-bassil',
            'lead' => 'Founder of bLEGAL LAW FIRM and a highly-respected Lebanese attorney-at-law.',
            'focus' => ['General practice', 'Litigation', 'Negotiation', 'Local & international clients'],
            'education' => [],
            'bio' => [
                'Founder of bLEGAL LAW FIRM, Andre is a highly-respected Lebanese attorney-at-law with extensive general practice experience and outstanding negotiation skills, serving both local and International clients. He is zealous in pursuing his clients\' best interests and delivering indispensable professional, efficient, and personal counsel, and maintains an excellent record of successful litigation.',
                'Andre is the running force behind the Firm and a reference in all matters of Law. His practical, pragmatic, and scientific approach to cases ensures the Clients\' needs are efficiently met and the judicial decisions acquired are enforceable.',
            ],
        ],
        [
            'slug' => 'chady-aya', 'name' => 'Chady Y. Aya', 'role' => 'Lawyer', 'photo' => 'chady-aya',
            'lead' => 'Broad practical experience across Real Estate, Corporate, Inheritance and Criminal Law.',
            'focus' => ['Real Estate', 'Corporate Law', 'Inheritance Law', 'Criminal Law'],
            'education' => ['Lebanese University (2005)'],
            'bio' => [
                'With several years of experience under his belt in different areas of expertise which include Real Estate, Corporate Law, Inheritance law, as well as Criminal Law, Chady\'s broad practical experience has helped him achieve great results for his Clients.',
                'A graduate of the Lebanese University in 2005 and a trainee with various firms before joining the bLEGAL team, he has both the knowledge and know-how to cover all Lebanese legal needs.',
            ],
        ],
        [
            'slug' => 'anna-fahd', 'name' => 'Anna Sh. Fahd', 'role' => 'Lawyer', 'photo' => 'anna-fahd',
            'lead' => 'In charge of all corporate matters in the Firm and specialized in Arbitration.',
            'focus' => ['Corporate matters', 'Arbitration', 'Contract drafting', 'Submissions & arguments'],
            'education' => ['Law Degree — Université Saint Joseph', 'Masters in Private Law — Lebanese University'],
            'bio' => [
                'Graduating with a Law Degree from Université Saint Joseph, Anna pursued her Masters in Private Law at the Lebanese University and has been a part of the bLEGAL team since its formation.',
                'She is in charge of all corporate matters in the Firm, and oversees the drafting of submissions, arguments, and contracts in Lebanon and abroad to ensure our Clients\' rights are fully protected, both as preventive methods and by amicable or judicial means.',
                'Anna is also specialized in all Arbitration matters and is your go-to person to get things done professionally and efficiently.',
            ],
        ],
        [
            'slug' => 'larissa-daoud', 'name' => 'Larissa G. Daoud', 'role' => 'Lawyer', 'photo' => 'larissa-daoud',
            'lead' => 'In charge of all matters relating to Schools and educational institutes.',
            'focus' => ['Schools & educational institutes', 'Labor Law', 'Private Education Law', 'Responsibilities & Torts', 'Leasing Law', 'Contracts & dispute resolution'],
            'education' => ['Masters in Private Law — USEK'],
            'bio' => [
                'An idealist from birth, Larissa is a multi-talented Lawyer with a Masters in Private Law from USEK. Her skills include a great team spirit, an eye for detail, excellent contract drafting and negotiation skills, as well as a quick wit when representing Clients before the Court.',
                'She is in charge of all matters relating to Schools and educational institutes and is well versed in Labor law, private education Law, Responsibilities and Torts, Leasing Law, as well as in all matters relating to contracts and dispute resolution.',
                'Larissa always strives to grow, improve, learn, and stay up to date in her field.',
            ],
        ],
        [
            'slug' => 'sandra-el-hage', 'name' => 'Sandra A. El Hage', 'role' => 'Lawyer', 'photo' => 'sandra-el-hage',
            'lead' => 'Specialized in all fields of private law, especially Real Estate, Leasing, Inheritance and Contracts.',
            'focus' => ['Real Estate', 'Leasing Law', 'Inheritance Law', 'Contracts', 'Legal research'],
            'education' => ['USEK'],
            'bio' => [
                'A highly-driven graduate of USEK, Sandra is the most recent addition to the bLEGAL team. She is a well-rounded law practitioner with great people skills who persistently follows up on Clients\' legal matters.',
                'She specializes in all fields of private law, especially Real Estate, Leasing Law, Inheritance Law, and Contracts. Sandra spends a good part of her time focusing on legal research to ensure that Clients are well-covered and are given the best Legal advice and protection out there.',
            ],
        ],
    ],

    /* ------------------------------------------------------------------ */
    // Contact form enquiry types (NEW). Keys are used in ?topic= links.
    'topics' => [
        'consultation'  => 'Schedule a consultation',
        'assistance'    => 'Request legal assistance',
        'corporate'     => 'Corporate / business matter',
        'international' => 'International enquiry',
        'careers'       => 'Careers / application',
        'other'         => 'Other',
    ],
    'client_types' => ['Individual', 'Company', 'Institution / NGO', 'Lawyer or law firm', 'Other'],

    /* ------------------------------------------------------------------ */
    // Page meta. Descriptions are NEW (the original had one generic description for every page).
    'meta' => [
        'home'     => ['bLEGAL Law Firm | Private Law Specialists in Jounieh, Lebanon', 'bLEGAL is a Lebanese law firm facing the Court of Justice in Jounieh, serving individuals, multi-national corporations and institutions in Lebanon and overseas.'],
        'about'    => ['About the Firm | bLEGAL Law Firm', 'Assembled by Me. Andre Bassil, the bLEGAL team offers professional, dedicated and personal legal care to individuals, businesses and institutions.'],
        'team'     => ['Our Legal Team | bLEGAL Law Firm', 'Meet the lawyers of bLEGAL, all registered with the Beirut Bar Association.'],
        'services' => ['Areas of Expertise | bLEGAL Law Firm', 'Business and corporate law, intellectual property, real estate, inheritance, contracts, liability, leasing, labor, bankruptcy, Wakf, NGOs and educational institutions.'],
        'contact'  => ['Contact & Appointments | bLEGAL Law Firm', 'Visit bLEGAL at the Business Center, Adlieh Street, facing the Court of Justice in Jounieh. Call +961 9 938 638 to reserve an appointment.'],
        'careers'  => ['Careers | bLEGAL Law Firm', 'Join the bLEGAL team in Jounieh, Lebanon. We welcome applications from lawyers and trainee lawyers.'],
        'legal'    => ['Legal Notice & Privacy | bLEGAL Law Firm', 'Legal notice, disclaimer and privacy information for the bLEGAL Law Firm website.'],
    ],
];
