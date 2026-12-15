<?php
include_once '../../models/autoload.php';
Auth::requireLogin();

$Main = new Main();
$form = new PatternFormHelper();

$clientId = $_SESSION['clientId'];
$antwoorden = $Main->getAnswers($clientId, 5);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['navbutton']) || isset($_POST['snelnav']))) {
    PatroonModel::saveAnswers(
        (int)$_SESSION['clientId'],
        (int)$_SESSION['loggedin_id'],
        5,
        $_POST
    );
    $form->handleNavigation(5);
}
$observatieLijst = [
    "Verstoord slaap- en rustpatroon"
];

$inslaapOpties = ['Medicijngebruik', 'Beweging', 'Alcohol/drugs', 'Eten/drinken', 'Douche/bad'];

$content = '';
$content .= $form->yesNoWithText("Is er in de afgelopen periode verandering in de de duur van uw slaap gekomen?", "verandering_inslaaptijd", "verandering_inslaaptijd_blijktuit", $antwoorden['verandering_inslaaptijd'] ?? null, $antwoorden['verandering_inslaaptijd_blijktuit'] ?? null, "en wel?");
$content .= $form->yesNoWithText("- Is er verandering ontstaan in de kwaliteit van uw slaap (in- en/of doorslaapprobleem)?", "verandering_kwaliteit_slapen", "verandering_kwaliteit_slapen_blijktuit", $antwoorden['verandering_kwaliteit_slapen'] ?? null, $antwoorden['verandering_kwaliteit_slapen_blijktuit'] ?? null, "en wel?");
$content .= $form->yesNoWithContent("- Doet u iets om (in) te kunnen slapen?", "gebruik_inslaapmiddel", $antwoorden['gebruik_inslaapmiddel'] ?? null, $inslaapOpties, "inslaapmiddel", $antwoorden['gebruik_inslaapmiddel_welke'] ?? '');
$content .= $form->numberinput("- Hoeveel uur slaapt u normaal?", "slaapduur", $antwoorden['slaapduur'] ?? null, 0, 24, 0.5, "uur");
$content .= $form->radioGroup("- Voelt u zich uitgerust als u wakker wordt?", "uitgerust_wakker", ["1" => "Ja", "0" => "Nee"], $antwoorden['uitgerust_wakker'] ?? null);
$content .= $form->radioGroup("Heeft u last van dromen, nachtmerries?", "dromen_nachtmerries", ["1" => "Ja", "0" => "Nee"], $antwoorden['dromen_nachtmerries'] ?? null);
$content .= $form->radioGroup("- Neemt u rustperioden overdag?", "rustperiodes_overdag", ["1" => "Ja", "0" => "Nee"], $antwoorden['rustperiodes_overdag'] ?? null);
$content .= $form->radioGroup("- Kunt u zich gemakkelijk ontspannen?", "gemakkelijk_ontspannen", ["1" => "Ja", "0" => "Nee"], $antwoorden['gemakkelijk_ontspannen'] ?? null);
$content .= $form->observationSection($observatieLijst, $antwoorden['observatie'] ?? '');

echo $form->renderLayout(
    5,
    "Anamnese — Slaap- en rustpatroon",
    "5. Slaap- en rustpatroon",
    $content
);
