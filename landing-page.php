<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/footer-style.css">
    <link rel="stylesheet" href="style/popup-style.css">
    <title>Document</title>
    <style>
        body{
            background-image: url('src/bg.png');
            background-size: cover;
        }
        .btn {
        align-items: center;
        background-color: #ef8315;
        border: 2px solid #111;
        border-radius: 8px;
        box-sizing: border-box;
        color: white;
        cursor: pointer;
        display: flex;
        margin: 50px auto;
        font-size: 25px;
        font-weight: bold;
        height: 48px;
        position: relative;
        text-decoration: none;
        touch-action: manipulation;
    }

    .btn:after {
        background-color: #111;
        border-radius: 8px;
        content: "";
        display: block;
        height: 48px;
        left: 0;
        width: 100%;
        position: absolute;
        top: -1px;
        transform: translate(8px, 8px);
        transition: transform .2s ease-out;
        z-index: -1;
    }

    .btn:hover:after {
        transform: translate(0, 0);
    }

    .btn:active {
        background-color: #ffdeda;
        outline: 0;
    }

    .btn:hover {
        outline: 0;
    }

        @media (min-width: 768px) {
        .btn {
            padding: 0 40px;
        }
        }

        
    </style>
</head>
<body>
    <div class="content" id="mainContent">
        <img src="src/LITL-Logo.png" alt="image" width="230" height="200" class="logo">
        <h1 class="org-name">LEAGUE OF INFORMATION TECHNOLOGY LEADERS MANAGEMENT SYSTEM</h1>
        <button onclick="showFrame()" class="btn">CHECK MEMBERSHIP STATUS</button>
    </div>

    <div class="popup-overlay" id="overlay" onclick="closeFrame()"></div>
    <div class="popup-frame" id="popupFrame">
        <iframe src="mem-status.php"></iframe>
    </div>

    <div id="footer"></div>

    <script>
        fetch('footer.html')
        .then(response => response.text())
        .then(data => {
            document.getElementById('footer').innerHTML = data;
        });
    </script>

    <script>
        function showFrame() {
            document.getElementById("overlay").style.display = "block";
            document.getElementById("popupFrame").style.display = "block";
            document.getElementById("mainContent").classList.add("blurred");
            
        }

        function closeFrame() {
            document.getElementById("overlay").style.display = "none";
            document.getElementById("popupFrame").style.display = "none";
            document.getElementById("mainContent").classList.remove("blurred");
        }
    </script>
</body>
</html>