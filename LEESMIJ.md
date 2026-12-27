# Intraflow Wachtwoordtool

Kies één van de drie gebruiksvormen. De generator gebruikt standaard 15 tekens of 4 woorden. Alle benodigde bestanden voor de generator zitten in Wachtwoordtool.html. Er worden geen externe scripts geladen.

## 1. Lokaal of op statische hosting

Open Wachtwoordtool.html in een moderne browser. Genereren, tonen en verbergen werken offline. Toegang tot het klembord hangt af van de browser. Zonder deeldienst maakt de tool geen links. Een los HTML-bestand kan niet bijhouden of een ander apparaat een link al heeft gebruikt.

## 2. Bestaande PrivateBin op VDX

Plaats alleen Wachtwoordtool.html in een nieuwe map op dezelfde HTTPS-host als PrivateBin, bijvoorbeeld op https://wachtwoord.intraflow.nl/tool/Wachtwoordtool.html. Overschrijf geen bestaande bestanden. Laat PrivateBin op / intact. Controleer of de hosting de HTML rechtstreeks serveert. Er is geen nieuwe PHP-code nodig. De bestaande PrivateBin-server gebruikt wel PHP.

De HTML herkent de exacte oorsprong https://wachtwoord.intraflow.nl en kiest de PrivateBin v2-interface op /. De browser verstuurt alleen na bevestiging versleutelde inhoud en technische gegevens. Ontvangers gaan naar de bestaande PrivateBin-pagina en bevestigen eerst het openen. De generator blijft bruikbaar als de API uitvalt. Reeds gemaakte PrivateBin-links blijven voor het ophalen afhankelijk van die installatie. Er is geen automatische uitwijk naar een andere server.

Test na plaatsing met een fictieve waarde en vijf minuten geldigheid. Open de link in een privévenster, bevestig, vergelijk en probeer opnieuw in een nieuw venster. Test ook een ongeopende link na vijf minuten. De live opslag is niet getest. De lokale compatibiliteitstest gebruikte de publieke PrivateBin 1.7.4-client met gesimuleerde opslag.

## 3. Zelfstandig delen zonder PrivateBin, PHP of WordPress

Gebruik een eigen, afzonderlijke HTTPS-host met Node.js 24 LTS en ingebouwde node:sqlite. Node.js is voor het huidige VDX-pakket niet bevestigd. Zet server.mjs en Wachtwoordtool.html samen buiten de openbare webmap. Gebruik geen statische bestandsserver voor die map. Geen npm-installatie nodig.

Voor een lokale test vanuit deze map:

    node server.mjs

Open http://127.0.0.1:3080/ op hetzelfde apparaat. Lokale links werken alleen op dit apparaat. Voor productie moeten de volgende instellingen op de server worden ingericht.

- PUBLIC_ORIGIN is de exacte publieke HTTPS-oorsprong zonder afsluitende slash, bijvoorbeeld https://delen.intraflow.nl. Dit is een voorbeeld, geen aangemaakt domein.
- PORT is de lokale poort (standaard 3080). DATA_DIR is een eigen, afgeschermde map op een lokale schijf, standaard .intraflow-wachtwoord in de thuismap van het procesaccount.
- Start één proces onder een beperkt account. Gebruik een procesbeheerder en een HTTPS-reverseproxy naar 127.0.0.1 op de ingestelde poort. Stuur / en /api/ door, behoud Origin en Content-Length, cache geen antwoorden en registreer geen aanvraaginhoud. Serveer de HTML via het proces. Alleen dan kiest deze de zelfstandige deelservice.
- Beperk verzoeken per client op de proxy. De applicatie heeft een algemene limiet van 60 nieuwe links per minuut en 10.000 opgeslagen links. Houd de gegevensmap buiten openbare mappen, synchronisatie, snapshots en back-ups. Controleer toegangsrechten en laat de inrichting voor publiek gebruik beoordelen.
- Test met fictieve waarden zoals bij optie 2. Wissel een bestaande host niet om zolang er nog geldige links naar de vorige dienst zijn.

## Werking en grenzen

De zelfstandige service bewaart een willekeurige identificatie, versleutelde inhoud (AES-256-GCM), initialisatievector en vervaltijd in SQLite. De sleutel staat na # in de link. De webserver ontvangt die sleutel niet in de HTTP-aanvraag. De ontvangende pagina wacht op een klik en haalt de inhoud op met één DELETE … RETURNING-opdracht die ook de vervaltijd controleert. Verlopen gegevens zijn direct ontoegankelijk en worden bij opstarten en iedere minuut opgeruimd. Een mislukte verbinding na het verwijderen kan de link verbruiken.

Iedereen met de volledige link kan het resultaat als eerste ophalen. Eenmalig ophalen verhindert geen kopieën, screenshots of klembordgeschiedenis. Deel de volledige link via een vertrouwd kanaal. Gebruik geen analytics of externe scripts op de pagina. PrivateBin beheert in optie 2 zelf de bewaartermijn en verwijdering.

Bronnen: https://privatebin.info/ en https://nodejs.org/api/sqlite.html
Woordenlijst: OpenTaal. Bronvermelding en licentie staan in het HTML-bestand.