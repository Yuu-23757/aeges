<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>World Map</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f7;
            text-align: center;
        }

        header {
            background: #2c3e50;
            padding: 20px;
            color: white;
            font-size: 2rem;
        }

        .map-container {
            margin-top: 20px;
            position: relative;
            display: inline-block;
        }

        .map-container img {
            max-width: 90%;
            border-radius: 8px;
        }

        /* Tooltip styling */
        .tooltip {
            position: absolute;
            padding: 8px 12px;
            background: black;
            color: white;
            border-radius: 4px;
            font-size: 14px;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
        }

        .hotspot:hover + .tooltip {
            visibility: visible;
            opacity: 1;
        }

        /* Hotspot circles */
        .hotspot {
            position: absolute;
            width: 18px;
            height: 18px;
            background: rgba(255, 0, 0, 0.7);
            border-radius: 50%;
            cursor: pointer;
        }
    </style>
</head>

<body>

<header>🌍 Interactive World Map</header>

<div class="map-container">
    <!-- Public Domain Map -->
    <img src="https://upload.wikimedia.org/wikipedia/commons/8/80/World_map_-_low_resolution.svg" alt="World Map">

    <!-- Hotspots -->
    <div class="hotspot" style="top: 45%; left: 48%;"></div>
    <div class="tooltip" style="top: 40%; left: 50%;">Europe</div>

    <div class="hotspot" style="top: 55%; left: 38%;"></div>
    <div class="tooltip" style="top: 50%; left: 40%;">Africa</div>

    <div class="hotspot" style="top: 50%; left: 70%;"></div>
    <div class="tooltip" style="top: 45%; left: 72%;">Asia</div>

    <div class="hotspot" style="top: 60%; left: 15%;"></div>
    <div class="tooltip" style="top: 55%; left: 17%;">South America</div>

    <div class="hotspot" style="top: 30%; left: 13%;"></div>
    <div class="tooltip" style="top: 25%; left: 15%;">North America</div>

    <div class="hotspot" style="top: 75%; left: 85%;"></div>
    <div class="tooltip" style="top: 70%; left: 87%;">Australia</div>
</div>

</body>
</html>
