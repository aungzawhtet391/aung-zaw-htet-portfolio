<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
|
| Edit this file to make the website yours. The home page, resume preview,
| and downloadable CV all read from these values. Project entries are
| based on Aung Zaw Htet's real resume — add demo or repo links when ready.
|
*/

return [

    'name' => 'Aung Zaw Htet',
    'initials' => 'AZH',
    'role' => 'Web Developer Intern',

    'email' => 'aungzawhtetaungzawhtet391@gmail.com',
    'phone' => '09899113839',

    // Resume photo, relative to the public folder. The PNG is preferred;
    // the JPG is used only when the PNG is not present.
    'photo' => 'images/profile.png',
    'photo_fallback' => 'images/profile.jpg',

    'location' => 'Yangon, Myanmar',
    'location_short' => 'Yangon, Myanmar',
    'availability' => 'Open to internship opportunities',
    'availability_short' => 'Open to internships',

    // Add your real profile links, or leave them as null to hide them.
    'socials' => [
        'GitHub' => 'https://github.com/aungzawhtet391',
        'LinkedIn' => 'https://www.linkedin.com/in/aung-zaw-htet-aung-zaw-htet-4a9b32280',
    ],

    'seo' => [
        'title' => 'Aung Zaw Htet — Web Developer Intern',
        'description' => 'Portfolio of Aung Zaw Htet, a final-year Computer Science student at UCS Pathein and web developer intern in Yangon, Myanmar. Skilled in React.js, Node.js, Laravel, and MySQL. Open to internship opportunities.',
    ],

    'education' => [
        'degree' => 'B.Sc. in Computer Science',
        'school' => 'University of Computer Studies, Pathein',
        'school_short' => 'UCS Pathein',
        'status' => 'Final-year student',
    ],

    'hero' => [
        'status' => 'Available for an internship',
        'greeting' => 'Hello, I’m Aung Zaw Htet',
        'title_top' => 'I build',
        'title_accent' => 'web apps',
        'title_rest' => 'that work',
        'title_em' => 'beautifully.',
        'description' => 'I’m a final-year Computer Science student at UCS Pathein and an aspiring web developer. I have hands-on project experience with React.js and Node.js, and I’m looking for an internship where I can learn and contribute.',
    ],

    'stats' => [
        [
            'value' => '04',
            'label' => 'Projects built',
            'note' => 'Academic & personal',
        ],
        [
            'value' => '12',
            'label' => 'Tools & technologies',
            'note' => 'And always learning',
        ],
        [
            'value' => 'Final',
            'label' => 'Year student',
            'note' => 'UCS Pathein',
        ],
    ],

    'marquee' => [
        'React.js',
        'Node.js',
        'Laravel',
        'PHP',
        'JavaScript',
        'MySQL',
        'PostgreSQL',
        'Tailwind CSS',
        'Bootstrap',
        'Git & GitHub',
        'Problem Solving',
    ],

    'about' => [
        'heading' => 'A builder at heart,',
        'heading_em' => 'a student',
        'heading_rest' => 'by day.',
        'lead' => 'I’m a Computer Science student who enjoys turning ideas into working web applications — from the interface in React to the server in Node.js.',
        'paragraphs' => [
            'I am in my final year at the University of Computer Studies, Pathein (UCS Pathein). My coursework and personal projects have given me hands-on practice with programming, databases, and web development.',
            'My main tools are React.js and Node.js, along with PHP and Laravel. I have built a POS system, a numerical methods application, a Newton’s Method solver, and a linear equation solver. I enjoy practical problem solving — breaking a problem down until it works.',
            'Right now, I am looking for a web developer internship where I can learn from a professional team, contribute to real projects, and grow as a full-stack developer.',
        ],
        'facts' => [
            ['label' => 'Based in', 'value' => 'Yangon, Myanmar'],
            ['label' => 'Education', 'value' => 'UCS Pathein — Final year'],
            ['label' => 'Focus', 'value' => 'Full-stack web development'],
            ['label' => 'Status', 'value' => 'Open to internships'],
        ],
        'values' => [
            [
                'icon' => 'layout',
                'title' => 'Clean interfaces',
                'text' => 'Responsive layouts that feel good on every screen.',
            ],
            [
                'icon' => 'server',
                'title' => 'Working back-ends',
                'text' => 'Practical server logic and clear data flow with Node.js and Laravel.',
            ],
            [
                'icon' => 'sparkles',
                'title' => 'Always learning',
                'text' => 'New tools, better habits, and one more project every month.',
            ],
        ],
    ],

    'skill_groups' => [
        [
            'icon' => 'layout',
            'title' => 'Frontend',
            'summary' => 'Interfaces that are fast, responsive, and easy to use.',
            'skills' => ['HTML', 'CSS', 'JavaScript', 'React.js', 'Bootstrap', 'Tailwind CSS'],
        ],
        [
            'icon' => 'server',
            'title' => 'Backend',
            'summary' => 'Application logic and server-side features.',
            'skills' => ['PHP', 'Laravel', 'Node.js'],
        ],
        [
            'icon' => 'database',
            'title' => 'Database',
            'summary' => 'Reliable data storage and queries.',
            'skills' => ['MySQL'],
        ],
        [
            'icon' => 'terminal',
            'title' => 'Tools & workflow',
            'summary' => 'The everyday tools that help me build and share code.',
            'skills' => ['Git', 'GitHub'],
        ],
    ],

    'learning_now' => 'Currently improving: React.js · Node.js · Laravel · Problem solving',

    /*
    | Real projects from the resume. Set demo_url or repo_url to a URL to
    | show those buttons.
    */
    'projects' => [
        [
            'slug' => 'pos-system',
            'title' => 'Point of Sale (POS) System',
            'type' => 'Full-Stack',
            'tag' => 'Academic project',
            'year' => '',
            'preview' => 'pos',
            'accent' => '#ff8a5b',
            'featured' => true,
            'summary' => 'A point of sale system built with React.js and Node.js for fast checkout, product selection, and daily sales tracking.',
            'description' => 'Developed a POS system using React.js and Node.js, demonstrating practical application development.',
            'problem' => 'Shops need a fast way to record sales, calculate totals, and keep a clear record of each order.',
            'solution' => 'I built the checkout screen with React.js and a Node.js backend. Cashiers add products to an order, see totals update at once, and confirm a sale.',
            'features' => [
                'Product list with quick search',
                'Order panel with live totals',
                'Checkout that saves each sale',
                'Responsive layout for counter screens',
            ],
            'tech' => ['React.js', 'Node.js', 'JavaScript'],
            'demo_url' => null,
            'repo_url' => null,
        ],
        [
            'slug' => 'eir-method',
            'title' => 'EIR Method Application',
            'type' => 'Web App',
            'tag' => 'Personal project',
            'year' => '',
            'preview' => 'eir',
            'accent' => '#74c7ff',
            'featured' => true,
            'summary' => 'An application that solves differential equations with Euler’s Method, Improved Euler’s Method, and the Runge-Kutta Method.',
            'description' => 'A personal project that applies three numerical methods to differential equations and compares their results.',
            'problem' => 'Differential equations are hard to check by hand step after step. A small tool makes the calculation faster and easier to compare.',
            'solution' => 'I built an application where a user enters the equation, starting values, and step size. It computes the answer with Euler’s Method, Improved Euler’s Method, and the Runge-Kutta Method, then shows each result for comparison.',
            'features' => [
                'Input for the equation, starting values, and step size',
                'Euler’s Method calculation',
                'Improved Euler’s Method calculation',
                'Runge-Kutta Method calculation',
                'Side-by-side result comparison',
            ],
            'tech' => ['Euler’s Method', 'Improved Euler’s Method', 'Runge-Kutta Method'],
            'demo_url' => 'https://aungzawhtet391.github.io/EIR-Method-app/',
            'repo_url' => 'https://github.com/aungzawhtet391/EIR-Method-app',
        ],
        [
            'slug' => 'newtons-method',
            'title' => 'Newton’s Method Application',
            'type' => 'Web App',
            'tag' => 'Personal project',
            'year' => '',
            'preview' => 'newton',
            'accent' => '#a855f7',
            'featured' => true,
            'summary' => 'A modern web app that finds the root of a polynomial with Newton’s Method and lists each step of the iteration.',
            'description' => 'A personal project that turns Newton’s Method into a simple step-by-step calculator with a modern interface.',
            'problem' => 'Newton’s Method takes many repeated calculations. Doing them by hand is slow and easy to get wrong.',
            'solution' => 'I built a web app where the user enters the polynomial degree, each term, and a starting value. The app then runs Newton’s Method and shows each x value until the answer settles.',
            'features' => [
                'Input for the highest exponent, up to degree 5',
                'Input for each term and its exponent',
                'Check button that shows a polynomial example',
                'Newton’s Method calculation with each x value listed',
                'Responsive layout with a modern glass card design',
            ],
            'tech' => ['JavaScript', 'HTML', 'CSS', 'Bootstrap'],
            'demo_url' => 'https://aungzawhtet391.github.io/Newtons-Method-app/',
            'repo_url' => 'https://github.com/aungzawhtet391/Newtons-Method-app',
        ],
        [
            'slug' => 'linear-equation',
            'title' => 'Linear Equation Solver',
            'type' => 'Web App',
            'tag' => 'Personal project',
            'year' => '',
            'preview' => 'linear',
            'accent' => '#22d3ee',
            'featured' => true,
            'summary' => 'A simple web app that solves a system of two linear equations in two variables.',
            'description' => 'A personal project that solves two linear equations with two unknowns and shows x and y at once.',
            'problem' => 'Solving two equations by hand takes several steps, and one small mistake changes the answer.',
            'solution' => 'I built a web app where the user enters the six numbers from the two equations. It removes one variable and shows the values of x and y.',
            'features' => [
                'Input for the six values: a, b, c, d, e and f',
                'Solves systems of two linear equations',
                'Shows x and y right away',
                'Responsive layout with a modern card design',
            ],
            'tech' => ['JavaScript', 'HTML', 'CSS', 'Bootstrap'],
            'demo_url' => 'https://aungzawhtet391.github.io/Linear-Equation-app/',
            'repo_url' => 'https://github.com/aungzawhtet391/Linear-Equation-app',
        ],
    ],

    'journey' => [
        [
            'period' => 'Final year',
            'type' => 'Education',
            'title' => 'B.Sc. in Computer Science',
            'org' => 'University of Computer Studies, Pathein (UCS Pathein)',
            'text' => 'Studying programming, data structures, databases, and software development, with a focus on practical projects.',
            'tags' => ['Algorithms', 'Databases', 'Software development'],
        ],
        [
            'period' => 'Self-paced',
            'type' => 'Learning',
            'title' => 'Full-Stack Web Development',
            'org' => 'Documentation, practice & personal projects',
            'text' => 'Learned React.js, Node.js, Laravel, and MySQL by building real projects and reading the docs behind the tools I use.',
            'tags' => ['React.js', 'Node.js', 'Laravel'],
        ],
        [
            'period' => 'Projects',
            'type' => 'Practice',
            'title' => 'Academic & Personal Projects',
            'org' => 'Four projects, more on the way',
            'text' => 'Built a POS system with React.js and Node.js, an application that solves differential equations with three numerical methods, a Newton’s Method solver, and a linear equation solver.',
            'tags' => ['Problem solving', 'React.js', 'Node.js'],
        ],
        [
            'period' => 'Next step',
            'type' => 'Internship',
            'title' => 'Looking for an Internship',
            'org' => 'Open to remote, hybrid, or on-site roles',
            'text' => 'I am looking for a team where I can contribute, learn from feedback, and grow into a reliable full-stack developer.',
            'tags' => ['Full-stack', 'Web development', 'Eager to learn'],
        ],
    ],

    'resume' => [
        'summary' => 'Computer Science student with hands-on academic and personal project experience using React.js and Node.js, interested in full-stack web development, practical problem solving, and learning in a professional team.',
        'coursework' => [
            'Data Structures & Algorithms',
            'Database Management Systems',
            'Web Application Development',
            'Object-Oriented Programming',
            'Software Engineering',
        ],
        'project_slugs' => ['pos-system', 'eir-method', 'newtons-method', 'linear-equation'],
        'strengths' => [
            'Problem solving',
            'Quick learner',
            'Team collaboration',
            'Reliable and punctual',
            'Good communication',
        ],
        'languages' => [
            ['name' => 'Burmese', 'level' => 'Native'],
            ['name' => 'English', 'level' => 'Upper-Intermediate'],
        ],
        'availability' => 'Open to internship opportunities — remote, hybrid, or on-site.',
    ],

];
