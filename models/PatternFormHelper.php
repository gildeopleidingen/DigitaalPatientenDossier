<?php

class PatternFormHelper
{
    // 1. Keuzerondjes genereren (met behoud van geselecteerde waarde)
    public function radioGroup(string $question, string $name, array $options, mixed $selectedValue): string
    {
        $radios = '';
        foreach ($options as $val => $label) {
            $checked = ((string)$selectedValue === (string)$val && $selectedValue !== null && $selectedValue !== '') ? 'checked' : '';
            $radios .= "<p><input type='radio' name='$name' value='$val' $checked> <label>$label</label></p>";
        }

        return "<div class='question'>
            <p>$question</p>
            <div class='checkboxes'>$radios</div>
        </div>";
    }

    // 2. Ja/Nee keuzes met tekstvak voor toelichting
    public function yesNoWithText(string $question, string $radioName, string $textName, mixed $currentRadio, ?string $currentText, string $placeholder = 'en wel?'): string
    {
        $checkedJa  = ((string)$currentRadio === '1') ? 'checked' : '';
        $checkedNee = ((string)$currentRadio === '0') ? 'checked' : '';

        $safeText   = htmlspecialchars($currentText ?? '');

        return "<div class='question'>
            <p>$question</p>
            <div class='checkboxes'>
                <div class='question-answer'>
                    <input class='radio' type='radio' name='$radioName' value='1' $checkedJa>
                    <label>Ja</label>
                    <textarea rows='1' cols='25' class='checkfield' placeholder='$placeholder' name='$textName'>$safeText</textarea>
                </div>
                <p>
                    <input type='radio' name='$radioName' value='0' $checkedNee>
                    <label>Nee</label>
                </p>
            </div>
        </div>";
    }
    public function numberinput(string $question, string $name, ?string $value, int $min, int $max, float $step,string $placeholder): string
    {
        $val = htmlspecialchars($value ?? '');
        return "<div class='question'>
            <p>$question</p>
            <input type='number' step='$step' name='$name' value='$val' min='$min' max='$max' placeholder='$placeholder'>
        </div>";
    }
    // Open tekstvak vraag
    public function textarea(string $question, string $name, ?string $value, int $rows = 1, int $cols = 25): string
    {
        $val = htmlspecialchars($value ?? '');
        return "<div class='question'>
            <p>$question</p>
            <textarea rows='$rows' cols='$cols' name='$name'>$val</textarea>
        </div>";
    }

