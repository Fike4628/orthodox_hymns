<!DOCTYPE html>

<html lang="om" dir="ltr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GAREE FAARUU YMYHKAO</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

    <header class="header">

        <div class="header-top">

            <div class="container">

                <div class="logo">

                    <img src="images/logo.png" alt="GAREE FAARUU YMYHKAO logo" class="church-logo">

                    <h1>GAREE FAARUU YMYHKAO</h1>

                    <span>Haramaya University Oromo Language Choir</span>

                </div>

                <div class="header-actions">

                    <div class="search-box">

                        <input type="text" id="globalSearch" placeholder="faarfannaa barbaadi...">

                        <button type="button"><i class="fas fa-search"></i></button>

                    </div>

                    <button class="lang-toggle" onclick="toggleLanguage()">

                        <i class="fas fa-globe"></i> <span id="langText">English</span>

                    </button>

                </div>

            </div>

        </div>

        

        <nav class="main-nav">

            <div class="container">

                <ul class="nav-horizontal">

                    <li class="nav-item" data-section="home">

                        <a href="#" onclick="showSection('home')">

                            <i class="fas fa-home"></i> <span class="nav-text">Home (Faarfannaa)</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="maaskaalaa">

                        <a href="#" onclick="showSection('maaskaalaa')">

                            <i class="fas fa-cross"></i> <span class="nav-text">Fannoo</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="dhaloota">

                        <a href="#" onclick="showSection('dhaloota')">

                            <i class="fas fa-star"></i> <span class="nav-text">Dhaloota Kiristoos</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="cuuphaa">

                        <a href="#" onclick="showSection('cuuphaa')">

                            <i class="fas fa-water"></i> <span class="nav-text">Cuuphaa</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="hosaa-iinaa">

                        <a href="#" onclick="showSection('hosaa-iinaa')">

                            <i class="fas fa-leaf"></i> <span class="nav-text">Hosaa'iinaa</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="du-aa">

                        <a href="#" onclick="showSection('du-aa')">

                            <i class="fas fa-cross"></i> <span class="nav-text">Du'aa Ka'uumsa</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="bara-haarawaa">

                        <a href="#" onclick="showSection('bara-haarawaa')">

                            <i class="fas fa-calendar-alt"></i> <span class="nav-text">Bara Haarawaa</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="yeroo-hundaa">

                        <a href="#" onclick="showSection('yeroo-hundaa')">

                            <i class="fas fa-music"></i> <span class="nav-text">Yeroo Hundaa</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="maariyaam">

                        <a href="#" onclick="showSection('maariyaam')">

                            <i class="fas fa-female"></i> <span class="nav-text">Maariyaam</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="ergammootaa">

                        <a href="#" onclick="showSection('ergammootaa')">

                            <i class="fas fa-users"></i> <span class="nav-text">Ergammootaa</span>

                        </a>

                    </li>

                    <li class="nav-item" data-section="qulqullootaa">

                        <a href="#" onclick="showSection('qulqullootaa')">

                            <i class="fas fa-certificate"></i> <span class="nav-text">Qulqullootaa</span>

                        </a>

                    </li>


                    <li class="nav-item" data-section="faaruu-gaabii">

                        <a href="#" onclick="showSection('faaruu-gaabii')">

                            <i class="fas fa-hands"></i> <span class="nav-text">Faaruu Gaabii</span>

                        </a>

                    </li>


                </ul>

            </div>

        </nav>

    </header>



    <!-- Hymn Menu Dropdown -->

    <div class="hymn-menu-dropdown" id="hymnMenuDropdown">

        <div class="hymn-menu-content">

            <div class="hymn-menu-header">

                <h3>Hymns</h3>

                <button class="close-hymn-menu" onclick="toggleHymnMenu()">

                    <i class="fas fa-times"></i>

                </button>

            </div>

            <div class="hymn-menu-list" id="hymnMenuList">

                <!-- Hymn titles will appear here vertically -->

            </div>

        </div>

    </div>



    <div class="main-container">

        <aside class="sidebar" id="sidebar">

            <div class="sidebar-content">

                <!-- Home Section Links -->

                <div class="section-links" id="home-links">

                    <h3>Faarfannaa</h3>

                    <ul id="uploadedHymnsList">

                        <!-- Uploaded hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Maaskaalaa Section -->

                <div class="section-links" id="maaskaalaa-links" style="display: none;">

                    <h3>Fannoo</h3>

                    <ul id="maaskaalaaHymnsList">

                        <!-- Maaskaalaa hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Dhaloota Section -->

                <div class="section-links" id="dhaloota-links" style="display: none;">

                    <h3>Faarfannaa Dhaloota Kiristoos</h3>

                    <ul id="dhalootaHymnsList">

                        <!-- Dhaloota hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Cuuphaa Section -->

                <div class="section-links" id="cuuphaa-links" style="display: none;">

                    <h3>Faarfannaa Cuuphaa</h3>

                    <ul id="cuuphaaHymnsList">

                        <!-- Cuuphaa hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Hosaa'iinaa Section -->

                <div class="section-links" id="hosaa-iinaa-links" style="display: none;">

                    <h3>Faarfannaa Hosaa'iinaa</h3>

                    <ul id="hosaa-iinaaHymnsList">

                        <!-- Hosaa'iinaa hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Du'aa Section -->

                <div class="section-links" id="du-aa-links" style="display: none;">

                    <h3>Du'aa Ka'uumsa</h3>

                    <ul id="du-aaHymnsList">

                        <!-- Du'aa hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Bara Haarawaa Section -->

                <div class="section-links" id="bara-haarawaa-links" style="display: none;">

                    <h3>Faarfannaa Bara Haarawaa</h3>

                    <ul id="bara-haarawaaHymnsList">

                        <!-- Bara Haarawaa hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Yeroo Hundaa Section -->

                <div class="section-links" id="yeroo-hundaa-links" style="display: none;">

                    <h3>Faarfannaa Yeroo Hundaa</h3>

                    <ul id="yeroo-hundaaHymnsList">

                        <!-- Yeroo Hundaa hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Maariyaam Section -->

                <div class="section-links" id="maariyaam-links" style="display: none;">

                    <h3>Faarfannaa Dubaroo Maariyaam</h3>

                    <ul id="maariyaamHymnsList">

                        <!-- Maariyaam hymns will appear here -->

                    </ul>

                </div>




                

                

                <!-- Ergammootaa Section -->

                <div class="section-links" id="ergammootaa-links" style="display: none;">

                    <h3>Faarfannaa Ergammootaa</h3>

                    <ul id="ergammootaaHymnsList">

                        <!-- Ergammootaa hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Qulqullootaa Section -->

                <div class="section-links" id="qulqullootaa-links" style="display: none;">

                    <h3>Faarfannaa Qulqullootaa</h3>

                    <ul id="qulqullootaaHymnsList">

                        <!-- Qulqullootaa hymns will appear here -->

                    </ul>

                </div>

                

                <!-- Faaruu Gaabii Section -->

                <div class="section-links" id="faaruu-gaabii-links" style="display: none;">

                    <h3>Faaruu Gaabii</h3>

                    <ul id="faaruu-gaabiiHymnsList">

                        <!-- Faaruu Gaabii hymns will appear here -->

                    </ul>

                </div>




                

            </div>

        </aside>



        <main class="content" id="content">

            <div class="content-area">

                <!-- Content will be loaded dynamically -->

            </div>

        </main>

    </div>



    <script src="js/script.js"></script>
    <script src="js/load-hymns-from-db.js"></script>

</body>

</html>


