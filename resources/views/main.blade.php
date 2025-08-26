<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Maker Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #6B73FF 0%, #000DFF 100%);
        }
        .question-card {
            transition: all 0.3s ease;
        }
        .question-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .answer-option {
            transition: all 0.2s ease;
        }
        .answer-option:hover {
            transform: scale(1.02);
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .slide-in {
            animation: slideIn 0.4s ease-out;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }
    </style>
</head>
<body class="font-sans bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="gradient-bg text-white shadow-lg">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-question-circle text-2xl"></i>
                <span class="text-xl font-bold">QuizMaster</span>
            </div>
            <div class="hidden md:flex space-x-6">
                <a href="#" class="hover:text-gray-200 font-medium" id="nav-home">Home</a>
                <a href="#" class="hover:text-gray-200 font-medium" id="nav-create">Create Quiz</a>
                <a href="#" class="hover:text-gray-200 font-medium" id="nav-take">Take Quiz</a>
            </div>
            <div class="flex items-center space-x-4">
                <button class="bg-white text-blue-600 px-4 py-2 rounded-full font-medium hover:bg-gray-100 transition" id="login-btn">Login</button>
                <button class="hidden md:block bg-blue-700 text-white px-4 py-2 rounded-full font-medium hover:bg-blue-800 transition" id="signup-btn">Sign Up</button>
                <button class="md:hidden text-white" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
        <!-- Mobile menu -->
        <div class="md:hidden hidden bg-blue-800 px-4 py-2" id="mobile-menu">
            <a href="#" class="block py-2 hover:text-gray-200" id="mobile-nav-home">Home</a>
            <a href="#" class="block py-2 hover:text-gray-200" id="mobile-nav-create">Create Quiz</a>
            <a href="#" class="block py-2 hover:text-gray-200" id="mobile-nav-take">Take Quiz</a>
            <button class="w-full bg-blue-600 text-white px-4 py-2 rounded-full font-medium mt-2 hover:bg-blue-700 transition">Sign Up</button>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Home Section -->
        <section id="home-section" class="fade-in">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Create & Take Interactive Quizzes</h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Engage your audience with AI-powered quizzes that provide instant feedback and detailed explanations.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 mb-12">
                <div class="bg-white p-8 rounded-xl shadow-md question-card">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-plus-circle text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Create a Quiz</h3>
                    </div>
                    <p class="text-gray-600 mb-6">Design your own quiz with multiple questions, answer options, and AI-generated explanations for correct answers.</p>
                    <button class="gradient-bg text-white px-6 py-3 rounded-full font-medium hover:opacity-90 transition" id="start-creating-btn">Start Creating</button>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md question-card">
                    <div class="flex items-center mb-4">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fas fa-play-circle text-green-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Take a Quiz</h3>
                    </div>
                    <p class="text-gray-600 mb-6">Enter a quiz code to test your knowledge and get instant feedback with AI-powered explanations for each answer.</p>
                    <button class="bg-green-600 text-white px-6 py-3 rounded-full font-medium hover:bg-green-700 transition" id="start-quiz-btn">Start Quiz</button>
                </div>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-md mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">How It Works</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="text-center p-4">
                        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-edit text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-lg mb-2">1. Create Your Quiz</h3>
                        <p class="text-gray-600">Add questions, multiple choice answers, and mark the correct ones.</p>
                    </div>
                    <div class="text-center p-4">
                        <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-robot text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-lg mb-2">2. Add AI Explanations</h3>
                        <p class="text-gray-600">Generate detailed explanations for why each answer is correct.</p>
                    </div>
                    <div class="text-center p-4">
                        <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-share-alt text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-lg mb-2">3. Share & Analyze</h3>
                        <p class="text-gray-600">Share your unique quiz code and track participant results.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Login/Signup Modal -->
        <div id="auth-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-xl p-8 w-full max-w-md relative slide-in">
                <button id="close-auth-modal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center" id="auth-modal-title">Login</h2>
                
                <div class="flex border-b mb-6">
                    <button class="flex-1 py-2 font-medium border-b-2 border-blue-600 text-blue-600" id="login-tab">Login</button>
                    <button class="flex-1 py-2 font-medium text-gray-500" id="signup-tab">Sign Up</button>
                </div>
                
                <form id="login-form" class="space-y-4">
                    <div>
                        <label for="login-email" class="block text-gray-700 mb-2">Email</label>
                        <input type="email" id="login-email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="login-password" class="block text-gray-700 mb-2">Password</label>
                        <input type="password" id="login-password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-medium hover:opacity-90 transition">Login</button>
                </form>
                
                <form id="signup-form" class="space-y-4 hidden">
                    <div>
                        <label for="signup-name" class="block text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="signup-name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="signup-email" class="block text-gray-700 mb-2">Email</label>
                        <input type="email" id="signup-email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="signup-password" class="block text-gray-700 mb-2">Password</label>
                        <input type="password" id="signup-password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="signup-confirm-password" class="block text-gray-700 mb-2">Confirm Password</label>
                        <input type="password" id="signup-confirm-password" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-medium hover:opacity-90 transition">Sign Up</button>
                </form>
                
                <div class="mt-4 text-center">
                    <p class="text-gray-600">Or continue with</p>
                    <div class="flex justify-center space-x-4 mt-2">
                        <button class="bg-white border p-3 rounded-full hover:bg-gray-50">
                            <i class="fab fa-google text-red-500"></i>
                        </button>
                        <button class="bg-white border p-3 rounded-full hover:bg-gray-50">
                            <i class="fab fa-facebook-f text-blue-600"></i>
                        </button>
                        <button class="bg-white border p-3 rounded-full hover:bg-gray-50">
                            <i class="fab fa-twitter text-blue-400"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quiz Creation Section -->
        <section id="create-section" class="hidden fade-in">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Create New Quiz</h2>
                <button class="flex items-center gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition" id="save-quiz-btn">
                    <i class="fas fa-save mr-2"></i> Save Quiz
                </button>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <div class="mb-4">
                    <label for="quiz-title" class="block text-gray-700 font-medium mb-2">Quiz Title</label>
                    <input type="text" id="quiz-title" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter quiz title">
                </div>
                <div class="mb-4">
                    <label for="quiz-description" class="block text-gray-700 font-medium mb-2">Description</label>
                    <textarea id="quiz-description" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter quiz description"></textarea>
                </div>
            </div>

            <div id="questions-container">
                <!-- Questions will be added here -->
            </div>

            <button id="add-question-btn" class="w-full gradient-bg text-white py-3 rounded-lg font-medium hover:opacity-90 transition flex items-center justify-center">
                <i class="fas fa-plus-circle mr-2"></i> Add Question
            </button>

            <div id="quiz-code-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div class="bg-white rounded-xl p-8 w-full max-w-md relative">
                    <button id="close-quiz-code-modal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times"></i>
                    </button>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 text-center">Quiz Created Successfully!</h2>
                    <p class="text-gray-600 mb-6 text-center">Share this unique code with your participants:</p>
                    <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4 mb-6">
                        <p class="text-3xl font-bold text-center text-blue-600" id="generated-quiz-code">QZ-5A9B2C</p>
                    </div>
                    <div class="flex space-x-3">
                        <button class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition flex items-center justify-center">
                            <i class="fas fa-copy mr-2"></i> Copy
                        </button>
                        <button class="flex-1 bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700 transition flex items-center justify-center">
                            <i class="fas fa-share-alt mr-2"></i> Share
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Take Quiz Section -->
        <section id="take-section" class="hidden fade-in">
            <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Enter Quiz Code</h2>
                <p class="text-gray-600 mb-8 text-center">Ask the quiz creator for the unique code and enter it below to start the quiz.</p>
                
                <div class="mb-6">
                    <label for="quiz-code-input" class="block text-gray-700 font-medium mb-2">Quiz Code</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-key text-gray-400"></i>
                        </div>
                        <input type="text" id="quiz-code-input" class="w-full pl-10 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter quiz code (e.g. QZ-5A9B2C)">
                    </div>
                </div>
                
                <button id="start-quiz-btn" class="w-full gradient-bg text-white py-3 rounded-lg font-medium hover:opacity-90 transition">
                    Start Quiz
                </button>
            </div>
        </section>

        <!-- Quiz Taking Section -->
        <section id="quiz-section" class="hidden fade-in">
            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-800" id="quiz-taking-title">Quiz Title</h2>
                        <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                            Question <span id="current-question-num">1</span> of <span id="total-questions">5</span>
                        </div>
                    </div>
                    <div class="h-2 bg-gray-200 rounded-full mb-4">
                        <div class="h-full bg-blue-600 rounded-full" id="quiz-progress" style="width: 20%"></div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-4" id="quiz-question-text">Question text goes here?</h3>
                    
                    <div id="quiz-options" class="space-y-3">
                        <!-- Options will be added here -->
                    </div>
                </div>

                <div id="quiz-explanation" class="bg-white rounded-xl shadow-md p-6 mb-6 hidden">
                    <div class="flex items-start mb-3">
                        <div class="bg-blue-100 p-2 rounded-full mr-3">
                            <i class="fas fa-lightbulb text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">Explanation</h4>
                            <p class="text-gray-600" id="explanation-text">This is where the AI-generated explanation for the correct answer will appear, helping participants understand why this answer is correct.</p>
                        </div>
                    </div>
                </div>

                <button id="next-question-btn" class="w-full gradient-bg text-white py-3 rounded-lg font-medium hover:opacity-90 transition hidden">
                    Next Question
                </button>

                <button id="finish-quiz-btn" class="w-full bg-green-600 text-white py-3 rounded-lg font-medium hover:bg-green-700 transition hidden">
                    Finish Quiz
                </button>
            </div>
        </section>

        <!-- Quiz Results Section -->
        <section id="results-section" class="hidden fade-in">
            <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md p-8">
                <div class="text-center mb-8">
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-trophy text-green-600 text-4xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Quiz Completed!</h2>
                    <p class="text-gray-600">You scored</p>
                    <p class="text-5xl font-bold text-blue-600 my-4" id="final-score">8/10</p>
                    <p class="text-gray-600" id="performance-comment">Great job! You have a strong understanding of this topic.</p>
                </div>

                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-800 mb-4">Question Review</h3>
                    <div id="results-review" class="space-y-4">
                        <!-- Results will be added here -->
                    </div>
                </div>

                <div class="flex space-x-4">
                    <button class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
                        <i class="fas fa-redo mr-2"></i> Retake Quiz
                    </button>
                    <button class="flex-1 bg-gray-200 text-gray-800 py-2 rounded-lg font-medium hover:bg-gray-300 transition">
                        <i class="fas fa-home mr-2"></i> Return Home
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">QuizMaster</h3>
                    <p class="text-gray-400">Creating engaging learning experiences with AI-powered quizzes.</p>
                </div>
                <div>
                    <h4 class="font-medium mb-4">Features</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Quiz Creation</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">AI Explanations</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Analytics</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Templates</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-medium mb-4">Resources</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Help Center</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Community</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Blog</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Webinars</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-medium mb-4">Contact</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center"><i class="fas fa-envelope mr-2 text-gray-400"></i> <a href="mailto:contact@quizmaster.com" class="text-gray-400 hover:text-white">contact@quizmaster.com</a></li>
                        <li class="flex items-center"><i class="fas fa-phone mr-2 text-gray-400"></i> <span class="text-gray-400">+1 (555) 123-4567</span></li>
                        <li class="flex items-center"><i class="fas fa-map-marker-alt mr-2 text-gray-400"></i> <span class="text-gray-400">123 Quiz Street, Edutown</span></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 mb-4 md:mb-0">© 2023 QuizMaster. All rights reserved.</p>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // DOM Elements
        const homeSection = document.getElementById('home-section');
        const createSection = document.getElementById('create-section');
        const takeSection = document.getElementById('take-section');
        const quizSection = document.getElementById('quiz-section');
        const resultsSection = document.getElementById('results-section');
        
        // Navigation buttons
        document.getElementById('nav-home').addEventListener('click', () => showSection('home'));
        document.getElementById('nav-create').addEventListener('click', () => showSection('create'));
        document.getElementById('nav-take').addEventListener('click', () => showSection('take'));
        document.getElementById('mobile-nav-home').addEventListener('click', () => {
            showSection('home');
            toggleMobileMenu();
        });
        document.getElementById('mobile-nav-create').addEventListener('click', () => {
            showSection('create');
            toggleMobileMenu();
        });
        document.getElementById('mobile-nav-take').addEventListener('click', () => {
            showSection('take');
            toggleMobileMenu();
        });
        
        // Action buttons
        document.getElementById('start-creating-btn').addEventListener('click', () => showSection('create'));
        document.getElementById('start-quiz-btn').addEventListener('click', () => showSection('take'));
        
        // Auth modal
        const authModal = document.getElementById('auth-modal');
        document.getElementById('login-btn').addEventListener('click', () => {
            authModal.classList.remove('hidden');
            document.getElementById('login-tab').click();
        });
        document.getElementById('signup-btn').addEventListener('click', () => {
            authModal.classList.remove('hidden');
            document.getElementById('signup-tab').click();
        });
        document.getElementById('close-auth-modal').addEventListener('click', () => {
            authModal.classList.add('hidden');
        });
        
        // Auth tabs
        document.getElementById('login-tab').addEventListener('click', (e) => {
            e.preventDefault();
            document.getElementById('login-form').classList.remove('hidden');
            document.getElementById('signup-form').classList.add('hidden');
            document.getElementById('auth-modal-title').textContent = 'Login';
            document.getElementById('login-tab').classList.add('border-blue-600', 'text-blue-600');
            document.getElementById('login-tab').classList.remove('text-gray-500');
            document.getElementById('signup-tab').classList.remove('border-blue-600', 'text-blue-600');
            document.getElementById('signup-tab').classList.add('text-gray-500');
        });
        
        document.getElementById('signup-tab').addEventListener('click', (e) => {
            e.preventDefault();
            document.getElementById('signup-form').classList.remove('hidden');
            document.getElementById('login-form').classList.add('hidden');
            document.getElementById('auth-modal-title').textContent = 'Sign Up';
            document.getElementById('signup-tab').classList.add('border-blue-600', 'text-blue-600');
            document.getElementById('signup-tab').classList.remove('text-gray-500');
            document.getElementById('login-tab').classList.remove('border-blue-600', 'text-blue-600');
            document.getElementById('login-tab').classList.add('text-gray-500');
        });
        
        // Mobile menu
        document.getElementById('mobile-menu-btn').addEventListener('click', toggleMobileMenu);
        
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
        
        // Quiz creation
        const questionsContainer = document.getElementById('questions-container');
        let questionCount = 0;
        
        document.getElementById('add-question-btn').addEventListener('click', addQuestion);
        
        function addQuestion() {
            questionCount++;
            const questionId = `question-${questionCount}`;
            
            const questionHTML = `
                <div class="bg-white rounded-xl shadow-md p-6 mb-6 question-card" id="${questionId}">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-medium text-gray-800">Question ${questionCount}</h3>
                        <button class="text-red-500 hover:text-red-700" onclick="removeQuestion('${questionId}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <div class="mb-4">
                        <label for="${questionId}-text" class="block text-gray-700 mb-2">Question Text</label>
                        <input type="text" id="${questionId}-text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your question">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Options</label>
                        <div class="space-y-2" id="${questionId}-options">
                            ${addOption(questionId, 1)}
                            ${addOption(questionId, 2)}
                        </div>
                        <button class="mt-2 text-blue-600 hover:text-blue-800 flex items-center" onclick="addNewOption('${questionId}')">
                            <i class="fas fa-plus-circle mr-1"></i> Add Option
                        </button>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Correct Answer</label>
                        <select id="${questionId}-correct" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="1">Option 1</option>
                            <option value="2">Option 2</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="${questionId}-explanation" class="block text-gray-700 mb-2">AI Explanation (Optional)</label>
                        <textarea id="${questionId}-explanation" rows="2" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Or click 'Generate' to create an AI explanation"></textarea>
                        <button class="mt-2 gradient-bg text-white px-4 py-2 rounded-lg font-medium hover:opacity-90 transition" onclick="generateAIExplanation('${questionId}')">
                            <i class="fas fa-robot mr-2"></i> Generate AI Explanation
                        </button>
                    </div>
                </div>
            `;
            
            questionsContainer.insertAdjacentHTML('beforeend', questionHTML);
        }
        
        function addOption(questionId, optionNum) {
            return `
                <div class="flex items-center">
                    <input type="text" id="${questionId}-option-${optionNum}" class="flex-1 px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Option ${optionNum}">
                    <button class="ml-2 text-gray-500 hover:text-gray-700" onclick="removeOption(this, '${questionId}')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
        }
        
        function addNewOption(questionId) {
            const optionsContainer = document.getElementById(`${questionId}-options`);
            const optionCount = optionsContainer.children.length + 1;
            optionsContainer.insertAdjacentHTML('beforeend', addOption(questionId, optionCount));
            
            // Update correct answer dropdown
            const correctAnswerSelect = document.getElementById(`${questionId}-correct`);
            const newOption = document.createElement('option');
            newOption.value = optionCount;
            newOption.textContent = `Option ${optionCount}`;
            correctAnswerSelect.appendChild(newOption);
        }
        
        function removeOption(button, questionId) {
            const optionContainer = button.parentElement;
            const optionIndex = Array.from(optionContainer.parentElement.children).indexOf(optionContainer) + 1;
            
            // Don't allow removing if there are only 2 options left
            if (optionContainer.parentElement.children.length <= 2) {
                alert('A question must have at least 2 options');
                return;
            }
            
            optionContainer.remove();
            
            // Update correct answer dropdown
            const correctAnswerSelect = document.getElementById(`${questionId}-correct`);
            correctAnswerSelect.remove(optionIndex - 1);
            
            // Renumber remaining options in the dropdown
            for (let i = 0; i < correctAnswerSelect.options.length; i++) {
                correctAnswerSelect.options[i].textContent = `Option ${i + 1}`;
                correctAnswerSelect.options[i].value = i + 1;
            }
        }
        
        function removeQuestion(questionId) {
            // Don't allow removing if there's only one question
            if (questionsContainer.children.length <= 1) {
                alert('A quiz must have at least one question');
                return;
            }
            
            document.getElementById(questionId).remove();
            
            // Renumber remaining questions
            const questions = questionsContainer.querySelectorAll('.question-card');
            questions.forEach((question, index) => {
                const questionHeader = question.querySelector('h3');
                questionHeader.textContent = `Question ${index + 1}`;
            });
            
            questionCount = questions.length;
        }
        
        function generateAIExplanation(questionId) {
            const explanationTextarea = document.getElementById(`${questionId}-explanation`);
            explanationTextarea.value = "Generating AI explanation...";
            
            // Simulate AI generation with a timeout
            setTimeout(() => {
                const sampleExplanations = [
                    "This answer is correct because it directly addresses the main point of the question by focusing on the most relevant factor.",
                    "Option 2 is the right choice as it aligns with the established principles discussed in the course materials.",
                    "Research has shown that this approach yields the best results in 85% of cases, making it the most appropriate answer.",
                    "The correct answer follows the standard protocol recommended by experts in this field.",
                    "This option is correct because it accounts for all variables mentioned in the question scenario."
                ];
                
                const randomExplanation = sampleExplanations[Math.floor(Math.random() * sampleExplanations.length)];
                explanationTextarea.value = randomExplanation;
            }, 1500);
        }
        
        // Save quiz and generate code
        document.getElementById('save-quiz-btn').addEventListener('click', () => {
            const quizTitle = document.getElementById('quiz-title').value;
            const quizDescription = document.getElementById('quiz-description').value;
            
            if (!quizTitle) {
                alert('Please enter a quiz title');
                return;
            }
            
            // Generate random quiz code
            const characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            let result = 'QZ-';
            for (let i = 0; i < 6; i++) {
                result += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            
            document.getElementById('generated-quiz-code').textContent = result;
            document.getElementById('quiz-code-modal').classList.remove('hidden');
        });
        
        document.getElementById('close-quiz-code-modal').addEventListener('click', () => {
            document.getElementById('quiz-code-modal').classList.add('hidden');
            showSection('home');
        });
        
        // Take quiz
        document.getElementById('start-quiz-btn').addEventListener('click', () => {
            const quizCode = document.getElementById('quiz-code-input').value;
            
            if (!quizCode) {
                alert('Please enter a quiz code');
                return;
            }
            
            // For demo purposes, we'll use a hardcoded quiz
            loadDemoQuiz();
            showSection('quiz');
        });
        
        function loadDemoQuiz() {
            document.getElementById('quiz-taking-title').textContent = "General Knowledge Quiz";
            document.getElementById('total-questions').textContent = "5";
            
            // Demo quiz data
            const demoQuiz = {
                title: "General Knowledge Quiz",
                questions: [
                    {
                        text: "What is the capital of France?",
                        options: ["London", "Berlin", "Paris", "Madrid"],
                        correctAnswer: 2,
                        explanation: "Paris is the capital and most populous city of France. It has been one of Europe's major centers of finance, diplomacy, commerce, fashion, science, and arts."
                    },
                    {
                        text: "Which planet is known as the Red Planet?",
                        options: ["Venus", "Mars", "Jupiter", "Saturn"],
                        correctAnswer: 1,
                        explanation: "Mars is often called the 'Red Planet' because iron minerals in the Martian soil oxidize, or rust, causing the soil and atmosphere to look red."
                    },
                    {
                        text: "What is the largest mammal in the world?",
                        options: ["Elephant", "Blue Whale", "Giraffe", "Polar Bear"],
                        correctAnswer: 1,
                        explanation: "The blue whale is the largest animal known to have ever existed, reaching lengths of up to 100 feet and weights of up to 200 tons."
                    },
                    {
                        text: "Which element has the chemical symbol 'O'?",
                        options: ["Gold", "Oxygen", "Osmium", "Oganesson"],
                        correctAnswer: 1,
                        explanation: "Oxygen is a chemical element with symbol O and atomic number 8. It's essential for most forms of life on Earth."
                    },
                    {
                        text: "Who painted the Mona Lisa?",
                        options: ["Vincent van Gogh", "Pablo Picasso", "Leonardo da Vinci", "Michelangelo"],
                        correctAnswer: 2,
                        explanation: "The Mona Lisa is a half-length portrait painting by the Italian Renaissance artist Leonardo da Vinci that has been described as 'the best known, the most visited, the most written about, the most sung about, the most parodied work of art in the world'."
                    }
                ]
            };
            
            // Store the quiz in a data attribute
            document.getElementById('quiz-section').setAttribute('data-quiz', JSON.stringify(demoQuiz));
            
            // Start with first question
            displayQuestion(0);
        }
        
        let currentQuestionIndex = 0;
        let userAnswers = [];
        
        function displayQuestion(index) {
            const quizSection = document.getElementById('quiz-section');
            const quizData = JSON.parse(quizSection.getAttribute('data-quiz'));
            const question = quizData.questions[index];
            
            // Update progress
            document.getElementById('current-question-num').textContent = index + 1;
            const progressPercent = ((index + 1) / quizData.questions.length) * 100;
            document.getElementById('quiz-progress').style.width = `${progressPercent}%`;
            
            // Set question text
            document.getElementById('quiz-question-text').textContent = question.text;
            
            // Clear previous options
            const optionsContainer = document.getElementById('quiz-options');
            optionsContainer.innerHTML = '';
            
            // Add new options
            question.options.forEach((option, i) => {
                const optionId = `option-${index}-${i}`;
                const optionHTML = `
                    <div class="answer-option">
                        <input type="radio" name="quiz-answer" id="${optionId}" value="${i}" class="hidden peer">
                        <label for="${optionId}" class="block p-4 border rounded-lg cursor-pointer hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:ring-blue-200">
                            ${option}
                        </label>
                    </div>
                `;
                optionsContainer.insertAdjacentHTML('beforeend', optionHTML);
            });
            
            // Hide explanation and next button initially
            document.getElementById('quiz-explanation').classList.add('hidden');
            document.getElementById('next-question-btn').classList.add('hidden');
            document.getElementById('finish-quiz-btn').classList.add('hidden');
            
            // Show finish button if last question
            if (index === quizData.questions.length - 1) {
                document.getElementById('finish-quiz-btn').classList.remove('hidden');
            } else {
                document.getElementById('next-question-btn').classList.remove('hidden');
            }
            
            // Set up event listeners for answer selection
            const radioButtons = document.querySelectorAll('input[name="quiz-answer"]');
            radioButtons.forEach(radio => {
                radio.addEventListener('change', () => {
                    const selectedOption = document.querySelector('input[name="quiz-answer"]:checked').value;
                    userAnswers[index] = parseInt(selectedOption);
                    
                    // Show explanation
                    document.getElementById('explanation-text').textContent = question.explanation;
                    document.getElementById('quiz-explanation').classList.remove('hidden');
                    
                    // Highlight correct answer
                    const correctOptionId = `option-${index}-${question.correctAnswer}`;
                    document.getElementById(correctOptionId).nextElementSibling.classList.add('bg-green-50', 'border-green-500', 'ring-green-200');
                    
                    // If user selected wrong answer, highlight their selection
                    if (parseInt(selectedOption) !== question.correctAnswer) {
                        document.getElementById(`option-${index}-${selectedOption}`).nextElementSibling.classList.add('bg-red-50', 'border-red-500', 'ring-red-200');
                    }
                });
            });
        }
        
        // Next question button
        document.getElementById('next-question-btn').addEventListener('click', () => {
            currentQuestionIndex++;
            displayQuestion(currentQuestionIndex);
        });
        
        // Finish quiz button
        document.getElementById('finish-quiz-btn').addEventListener('click', showResults);
        
        function showResults() {
            const quizSection = document.getElementById('quiz-section');
            const quizData = JSON.parse(quizSection.getAttribute('data-quiz'));
            
            // Calculate score
            let score = 0;
            const resultsReview = document.getElementById('results-review');
            resultsReview.innerHTML = '';
            
            quizData.questions.forEach((question, index) => {
                const userAnswer = userAnswers[index];
                const isCorrect = userAnswer === question.correctAnswer;
                
                if (isCorrect) score++;
                
                const resultHTML = `
                    <div class="p-4 border rounded-lg ${isCorrect ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'}">
                        <div class="flex justify-between items-center mb-2">
                            <h4 class="font-medium">${index + 1}. ${question.text}</h4>
                            <span class="text-sm font-medium ${isCorrect ? 'text-green-600' : 'text-red-600'}">
                                ${isCorrect ? 'Correct' : 'Incorrect'}
                            </span>
                        </div>
                        <div class="text-sm text-gray-600 mb-2">
                            <span class="font-medium">Your answer:</span> ${question.options[userAnswer]}
                        </div>
                        <div class="text-sm text-gray-600 mb-2">
                            <span class="font-medium">Correct answer:</span> ${question.options[question.correctAnswer]}
                        </div>
                        <div class="text-sm text-gray-600">
                            <span class="font-medium">Explanation:</span> ${question.explanation}
                        </div>
                    </div>
                `;
                
                resultsReview.insertAdjacentHTML('beforeend', resultHTML);
            });
            
            // Set final score
            document.getElementById('final-score').textContent = `${score}/${quizData.questions.length}`;
            
            // Set performance comment
            const percentage = (score / quizData.questions.length) * 100;
            let comment = "";
            if (percentage >= 80) {
                comment = "Excellent work! You've mastered this material.";
            } else if (percentage >= 60) {
                comment = "Good job! You have a solid understanding of most concepts.";
            } else if (percentage >= 40) {
                comment = "Not bad! Review the explanations to improve your knowledge.";
            } else {
                comment = "Keep practicing! Review the material and try again.";
            }
            document.getElementById('performance-comment').textContent = comment;
            
            showSection('results');
        }
        
        // Show different sections
        function showSection(section) {
            // Hide all sections first
            homeSection.classList.add('hidden');
            createSection.classList.add('hidden');
            takeSection.classList.add('hidden');
            quizSection.classList.add('hidden');
            resultsSection.classList.add('hidden');
            
            // Show the requested section
            switch(section) {
                case 'home':
                    homeSection.classList.remove('hidden');
                    break;
                case 'create':
                    createSection.classList.remove('hidden');
                    // Reset quiz creation if empty
                    if (questionsContainer.children.length === 0) {
                        addQuestion();
                    }
                    break;
                case 'take':
                    takeSection.classList.remove('hidden');
                    break;
                case 'quiz':
                    quizSection.classList.remove('hidden');
                    break;
                case 'results':
                    resultsSection.classList.remove('hidden');
                    break;
            }
        }
        
        // Initialize with home section
        showSection('home');
    </script>
</body>
</html>