    // 3. Verpleegkundig observatieblok (10 checkboxes)
    public function observationSection(array $items, ?string $binaryObservatie = ''): string
    {
        $checkboxes = '';
        foreach ($items as $i => $label) {
            $nr = $i + 1;
            $checked = (isset($binaryObservatie[$i]) && $binaryObservatie[$i] === '1') ? 'checked' : '';
            $checkboxes .= "<div class='question'>
                <div class='observe'>
                    <input type='checkbox' name='observatie$nr' value='1' $checked>
                    <p>$label</p>
                </div>
            </div>";
        }

        return "<div class='observation'>
            <h2>Verpleegkundige observatie bij dit patroon</h2>
            $checkboxes
        </div>";
    }
    public function yesNoWithContent(string $question, string $radioName, mixed $currentRadio, array $items, string $checkboxName, ?string $binaryMask = ''): string
    {
        $checkedJa  = ((string)$currentRadio === '1') ? 'checked' : '';
        $checkedNee = ((string)$currentRadio === '0') ? 'checked' : '';

        $checkboxes = '';
        foreach ($items as $i => $label) {
            $nr = $i + 1;
            $checked = (isset($binaryMask[$i]) && $binaryMask[$i] === '1') ? 'checked' : '';
            $checkboxes .= "<div class='question'>
                <div class='observe'>
                    <input type='checkbox' name='$checkboxName$nr' value='1' $checked>
                    <p>$label</p>
                </div>
            </div>";
        }

        return "<div class='question'>
            <p>$question</p>
            <div class='checkboxes'>
                <div class='question-answer'>
                    <input class='radio' type='radio' name='$radioName' value='1' $checkedJa>
                    <label>Ja</label>
                    <div class='checkfield'>$checkboxes</div>
                </div>
                <p>
                    <input type='radio' name='$radioName' value='0' $checkedNee>
                    <label>Nee</label>
                </p>
            </div>
        </div>";
    }
    public function yesNoWithContentWithTextbox(string $question, string $radioName, mixed $currentRadio, array $items, array $antwoorden = []): string
    {
        $checkedJa  = ((string)$currentRadio === '1') ? 'checked' : '';
        $checkedNee = ((string)$currentRadio === '0') ? 'checked' : '';

        $checkboxes = '';
        foreach ($items as $name => $label) {
            $checked = !empty($antwoorden[$name]) ? 'checked' : '';
            $val     = htmlspecialchars($antwoorden["{$name}_welke"] ?? '');
            $checkboxes .= "<div class='question'>
                <div class='observe'>
                    <input type='checkbox' name='$name' value='1' $checked>
                    <p>$label</p>
                </div>
                <textarea rows='1' cols='25' name='{$name}_welke'>$val</textarea>
            </div>";
        }

        return "<div class='question'>
            <p>$question</p>
            <div class='checkboxes'>
                <div class='question-answer'>
                    <input class='radio' type='radio' name='$radioName' value='1' $checkedJa>
                    <label>Ja</label>
                    <div class='checkfield'>$checkboxes</div>
                </div>
                <p>
                    <input type='radio' name='$radioName' value='0' $checkedNee>
                    <label>Nee</label>
                </p>
            </div>
        </div>";
    }
    // 4. Complete pagina layout met header, sidebar en Vorige/Volgende knoppen
    public function renderLayout(string $title, string $patternTitle, string $contentHtml, ?string $alert = null): string
    {   
        $currentPage = (int)str_replace("patroon", "", basename($_SERVER['PHP_SELF'], ".php"));
        $patternNames = [
            1  => '1. Patroon van gezondheidsbeleving en -instandhouding',
            2  => '2. Voedings- en stofwisselingspatroon',
            3  => '3. Uitscheidingspatroon',
            4  => '4. Activiteitenpatroon',
            5  => '5. Slaap- en rustpatroon',
            6  => '6. Cognitie- en waarnemingspatroon',
            7  => '7. Zelfbelevingspatroon',
            8  => '8. Rollen- en relatiepatroon',
            9  => '9. Seksualiteits- en voortplantingspatroon',
            10 => '10. Stressverwerkingspatroon (probleemhantering)',
            11 => '11. Waarden- en levensbeschouwingspatroon',
        ];
        $patternOptions = '';
        foreach ($patternNames as $i => $label) {
            if (empty($_POST['navbutton']) && isset($_POST['snelnav']) && $_POST['snelnav'] === "patroon$i") {
                $target = ($i < 10) ? "patroon0$i.php" : "patroon$i.php";
                header("Location: $target");
                exit;
            }
            $selected = ($i === $currentPage) ? ' selected' : '';
            $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
            $patternOptions .= "<option value='patroon$i'$selected>$safeLabel</option>";
        }

        if (isset($_POST['navbutton'])) {
            switch ($_POST['navbutton']) {
                case "prev":
                    $e = ($currentPage <= 1) ? 11 : $currentPage - 1;
                    if ($e < 10) {
                        header("Location: patroon0$e.php");
                    } else {
                        header("Location: patroon$e.php");
                    }
                    exit;

                case "next":
                    $e = ($currentPage >= 11) ? 1 : $currentPage + 1;
                    if ($e < 10) {
                        header("Location: patroon0$e.php");
                    } else {
                        header("Location: patroon$e.php");
                    }
                    exit;
            }
        }

        ob_start();
        include __DIR__ . '/../includes/n-header.php';
        $header = ob_get_clean();
        ob_start();
        include __DIR__ . '/../includes/n-sidebar.php';
        $sidebar = ob_get_clean();
        $alertBox = $alert ? "<div class='alert alert-danger mb-3'>$alert</div>" : "";
        $showPrev = "<button name='navbutton' class='btn btn-secondary' type='submit' value='prev'>Vorige</button>";
        $showNext = "<button name='navbutton' class='btn btn-secondary' type='submit' value='next'>Volgende</button>";
        $clientId = htmlspecialchars((string)($_SESSION['clientId'] ?? ''));

        return "<!DOCTYPE html>
<html lang='nl'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>$title</title>
    <link rel='icon' type='image/x-icon' href='../../assets/images/favicon.ico'>
    <link rel='stylesheet' href='../../assets/css/client/patronen.css'>
    <link rel='stylesheet' href='../../assets/vendor/bootstrap/css/bootstrap.min.css'>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css'>
</head>
<body style='overflow: hidden;'>
    <form method='POST' data-client-id='$clientId'>
    <div class='main'>
            $header 
            $sidebar
            <div class='mt-5 pt-5 content'>
                <div class='mt-4 mb-3 bg-white p-3' style='height: 90%; overflow: auto;'>
                    $alertBox
                    <div class='form-content'>
                        <div class='pattern-header'>
                            <div class='pattern-title'>$patternTitle</div>
                            <div class='pattern-nav'>
                                <label class='pattern-nav-label' for='pattern-select'>Snel naar patroon:</label>
                                <select id='pattern-select' name='snelnav' class='pattern-select' onchange='this.form.requestSubmit()'>$patternOptions</select>
                            </div>
                        </div>

                        <div class='form'>
                            <div class='questionnaire'>$contentHtml</div>
                        </div>
                        <div class='submit'>$showPrev $showNext</div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <script src='../../assets/js/form-autosave.js'></script>
</body>
</html>";

    }
}