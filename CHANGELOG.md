# Wijzigingen in de Wachtwoordentool

## [2.28](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.28)

### Opgelost

- De tabbladen **Wachtwoord**, **Wachtzin** en **Bericht** behouden dezelfde breedte en horizontale positie bij het wisselen. De centrale layout reserveert ruimte voor de verticale scrollbar, zodat de correctie voor alle huisstijlen geldt.

### Bijwerken

- Voor de overstap van 2.27 naar 2.28 zijn geen extra stappen nodig. De update behoudt je bestaande huisstijl.

## [2.27](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.27)

- Delen in Edge op iOS gecorrigeerd door voor deelverzoeken het referrerbeleid `strict-origin` te gebruiken.
- De volledige ZIP bevat de installatiehandleiding en de update-ZIP bevat de afzonderlijke updatehandleiding.

## [2.26](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.26)

- Beveiligingsheaders toegevoegd aan de PHP-deeldienst en Apache-instellingen meegeleverd in `.htaccess`.
- De dienst begrenst deelverzoeken per IP-adres en per installatie. De interface toont een wachttijd wanneer een limiet wordt bereikt.

## [2.25](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.25)

- Bij een geldige deellink krijgt **Nu ophalen** automatisch de toetsenbordfocus. Enter haalt de inhoud op. Tijdens de linkcontrole blijft de focus bij de statusmelding.

## [2.24](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.24)

- De standaardopslagmap gebruikt het kortere voorvoegsel `.wwt-`. De tool probeert bestaande opslagmappen automatisch te hernoemen en blijft zo nodig de oude map gebruiken. Bestaande deellinks en eigen opslagpaden blijven bruikbaar.

## [2.23](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.23)

- De gedeelde layout staat in `layout.css`. Kleuren, lettertypen en afbeeldingen blijven per klant in de map `huisstijl/`.
- De standaardhuisstijl kreeg een compleet SVG-logo en een favicon met groene cirkel.

## [2.22](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.22)

- Het versienummer verschijnt centraal in de voettekst. De tool onderdrukt dubbele versienummers uit oudere huisstijlen.
- De standaardhuisstijl kreeg aangepaste afmetingen voor de kop, kaart, illustratie en mobiele voettekst.

## [2.21](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.21)

- De huisstijl verhuisde naar de map `huisstijl/`. Logo, favicon en illustratie werden afzonderlijke SVG-bestanden.

## [2.20](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.20)

- De eerste afzonderlijke `huisstijl.css` maakte bedrijfsnaam, kleuren, lettertypen en afbeeldingen instelbaar. Het updatepakket liet de huisstijl buiten de ZIP.

## [2.19](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.19)

- De draaischijven voor geldigheidsduur en ophaalbeurten kregen bediening met het muiswiel en trackpad.

## [2.18](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.18)

- De deelinstellingen kregen twee sleepbare draaischijven voor de geldigheidsduur en het aantal ophaalbeurten. Offline toont het deelvenster dat een link maken alleen online beschikbaar is.

## [2.17](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.17)

- De helptekst voor **Veilig delen** legt uit dat verlopen inhoud automatisch wordt opgeruimd bij de volgende controle, ook wanneer iemand de verlopen link opent.

## [2.16](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.16)

- Het tabblad **Tekst** werd **Bericht**, met aangepaste labels voor invoer, wissen en ontvangen.

## [2.15](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.15)

- De helptekst bij **Kopiëren** verduidelijkt hoe je een wachtwoord of wachtzin op het klembord zet en daarna bijvoorbeeld in een wachtwoordmanager bewaart.

## [2.14](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.14)

- Een gegenereerde wachtzin krijgt één tot drie cijfers, verspreid over verschillende woorden. De generator kan een letter vervangen of een cijfer achter een woord plaatsen.
- De sterkteschatting voor gegenereerde wachtzinnen telt alleen de willekeurig gekozen basiswoorden mee. De helptekst werd ingedeeld per handeling.

## [2.13](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.13)

- Invoervelden en deelvensters kregen hints aan browsers en wachtwoordmanagers om automatisch invullen te beperken. De modus **Zelf typen** wisselt tussen zichtbaar en afgeschermd invoeren.

## [2.12](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.12)

- De standaardlengte van een wachtzin ging van vier naar zes woorden. Gegenereerde waarden blijven per tabblad beschikbaar en kunnen rechtstreeks worden bewerkt via **Zelf typen**.

## [2.11](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.11)

- Wachtzinnen werden weer opgebouwd uit losse willekeurige woorden van vier tot zes letters, met hoofdletters en lettervervanging door cijfers. De afzonderlijke opties voor extra cijfers en symbolen vervielen.

## [2.10](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.10)

- De generator kreeg meerdere zinspatronen, instelbare toevoegingen van cijfers en symbolen en een conservatievere sterkteschatting voor wachtzinnen.

## [2.9](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.9)

- Wachtzinnen werden opgebouwd uit zinspatronen met onder meer onderwerp, werkwoord en voorwerp. Punt, underscore en koppelteken werden keuzeopties voor het scheidingsteken.

## [2.8](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.8)

- **Zelf typen** werd toegevoegd voor wachtwoorden en wachtzinnen, met een live sterkteschatting op basis van zxcvbn en een teller voor tekens en woorden.

## [2.7](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.7)

- De hoofdknoppen kregen herkenbare kleuren. **Nieuw wachtwoord** werd terracotta, **Kopiëren** zwart en **Veilig delen** groen.

## [2.6](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.6)

- De hoofdacties voor opnieuw genereren, kopiëren en delen kwamen bij elkaar onder het resultaat. Op smalle schermen staan de knoppen onder elkaar.

## [2.5](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.5)

- Het ophaalscherm toont afzonderlijke meldingen voor verlopen en gebruikte links. De server houdt de reden tijdelijk bij zonder de gedeelde inhoud te bewaren.

## [2.4](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.4)

- Een Intraflow-favicon met hangslot werd toegevoegd.

## [2.3](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.3)

- Het deelvenster kreeg plus- en minknoppen voor geldigheidsduur en ophaalbeurten. Een samenvatting toont wanneer de link vervalt.

## [2.2](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.2)

- Het tabblad **Tekst** werd toegevoegd. De afzender kan een link instellen voor één tot honderd ophaalbeurten, naast een maximale geldigheidsduur.

## [2.1](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.1)

- De naam werd **Wachtwoordentool**. Een statuscontrole geeft bij het openen aan of een deellink nog geldig is. Pas bij het ophalen wordt de inhoud verbruikt.

## [2.0](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v2.0)

- Een zelfstandige PHP-deeldienst werd toegevoegd, met versleuteling in de browser, eenmalige links en opslag buiten de publieke webroot.

## [1.0](https://github.com/dennisflow/Wachtwoordentool/releases/tag/v1.0)

- Eerste versie met een offline generator voor wachtwoorden en wachtzinnen. Voor delen bevatte het pakket opties via een bestaande PrivateBin-installatie of een eigen Node.js-server.
