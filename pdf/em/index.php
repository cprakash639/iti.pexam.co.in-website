<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure PDF Viewer</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
    </script>
    <style>
        /* Existing Styles */
        body {
            background-color: #525659;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            user-select: none; /* Layer 1: No Text Selection */
            font-family: sans-serif;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }
        #pdf-container {
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
            min-height: 80vh;
        }
        canvas {
            display: block;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            background-color: white;
            max-width: 100%;
        }

        /* --- SECURITY LAYER 2: PRINT HIDING --- */
        @media print {
            body * {
                display: none !important;
            }
            body:after {
                content: "Printing is disabled for this document.";
                display: block;
                padding: 20px;
                font-size: 20px;
            }
        }

        /* --- SECURITY LAYER 3: BLUR FILTER --- */
        .blur-content {
            filter: blur(15px) grayscale(100%);
            transition: filter 0.2s ease;
        }
        
        /* Loader Styles (Same as before) */
        #loader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(82, 86, 89, 0.9);
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            z-index: 9999; color: white;
            transition: opacity 0.5s ease;
        }
        .spinner {
            width: 50px; height: 50px; border: 5px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%; border-top-color: #fff;
            animation: spin 1s ease-in-out infinite; margin-bottom: 15px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .hidden { opacity: 0; pointer-events: none; }
    </style>
</head>
<body oncontextmenu="return false;">

    <div id="loader">
        <div class="spinner"></div>
        <div id="loading-text">Loading Document...</div>
    </div>

    <div id="pdf-container"></div>

    <script>
        // --- YOUR EXISTING RENDER LOGIC ---
        const url = 'proxy.php'; 

        (async function() {
            const container = document.getElementById('pdf-container');
            const loader = document.getElementById('loader');
            const loadingText = document.getElementById('loading-text');

            try {
                const loadingTask = pdfjsLib.getDocument(url);
                const pdf = await loadingTask.promise;
                
                for (let i = 1; i <= pdf.numPages; i++) {
                    if(i === 1) loadingText.textContent = "Rendering Page 1...";
                    const page = await pdf.getPage(i);
                    const scale = 1.5; 
                    const viewport = page.getViewport({ scale: scale });
                    const canvas = document.createElement('canvas');
                    const context = canvas.getContext('2d');
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    container.appendChild(canvas);
                    await page.render({ canvasContext: context, viewport: viewport }).promise;
                    if (i === 1) loader.classList.add('hidden');
                }
            } catch (error) {
                console.error(error);
                loadingText.textContent = "Error loading document.";
            }
        })();


        // --- SECURITY SCRIPTS ---

        // 1. Disable Ctrl+P (Print) and Ctrl+S (Save)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && (e.key === 'p' || e.key === 's' || e.key === 'u')) {
                e.preventDefault();
                alert('This action is disabled.');
            }
        });

        // 2. Anti-Screenshot Attempt (PrintScreen Key)
        document.addEventListener('keyup', function(e) {
            if (e.key == 'PrintScreen') {
                copyToClipboard(); // Overwrite clipboard
                alert('Screenshots are disabled!');
                document.body.style.display = 'none'; // Radical hide
                setTimeout(() => { document.body.style.display = 'flex'; }, 1000);
            }
        });

        // 3. Blur content when user switches windows (Anti-Snipping Tool)
        // When they switch to the Snipping Tool, the browser loses focus.
        window.addEventListener('blur', function() {
            document.getElementById('pdf-container').classList.add('blur-content');
        });

        window.addEventListener('focus', function() {
            document.getElementById('pdf-container').classList.remove('blur-content');
        });

        // Helper to clear clipboard
        function copyToClipboard() {
            var dummy = document.createElement("textarea");
            document.body.appendChild(dummy);
            dummy.value = "Protected Content";
            dummy.select();
            document.execCommand("copy");
            document.body.removeChild(dummy);
        }

    </script>
</body>
</html>