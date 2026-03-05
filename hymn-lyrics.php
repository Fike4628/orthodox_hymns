<!DOCTYPE html>
<html lang="om">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hymn Lyrics - GAREE FAARUU YMYHKAO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2c1810 0%, #4a2c1a 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Header */
        .header {
            background: rgba(44, 24, 16, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            border-bottom: 2px solid #d4af37;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo img {
            height: 40px;
            width: auto;
        }

        .logo h1 {
            color: #d4af37;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .nav-btn {
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            border: 1px solid #d4af37;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .nav-btn:hover {
            background: #d4af37;
            color: #2c1810;
        }

        /* Main Container - Desktop Only */
        .main-container {
            display: flex;
            min-height: 100vh;
            margin-top: 70px;
        }

        /* Left Side - Hymn Lyrics */
        .lyrics-section {
            flex: 1;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-right: 4px solid #d4af37;
            overflow-y: auto;
            max-height: calc(100vh - 70px);
        }

        .lyrics-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #d4af37;
        }

        .lyrics-header h2 {
            color: #2c1810;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .lyrics-meta {
            display: flex;
            gap: 20px;
            color: #666;
            font-size: 0.9rem;
        }

        .lyrics-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .lyrics-content {
            line-height: 1.8;
            color: #2c1810;
            font-size: 1.1rem;
        }

        .lyrics-verse {
            margin-bottom: 25px;
            padding: 20px;
            background: rgba(212, 175, 55, 0.1);
            border-left: 4px solid #d4af37;
            border-radius: 0 8px 8px 0;
            transition: all 0.3s;
        }

        .lyrics-verse:hover {
            background: rgba(212, 175, 55, 0.2);
            transform: translateX(5px);
        }

        .verse-number {
            font-weight: bold;
            color: #d4af37;
            font-size: 0.9rem;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .verse-text {
            font-style: italic;
            text-align: justify;
        }

        .chorus {
            background: rgba(44, 24, 16, 0.1);
            border-left: 4px solid #2c1810;
            font-weight: 500;
            margin: 30px 0;
            padding: 25px;
            text-align: center;
            border-radius: 8px;
        }

        .chorus-label {
            color: #d4af37;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        /* Right Side - Orthodox Cross Image */
        .image-section {
            flex: 1;
            position: relative;
            background: url('images/orthodox-cross.jpg') center center/cover no-repeat;
            min-height: calc(100vh - 70px);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                rgba(44, 24, 16, 0.7) 0%, 
                rgba(212, 175, 55, 0.3) 50%, 
                rgba(44, 24, 16, 0.7) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .overlay-content {
            text-align: center;
            color: white;
            max-width: 600px;
        }

        .overlay-title {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            color: #d4af37;
        }

        .overlay-subtitle {
            font-size: 1.5rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .overlay-description {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 40px;
            opacity: 0.8;
        }

        .overlay-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .overlay-btn {
            background: rgba(212, 175, 55, 0.9);
            color: #2c1810;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .overlay-btn:hover {
            background: #d4af37;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }

        /* Controls */
        .lyrics-controls {
            position: fixed;
            bottom: 30px;
            left: 30px;
            display: flex;
            gap: 10px;
            z-index: 100;
        }

        .control-btn {
            background: rgba(44, 24, 16, 0.9);
            color: #d4af37;
            border: 1px solid #d4af37;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .control-btn:hover {
            background: #d4af37;
            color: #2c1810;
        }

        /* Scrollbar Styling */
        .lyrics-section::-webkit-scrollbar {
            width: 8px;
        }

        .lyrics-section::-webkit-scrollbar-track {
            background: rgba(212, 175, 55, 0.1);
        }

        .lyrics-section::-webkit-scrollbar-thumb {
            background: #d4af37;
            border-radius: 4px;
        }

        .lyrics-section::-webkit-scrollbar-thumb:hover {
            background: #b8941f;
        }

        /* Desktop Only - Hide mobile elements */
        @media (max-width: 768px) {
            body {
                display: none;
            }
            
            body::before {
                content: "This page is designed for desktop viewing only. Please access from a desktop computer.";
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                font-size: 1.2rem;
                color: #d4af37;
                text-align: center;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <img src="images/logo.png" alt="GAREE FAARUU YMYHKAO">
                <h1>GAREE FAARUU YMYHKAO</h1>
            </div>
            <div class="nav-buttons">
                <a href="index.html" class="nav-btn">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="admin.html" class="nav-btn">
                    <i class="fas fa-cog"></i> Admin
                </a>
                <a href="upload.php" class="nav-btn">
                    <i class="fas fa-upload"></i> Upload
                </a>
            </div>
        </div>
    </header>

    <!-- Main Container - Desktop Only Side by Side -->
    <div class="main-container">
        <!-- Left Side - Hymn Lyrics -->
        <section class="lyrics-section">
            <div class="lyrics-header">
                <h2>Timkat Qulqullina</h2>
                <div class="lyrics-meta">
                    <span><i class="fas fa-calendar"></i> Timkat</span>
                    <span><i class="fas fa-tag"></i> Cuuphaa</span>
                    <span><i class="fas fa-clock"></i> 6:45</span>
                </div>
            </div>

            <div class="lyrics-content">
                <div class="lyrics-verse">
                    <div class="verse-number">Verse 1</div>
                    <div class="verse-text">
                        Qulqullinaan Waaqa tiyyaa, 
                        Garba gabbinaa keessan,
                        Iddoon guddaatti argamna,
                        Aanaa fi lafti hunda.
                    </div>
                </div>

                <div class="chorus">
                    <div class="chorus-label">Chorus</div>
                    <div class="verse-text">
                        Timkat qulqullina, 
                        Barri dhihaa nu gaabbina,
                        Mo'aan Waaqni nu hordofina,
                        Aantumaa fi galgalaan.
                    </div>
                </div>

                <div class="lyrics-verse">
                    <div class="verse-number">Verse 2</div>
                    <div class="verse-text">
                        Yoo fuulduraatti deebina,
                        Garba gabbina keessan,
                        Iddoon guddaatti argamna,
                        Aanaa fi lafti hunda.
                    </div>
                </div>

                <div class="lyrics-verse">
                    <div class="verse-number">Verse 3</div>
                    <div class="verse-text">
                        Barri dhihaa dhuka'essa,
                        Uummanni hunda baheessa,
                        Rabbii tiyyaa naaf galeessa,
                        Gaaroommaan dorgommii.
                    </div>
                </div>

                <div class="chorus">
                    <div class="chorus-label">Chorus</div>
                    <div class="verse-text">
                        Timkat qulqullina, 
                        Barri dhihaa nu gaabbina,
                        Mo'aan Waaqni nu hordofina,
                        Aantumaa fi galgalaan.
                    </div>
                </div>

                <div class="lyrics-verse">
                    <div class="verse-number">Verse 4</div>
                    <div class="verse-text">
                        Jireenyaafi ijoollee,
                        Waaqni hunda nu eebalee,
                        Barri dhihaa keessan haa,
                        Mo'aan guddaa nu taane.
                    </div>
                </div>

                <div class="lyrics-verse">
                    <div class="verse-number">Verse 5</div>
                    <div class="verse-text">
                        Gama biraatiin deebina,
                        Garba gabbina keessan,
                        Iddoon guddaatti argamna,
                        Aanaa fi lafti hunda.
                    </div>
                </div>

                <div class="chorus">
                    <div class="chorus-label">Final Chorus</div>
                    <div class="verse-text">
                        Timkat qulqullina, 
                        Barri dhihaa nu gaabbina,
                        Mo'aan Waaqni nu hordofina,
                        Aantumaa fi galgalaan.
                        Ameen.
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Side - Orthodox Cross Image with Overlay -->
        <section class="image-section">
            <div class="image-overlay">
                <div class="overlay-content">
                    <h1 class="overlay-title">Timkat Qulqullina</h1>
                    <h2 class="overlay-subtitle">Ethiopian Orthodox Epiphany</h2>
                    <p class="overlay-description">
                        Timkat is the Ethiopian Orthodox celebration of Epiphany, 
                        commemorating the baptism of Jesus Christ in the Jordan River. 
                        This sacred hymn reflects the spiritual significance of purification 
                        and renewal in the Orthodox Christian faith.
                    </p>
                    <div class="overlay-buttons">
                        <a href="#" class="overlay-btn">
                            <i class="fas fa-play"></i> Play Hymn
                        </a>
                        <a href="#" class="overlay-btn">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Controls -->
    <div class="lyrics-controls">
        <div class="control-btn" onclick="changeFontSize('increase')" title="Increase Font Size">
            <i class="fas fa-plus"></i>
        </div>
        <div class="control-btn" onclick="changeFontSize('decrease')" title="Decrease Font Size">
            <i class="fas fa-minus"></i>
        </div>
        <div class="control-btn" onclick="toggleDarkMode()" title="Toggle Dark Mode">
            <i class="fas fa-moon"></i>
        </div>
    </div>

    <script>
        // Font size control
        let currentFontSize = 1.1;
        
        function changeFontSize(action) {
            const lyricsContent = document.querySelector('.lyrics-content');
            
            if (action === 'increase' && currentFontSize < 1.5) {
                currentFontSize += 0.1;
            } else if (action === 'decrease' && currentFontSize > 0.8) {
                currentFontSize -= 0.1;
            }
            
            lyricsContent.style.fontSize = currentFontSize + 'rem';
        }

        // Dark mode toggle
        let darkMode = false;
        
        function toggleDarkMode() {
            const lyricsSection = document.querySelector('.lyrics-section');
            const controlBtn = event.currentTarget;
            
            darkMode = !darkMode;
            
            if (darkMode) {
                lyricsSection.style.background = 'rgba(44, 24, 16, 0.95)';
                lyricsSection.style.color = '#d4af37';
                document.querySelectorAll('.verse-text').forEach(verse => {
                    verse.style.color = '#d4af37';
                });
                controlBtn.innerHTML = '<i class="fas fa-sun"></i>';
            } else {
                lyricsSection.style.background = 'rgba(255, 255, 255, 0.95)';
                lyricsSection.style.color = '#2c1810';
                document.querySelectorAll('.verse-text').forEach(verse => {
                    verse.style.color = '#2c1810';
                });
                controlBtn.innerHTML = '<i class="fas fa-moon"></i>';
            }
        }

        // Smooth scroll for verses
        document.addEventListener('DOMContentLoaded', function() {
            const verses = document.querySelectorAll('.lyrics-verse, .chorus');
            
            verses.forEach((verse, index) => {
                verse.style.opacity = '0';
                verse.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    verse.style.transition = 'all 0.5s ease';
                    verse.style.opacity = '1';
                    verse.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Play hymn functionality
        document.querySelector('.overlay-btn').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Playing: Timkat Qulqullina\nDuration: 6:45\nCategory: Cuuphaa');
        });

        // Download functionality
        document.querySelectorAll('.overlay-btn')[1].addEventListener('click', function(e) {
            e.preventDefault();
            alert('Download feature would be implemented here.\nFile: timkat_qulqullina.mp3');
        });
    </script>
</body>
</html>
