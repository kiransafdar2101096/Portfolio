<?php

return [

    // Asked once at /admin/setup, when the admin login is created.
    'setup_key' => env('SETUP_KEY'),

    // Every editable text, with the value used until it is changed in the dashboard.
    // Headings: a new line breaks the line, *stars* make the pink italic style.
    'sections' => [
        'Profile' => [
            'name' => ['label' => 'Full name', 'default' => 'Kiran Safdar', 'required' => true],
            'role' => ['label' => 'Role (shown in the browser tab)', 'default' => 'Software Engineer'],
            'email' => ['label' => 'Contact email', 'type' => 'email', 'default' => 'kiransafdar2101096@gmail.com', 'required' => true],
            'github' => ['label' => 'GitHub link', 'type' => 'url', 'default' => 'https://github.com/kiransafdar2101096'],
            'photo' => ['label' => 'Profile photo', 'type' => 'image', 'default' => 'Me.jpeg'],
            'resume' => ['label' => 'Resume (PDF)', 'type' => 'pdf', 'default' => 'KiranSafdar.pdf'],
            'meta_description' => ['label' => 'Description for Google', 'type' => 'textarea', 'default' => 'A personal portfolio showcasing thoughtful web development and digital experiences.'],
        ],
        'Top section' => [
            'hero_greeting' => ['label' => 'Greeting before the name', 'default' => "HELLO, I'M"],
            'hero_heading' => ['label' => 'Heading', 'type' => 'heading', 'default' => "I design & build\n*delightful*\nweb experiences.", 'required' => true],
            'hero_text' => ['label' => 'Description', 'type' => 'textarea', 'default' => 'A passionate Software Engineering student who loves turning ideas into clean, beautiful and meaningful web experiences.'],
            'hero_button' => ['label' => 'Projects button', 'default' => 'Explore my work'],
            'resume_button' => ['label' => 'Resume button', 'default' => 'Download Resume'],
        ],
        'About' => [
            'about_label' => ['label' => 'Small label', 'default' => 'A LITTLE INTRO'],
            'about_heading' => ['label' => 'Heading', 'type' => 'heading', 'default' => "Thoughtful details.\n*Meaningful* experiences."],
            'about_text' => ['label' => 'Text (leave an empty line between paragraphs)', 'type' => 'textarea', 'default' => "I’m a developer who cares about the little things — clean code, considered layouts, smooth interactions and the feeling a website leaves behind.\n\nFrom the first sketch to the final line of code, I love building for the web with purpose and a touch of personality."],
            'about_link' => ['label' => 'Link text', 'default' => 'A little more about me'],
        ],
        'Projects section' => [
            'work_label' => ['label' => 'Small label', 'default' => 'SELECTED WORK'],
            'work_heading' => ['label' => 'Heading', 'type' => 'heading', 'default' => "A few things I've *made.*"],
            'work_text' => ['label' => 'Side text', 'type' => 'textarea', 'default' => "A selection of projects where ideas\nturned into something real."],
        ],
        'Contact' => [
            'contact_label' => ['label' => 'Small label', 'default' => 'HAVE A PROJECT IN MIND?'],
            'contact_heading' => ['label' => 'Heading', 'type' => 'heading', 'default' => "Let's make something\n*lovely together.*"],
            'contact_button' => ['label' => 'Button', 'default' => 'Say hello'],
        ],
    ],

    // Projects added by /admin/setup.
    'projects' => [
        [
            'title' => 'LUXE Fashion Store',
            'tag' => 'E-commerce · Frontend development',
            'description' => 'A dark, premium storefront for a fashion brand. It has a bold hero, shop-by-category tiles, trending products and new arrivals with prices, and a sale banner, in a layout that adapts to phones and tablets.',
            'url' => 'https://kiransafdar2101096.github.io/E-Commerce-Site/',
            'image' => 'images/luxe-store.jpg',
        ],
        [
            'title' => 'Hotel Management',
            'tag' => 'Hospitality · Web application',
            'description' => 'A clean website for a hotel, with an admin login for staff. Guests can compare single, double and deluxe rooms, check nightly prices and follow three simple steps to book.',
            'url' => 'https://kiran-hotel.ifree.page/',
            'image' => 'images/hotel-management.png',
        ],
        [
            'title' => 'Northstar Dashboard',
            'tag' => 'Business dashboard · JavaScript',
            'description' => 'An interactive dashboard for a small business. Users can add, edit and delete projects, customers and invoices, undo changes, and see monthly revenue in a chart. Data is saved in the browser.',
            'url' => 'https://kiransafdar2101096.github.io/Dashboard/',
            'image' => 'images/northstar-dashboard.png',
        ],
    ],

];
