<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunrise public School </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     <link rel="icon" type="image/png" href="{{asset('assets/dist/img/slogo.png')}}">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .hero-gradient {
           background: #edf6f7;
background: linear-gradient(0deg, rgba(237, 246, 247, 1) 0%, rgba(6, 97, 194, 1) 100%);
        }
        .feature-card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .login-card {
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.1);
        }
        .login-card:hover {
            transform: scale(1.02);
        }
        .nav-dropdown {
            transition: all 0.3s ease;
        }
        .hidden-dropdown {
            opacity: 0;
            transform: translateY(-10px);
            pointer-events: none;
        }
        .visible-dropdown {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                 
                             <img  class="h-10 w-auto"  src="{{asset('assets/dist/img/slogo.png')}}" alt="slogo" class="brand-image img-circle elevation-3" style="opacity: .8">
                        <span class="ml-2 text-xl font-bold text-indigo-600">Sunrise Public School</span>
                    </div>
                </div>
                <div class="hidden md:ml-6 md:flex md:items-center md:space-x-8">
                   
                    <div class="relative group ml-4">
                        <button id="login-dropdown-button" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium flex items-center transition-colors duration-200">
                            <span>Login</span>
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div id="login-dropdown" class="nav-dropdown hidden-dropdown absolute left-0 mt-2 w-48 origin-top-right rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 divide-y divide-gray-100">
                            <div class="py-1">
                                <a href="{{route('admin.login')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-200">Admin Login</a>
                            </div>
                            <div class="py-1">
                                <a href="{{route('teacher.login')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-200">Teacher Login</a>
                            </div>
                            <div class="py-1">
                                <a href="{{route('student.login')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-200">Student Login</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="-mr-2 flex items-center md:hidden">
                    <button id="mobile-menu-button" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 transition-all duration-200">
                        <span class="sr-only">Open main menu</span>
                        <svg id="mobile-menu-open" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="mobile-menu-close" class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg">
           
            <div class="pb-3">
                <div class="px-4 py-3 font-medium text-gray-500 text-sm">Login As</div>
                <a href="admin-login.html" class="block px-6 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">Admin</a>
                <a href="teacher-login.html" class="block px-6 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">Teacher</a>
                <a href="student-login.html" class="block px-6 py-2 text-base font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors duration-200">Student</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
  <div class="hero-gradient text-white">
    <div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8 lg:py-24">
        <div class="text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl mb-6">
               Sunrise Public School Management
            </h1>
            <p class="max-w-3xl mx-auto text-xl text-indigo-100">
                Sunrise Public School provides a comprehensive solution for administrators, teachers, and students to streamline school operations and enhance learning experiences.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                <img  
                    src="{{ asset('assets/dist/img/slogo.png') }}" 
                    alt="slogo"
                    class="mx-auto rounded-full"
                    style="max-width: 150px;"  
                >
            </div>
        </div>
    </div>
</div>


    <!-- Features Section -->
    <div id="features" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Admin Card -->
                <div class="feature-card bg-indigo-50 rounded-lg overflow-hidden shadow-md transition-all duration-300">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0 bg-indigo-500 p-3 rounded-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 0012 11c0-3.517 1.009-6.799 2.753-9.571m0 0a8.959 8.959 0 014.502 1.054m-4.502 0a8.959 8.959 0 00-4.502 1.054M17 17a2 2 0 104 0m0 0a2 2 0 01-2 2m-8-2a2 2 0 01-2-2m0 0a2 2 0 104 0m-8 0a2 2 0 01-2-2" />
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-medium text-gray-900">Administrators</h3>
                        </div>
                        <p class="mt-2 text-base text-gray-600">
                            Comprehensive tools for school management, attendance tracking, financial management, and reporting.
                        </p>
                        <div class="mt-6">
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray直500">Automated attendance tracking</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray-500">Financial management tools</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray-500">Comprehensive reporting dashboard</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-white border-t border-gray-200">
                        <a href="{{route('admin.login')}}" class="text-indigo-600 hover:text-indigo-500 font-medium text-sm transition-colors duration-200">Admin login →</a>
                    </div>
                </div>

                <!-- Teacher Card -->
                <div class="feature-card bg-indigo-50 rounded-lg overflow-hidden shadow-md transition-all duration-300">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0 bg-indigo-500 p-3 rounded-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-medium text-gray-900">Teachers</h3>
                        </div>
                        <p class="mt-2 text-base text-gray-600">
                            Tools to manage classes, create assignments, track student progress, and communicate with parents.
                        </p>
                        <div class="mt-6">
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray-500">Classroom management</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray-500">Assignment creation</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray-500">Gradebook integration</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-white border-t border-gray-200">
                        <a href="{{route('teacher.login')}}" class="text-indigo-600 hover:text-indigo-500 font-medium text-sm transition-colors duration-200">Teacher login →</a>
                    </div>
                </div>

                <!-- Student Card -->
                <div class="feature-card bg-indigo-50 rounded-lg overflow-hidden shadow-md transition-all duration-300">
                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0 bg-indigo-500 p-3 rounded-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-medium text-gray-900">Students</h3>
                        </div>
                        <p class="mt-2 text-base text-gray-600">
                            Easy access to schedules, assignments, grades, and learning resources in one convenient place.
                        </p>
                        <div class="mt-6">
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray-500">View schedules</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray-500">Submit assignments</p>
                                </li>
                                <li class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <p class="ml-2 text-sm text-gray-500">Track grades</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-white border-t border-gray-200">
                        <a href="{{route('student.login')}}" class="text-indigo-600 hover:text-indigo-500 font-medium text-sm transition-colors duration-200">Student login →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

 
  

  

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-medium mb-4">Sunrise Public School</h3>
                    <p class="text-gray-400 text-sm">
                        Sunrise public school management solutions for administrators, teachers, and students.
                    </p>
                </div>
                <div>
                   
                </div>
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider mb-4">Login</h4>
                    <ul class="space-y-2">
                        <li><a href="{{route('admin.login')}}" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">Admin Login</a></li>
                        <li><a href="{{route('teacher.login')}}"class="text-gray-400 hover:text-white text-sm transition-colors duration-200">Teacher Login</a></li>
                        <li><a href="{{route('student.login')}}" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">Student Login</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider mb-4">Contact</h4>
                    <address class="text-gray-400 text-sm not-italic">
                        <p>123 School Street</p>
                        <p>kolkata, west Bengal</p>
                        <p class="mt-2">Email: info@sunrise.com</p>
                        <p>Phone: +880 1234 567890</p>
                    </address>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-gray-700 text-center text-sm text-gray-400">
                <p>&copy; 2025 sunrise. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            const openIcon = document.getElementById('mobile-menu-open');
            const closeIcon = document.getElementById('mobile-menu-close');
            
            menu.classList.toggle('hidden');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });

        // Login dropdown toggle
        const loginButton = document.getElementById('login-dropdown-button');
        const loginDropdown = document.getElementById('login-dropdown');
        
        loginButton.addEventListener('click', function() {
            loginDropdown.classList.toggle('hidden-dropdown');
            loginDropdown.classList.toggle('visible-dropdown');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!loginButton.contains(event.target) && !loginDropdown.contains(event.target)) {
                loginDropdown.classList.add('hidden-dropdown');
                loginDropdown.classList.remove('visible-dropdown');
            }
        });
    </script>
</body>
</html>
