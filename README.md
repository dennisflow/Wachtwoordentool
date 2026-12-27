# Wachtwoordentool

Genereer wachtwoorden en wachtzinnen in je browser. Met **Veilig delen** maak je een tijdelijke link naar een wachtwoord, wachtzin of bericht. Je stelt zelf de geldigheidsduur en het aantal ophaalbeurten in. De browser versleutelt de inhoud voordat die op je eigen server wordt opgeslagen.

## Downloaden

- [Volledige installatie 2.28](https://github.com/dennisflow/Wachtwoordentool/releases/download/v2.28/Wachtwoordentool-2.28.zip) met de standaardhuisstijl van Intraflow en de installatiehandleiding.
- [Update 2.28](https://github.com/dennisflow/Wachtwoordentool/releases/download/v2.28/Wachtwoordentool-2.28-update.zip) met de technische bestanden en de updatehandleiding. Je bestaande huisstijl blijft behouden.

## Installeren

1. Pak de volledige ZIP uit en upload de technische bestanden en de map `huisstijl/` naar de gewenste map op je webserver. Neem ook het verborgen bestand `.htaccess` mee op Apache.
2. Open `index.html` via HTTPS. Voor **Veilig delen** heb je PHP 8.2 of hoger nodig en een beschrijfbare map buiten de publieke webroot.
3. Volg de [installatiehandleiding (PDF)](docs/Wachtwoordentool-Installatiehandleiding-v1.3.pdf) om de opslag en geplande opruimtaak in te stellen. Test met fictieve inhoud of delen en ophalen werken.

Werk je een bestaande installatie bij? Volg de [updatehandleiding (PDF)](docs/Wachtwoordentool-Updatehandleiding-v1.2.pdf).