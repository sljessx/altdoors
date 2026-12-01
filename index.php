<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Mystery Doors</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Google Fonts: Inter & Playfair Display for elegant typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        /* Custom 3D Door Mechanics and Transitions */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        .door-frame {
            perspective: 1200px;
        }

        .door {
            transform-style: preserve-3d;
            transform-origin: left center;
            transition: transform 0.75s cubic-bezier(0.34, 1.36, 0.64, 1);
            will-change: transform;
        }

        /* Open state rotates the door inward/outward on its left hinge */
        .door.is-open {
            transform: rotateY(-108deg);
        }

        /* Subtle wood/architectural panel detailing on the door */
        .door-panel {
            box-shadow: inset 0 2px 4px rgba(255, 255, 255, 0.15),
                        inset 0 -3px 6px rgba(0, 0, 0, 0.25);
        }

        /* Door knob metallic sheen */
        .door-knob {
            background: radial-gradient(circle at 30% 30%, #fef08a, #eab308 60%, #a16207 100%);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.4), inset 0 1px 2px rgba(255, 255, 255, 0.8);
        }

        .name-reveal {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="text-slate-800 flex flex-col items-center justify-between p-4 sm:p-8 select-none">

    <!-- Header Section -->
    <header class="w-full max-w-5xl text-center mt-2 mb-8">
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 mb-2">
            Mystery Doors
        </h1>
        <p class="text-slate-600 text-sm sm:text-base max-w-md mx-auto">
            Click on a door to open it and reveal what alt we're whoring out.
        </p>

        <!-- Action Controls -->
        <div class="flex flex-wrap items-center justify-center gap-3 mt-6">
            <button 
                id="closeAllBtn" 
                class="px-5 py-2.5 rounded-xl bg-white text-slate-700 font-medium text-sm shadow-sm border border-slate-200 hover:bg-slate-50 hover:border-slate-300 active:scale-95 transition-all flex items-center gap-2 cursor-pointer"
                aria-label="Close all doors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                Close All Doors
            </button>

            <button 
                id="shuffleBtn" 
                class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white font-medium text-sm shadow-md shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition-all flex items-center gap-2 cursor-pointer"
                aria-label="Close and shuffle names behind doors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Shuffle & Reset
            </button>
        </div>
    </header>

    <!-- Main Doors Grid -->
    <main class="w-full max-w-6xl my-auto">
        <div id="doorsGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-5 sm:gap-6 justify-items-center">
            <!-- Doors are dynamically injected here via JavaScript -->
        </div>
    </main>

    <!-- Status Notification Toast (Replaces alert) -->
    <div id="toastMessage" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-slate-900/90 text-white text-sm font-medium px-5 py-2.5 rounded-full shadow-lg opacity-0 pointer-events-none transition-opacity duration-300 z-50">
        Names shuffled!
    </div>

    <!-- Footer -->
    <footer class="w-full text-center text-xs text-slate-400 mt-10 pb-2">
        Click a door to toggle open/close
    </footer>

    <script>
        /**
         * Configuration & State
         */
        const INITIAL_NAMES = [
            "Dee",
            "Sasha",
            "Velvet",
            "Quinn",
            "Rachel",
            "Raven",
            "Aria"
        ];

        // Distinct pleasant color themes for each door
        const DOOR_STYLES = [
            { bg: "from-rose-500 to-rose-700", border: "border-rose-800", badge: "bg-rose-900/40 text-rose-50", interior: "from-rose-50 to-rose-100 text-rose-900" },
            { bg: "from-amber-500 to-amber-700", border: "border-amber-800", badge: "bg-amber-900/40 text-amber-50", interior: "from-amber-50 to-amber-100 text-amber-900" },
            { bg: "from-emerald-500 to-emerald-700", border: "border-emerald-800", badge: "bg-emerald-900/40 text-emerald-50", interior: "from-emerald-50 to-emerald-100 text-emerald-900" },
            { bg: "from-sky-500 to-sky-700", border: "border-sky-800", badge: "bg-sky-900/40 text-sky-50", interior: "from-sky-50 to-sky-100 text-sky-900" },
            { bg: "from-indigo-500 to-indigo-700", border: "border-indigo-800", badge: "bg-indigo-900/40 text-indigo-50", interior: "from-indigo-50 to-indigo-100 text-indigo-900" },
            { bg: "from-violet-500 to-violet-700", border: "border-violet-800", badge: "bg-violet-900/40 text-violet-50", interior: "from-violet-50 to-violet-100 text-violet-900" },
            { bg: "from-teal-500 to-teal-700", border: "border-teal-800", badge: "bg-teal-900/40 text-teal-50", interior: "from-teal-50 to-teal-100 text-teal-900" }
        ];

        let currentNames = [...INITIAL_NAMES];
        let toastTimeout = null;

        /**
         * Utility: Fisher-Yates Shuffle
         */
        function shuffleArray(array) {
            const arr = [...array];
            for (let i = arr.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [arr[i], arr[j]] = [arr[j], arr[i]];
            }
            return arr;
        }

        /**
         * Utility: Show subtle non-intrusive toast notification
         */
        function showToast(text) {
            const toast = document.getElementById('toastMessage');
            if (!toast) return;
            toast.textContent = text;
            toast.classList.remove('opacity-0');
            toast.classList.add('opacity-100');

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('opacity-100');
                toast.classList.add('opacity-0');
            }, 2000);
        }

        /**
         * Render all 7 doors into the DOM
         */
        function renderDoors() {
            const grid = document.getElementById('doorsGrid');
            if (!grid) return;
            grid.innerHTML = '';

            currentNames.forEach((name, index) => {
                const doorNumber = index + 1;
                const style = DOOR_STYLES[index % DOOR_STYLES.length];

                // Outer Door Casing / Frame
                const frame = document.createElement('div');
                frame.className = 'door-frame relative w-full max-w-[165px] aspect-[3/5] rounded-t-2xl rounded-b-lg bg-slate-800 p-2 shadow-xl cursor-pointer group';
                frame.setAttribute('role', 'button');
                frame.setAttribute('tabindex', '0');
                frame.setAttribute('aria-label', `Door ${doorNumber}, closed. Click to open.`);
                frame.setAttribute('aria-expanded', 'false');

                // Interior Wall (Revealed when door opens)
                const interior = document.createElement('div');
                interior.className = `w-full h-full rounded-t-xl rounded-b-md bg-gradient-to-b ${style.interior} shadow-inner flex flex-col items-center justify-center p-3 text-center relative overflow-hidden`;
                
                // Subtle decorative inner arch shadow
                interior.innerHTML = `
                    <div class="absolute inset-0 shadow-[inset_0_8px_16px_rgba(0,0,0,0.12)] pointer-events-none"></div>
                    <span class="text-[11px] uppercase tracking-widest font-semibold opacity-50 mb-1">Door #${doorNumber}</span>
                    <span class="name-reveal text-2xl sm:text-3xl font-bold tracking-wide drop-shadow-sm break-words w-full">
                        ${name}
                    </span>
                `;

                // Swinging 3D Door Leaf
                const door = document.createElement('div');
                door.className = `door absolute inset-2 rounded-t-xl rounded-b-md bg-gradient-to-b ${style.bg} border-2 ${style.border} shadow-lg flex flex-col items-center justify-between py-4 px-3 z-10`;

                // Door Architectural Panels & Number Plaque
                door.innerHTML = `
                    <!-- Top Recessed Panel with Number -->
                    <div class="door-panel w-full h-[42%] rounded-lg bg-black/10 border border-white/15 flex items-center justify-center">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-full ${style.badge} border border-white/25 shadow-md flex items-center justify-center font-bold text-xl sm:text-2xl">
                            ${doorNumber}
                        </div>
                    </div>

                    <!-- Brass Door Knob on the right side -->
                    <div class="w-full flex justify-end items-center pr-1 my-1">
                        <div class="door-knob w-4 h-4 sm:w-4.5 sm:h-4.5 rounded-full transition-transform duration-200 group-hover:scale-110"></div>
                    </div>

                    <!-- Bottom Recessed Panel -->
                    <div class="door-panel w-full h-[38%] rounded-lg bg-black/10 border border-white/15"></div>
                `;

                // Toggle open/close handler
                const toggleDoor = () => {
                    const isOpen = door.classList.toggle('is-open');
                    frame.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    frame.setAttribute(
                        'aria-label',
                        isOpen
                            ? `Door ${doorNumber}, open, revealing ${name}. Click to close.`
                            : `Door ${doorNumber}, closed. Click to open.`
                    );
                };

                frame.addEventListener('click', toggleDoor);
                frame.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleDoor();
                    }
                });

                frame.appendChild(interior);
                frame.appendChild(door);
                grid.appendChild(frame);
            });
        }

        /**
         * Close all currently open doors smoothly
         */
        function closeAllDoors() {
            const doors = document.querySelectorAll('.door');
            const frames = document.querySelectorAll('.door-frame');
            let anyOpen = false;

            doors.forEach((door, idx) => {
                if (door.classList.contains('is-open')) {
                    anyOpen = true;
                    door.classList.remove('is-open');
                    if (frames[idx]) {
                        frames[idx].setAttribute('aria-expanded', 'false');
                        frames[idx].setAttribute('aria-label', `Door ${idx + 1}, closed. Click to open.`);
                    }
                }
            });

            if (anyOpen) {
                showToast('All doors closed');
            }
        }

        /**
         * Close all doors, wait briefly if any were open, then shuffle names
         */
        function shuffleAndReset() {
            const openDoors = document.querySelectorAll('.door.is-open');
            
            if (openDoors.length > 0) {
                closeAllDoors();
                // Wait for the closing animation to finish before swapping names behind closed doors
                setTimeout(() => {
                    currentNames = shuffleArray(INITIAL_NAMES);
                    renderDoors();
                    showToast('Names shuffled behind closed doors!');
                }, 650);
            } else {
                currentNames = shuffleArray(INITIAL_NAMES);
                renderDoors();
                showToast('Names shuffled!');
            }
        }

        // Initialize application on DOM ready
        document.addEventListener('DOMContentLoaded', () => {
            try {
                renderDoors();

                const closeAllBtn = document.getElementById('closeAllBtn');
                const shuffleBtn = document.getElementById('shuffleBtn');

                if (closeAllBtn) {
                    closeAllBtn.addEventListener('click', closeAllDoors);
                }
                if (shuffleBtn) {
                    shuffleBtn.addEventListener('click', shuffleAndReset);
                }
            } catch (error) {
                console.error('Error initializing Mystery Doors:', error);
            }
        });
    </script>
</body>
</html>