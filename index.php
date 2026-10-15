<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software Development - Curio Open Dag</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>

<nav>
    <h1>
        <img src="img/curio-02-wit-logo-rgb.png" alt="Curio logo" style="height: 1em; vertical-align: middle; margin-right: 10px;">
        open dag software devoper
    </h1>
    <ul>
        <li><a href="#welkom">Welkom</a></li>
        <li><a href="#vakken">De Vakken</a></li>
        <li><a href="#rooster">Het Rooster</a></li>
        <li><a href="#sfeer">Sfeer</a></li>
        <li><a href="#opleiding">opleiding</a></li> 
        <li><a href="#versnellen">versnellen</a></li>
    </ul>
</nav>


    <div id="welkom" class="hero">
        <h2>Welkom bij Software Development!</h2>
        <p>Kom kijken tijdens de open dag op Donderdag 19 november 2026, 15:30 – 20:30 uur hoe het is om te studeren bij Curio software development.</p>
    </div>

    <section id="vakken">
        <h2>Vakken in het 1e Jaar</h2>
        <br>
        <div class="vakken-container">
            <?php
            $vakken = [
                "Native" => "Hier codeer je met python, c#.",
                "Web" => "Hier codeer je met html, css en php.",
                "Pro" => "Pro, dat is alles om het coderen heen dus de planning, contact met klant.",
                "Pra" => "Pra is dat je samen werkt in een groepje en gebruikt wat je bij native en web leert."
            ];

            foreach ($vakken as $naam => $beschrijving) {
                echo "<div class='vak-kaart'>";
                echo "<h3>$naam</h3>";
                echo "<p>$beschrijving</p>";
                echo "</div>";
            }
            ?>
        </div>
    </section>

    <section id="rooster" style="background-color: darkgrey;">
        <br>
        <div class="rooster-container">
            <div class="rooster-tekst">
                <h2>Het Rooster van een 1e jaars</h2>
                <p>Als eerstejaars heb je niet heel veel les. Je hebt zelfs een dag vrij en voor de rest ben je ook niet heel laat uit.</p>
            </div>
            <div class="rooster-afbeelding">
                <img src="img/Schermafbeelding 2026-09-17 113047.png" alt="Voorbeeld Rooster Eerstejaars">
            </div>
        </div>
    </section>

    <section id="sfeer" style="background-color: white;">
        <h2>Werken in groepen & Sfeer</h2>
        <p>De sfeer op de afdeling Software Development is erg open en informeel. Omdat je veel in groepen werkt aan projecten, leer je je klasgenoten snel kennen. Je helpt elkaar met fouten in de code en leert veel van elkaar.</p>
        <div class="afbeelding school">
            <img src="img/Sanne Bas - Curio - Terheijdenseweg 350-2.jpg" alt="">
        </div>
    </section>
    
    <section id="opleiding" style="background-color: darkgrey;">
        <h2>Wat kan je doen na de opleiding?</h2>
        <p>Na de opleiding Software Developer kun je gaan werken als programmeur, webdeveloper of software developer.<br>
             Je kunt ook verder studeren op het HBO, bijvoorbeeld Informatica of Software Engineering.<br
              Daarnaast kun je als zelfstandige opdrachten doen voor bedrijven.</p>
        <div class="afbeelding school">
            <img src="img/Top-8-Software-Development-Models.jpg" alt="">
        </div>
    </section>

    <section id="versnellen" style="background-color: white;">
        <h2>Versnellen bij software developer</h2>
        <p>Als software developer kan je in het eerste jaar als je de kans krijgt versnellen. Dat betekent dat je 3 jaar over de opleiding doet in plaats van 4 jaar.</p>
        <div class="afbeelding school">
            <img src="img/Curio - Softwaredeveloper 54.jpg" alt="">
        </div>
    </section>
</body>
</html>
