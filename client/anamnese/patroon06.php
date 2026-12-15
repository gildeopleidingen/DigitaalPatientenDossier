<?php
include_once '../../models/autoload.php';
Auth::requireLogin();

$Main = new Main();
$form = new PatternFormHelper();

$clientId = $_SESSION['clientId'];
$antwoorden = $Main->getAnswers($clientId, 6);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['navbutton']) || isset($_POST['snelnav']))) {
    PatroonModel::saveAnswers(
        (int)$_SESSION['clientId'],
        (int)$_SESSION['loggedin_id'],
        6,
        $_POST
    );
    $form->handleNavigation(6);
}

$observatieLijst = [
    "Wijziging in de waarneming",
    "Verstoord denken",
    "Kennistekort",
    "Dreigend cognitietekort",
    "Beslisconflict",
    "Achterdocht",
    "Acute verwardheid",
    "Pijn (specificeer type en locatie)",
    "Chronische pijn (specificeer type en locatie)",
    "Middelenmisbruik:",
    "Alcohol",
    "Drugs",
];

$middelen = [
    'gebruikt_middelen_softdrugs' => 'Softdrugs',
    'gebruikt_middelen_harddrugs' => 'Harddrugs',
    'gebruikt_middelen_alcohol'   => 'Alcohol',
    'gebruikt_middelen_anders'    => 'Anders, namelijk:',
];

$content = '';
$content .= $form->radioGroup("Heeft u moeite met horen?", "moeilijk_horen", ["1" => "Ja", "0" => "Nee"], $antwoorden['moeilijk_horen'] ?? null);
$content .= $form->yesNoWithText("- Hoort u stemmen die op dat moment door personen in uw omgeving niet gehoord (kunnen) worden?", "hoort_stemmen", "hoort_stemmen_wat", $antwoorden['hoort_stemmen'] ?? null, $antwoorden['hoort_stemmen_wat'] ?? null, "wat hoort u?");
$content .= $form->radioGroup("Heeft u moeite met zien?", "moeite_met_zien", ["1" => "Ja", "0" => "Nee"], $antwoorden['moeite_met_zien'] ?? null);
$content .= $form->yesNoWithText("- Ziet u personen, dieren, objecten die op dat moment door personen in uw omgeving niet gezien (kunnen) worden?", "ziet_dingen", "ziet_dingen_wat", $antwoorden['ziet_dingen'] ?? null, $antwoorden['ziet_dingen_wat'] ?? null, "wat ziet u?");
$content .= $form->yesNoWithText("Ruikt u iets dat op dat moment door personen in uw omgeving niet geroken (kan) worden?", "ruikt_iets_onverklaarbaar", "ruikt_iets_onverklaarbaar_wat", $antwoorden['ruikt_iets_onverklaarbaar'] ?? null, $antwoorden['ruikt_iets_onverklaarbaar_wat'] ?? null, "wat ruikt u?");
$content .= $form->radioGroup("Zijn er de afgelopen tijd veranderingen opgetreden in uw denken?", "verandering_denken", ["1" => "Ja", "0" => "Nee"], $antwoorden['verandering_denken'] ?? null);
$content .= $form->radioGroup("Heeft u moeite met spreken?", "moeite_spreken", ["1" => "Ja", "0" => "Nee"], $antwoorden['moeite_spreken'] ?? null);
$content .= $form->textarea("- Welke taal spreekt u thuis?", "taal_thuis", $antwoorden['taal_thuis'] ?? null);
$content .= $form->radioGroup("Zijn er de afgelopen tijd veranderingen opgetreden in uw concentratievermogen?", "verandering_concentratievermogen", ["1" => "Ja", "0" => "Nee"], $antwoorden['verandering_concentratievermogen'] ?? null);
$content .= $form->radioGroup("Kunt u moeilijker dagelijkse beslissingen nemen?", "moeilijker_beslissen", ["1" => "Ja", "0" => "Nee"], $antwoorden['moeilijker_beslissen'] ?? null);
$content .= $form->radioGroup("Zijn er de afgelopen tijd veranderingen opgetreden in uw geheugen?", "verandering_geheugen", ["1" => "Ja", "0" => "Nee"], $antwoorden['verandering_geheugen'] ?? null);
$content .= $form->radioGroup("Zijn er de afgelopen tijd veranderingen opgetreden in uw oriëntatie?", "verandering_orientatie", ["1" => "Ja", "0" => "Nee"], $antwoorden['verandering_orientatie'] ?? null);
$content .= $form->yesNoWithText("Gebruikt u medicatie die uw oriëntatie, reactievermogen of denken beïnvloeden?", "invloed_medicatie", "invloed_medicatie_welke", $antwoorden['invloed_medicatie'] ?? null, $antwoorden['invloed_medicatie_welke'] ?? null, "welke?");
$content .= $form->yesNoWithContentWithTextbox("Gebruikt u verdovende/stimulerende middelen?", "gebruikt_middelen", $antwoorden['gebruikt_middelen'] ?? null, $middelen, $antwoorden);
$content .= $form->radioGroup("Heeft u pijnklachten?", "pijnklachten", ["1" => "Ja", "0" => "Nee"], $antwoorden['pijnklachten'] ?? null);
$content .= $form->textarea("- Waar, wanneer, soort pijn?", "pijnklachten_waar_wanneer_soort", $antwoorden['pijnklachten_waar_wanneer_soort'] ?? null);
$content .= $form->textarea("- Wat doet u doorgaans tegen de pijn?", "pijnklachten_tegengaan_pijn", $antwoorden['pijnklachten_tegengaan_pijn'] ?? null);
$content .= $form->textarea("- Wat doet u om pijn/ongemak zoveel mogelijk te voorkomen?", "pijnklachten_preventie", $antwoorden['pijnklachten_preventie'] ?? null);
$content .= $form->observationSection($observatieLijst, $antwoorden['observatie'] ?? '');

echo $form->renderLayout(
    6,
    "Anamnese — Cognitie- en waarnemingspatroon",
    "6. Cognitie- en waarnemingspatroon",
    $content
);
